<?php

namespace App\Filament\Resources\Purchases;

use App\Models\Material;
use App\Models\Purchase;
use App\Models\Stock;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;

use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class PurchaseResource extends Resource
{
    protected static ?string $model           = Purchase::class;
    protected static string | BackedEnum|null $navigationIcon  = 'heroicon-o-shopping-cart';
    protected static string |UnitEnum| null $navigationGroup = 'Transaksi';
    protected static ?string $label           = 'Pembelian';
    protected static ?string $pluralLabel     = 'Data Pembelian';
    protected static ?int    $navigationSort  = 1;

    // ─────────────────────────── FORM ────────────────────────────
    public static function form(Schema $schema): Schema
    {
        return $schema->components([

            // ── Header PO ──────────────────────────────────────────
            Section::make('Header Pembelian')
                ->columns(2)
                ->schema([
                    TextInput::make('code')
                        ->label('No. PO')
                        ->disabled()
                        ->dehydrated()
                        ->placeholder('Auto-generate'),

                    DatePicker::make('purchase_date')
                        ->label('Tanggal Pembelian')
                        ->required()
                        ->default(today())
                        ->native(false),

                    Select::make('supplier_id')
                        ->label('Supplier')
                        ->relationship('supplier', 'name',
                            fn ($q) => $q->where('is_active', true)
                        )
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('status')
                        ->label('Status')
                        ->options([
                            'pending'   => 'Pending',
                            'received'  => 'Diterima',
                            'cancelled' => 'Dibatalkan',
                        ])
                        ->default('pending')
                        ->required(),

                    Textarea::make('notes')
                        ->label('Catatan')
                        ->columnSpanFull(),
                ]),

            // ── Detail Item ─────────────────────────────────────────
            Section::make('Detail Barang')
                ->schema([
                    Repeater::make('details')
                        ->relationship()
                        ->label('')
                        ->schema([
                            Select::make('material_id')
                                ->label('Material')
                                ->relationship('material', 'name',
                                    fn ($q) => $q->where('is_active', true)
                                )
                                ->searchable()
                                ->preload()
                                ->required()
                                ->live()
                                ->afterStateUpdated(function (?int $state, Set $set) {
                                    if ($state) {
                                        $material = Material::find($state);
                                        $set('unit_id', $material?->unit_id);
                                    }
                                })
                                ->columnSpan(2),

                            Select::make('unit_id')
                                ->label('Satuan')
                                ->relationship('unit', 'name')
                                ->searchable()
                                ->preload()
                                ->required(),

                            TextInput::make('quantity')
                                ->label('Jumlah')
                                ->numeric()
                                ->required()
                                ->minValue(0.01)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn ($state, Get $get, Set $set) =>
                                    $set('subtotal', round((float)$state * (float)$get('price'), 2))
                                ),

                            TextInput::make('price')
                                ->label('Harga (Rp)')
                                ->numeric()
                                ->required()
                                ->minValue(0)
                                ->prefix('Rp')
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn ($state, Get $get, Set $set) =>
                                    $set('subtotal', round((float)$state * (float)$get('quantity'), 2))
                                ),

                            TextInput::make('subtotal')
                                ->label('Subtotal (Rp)')
                                ->numeric()
                                ->disabled()
                                ->dehydrated()
                                ->prefix('Rp'),
                        ])
                        ->columns(6)
                        ->addActionLabel('+ Tambah Item')
                        ->reorderableWithButtons()
                        ->collapsible()
                        ->defaultItems(1),
                ]),

            // ── Total ───────────────────────────────────────────────
            Section::make()
                ->schema([
                    TextInput::make('total_amount')
                        ->label('Total Pembelian (Rp)')
                        ->numeric()
                        ->disabled()
                        ->dehydrated()
                        ->prefix('Rp')
                        ->extraAttributes(['class' => 'text-xl font-bold']),
                ]),
        ]);
    }

    // ─────────────────────────── TABLE ───────────────────────────
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('No. PO')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('supplier.name')
                    ->label('Supplier')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('purchase_date')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('details_count')
                    ->label('Item')
                    ->counts('details')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'received'  => 'Diterima',
                        'pending'   => 'Pending',
                        'cancelled' => 'Dibatalkan',
                        default     => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'received'  => 'success',
                        'pending'   => 'warning',
                        'cancelled' => 'danger',
                        default     => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending'   => 'Pending',
                        'received'  => 'Diterima',
                        'cancelled' => 'Dibatalkan',
                    ]),

                SelectFilter::make('supplier_id')
                    ->label('Supplier')
                    ->relationship('supplier', 'name'),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),

                // ── Tombol Terima Barang (update stok) ──────────────
                Action::make('receive')
                    ->label('Terima Barang')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Purchase $record): bool => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Penerimaan Barang')
                    ->modalDescription('Stok akan langsung diupdate setelah konfirmasi. Tindakan ini tidak dapat dibatalkan.')
                    ->modalSubmitActionLabel('Ya, Terima & Update Stok')
                    ->action(function (Purchase $record): void {
                        foreach ($record->details()->with('material')->get() as $detail) {
                            $stock = Stock::firstOrCreate(
                                ['material_id' => $detail->material_id],
                                ['quantity' => 0]
                            );
                            $stock->addStock((float) $detail->quantity);
                        }
                        $record->update(['status' => 'received']);

                        Notification::make()
                            ->title('Barang diterima!')
                            ->body('Stok ' . $record->details()->count() . ' material berhasil diupdate.')
                            ->success()
                            ->send();
                    }),

                // ── Tombol Batalkan ──────────────────────────────────
                Action::make('cancel')
                    ->label('Batalkan')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Purchase $record): bool => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->action(fn (Purchase $record) => $record->update(['status' => 'cancelled'])),
            ])
            ->bulkActions([DeleteBulkAction::make()])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => \App\Filament\Resources\Purchases\Pages\ListPurchases::route('/'),
            'create' => \App\Filament\Resources\Purchases\Pages\CreatePurchase::route('/create'),
            'edit'   => \App\Filament\Resources\Purchases\Pages\EditPurchase::route('/{record}/edit'),
            'view'   => \App\Filament\Resources\Purchases\Pages\ViewPurchase::route('/{record}'),
        ];
    }
}
