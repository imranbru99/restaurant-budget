<?php

namespace App\Filament\Books;

use App\Filament\Books\RestaurantBudgetRecordResource\Pages;
use App\Models\RestaurantBudgetRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RestaurantBudgetRecordResource extends Resource
{
    protected static ?string $model = RestaurantBudgetRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Restaurant Budget';

    protected static ?string $modelLabel = 'Restaurant Budget';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('budget_name')->label('Budget name')->required()->maxLength(180),
                Forms\Components\TextInput::make('period_label')->label('Period')->required()->maxLength(180),
                Forms\Components\TextInput::make('planned_amt')->label('Planned')->numeric(),
                Forms\Components\Textarea::make('budget_note')->label('Budget note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('table_code')->label('Table')->required()->maxLength(180),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('budget_name')->label('Budget name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('period_label')->label('Period')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('planned_amt')->label('Planned')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('budget_note')->label('Budget note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('table_code')->label('Table')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
