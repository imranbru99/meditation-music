<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SoundSitResource\Pages;
use App\Models\SoundSit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SoundSitResource extends Resource
{
    protected static ?string $model = SoundSit::class;

    protected static ?string $navigationIcon = 'heroicon-o-musical-note';

    protected static ?string $navigationLabel = 'Sound';

    protected static ?string $modelLabel = 'Meditation Music';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('piece_name')->label('Piece')->required()->maxLength(180),
                Forms\Components\Select::make('instrument')->label('Instrument')->options(['bell' => 'Bell', 'bowl' => 'Bowl', 'voice' => 'Voice', 'silence' => 'Silence', 'flute' => 'Flute'])->required(),
                Forms\Components\DatePicker::make('played_on')->label('Played'),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\Toggle::make('silence_after')->label('Silence after'),
                Forms\Components\TextInput::make('player')->label('Player')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('piece_name')->label('Piece')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('instrument')->label('Instrument')->badge()->searchable(),
                Tables\Columns\TextColumn::make('played_on')->label('Played')->date()->sortable(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('silence_after')->label('Silence after')->boolean(),
                Tables\Columns\TextColumn::make('player')->label('Player')->searchable()->sortable(),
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
