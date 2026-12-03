<?php

namespace App\Filament\Books;

use App\Filament\Books\SchoolLoyaltyRecordResource\Pages;
use App\Models\SchoolLoyaltyRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SchoolLoyaltyRecordResource extends Resource
{
    protected static ?string $model = SchoolLoyaltyRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'School Loyalty';

    protected static ?string $modelLabel = 'School Loyalty';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('member_code')->label('Member code')->required()->maxLength(180),
                Forms\Components\TextInput::make('points_balance')->label('Points')->numeric(),
                Forms\Components\DatePicker::make('joined_on')->label('Joined'),
                Forms\Components\Toggle::make('reward_ready')->label('Reward ready'),
                Forms\Components\DateTimePicker::make('window_end')->label('Window end'),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('member_code')->label('Member code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('points_balance')->label('Points')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('joined_on')->label('Joined')->date()->sortable(),
                Tables\Columns\IconColumn::make('reward_ready')->label('Reward ready')->boolean(),
                Tables\Columns\TextColumn::make('window_end')->label('Window end')->date()->sortable(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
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
