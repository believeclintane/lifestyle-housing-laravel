<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers;
use App\Models\Post;
use Closure;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use illuminate\Support\Str;
class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';
    protected static ?string $navigationLabel = 'Property';
    protected static ?string $modelLabel = 'Property';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\BelongsToSelect::make('category_id')->relationship('category','name'),
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(2848)->reactive()
                    ->afterStateUpdated(function(Closure $set,$state){
                        $set('slug',Str::slug($state));
                    }),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->maxLength(2848),
                Forms\Components\FileUpload::make('firstImage')
                    ->required(),
                Forms\Components\FileUpload::make('image1')
                    ->required(),
                Forms\Components\FileUpload::make('image2')
                    ->required(),
                Forms\Components\FileUpload::make('image3')
                    ->required(),
                Forms\Components\FileUpload::make('image4'),
                Forms\Components\FileUpload::make('image5'),
                Forms\Components\FileUpload::make('image6'),
                Forms\Components\RichEditor::make('description')
                    ->required(),
                Forms\Components\TextInput::make('location')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('price')->label(__('location in map'))
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('propertyType')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('status')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('area')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('bed')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('baths')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('garage')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('city')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('state')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('country')
                    ->required()
                    ->maxLength(255),

                    Forms\Components\Select::make('tag_id')
                    ->relationship('tags','name')-> multiple()->required(),

                    // Forms\Components\Select::make('community_id')
                    // ->relationship('community','title')->multiple()->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title'),
                // Tables\Columns\TextColumn::make('slug'),
                Tables\Columns\ImageColumn::make('firstImage'),
                Tables\Columns\ImageColumn::make('image1'),
                Tables\Columns\ImageColumn::make('image2'),
                Tables\Columns\ImageColumn::make('image3'),
                Tables\Columns\ImageColumn::make('image4'),
                Tables\Columns\ImageColumn::make('image5'),
                Tables\Columns\ImageColumn::make('image6'),
                // Tables\Columns\TextColumn::make('description'),
                Tables\Columns\TextColumn::make('location'),
                // Tables\Columns\TextColumn::make('price')->label(__('location in map')),
                Tables\Columns\TextColumn::make('propertyType'),
                Tables\Columns\TextColumn::make('status'),
                Tables\Columns\TextColumn::make('area'),
                Tables\Columns\TextColumn::make('bed'),
                Tables\Columns\TextColumn::make('baths'),
                Tables\Columns\TextColumn::make('garage'),
                Tables\Columns\TextColumn::make('city'),
                Tables\Columns\TextColumn::make('state'),
                Tables\Columns\TextColumn::make('country'),
                // Tables\Columns\TextColumn::make('created_at')
                    // ->dateTime(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
