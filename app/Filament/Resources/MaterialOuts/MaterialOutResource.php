<?php

namespace App\Filament\Resources\MaterialOuts;

use App\Models\Material;
use App\Models\MaterialOut;
use UnitEnum;
use App\Models\Stock;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use BackedEnum;

class MaterialOutResource extends Resource
{
    protected static ?string $model           = MaterialOut::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-arrow-up-tray';
    protected static string | UnitEnum | null $navigationGroup = 'Transaksi';
    protected static ?string $label           = 'Barang Keluar';
    protected static ?string $pluralLabel     = 'Data Barang Keluar';
    protected static ?int    $navigationSort  = 2;

    // ─────────────────────────── FORM ────────────────────────────
    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Pengeluaran')
                ->columns(2)
                ->schema([
                    TextInput::make('code')
                        ->label('No. Pengeluaran')
                        ->disabled()
                        ->dehydrated()
                        ->placeholder('Auto-generate (OUT-YYYYMMDD-001)'),

                    DatePicker::make('out_date')
                        ->label('Tanggal Keluar')
                        ->required()
                        ->default(today())
                        ->native(false),
                ]),

            Section::make('Detail Barang')
                ->columns(2)
                ->schema([
                    Select::make('material_id')
                        ->label('Material')
                        ->relationship(
                            'material',
                            'name',
                            fn($q) => $q->where('is_active', true)
                        )
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function (?int $state, Set $set) {
                            if ($state) {
                                $material = Material::with(['unit', 'stock'])->find($state);
                                $set('unit_id', $material?->unit_id);
                            }
                        }),

                    Select::make('unit_id')
                        ->label('Satuan')
                        ->relationship('unit', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    // ── Tampilkan stok tersedia (realtime) ───────────
                    Placeholder::make('available_stock')
                        ->label('Stok Tersedia')
                        ->live()
                        ->content(function (Get $get): string {
                            $materialId = $get('material_id');
                            if (! $materialId) return '—';
                            $stock = Stock::where('material_id', $materialId)->first();
                            $qty   = $stock?->quantity ?? 0;
                            $unit  = Material::with('unit')->find($materialId)?->unit?->symbol ?? '';
                            return number_format($qty, 2) . ' ' . $unit;
                        }),

                    TextInput::make('quantity')
                        ->label('Jumlah Keluar')
                        ->numeric()
                        ->required()
                        ->minValue(0.01)
                        ->live(onBlur: true)
                        ->rules([
                            fn(Get $get): \Closure => function (
                                string $attribute,
                                mixed $value,
                                \Closure $fail
                            ) use ($get) {
                                $materialId = $get('material_id');
                                if (! $materialId) return;

                                $stock = Stock::where('material_id', $materialId)->first();
                                $available = (float) ($stock?->quantity ?? 0);

                                if ((float) $value > $available) {
                                    $fail("Stok tidak mencukupi! Tersedia: {$available}");
                                }
                            },
                        ]),
                ]),

            Section::make('Informasi Pemohon')
                ->columns(2)
                ->schema([
                    TextInput::make('requested_by')
                        ->label('Nama Pemohon')
                        ->maxLength(100),

                    TextInput::make('department')
                        ->label('Departemen / Bagian')
                        ->maxLength(100),

                    Textarea::make('purpose')
                        ->label('Keperluan / Tujuan')
                        ->required()
                        ->columnSpanFull(),

                    Textarea::make('notes')
                        ->label('Catatan Tambahan')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    // ─────────────────────────── TABLE ───────────────────────────
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('No. Keluar')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('out_date')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('material.name')
                    ->label('Material')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('quantity')
                    ->label('Jumlah')
                    ->numeric(2)
                    ->sortable(),

                TextColumn::make('unit.symbol')
                    ->label('Satuan')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('requested_by')
                    ->label('Pemohon')
                    ->searchable(),

                TextColumn::make('department')
                    ->label('Departemen')
                    ->searchable(),

                TextColumn::make('purpose')
                    ->label('Keperluan')
                    ->limit(40)
                    ->tooltip(fn(MaterialOut $record): string => $record->purpose ?? ''),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('today')
                    ->label('Hari Ini')
                    ->query(fn(Builder $q) => $q->whereDate('out_date', today())),

                Filter::make('this_month')
                    ->label('Bulan Ini')
                    ->query(fn(Builder $q) => $q->whereMonth('out_date', now()->month)),
            ])
            ->actions([ViewAction::make()])
            ->bulkActions([DeleteBulkAction::make()])
            ->defaultSort('created_at', 'desc');
    }

    // Disable edit — stok sudah dikurangi saat create
    public static function canEdit($record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index'  => \App\Filament\Resources\MaterialOuts\Pages\ListMaterialOuts::route('/'),
            'create' => \App\Filament\Resources\MaterialOuts\Pages\CreateMaterialOut::route('/create'),
            'view'   => \App\Filament\Resources\MaterialOuts\Pages\ViewMaterialOut::route('/{record}'),
        ];
    }
}
