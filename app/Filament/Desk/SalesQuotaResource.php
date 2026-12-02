<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SalesQuotaResource\Pages;
use App\Models\SalesQuota;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SalesQuotaResource extends Resource
{
    protected static ?string $model = SalesQuota::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Quota';

    protected static ?string $modelLabel = 'Sales Goals';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('month')->label('Month')->required()->maxLength(180),
                Forms\Components\TextInput::make('target')->label('Target')->numeric(),
                Forms\Components\TextInput::make('in_hand')->label('In hand')->numeric(),
                Forms\Components\Textarea::make('gap_note')->label('Gap')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('month')->label('Month')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('target')->label('Target')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('in_hand')->label('In hand')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('gap_note')->label('Gap')->limit(40)->toggleable(),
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
