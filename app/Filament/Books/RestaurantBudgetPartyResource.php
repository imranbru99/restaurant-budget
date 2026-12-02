<?php

namespace App\Filament\Books;

use App\Filament\Books\RestaurantBudgetPartyResource\Pages;
use App\Models\RestaurantBudgetParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RestaurantBudgetPartyResource extends Resource
{
    protected static ?string $model = RestaurantBudgetParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Restaurant Budget';

    protected static ?string $modelLabel = 'Accounts · Restaurant Budget';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('guest_name')->label('Guest')->required()->maxLength(180),
                Forms\Components\TextInput::make('favourite_dish')->label('Favourite dish')->required()->maxLength(180),
                Forms\Components\TextInput::make('cover_count')->label('Usual covers')->numeric(),
                Forms\Components\Textarea::make('guest_note')->label('Guest note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('phone_no')->label('Phone')->required()->maxLength(180),
                Forms\Components\TextInput::make('channel_name')->label('Channel')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('guest_name')->label('Guest')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('favourite_dish')->label('Favourite dish')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cover_count')->label('Usual covers')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('guest_note')->label('Guest note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('phone_no')->label('Phone')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('channel_name')->label('Channel')->searchable()->sortable(),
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
