<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Budget;
use App\Models\Category;

class BudgetCalculatorTest extends TestCase
{
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::where('email', 'demo@bara.com')->first();
    }

    /**
     * Test user dapat melihat daftar anggaran dengan perhitungan terpakai & sisa
     */
    public function test_user_can_view_budgets_index(): void
    {
        $response = $this->actingAs($this->user)->get('/anggaran');

        $response->assertStatus(200);
        $response->assertSee('Perencanaan &amp; Alokasi Anggaran', false);
        $response->assertSee('Total Batas Anggaran');
        $response->assertSee('Pos Anggaran per Kategori');
    }

    /**
     * Test form buat anggaran baru dapat diakses
     */
    public function test_user_can_view_create_budget_form(): void
    {
        $response = $this->actingAs($this->user)->get('/anggaran/tambah');

        $response->assertStatus(200);
        $response->assertSee('Buat Pos Anggaran Baru');
    }

    /**
     * Test user berhasil menyimpan pagu anggaran baru
     */
    public function test_user_can_store_budget(): void
    {
        // Cari kategori pengeluaran yang belum punya anggaran di bulan 12 tahun 2026
        $category = Category::where('type', 'pengeluaran')->first();

        Budget::where('user_id', $this->user->id)
            ->where('category_id', $category->id)
            ->where('month', 12)
            ->where('year', 2026)
            ->delete();

        $response = $this->actingAs($this->user)->post('/anggaran', [
            'category_id'  => $category->id,
            'month'        => 12,
            'year'         => 2026,
            'limit_amount' => 1750000,
        ]);

        $response->assertRedirect('/anggaran?month=12&year=2026');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('budgets', [
            'user_id'      => $this->user->id,
            'category_id'  => $category->id,
            'month'        => 12,
            'year'         => 2026,
            'limit_amount' => 1750000,
        ]);
    }

    /**
     * Test form edit anggaran dapat diakses
     */
    public function test_user_can_view_edit_budget_form(): void
    {
        $budget = Budget::where('user_id', $this->user->id)->first();

        $response = $this->actingAs($this->user)->get("/anggaran/{$budget->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('Edit Pos Anggaran');
        $response->assertSee($budget->category->name);
    }

    /**
     * Test update batas nominal anggaran berhasil
     */
    public function test_user_can_update_budget(): void
    {
        $budget = Budget::where('user_id', $this->user->id)->first();

        $response = $this->actingAs($this->user)->put("/anggaran/{$budget->id}", [
            'limit_amount' => 2500000,
        ]);

        $response->assertRedirect("/anggaran?month={$budget->month}&year={$budget->year}");
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('budgets', [
            'id'           => $budget->id,
            'limit_amount' => 2500000,
        ]);
    }

    /**
     * Test hapus pos anggaran berhasil
     */
    public function test_user_can_delete_budget(): void
    {
        $budget = Budget::create([
            'user_id'      => $this->user->id,
            'category_id'  => Category::where('type', 'pengeluaran')->first()->id,
            'month'        => 11,
            'year'         => 2029,
            'limit_amount' => 500000,
        ]);

        $response = $this->actingAs($this->user)->delete("/anggaran/{$budget->id}");

        $response->assertRedirect("/anggaran?month=11&year=2029");
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('budgets', ['id' => $budget->id]);
    }

    /**
     * Test halaman Kalkulator Finansial dapat diakses sebagai halaman statis
     */
    public function test_user_can_view_calculator_page(): void
    {
        $response = $this->actingAs($this->user)->get('/kalkulator');

        $response->assertStatus(200);
        $response->assertSee('Kalkulator &amp; Simulasi Finansial', false);
        $response->assertSee('Investasi &amp; Compound Interest', false);
        $response->assertSee('Target Dana Financial Freedom (FIRE)');
        $response->assertSee('Dana Darurat Ideal');
    }
}
