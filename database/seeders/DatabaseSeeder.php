<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Units ──────────────────────────────────────────────
        $units = [
            ['name' => 'Kilogram',   'symbol' => 'kg',   'description' => 'Satuan berat'],
            ['name' => 'Gram',       'symbol' => 'gr',   'description' => 'Satuan berat kecil'],
            ['name' => 'Liter',      'symbol' => 'L',    'description' => 'Volume cairan'],
            ['name' => 'Milliliter', 'symbol' => 'mL',   'description' => 'Volume kecil'],
            ['name' => 'Pcs',        'symbol' => 'pcs',  'description' => 'Per buah'],
            ['name' => 'Box',        'symbol' => 'box',  'description' => 'Per kotak'],
            ['name' => 'Roll',       'symbol' => 'roll', 'description' => 'Per gulungan'],
            ['name' => 'Meter',      'symbol' => 'm',    'description' => 'Satuan panjang'],
            ['name' => 'Lembar',     'symbol' => 'lbr',  'description' => 'Per lembar'],
            ['name' => 'Batang',     'symbol' => 'btg',  'description' => 'Per batang'],
        ];
        foreach ($units as $unit) Unit::create($unit);

        // ── Suppliers ─────────────────────────────────────────
        $suppliers = [
            [
                'code'    => 'SUP-001',
                'name'    => 'PT. Sumber Makmur',
                'phone'   => '021-1234567',
                'email'   => 'info@sumbermakmur.com',
                'address' => 'Jl. Industri No. 1, Jakarta Pusat',
            ],
            [
                'code'    => 'SUP-002',
                'name'    => 'CV. Berkah Jaya',
                'phone'   => '031-7654321',
                'email'   => 'sales@berkahjaya.co.id',
                'address' => 'Jl. Raya Surabaya No. 55, Surabaya',
            ],
            [
                'code'    => 'SUP-003',
                'name'    => 'UD. Mitra Sejati',
                'phone'   => '0274-111222',
                'email'   => 'order@mitrasejati.id',
                'address' => 'Jl. Malioboro 10, Yogyakarta',
            ],
            [
                'code'    => 'SUP-004',
                'name'    => 'PT. Karya Mandiri',
                'phone'   => '0341-998877',
                'email'   => 'procurement@karyamandiri.com',
                'address' => 'Jl. Raya Malang No. 200, Malang',
            ],
        ];
        foreach ($suppliers as $supplier) Supplier::create($supplier);

        // ── Materials (stock auto-created via booted) ──────────
        $pcs  = Unit::where('symbol', 'pcs')->first()->id;
        $btg  = Unit::where('symbol', 'btg')->first()->id;
        $box  = Unit::where('symbol', 'box')->first()->id;
        $m    = Unit::where('symbol', 'm')->first()->id;
        $lbr  = Unit::where('symbol', 'lbr')->first()->id;
        $kg   = Unit::where('symbol', 'kg')->first()->id;
        $L    = Unit::where('symbol', 'L')->first()->id;

        $materials = [
            ['code' => 'MAT-001', 'name' => 'Besi Beton 10mm',     'unit_id' => $btg,  'minimum_stock' => 50],
            ['code' => 'MAT-002', 'name' => 'Semen Portland 50kg', 'unit_id' => $box,  'minimum_stock' => 20],
            ['code' => 'MAT-003', 'name' => 'Cat Tembok Putih',    'unit_id' => $L,    'minimum_stock' => 10],
            ['code' => 'MAT-004', 'name' => 'Kabel NYM 2.5mm',     'unit_id' => $m,    'minimum_stock' => 100],
            ['code' => 'MAT-005', 'name' => 'Pipa PVC 4 inch',     'unit_id' => $btg,  'minimum_stock' => 30],
            ['code' => 'MAT-006', 'name' => 'Baut Mur M10',        'unit_id' => $pcs,  'minimum_stock' => 200],
            ['code' => 'MAT-007', 'name' => 'Papan Triplek 9mm',   'unit_id' => $lbr,  'minimum_stock' => 25],
            ['code' => 'MAT-008', 'name' => 'Pasir Halus',         'unit_id' => $kg,   'minimum_stock' => 500],
        ];
        foreach ($materials as $mat) Material::create($mat);

        $this->command->info('✅ Seeder selesai! ' . count($units) . ' satuan, ' . count($suppliers) . ' supplier, ' . count($materials) . ' material dibuat.');
    }
}
