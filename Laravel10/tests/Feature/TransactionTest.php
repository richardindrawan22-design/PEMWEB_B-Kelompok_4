<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Category;
use App\Models\Transaction;

class TransactionTest extends TestCase
{
    protected $user;
    protected $wallet;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();

        // Ambil user dan dompet demo dari seeder
        $this->user = User::where('email', 'demo@bara.com')->first();
        $this->wallet = Wallet::where('user_id', $this->user->id)->first();
        $this->category = Category::where('type', 'pengeluaran')->first();
    }

    /**
     * Test halaman index transaksi bisa diakses oleh user yang login
     */
    public function test_user_can_view_transactions_index(): void
    {
        $response = $this->actingAs($this->user)->get('/transaksi');
        $response->assertStatus(200);
        $response->assertSee('Kelola Transaksi');
    }

    /**
     * Test filter dan pencarian transaksi
     */
    public function test_user_can_filter_transactions(): void
    {
        $response = $this->actingAs($this->user)->get('/transaksi?type=pengeluaran');
        $response->assertStatus(200);

        $responseSearch = $this->actingAs($this->user)->get('/transaksi?search=Gaji');
        $responseSearch->assertStatus(200);
    }

    /**
     * Test form tambah transaksi bisa dibuka
     */
    public function test_user_can_view_create_transaction_form(): void
    {
        $response = $this->actingAs($this->user)->get('/transaksi/tambah');
        $response->assertStatus(200);
        $response->assertSee('Catat Transaksi Baru');
    }

    /**
     * Test user berhasil menyimpan transaksi pengeluaran dan saldo dompet berkurang
     */
    public function test_user_can_store_expense_transaction(): void
    {
        $initialBalance = $this->wallet->fresh()->balance;
        $amount = 50000;

        $response = $this->actingAs($this->user)->post('/transaksi', [
            'type'        => 'pengeluaran',
            'amount'      => $amount,
            'date'        => date('Y-m-d'),
            'wallet_id'   => $this->wallet->id,
            'category_id' => $this->category->id,
            'description' => 'Beli Kopi Sore',
            'note'        => 'Catatan santai',
        ]);

        $response->assertRedirect('/transaksi');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('transactions', [
            'user_id'     => $this->user->id,
            'description' => 'Beli Kopi Sore',
            'amount'      => $amount,
        ]);

        // Pastikan saldo dompet berkurang sesuai nominal
        $this->assertEquals($initialBalance - $amount, $this->wallet->fresh()->balance);
    }

    /**
     * Test form edit transaksi bisa dibuka
     */
    public function test_user_can_view_edit_transaction_form(): void
    {
        $transaction = Transaction::where('user_id', $this->user->id)->first();

        $response = $this->actingAs($this->user)->get("/transaksi/{$transaction->id}/edit");
        $response->assertStatus(200);
        $response->assertSee('Edit Transaksi');
        $response->assertSee($transaction->description);
    }

    /**
     * Test update transaksi berhasil dan saldo disesuaikan
     */
    public function test_user_can_update_transaction(): void
    {
        $transaction = Transaction::where('user_id', $this->user->id)->first();

        $response = $this->actingAs($this->user)->put("/transaksi/{$transaction->id}", [
            'type'        => $transaction->type,
            'amount'      => 75000,
            'date'        => date('Y-m-d'),
            'wallet_id'   => $transaction->wallet_id,
            'category_id' => $transaction->category_id,
            'description' => 'Keterangan Diperbarui',
            'note'        => 'Catatan baru',
        ]);

        $response->assertRedirect('/transaksi');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('transactions', [
            'id'          => $transaction->id,
            'description' => 'Keterangan Diperbarui',
            'amount'      => 75000,
        ]);
    }

    /**
     * Test hapus transaksi berhasil dan saldo dikembalikan
     */
    public function test_user_can_delete_transaction(): void
    {
        // Buat transaksi uji
        $transaction = Transaction::create([
            'user_id'     => $this->user->id,
            'wallet_id'   => $this->wallet->id,
            'category_id' => $this->category->id,
            'type'        => 'pengeluaran',
            'amount'      => 25000,
            'description' => 'Transaksi Mau Dihapus',
            'date'        => date('Y-m-d'),
        ]);

        $initialBalance = $this->wallet->fresh()->balance;

        $response = $this->actingAs($this->user)->delete("/transaksi/{$transaction->id}");

        $response->assertRedirect('/transaksi');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);

        // Karena pengeluaran dihapus, saldo dompet harus bertambah kembali
        $this->assertEquals($initialBalance + 25000, $this->wallet->fresh()->balance);
    }

    /**
     * Test user tidak bisa mengedit transaksi milik user lain
     */
    public function test_user_cannot_edit_other_users_transaction(): void
    {
        // Buat user lain
        $otherUser = User::factory()->create();
        $otherWallet = Wallet::create([
            'user_id' => $otherUser->id,
            'name'    => 'Dompet Lain',
            'type'    => 'cash',
            'balance' => 0,
        ]);
        $otherTransaction = Transaction::create([
            'user_id'     => $otherUser->id,
            'wallet_id'   => $otherWallet->id,
            'category_id' => $this->category->id,
            'type'        => 'pengeluaran',
            'amount'      => 10000,
            'description' => 'Punya Orang Lain',
            'date'        => date('Y-m-d'),
        ]);

        $response = $this->actingAs($this->user)->get("/transaksi/{$otherTransaction->id}/edit");
        $response->assertStatus(403);
    }

    /**
     * Test validasi kategori harus sesuai dengan jenis transaksi (pemasukan vs pengeluaran)
     */
    public function test_transaction_category_must_match_transaction_type(): void
    {
        $incomeCategory = Category::where('type', 'pemasukan')->first();
        $expenseCategory = Category::where('type', 'pengeluaran')->first();

        // Coba simpan pengeluaran menggunakan kategori pemasukan -> harus ditolak
        $resp1 = $this->actingAs($this->user)->post('/transaksi', [
            'type'        => 'pengeluaran',
            'amount'      => 50000,
            'date'        => date('Y-m-d'),
            'wallet_id'   => $this->wallet->id,
            'category_id' => $incomeCategory->id,
            'description' => 'Salah Kategori',
        ]);
        $resp1->assertSessionHasErrors('category_id');

        // Coba simpan pemasukan menggunakan kategori pengeluaran -> harus ditolak
        $resp2 = $this->actingAs($this->user)->post('/transaksi', [
            'type'        => 'pemasukan',
            'amount'      => 50000,
            'date'        => date('Y-m-d'),
            'wallet_id'   => $this->wallet->id,
            'category_id' => $expenseCategory->id,
            'description' => 'Salah Kategori Juga',
        ]);
        $resp2->assertSessionHasErrors('category_id');

        // Coba simpan pemasukan dengan kategori pemasukan yang sesuai -> berhasil
        $resp3 = $this->actingAs($this->user)->post('/transaksi', [
            'type'        => 'pemasukan',
            'amount'      => 100000,
            'date'        => date('Y-m-d'),
            'wallet_id'   => $this->wallet->id,
            'category_id' => $incomeCategory->id,
            'description' => 'Pemasukan Valid',
        ]);
        $resp3->assertRedirect('/transaksi');
        $resp3->assertSessionHas('success');
    }
}

