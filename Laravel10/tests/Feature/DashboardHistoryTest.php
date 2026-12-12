<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;

class DashboardHistoryTest extends TestCase
{
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::where('email', 'demo@bara.com')->first();
    }

    /**
     * Test halaman Dashboard menampilkan data riil keuangan user
     */
    public function test_user_can_view_dashboard_with_real_data(): void
    {
        $response = $this->actingAs($this->user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Pusat Analisis &amp; Ringkasan Arus Kas', false);
        $response->assertSee('Total Saldo Bersih');
        $response->assertSee('Bank Jago');
        $response->assertSee('DANA');
        $response->assertSee('Transaksi Terkini');
    }

    /**
     * Test halaman History menampilkan analisis kategori dan transaksi riil
     */
    public function test_user_can_view_history_with_real_data(): void
    {
        $response = $this->actingAs($this->user)->get('/history');

        $response->assertStatus(200);
        $response->assertSee('History &amp; Analisis Keuangan', false);
        $response->assertSee('Total Pemasukan');
        $response->assertSee('Total Pengeluaran');
        $response->assertSee('Komposisi Pengeluaran');
        $response->assertSee('Riwayat Transaksi');
    }

    /**
     * Test filter bulan dan tahun pada halaman History
     */
    public function test_user_can_filter_history_by_month_and_year(): void
    {
        $response = $this->actingAs($this->user)->get('/history?month=' . now()->month . '&year=' . now()->year);

        $response->assertStatus(200);
        $response->assertSee('Riwayat Transaksi');
    }
}

