<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wallet;

class WalletController extends Controller
{
    /**
     * Menampilkan daftar dompet / rekening milik user
     */
    public function index()
    {
        $userId = Auth::id();

        $wallets = Wallet::where('user_id', $userId)
            ->withCount('transactions')
            ->orderBy('id')
            ->get();

        $totalBalance = $wallets->sum('balance');
        $largestWallet = $wallets->sortByDesc('balance')->first();

        return view('wallets.index', compact('wallets', 'totalBalance', 'largestWallet'));
    }

    /**
     * Menampilkan form tambah dompet baru
     */
    public function create()
    {
        return view('wallets.create');
    }

    /**
     * Menyimpan dompet baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'type'    => ['required', 'in:bank,ewallet,cash,investment'],
            'balance' => ['required', 'numeric', 'min:0'],
        ], [
            'name.required'    => 'Nama dompet atau rekening wajib diisi.',
            'name.max'         => 'Nama dompet maksimal 100 karakter.',
            'type.required'    => 'Pilih jenis dompet.',
            'type.in'          => 'Jenis dompet tidak valid.',
            'balance.required' => 'Saldo awal wajib diisi (isi 0 jika belum ada saldo).',
            'balance.numeric'  => 'Saldo awal harus berupa angka.',
            'balance.min'      => 'Saldo awal tidak boleh kurang dari Rp 0.',
        ]);

        Wallet::create([
            'user_id' => Auth::id(),
            'name'    => $validated['name'],
            'type'    => $validated['type'],
            'balance' => $validated['balance'],
        ]);

        if ($request->input('redirect_to') === 'transactions.create') {
            return redirect()->route('transactions.create')
                ->with('success', 'Dompet "' . $validated['name'] . '" berhasil ditambahkan!');
        }

        return redirect()->route('wallets.index')
            ->with('success', 'Dompet "' . $validated['name'] . '" berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit dompet
     */
    public function edit(Wallet $wallet)
    {
        if ($wallet->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke dompet ini.');
        }

        return view('wallets.edit', compact('wallet'));
    }

    /**
     * Memperbarui data dompet
     */
    public function update(Request $request, Wallet $wallet)
    {
        if ($wallet->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke dompet ini.');
        }

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'type'    => ['required', 'in:bank,ewallet,cash,investment'],
            'balance' => ['required', 'numeric', 'min:0'],
        ], [
            'name.required'    => 'Nama dompet atau rekening wajib diisi.',
            'name.max'         => 'Nama dompet maksimal 100 karakter.',
            'type.required'    => 'Pilih jenis dompet.',
            'type.in'          => 'Jenis dompet tidak valid.',
            'balance.required' => 'Saldo dompet wajib diisi.',
            'balance.numeric'  => 'Saldo dompet harus berupa angka.',
            'balance.min'      => 'Saldo dompet tidak boleh kurang dari Rp 0.',
        ]);

        $wallet->update([
            'name'    => $validated['name'],
            'type'    => $validated['type'],
            'balance' => $validated['balance'],
        ]);

        return redirect()->route('wallets.index')
            ->with('success', 'Data dompet "' . $wallet->name . '" berhasil diperbarui!');
    }

    /**
     * Menghapus dompet (jika belum memiliki riwayat transaksi)
     */
    public function destroy(Wallet $wallet)
    {
        if ($wallet->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke dompet ini.');
        }

        if ($wallet->transactions()->exists()) {
            return redirect()->route('wallets.index')
                ->with('error', 'Dompet "' . $wallet->name . '" tidak dapat dihapus karena masih memiliki riwayat transaksi.');
        }

        $name = $wallet->name;
        $wallet->delete();

        return redirect()->route('wallets.index')
            ->with('success', 'Dompet "' . $name . '" berhasil dihapus.');
    }
}

