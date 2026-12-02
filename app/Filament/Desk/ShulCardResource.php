<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ShulCardResource\Pages;
use App\Models\ShulCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ShulCardResource extends Resource
{
    protected static ?string $model = ShulCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationLabel = 'Shuls';

    protected static ?string $modelLabel = 'Synagogue Finder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('shul_name')->label('Shul')->required()->maxLength(180),
                Forms\Components\Select::make('nusach')->label('Nusach')->options(['ashkenaz' => 'Ashkenaz', 'sefard' => 'Sefard', 'edot' => 'Edot', 'renewal' => 'Renewal'])->required(),
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\TextInput::make('shabbat_minyan')->label('Shabbat minyan')->required()->maxLength(180),
                Forms\Components\DatePicker::make('checked_on')->label('Checked'),
                Forms\Components\Toggle::make('visited')->label('Visited'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('shul_name')->label('Shul')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('nusach')->label('Nusach')->badge()->searchable(),
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('shabbat_minyan')->label('Shabbat minyan')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('checked_on')->label('Checked')->date()->sortable(),
                Tables\Columns\IconColumn::make('visited')->label('Visited')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
