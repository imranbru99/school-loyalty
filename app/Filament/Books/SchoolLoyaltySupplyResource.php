<?php

namespace App\Filament\Books;

use App\Filament\Books\SchoolLoyaltySupplyResource\Pages;
use App\Models\SchoolLoyaltySupply;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SchoolLoyaltySupplyResource extends Resource
{
    protected static ?string $model = SchoolLoyaltySupply::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Suppliers · School Loyalty';

    protected static ?string $modelLabel = 'Suppliers · School Loyalty';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('contact_name')->label('Supplier contact')->required()->maxLength(180),
                Forms\Components\TextInput::make('warehouse_name')->label('Ships from')->required()->maxLength(180),
                Forms\Components\Textarea::make('supply_note')->label('Supply note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('currency_code')->label('Currency')->required()->maxLength(180),
                Forms\Components\TextInput::make('last_cost')->label('Last cost')->numeric(),
                Forms\Components\TextInput::make('lead_days')->label('Lead days')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('contact_name')->label('Supplier contact')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('warehouse_name')->label('Ships from')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('supply_note')->label('Supply note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('currency_code')->label('Currency')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('last_cost')->label('Last cost')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lead_days')->label('Lead days')->searchable()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
