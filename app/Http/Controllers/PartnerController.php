<?php

namespace App\Http\Controllers;

use App\Enums\PartnerType;
use App\Http\Requests\StorePartnerRequest;
use App\Models\Partner;
use Illuminate\Http\Request;

/**
 * Mengelola data mitra: Supplier (barang masuk) dan Anggota (barang keluar).
 * Tipe ditentukan dari route (lihat routes/web.php), bukan dari input form.
 */
class PartnerController extends Controller
{
    public function index(Request $request, string $type)
    {
        $partnerType = $this->resolveType($type);

        $partners = Partner::query()
            ->where('type', $partnerType)
            ->withCount('stockTransactions')
            ->when($request->input('search'), function ($q, $term) {
                $q->where(function ($q) use ($term) {
                    $q->where('name', 'like', "%{$term}%")
                      ->orWhere('phone', 'like', "%{$term}%")
                      ->orWhere('address', 'like', "%{$term}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('partners.index', [
            'partners' => $partners,
            'meta'     => $this->meta($partnerType),
        ]);
    }

    public function create(string $type)
    {
        $partnerType = $this->resolveType($type);

        return view('partners.form', [
            'meta' => $this->meta($partnerType),
        ]);
    }

    public function store(StorePartnerRequest $request, string $type)
    {
        $partnerType = $request->partnerType();
        $meta = $this->meta($partnerType);

        $partner = Partner::create([
            'name'    => $request->validated('name'),
            'type'    => $partnerType,
            'phone'   => $request->validated('phone'),
            'address' => $request->validated('address'),
        ]);

        $message = "{$meta['label']} {$partner->name} berhasil ditambahkan.";

        if ($request->input('action') === 'save_new') {
            return redirect()->route($meta['route'] . '.create')->with('success', $message);
        }

        return redirect()->route($meta['route'] . '.index')->with('success', $message);
    }

    private function resolveType(string $type): PartnerType
    {
        $partnerType = PartnerType::tryFrom($type);

        abort_if($partnerType === null, 404);

        return $partnerType;
    }

    /**
     * Label dan nama route per tipe mitra, dipakai oleh view.
     */
    private function meta(PartnerType $type): array
    {
        return match ($type) {
            PartnerType::Supplier => [
                'type'        => $type->value,
                'label'       => 'Supplier',
                'route'       => 'suppliers',
                'title'       => 'Daftar Supplier',
                'subtitle'    => 'Pemasok barang yang dipakai pada transaksi Barang Masuk.',
                'name_label'  => 'Nama Supplier / Perusahaan',
                'name_hint'   => 'Contoh: PT Sumber Pangan',
                'accent'      => 'emerald',
            ],
            PartnerType::Anggota => [
                'type'        => $type->value,
                'label'       => 'Anggota',
                'route'       => 'members',
                'title'       => 'Daftar Anggota',
                'subtitle'    => 'Anggota koperasi penerima barang pada transaksi Barang Keluar.',
                'name_label'  => 'Nama Anggota',
                'name_hint'   => 'Contoh: Budi Santoso',
                'accent'      => 'amber',
            ],
        };
    }
}
