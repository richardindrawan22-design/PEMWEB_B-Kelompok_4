<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Category;
use App\Models\Transaction;

class WalletTest extends TestCase
{
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::where('email', 'demo@bara.com')->first();
    }

    public function test_user_can_view_wallets_index(): void
    {
        $response = $this->actingAs($this->user)->get('/dompet');

        $response->assertStatus(200);
        $response->assertSee('Dompet &amp; Rekening', false);
        $response->assertSee('Tambah Dompet Baru');
        $response->assertSee('Bank Jago');
    }

    public function test_user_can_view_create_wallet_form(): void
    {
        $response = $this->actingAs($this->user)->get('/dompet/tambah');

        $response->assertStatus(200);
        $response->assertSee('Tambah Dompet / Rekening Baru');
        $response->assertSee('Rekening Bank');
        $response->assertSee('E-Wallet');
        $response->assertSee('Uang Tunai');
        $response->assertSee('Investasi / RDN');
    }

    public function test_user_can_store_new_wallet(): void
    {
        $response = $this->actingAs($this->user)->post('/dompet', [
            'name'    => 'Bank SeaBank Test',
            'type'    => 'bank',
            'balance' => 1500000,
        ]);

        $response->assertRedirect('/dompet');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('wallets', [
            'user_id' => $this->user->id,
            'name'    => 'Bank SeaBank Test',
            'type'    => 'bank',
            'balance' => 1500000,
        ]);
    }

    public function test_user_can_store_wallet_and_redirect_to_transaction_create(): void
    {
        $response = $this->actingAs($this->user)->post('/dompet', [
            'name'        => 'GoPay Test',
            'type'        => 'ewallet',
            'balance'     => 250000,
            'redirect_to' => 'transactions.create',
        ]);

        $response->assertRedirect('/transaksi/tambah');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('wallets', [
            'user_id' => $this->user->id,
            'name'    => 'GoPay Test',
            'type'    => 'ewallet',
        ]);
    }

    public function test_user_can_edit_and_update_own_wallet(): void
    {
        $wallet = Wallet::create([
            'user_id' => $this->user->id,
            'name'    => 'Dompet Awal',
            'type'    => 'cash',
            'balance' => 100000,
        ]);

        $editResponse = $this->actingAs($this->user)->get("/dompet/{$wallet->id}/edit");
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Dompet Awal');

        $updateResponse = $this->actingAs($this->user)->put("/dompet/{$wallet->id}", [
            'name'    => 'Dompet Diperbarui',
            'type'    => 'ewallet',
            'balance' => 300000,
        ]);

        $updateResponse->assertRedirect('/dompet');
        $updateResponse->assertSessionHas('success');

        $this->assertDatabaseHas('wallets', [
            'id'      => $wallet->id,
            'name'    => 'Dompet Diperbarui',
            'type'    => 'ewallet',
            'balance' => 300000,
        ]);
    }

    public function test_user_can_delete_empty_wallet_but_cannot_delete_wallet_with_transactions(): void
    {
        $emptyWallet = Wallet::create([
            'user_id' => $this->user->id,
            'name'    => 'Dompet Kosong',
            'type'    => 'cash',
            'balance' => 0,
        ]);

        $delEmpty = $this->actingAs($this->user)->delete("/dompet/{$emptyWallet->id}");
        $delEmpty->assertRedirect('/dompet');
        $delEmpty->assertSessionHas('success');
        $this->assertDatabaseMissing('wallets', ['id' => $emptyWallet->id]);

        // Dompet yang memiliki transaksi tidak boleh terhapus
        $usedWallet = Wallet::where('user_id', $this->user->id)
            ->whereHas('transactions')
            ->first();

        $delUsed = $this->actingAs($this->user)->delete("/dompet/{$usedWallet->id}");
        $delUsed->assertRedirect('/dompet');
        $delUsed->assertSessionHas('error');
        $this->assertDatabaseHas('wallets', ['id' => $usedWallet->id]);
    }

    public function test_user_cannot_access_other_users_wallet(): void
    {
        $otherUser = User::factory()->create();
        $otherWallet = Wallet::create([
            'user_id' => $otherUser->id,
            'name'    => 'Dompet Orang Lain',
            'type'    => 'bank',
            'balance' => 500000,
        ]);

        $this->actingAs($this->user)->get("/dompet/{$otherWallet->id}/edit")->assertStatus(403);
        $this->actingAs($this->user)->put("/dompet/{$otherWallet->id}", [
            'name' => 'Hack', 'type' => 'cash', 'balance' => 0
        ])->assertStatus(403);
        $this->actingAs($this->user)->delete("/dompet/{$otherWallet->id}")->assertStatus(403);
    }
}

