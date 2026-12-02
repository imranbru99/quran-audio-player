<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RecitationPlayResource\Pages;
use App\Models\RecitationPlay;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RecitationPlayResource extends Resource
{
    protected static ?string $model = RecitationPlay::class;

    protected static ?string $navigationIcon = 'heroicon-o-musical-note';

    protected static ?string $navigationLabel = 'Audio';

    protected static ?string $modelLabel = 'Quran Audio Player';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('reciter_name')->label('Reciter')->required()->maxLength(180),
                Forms\Components\TextInput::make('surah_name')->label('Surah')->required()->maxLength(180),
                Forms\Components\Select::make('riwayah')->label('Riwayah')->options(['hafs' => 'Hafs', 'warsh' => 'Warsh', 'qalun' => 'Qalun'])->required(),
                Forms\Components\DatePicker::make('heard_on')->label('Heard'),
                Forms\Components\TextInput::make('paused_minute')->label('Paused minute')->numeric(),
                Forms\Components\Toggle::make('finished')->label('Finished'),
                Forms\Components\Textarea::make('remark')->label('Remark')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reciter_name')->label('Reciter')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('surah_name')->label('Surah')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('riwayah')->label('Riwayah')->badge()->searchable(),
                Tables\Columns\TextColumn::make('heard_on')->label('Heard')->date()->sortable(),
                Tables\Columns\TextColumn::make('paused_minute')->label('Paused minute')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('finished')->label('Finished')->boolean(),
                Tables\Columns\TextColumn::make('remark')->label('Remark')->limit(40)->toggleable(),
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
