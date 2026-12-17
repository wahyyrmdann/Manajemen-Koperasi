<?php

namespace Tests\Feature;

use App\Enums\PartnerType;
use App\Enums\TransactionStatus;
use App\Enums\TransactionType;
use App\Enums\UserRole;
use App\Models\Partner;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OutgoingTransactionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Partner $member;

    private Product $productA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'role' => UserRole::Admin,
        ]);

        $this->member = Partner::create([
            'name'    => 'Anggota Uji',
            'type'    => PartnerType::Anggota,
            'phone'   => '08123456789',
            'address' => 'Jl. Koperasi No. 1',
        ]);

        $this->productA = Product::create([
            'code'  => 'BRG-A',
            'name'  => 'Produk A',
            'unit'  => 'Unit',
            'stock' => 10,
        ]);

        $this->actingAs($this->user);
    }

    /**
     * TC-WB-04-01: Menguji cabang Simpan Draft pada OutgoingTransactionController::store().
     */
    public function test_tc_wb_04_01_simpan_draft_action_does_not_reduce_stock(): void
    {
        $response = $this->post('/barang-keluar', [
            'partner_id'       => $this->member->id,
            'transaction_date' => '2026-12-16',
            'origin'           => 'Permintaan Uji',
            'notes'            => 'Pengujian white box Simpan Draft',
            'action'           => 'save',
            'items'            => [
                ['product_id' => $this->productA->id, 'quantity' => 3],
            ],
        ]);

        $response->assertRedirect();
        $transaction = StockTransaction::where('type', TransactionType::Out)
            ->where('partner_id', $this->member->id)
            ->where('status', TransactionStatus::Draft)
            ->latest()
            ->first();
        $this->assertNotNull($transaction);
        $this->assertSame('2026-12-16', $transaction->transaction_date->format('Y-m-d'));
        $this->assertDatabaseHas('stock_transaction_items', [
            'product_id' => $this->productA->id,
            'quantity'   => 3,
        ]);
        $this->assertSame(10, $this->productA->fresh()->stock);
    }

    /**
     * TC-WB-04-02: Menguji cabang Validasi pada OutgoingTransactionController::store().
     */
    public function test_tc_wb_04_02_validate_action_reduces_stock_and_sets_done(): void
    {
        $response = $this->post('/barang-keluar', [
            'partner_id'       => $this->member->id,
            'transaction_date' => '2026-12-16',
            'action'           => 'validate',
            'items'            => [
                ['product_id' => $this->productA->id, 'quantity' => 3],
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('stock_transactions', [
            'type'   => TransactionType::Out->value,
            'status' => TransactionStatus::Done->value,
        ]);
        $this->assertSame(7, $this->productA->fresh()->stock);
    }

    /**
     * TC-WB-05-01: Menguji jalur stok tidak cukup pada performValidation().
     */
    public function test_tc_wb_05_01_insufficient_stock_keeps_transaction_draft(): void
    {
        $this->productA->update(['stock' => 2]);

        $response = $this->post('/barang-keluar', [
            'partner_id'       => $this->member->id,
            'transaction_date' => '2026-12-16',
            'action'           => 'validate',
            'items'            => [
                ['product_id' => $this->productA->id, 'quantity' => 3],
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('stock_transactions', [
            'type'   => TransactionType::Out->value,
            'status' => TransactionStatus::Draft->value,
        ]);
        $this->assertSame(2, $this->productA->fresh()->stock);
    }

    /**
     * TC-WB-05-02: Menguji pengurangan stok semua item dan perubahan status menjadi Selesai.
     */
    public function test_tc_wb_05_02_sufficient_stock_reduces_all_items_and_sets_done(): void
    {
        $productB = Product::create([
            'code'  => 'BRG-B',
            'name'  => 'Produk B',
            'unit'  => 'Unit',
            'stock' => 5,
        ]);

        $response = $this->post('/barang-keluar', [
            'partner_id'       => $this->member->id,
            'transaction_date' => '2026-12-16',
            'action'           => 'validate',
            'items'            => [
                ['product_id' => $this->productA->id, 'quantity' => 3],
                ['product_id' => $productB->id, 'quantity' => 2],
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('stock_transactions', [
            'type'   => TransactionType::Out->value,
            'status' => TransactionStatus::Done->value,
        ]);
        $this->assertSame(7, $this->productA->fresh()->stock);
        $this->assertSame(3, $productB->fresh()->stock);
        $transaction = StockTransaction::where('type', TransactionType::Out)
            ->where('status', TransactionStatus::Done)
            ->latest()
            ->first();
        $this->assertNotNull($transaction);
        $this->assertNotNull($transaction->validated_at);
    }
}
