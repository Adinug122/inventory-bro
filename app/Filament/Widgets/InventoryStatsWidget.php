<?php
namespace App\Filament\Widgets;

use App\Models\Material;
use App\Models\MaterialOut;
use App\Models\Purchase;
use App\Models\Stock;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class InventoryStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalMaterials = Material::where('is_active', true)->count();

        $lowStock = Stock::whereColumn(
            'quantity', '<=',
            DB::raw('(SELECT minimum_stock FROM materials WHERE materials.id = stocks.material_id)')
        )->count();

        $purchasesThisMonth = Purchase::whereMonth('purchase_date', now()->month)
            ->whereYear('purchase_date', now()->year)
            ->count();

        $purchasesValueThisMonth = Purchase::whereMonth('purchase_date', now()->month)
            ->whereYear('purchase_date', now()->year)
            ->where('status', 'received')
            ->sum('total_amount');

        $outThisMonth = MaterialOut::whereMonth('out_date', now()->month)
            ->whereYear('out_date', now()->year)
            ->count();

        return [
            Stat::make('Total Material Aktif', $totalMaterials)
                ->description('Material terdaftar & aktif')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary')
                ->chart([7, 8, 9, 9, 10, 11, $totalMaterials]),

            Stat::make('⚠ Stok Menipis', $lowStock)
                ->description($lowStock > 0 ? 'Perlu segera restock!' : 'Semua stok aman')
                ->descriptionIcon($lowStock > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')
                ->color($lowStock > 0 ? 'danger' : 'success'),

            Stat::make('Pembelian Bulan Ini', $purchasesThisMonth . ' PO')
                ->description('Nilai: Rp ' . number_format($purchasesValueThisMonth, 0, ',', '.'))
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('info'),

            Stat::make('Barang Keluar Bulan Ini', $outThisMonth . ' transaksi')
                ->description('Total pengeluaran barang')
                ->descriptionIcon('heroicon-m-arrow-up-tray')
                ->color('warning'),
        ];
    }
}
