<?php

namespace App\Filament\Desk;

use App\Filament\Desk\WorkoutSetResource\Pages;
use App\Models\WorkoutSet;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WorkoutSetResource extends Resource
{
    protected static ?string $model = WorkoutSet::class;

    protected static ?string $navigationIcon = 'heroicon-o-fire';

    protected static ?string $navigationLabel = 'Sets';

    protected static ?string $modelLabel = 'Workout Log';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('exercise')->label('Exercise')->required()->maxLength(180),
                Forms\Components\TextInput::make('sets')->label('Sets')->numeric(),
                Forms\Components\TextInput::make('load')->label('Load')->numeric(),
                Forms\Components\Toggle::make('main_lift')->label('Main lift'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('exercise')->label('Exercise')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sets')->label('Sets')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('load')->label('Load')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('main_lift')->label('Main lift')->boolean(),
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
