<?php
namespace App\Filament\Resources\Suppliers;

use App\Models\Supplier;
use BackedEnum;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class SupplierResource extends Resource
{
    protected static ?string $model           = Supplier::class;
    protected static string |BackedEnum|null $navigationIcon  = 'heroicon-o-truck';
    protected static string |UnitEnum| null $navigationGroup = 'Master Data';
    protected static ?string $label           = 'Supplier';
    protected static ?string $pluralLabel     = 'Data Supplier';
    protected static ?int    $navigationSort  = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            \Filament\Schemas\Components\Section::make('Informasi Supplier')
                ->columns(2)
                ->schema([
                    TextInput::make('code')
                        ->label('Kode Supplier')
                        ->disabled()
                        ->dehydrated()
                        ->placeholder('Auto-generate (SUP-001)'),

                    TextInput::make('name')
                        ->label('Nama Supplier')
                        ->required()
                        ->maxLength(200),

                    TextInput::make('phone')
                        ->label('No. Telepon')
                        ->tel()
                        ->maxLength(30),

                    TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->maxLength(200),

                    Textarea::make('address')
                        ->label('Alamat')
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
                    ->label('Nama Supplier')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('phone')
                    ->label('Telepon')
                    ->copyable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->copyable(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                TextColumn::make('purchases_count')
                    ->label('Transaksi')
                    ->counts('purchases')
                    ->badge()
                    ->color('info'),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label('Status Aktif'),
            ])
            ->actions([EditAction::make()])
            ->bulkActions([DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => \App\Filament\Resources\Suppliers\Pages\ListSuppliers::route('/'),
            'create' => \App\Filament\Resources\Suppliers\Pages\CreateSupplier::route('/create'),
            'edit'   => \App\Filament\Resources\Suppliers\Pages\EditSupplier::route('/{record}/edit'),
        ];
    }
}