<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RequestInfoResource\Pages;
use App\Filament\Resources\RequestInfoResource\RelationManagers;
use App\Models\RequestInfo;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RequestInfoResource extends Resource
{
    protected static ?string $model = RequestInfo::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';
    public static function canCreate(): bool
    {
        return false;
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('post_name')->label(__('Property name'))
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('full_name')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('email')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('phone')
                ->required()
                ->maxLength(255),
            Forms\Components\RichEditor::make('message')
                ->required()
                ->maxLength(255)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('post_name')->label(__('Property name')),
                // Tables\Columns\TextColumn::make('price')->label(__('location in map')),
                Tables\Columns\TextColumn::make('full_name'),
                Tables\Columns\TextColumn::make('email'),
                Tables\Columns\TextColumn::make('phone'),
                Tables\Columns\TextColumn::make('message'),
            ])
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageRequestInfos::route('/'),
        ];
    }
}
