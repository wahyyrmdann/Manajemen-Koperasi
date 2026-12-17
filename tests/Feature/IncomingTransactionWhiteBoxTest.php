<?php

namespace Tests\Feature;

use App\Enums\PartnerType;
use App\Enums\TransactionStatus;
use App\Enums\TransactionType;
use App\Models\Partner;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * White box testing untuk fitur Input form barang masuk
 * (IncomingTransactionController).
 *
 * WB-TS-02 : percabangan action pada store()
 * WB-TS-03 : proses penambahan stok dan perubahan status pada performValidation()
 *
 * Cara menjalankan:
 *   php artisan test tests/Feature/IncomingTransactionWhiteBoxTest.php
 */
class IncomingTransactionWhiteBoxTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Partner $supplier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();

        $this->supplier = Partner::create([
            'name'    => 'PT Sumber Pangan',
            'type'    => PartnerType::Supplier,
            'phone'   => '021-5551234',
            'address' => 'Jl. Industri No. 10, Jakarta',
        ]);
    }

    private function makeProduct(string $code, string $name, int $stock): Product
    {
        return Product::create([
            'code'  => $code,
            'name'  => $name,
            'unit'  => 'Zak',
            'stock' => $stock,
        ]);
    }

    /**
     * Membuat transaksi barang masuk berstatus Draft langsung lewat model,
     * supaya performValidation() bisa diuji tanpa lewat form.
     *
     * @param  array<int, array{0: Product, 1: int}>  $items  pasangan [produk, jumlah]
     */
    private function makeDraftTransaction(array $items): StockTransaction
    {
        $tx = StockTransaction::create([
            'reference'        => 'WH/IN/00001',
            'type'             => TransactionType::In,
            'partner_id'       => $this->supplier->id,
            'user_id'          => $this->admin->id,
            'transaction_date' => now()->format('Y-m-d'),
            'status'           => TransactionStatus::Draft,
        ]);

        foreach ($items as [$product, $quantity]) {
            $tx->items()->create([
                'product_id' => $product->id,
                'quantity'   => $quantity,
            ]);
        }

        return $tx;
    }

    // ------------------------------------------------------------------
    // WB-TS-02: percabangan action pada IncomingTransactionController::store()
    // ------------------------------------------------------------------

    /** TC-WB-02-01: cabang Simpan Draft (action=save). */
    public function test_tc_wb_02_01_store_dengan_action_save_menyimpan_draft(): void
    {
        $product = $this->makeProduct('BRG-001', 'Gula Pasir 25kg', 60);

        $response = $this->actingAs($this->admin)->post(route('incoming.store'), [
            'partner_id'       => $this->supplier->id,
            'transaction_date' => now()->format('Y-m-d'),
            'items'            => [
                ['product_id' => $product->id, 'quantity' => 10],
            ],
            'action' => 'save',
        ]);

        $tx = StockTransaction::first();

        $this->assertNotNull($tx);
        $this->assertSame(TransactionStatus::Draft, $tx->status);
        $this->assertCount(1, $tx->items);
        $response->assertRedirect(route('incoming.show', $tx));
        $response->assertSessionHas('success', fn ($msg) => str_contains($msg, 'berhasil disimpan sebagai Draft'));
        $this->assertSame(60, $product->fresh()->stock);
    }

    /** TC-WB-02-02: cabang Validasi (action=validate) memanggil performValidation(). */
    public function test_tc_wb_02_02_store_dengan_action_validate_menambah_stok(): void
    {
        $product = $this->makeProduct('BRG-001', 'Gula Pasir 25kg', 50);

        $response = $this->actingAs($this->admin)->post(route('incoming.store'), [
            'partner_id'       => $this->supplier->id,
            'transaction_date' => now()->format('Y-m-d'),
            'items'            => [
                ['product_id' => $product->id, 'quantity' => 10],
            ],
            'action' => 'validate',
        ]);

        $tx = StockTransaction::first();

        $this->assertNotNull($tx);
        $this->assertSame(TransactionStatus::Done, $tx->status);
        $response->assertRedirect(route('incoming.show', $tx));
        $this->assertSame(60, $product->fresh()->stock);
    }

    // ------------------------------------------------------------------
    // WB-TS-03: performValidation() (dipanggil lewat route incoming.validate)
    // ------------------------------------------------------------------

    /** TC-WB-03-01: perulangan penambahan stok untuk satu item. */
    public function test_tc_wb_03_01_validasi_menambah_stok_satu_item(): void
    {
        $product = $this->makeProduct('BRG-001', 'Gula Pasir 25kg', 50);
        $tx = $this->makeDraftTransaction([[$product, 10]]);

        $this->actingAs($this->admin)
            ->post(route('incoming.validate', $tx))
            ->assertRedirect(route('incoming.show', $tx));

        $tx->refresh();

        $this->assertSame(60, $product->fresh()->stock);
        $this->assertSame(TransactionStatus::Done, $tx->status);
        $this->assertNotNull($tx->validated_at);
    }

    /** TC-WB-03-02: perulangan penambahan stok untuk dua item. */
    public function test_tc_wb_03_02_validasi_menambah_stok_dua_item(): void
    {
        $produkA = $this->makeProduct('BRG-001', 'Gula Pasir 25kg', 60);
        $produkB = $this->makeProduct('BRG-002', 'Beras Premium 25kg', 0);
        $tx = $this->makeDraftTransaction([[$produkA, 10], [$produkB, 5]]);

        $this->actingAs($this->admin)
            ->post(route('incoming.validate', $tx))
            ->assertRedirect(route('incoming.show', $tx));

        $tx->refresh();

        $this->assertSame(70, $produkA->fresh()->stock);
        $this->assertSame(5, $produkB->fresh()->stock);
        $this->assertSame(TransactionStatus::Done, $tx->status);
        $this->assertNotNull($tx->validated_at);
    }
}