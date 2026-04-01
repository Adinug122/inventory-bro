<?php

namespace App\Filament\Resources\Units;

use App\Models\Unit;
use BackedEnum;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class UnitResource extends Resource
{
    protected static ?string $model           = Unit::class;
    protected static string |BackedEnum|null $navigationIcon  = 'heroicon-o-beaker';
    protected static string |UnitEnum| null $navigationGroup = 'Master Data';
    protected static ?string $label           = 'Satuan';
    protected static ?string $pluralLabel     = 'Data Satuan';
    protected static ?int    $navigationSort  = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama Satuan')
                ->required()
                ->maxLength(100)
                ->placeholder('Contoh: Kilogram'),

            TextInput::make('symbol')
                ->label('Simbol')
                ->required()
                ->maxLength(20)
                ->placeholder('Contoh: kg'),

            Textarea::make('description')
                ->label('Keterangan')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Satuan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('symbol')
                    ->label('Simbol')
                    ->badge()
                    ->color('primary'),
                TextColumn::make('materials_count')
                    ->label('Jumlah Material')
                    ->counts('materials')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([EditAction::make()])
            ->bulkActions([DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => \App\Filament\Resources\Units\Pages\ListUnits::route('/'),
            'create' => \App\Filament\Resources\Units\Pages\CreateUnit::route('/create'),
            'edit'   => \App\Filament\Resources\Units\Pages\EditUnit::route('/{record}/edit'),
        ];
    }
}
