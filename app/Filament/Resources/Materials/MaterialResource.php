<?php

namespace App\Filament\Resources\Materials;

use App\Models\Material;
use App\Models\Stock;
use BackedEnum;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class MaterialResource extends Resource
{
    protected static ?string $model           = Material::class;
    protected static string |BackedEnum| null $navigationIcon  = 'heroicon-o-cube';
    protected static string | UnitEnum | null $navigationGroup = 'Material';

    protected static ?string $label           = 'Material';
    protected static ?string $pluralLabel     = 'Data Material';
    protected static ?int    $navigationSort  = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            \Filament\Schemas\Components\Section::make('Data Material')
                ->columns(2)
                ->schema([
                    TextInput::make('code')
                        ->label('Kode Material')
                        ->disabled()
                        ->dehydrated()
                        ->placeholder('Auto-generate (MAT-001)'),

                    TextInput::make('name')
                        ->label('Nama Material')
                        ->required()
                        ->maxLength(200),

                    Select::make('unit_id')
                        ->label('Satuan')
                        ->relationship('unit', 'name')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->createOptionForm([
                            TextInput::make('name')->required()->label('Nama Satuan'),
                            TextInput::make('symbol')->required()->label('Simbol'),
                        ]),

                    TextInput::make('minimum_stock')
                        ->label('Stok Minimum (Alert)')
                        ->numeric()
                        ->default(0)
                        ->minValue(0)
                        ->suffix('unit'),

                    Textarea::make('description')
                        ->label('Deskripsi')
                        ->columnSpanFull(),

                    Toggle::make('is_active')
                        ->label('Aktif')
                        ->default(true)
                        ->inline(false),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Nama Material')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('unit.name')
                    ->label('Satuan')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('stock.quantity')
                    ->label('Stok Saat Ini')
                    ->numeric(2)
                    ->sortable()
                    ->color(fn (Material $record): string =>
                        $record->isLowStock() ? 'danger' : 'success'
                    )
                    ->weight(fn (Material $record): string =>
                        $record->isLowStock() ? 'bold' : 'normal'
                    )
                    ->description(fn (Material $record): ?string =>
                        $record->isLowStock() ? '⚠ Di bawah minimum' : null
                    ),

                TextColumn::make('minimum_stock')
                    ->label('Min. Stok')
                    ->numeric(2),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label('Status Aktif'),
            ])
            ->actions([EditAction::make()])
            ->bulkActions([DeleteBulkAction::make()])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return [
            'index'  => \App\Filament\Resources\Materials\Pages\ListMaterials::route('/'),
            'create' => \App\Filament\Resources\Materials\Pages\CreateMaterial::route('/create'),
            'edit'   => \App\Filament\Resources\Materials\Pages\EditMaterial::route('/{record}/edit'),
        ];
    }
}