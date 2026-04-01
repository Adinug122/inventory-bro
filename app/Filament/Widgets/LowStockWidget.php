<?php

namespace App\Filament\Widgets;

use App\Models\Stock;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class LowStockWidget extends BaseWidget
{
    protected static ?int    $sort    = 2;
    protected static ?string $heading = '⚠ Material Stok Menipis';
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Stock::query()
                    ->with(['material.unit'])
                    ->whereColumn(
                        'quantity', '<=',
                        DB::raw('(SELECT minimum_stock FROM materials WHERE materials.id = stocks.material_id)')
                    )
                    ->orderBy('quantity')
            )
            ->columns([
                TextColumn::make('material.code')
                    ->label('Kode Material')
                    ->searchable(),

                TextColumn::make('material.name')
                    ->label('Nama Material')
                    ->searchable()
                    ->weight('medium'),

                TextColumn::make('material.unit.symbol')
                    ->label('Satuan')
                    ->badge(),

                TextColumn::make('quantity')
                    ->label('Stok Saat Ini')
                    ->numeric(2)
                    ->color('danger')
                    ->weight('bold'),

                TextColumn::make('material.minimum_stock')
                    ->label('Min. Stok')
                    ->numeric(2)
                    ->color('warning'),

                TextColumn::make('last_updated')
                    ->label('Terakhir Update')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->emptyStateHeading('Semua stok aman! 🎉')
            ->emptyStateDescription('Tidak ada material dengan stok di bawah minimum.')
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}