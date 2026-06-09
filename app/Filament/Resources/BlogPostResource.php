<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogPostResource\Pages;
use App\Models\BlogPost;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BlogPostResource extends Resource
{
    protected static ?string $model = BlogPost::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'İçerik';

    protected static ?string $navigationLabel = 'Blog Yazıları';

    protected static ?string $modelLabel = 'Blog Yazısı';

    protected static ?string $pluralModelLabel = 'Blog Yazıları';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('İçerik')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Başlık')
                            ->required()
                            ->live(onBlur: true)
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('category')->label('Kategori'),
                        Forms\Components\TextInput::make('author')->label('Yazar'),
                        Forms\Components\Textarea::make('excerpt')->label('Özet')->rows(2)->columnSpanFull(),
                        Forms\Components\Textarea::make('body')
                            ->label('İçerik (Markdown destekli)')
                            ->rows(14)
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('cover_image')
                            ->label('Kapak Görseli')
                            ->image()
                            ->directory('blog')
                            ->imageEditor(),
                        Forms\Components\TextInput::make('reading_minutes')
                            ->label('Okuma Süresi (dk)')
                            ->numeric()
                            ->default(4),
                    ]),
                Forms\Components\Section::make('Yayın')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Toggle::make('is_published')->label('Yayında')->default(true),
                        Forms\Components\DateTimePicker::make('published_at')
                            ->label('Yayın Tarihi')
                            ->default(now()),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')->label('Kapak'),
                Tables\Columns\TextColumn::make('title')->label('Başlık')->searchable()->weight('bold')->limit(50),
                Tables\Columns\TextColumn::make('category')->label('Kategori')->badge()->color('info'),
                Tables\Columns\TextColumn::make('author')->label('Yazar'),
                Tables\Columns\TextColumn::make('published_at')->label('Yayın')->date('d.m.Y')->sortable(),
                Tables\Columns\IconColumn::make('is_published')->label('Yayında')->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_published')->label('Yayın Durumu'),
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
            'index' => Pages\ListBlogPosts::route('/'),
            'create' => Pages\CreateBlogPost::route('/create'),
            'edit' => Pages\EditBlogPost::route('/{record}/edit'),
        ];
    }
}
