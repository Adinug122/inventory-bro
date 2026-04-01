<?php

namespace App\Filament\Resources\Stocks;

use App\Models\Stock;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class StockResource extends Resource
{
    protected static ?string $model           = Stock::class;
    protected static string |BackedEnum|null $navigationIcon  = 'heroicon-o-archive-box';
    protected static string |UnitEnum|null $navigationGroup = 'Inventori';
    protected static ?string $label           = 'Stok Material';
    protected static ?string $pluralLabel     = 'Monitoring Stok';
    protected static ?int    $navigationSort  = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]); // read-only, tidak butuh form
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('material.code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('material.name')
                    ->label('Nama Material')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('material.unit.symbol')
                    ->label('Satuan')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('quantity')
                    ->label('Stok Saat Ini')
                    ->numeric(2)
                    ->sortable()
                    ->color(fn (Stock $record): string =>
                        (float) $record->quantity <= (float) $record->material->minimum_stock
                            ? 'danger'
                            : 'success'
                    )
                    ->weight(fn (Stock $record): string =>
                        (float) $record->quantity <= (float) $record->material->minimum_stock
                            ? 'bold'
                            : 'normal'
                    ),

                TextColumn::make('material.minimum_stock')
                    ->label('Min. Stok')
                    ->numeric(2)
                    ->color('warning'),

                TextColumn::make('last_updated')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Filter::make('low_stock')
                    ->label('⚠ Stok Menipis')
                    ->query(fn (Builder $q) => $q->whereColumn(
                        'quantity', '<=',
                        \DB::raw('(SELECT minimum_stock FROM materials WHERE materials.id = stocks.material_id)')
                    )),
            ])
            ->defaultSort('quantity', 'asc') // stok terendah di atas
            ->striped()
            ->paginated([10, 25, 50]);
    }

    // Stok tidak bisa dibuat/diedit manual — hanya via transaksi
    public static function canCreate(): bool           { return false; }
    public static function canEdit($record): bool      { return false; }
    public static function canDelete($record): bool    { return false; }

    public static function getNavigationBadge(): ?string
    {
        $low = Stock::whereColumn(
            'quantity', '<=',
            \DB::raw('(SELECT minimum_stock FROM materials WHERE materials.id = stocks.material_id)')
        )->count();

        return $low > 0 ? (string) $low : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Stocks\Pages\ListStocks::route('/'),
        ];
    }
}
