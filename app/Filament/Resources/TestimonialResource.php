<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationGroup = 'İçerik';

    protected static ?string $navigationLabel = 'Başarı / Referanslar';

    protected static ?string $modelLabel = 'Referans';

    protected static ?string $pluralModelLabel = 'Başarı / Referanslar';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name')->label('Ad Soyad')->required(),
                        Forms\Components\TextInput::make('role')->label('Rol / Ünvan')->placeholder('Üniversite Öğrencisi'),
                        Forms\Components\Select::make('language')->label('Dil')->options([
                            'İngilizce' => 'İngilizce', 'Almanca' => 'Almanca', 'Fransızca' => 'Fransızca',
                        ]),
                        Forms\Components\TextInput::make('achievement')->label('Başarı')->placeholder('IELTS 7.5'),
                        Forms\Components\Textarea::make('quote')->label('Yorum')->rows(4)->required()->columnSpanFull(),
                        Forms\Components\FileUpload::make('photo')->label('Fotoğraf')->image()->directory('testimonials')->avatar(),
                        Forms\Components\TextInput::make('rating')->label('Puan (1-5)')->numeric()->minValue(1)->maxValue(5)->default(5),
                        Forms\Components\Toggle::make('is_featured')->label('Öne Çıkan'),
                        Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
                        Forms\Components\TextInput::make('sort_order')->label('Sıra')->numeric()->default(0),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('photo')->label('Foto')->circular(),
                Tables\Columns\TextColumn::make('name')->label('Ad')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('role')->label('Rol'),
                Tables\Columns\TextColumn::make('achievement')->label('Başarı')->badge()->color('success'),
                Tables\Columns\TextColumn::make('language')->label('Dil')->badge()->color('info'),
                Tables\Columns\TextColumn::make('rating')->label('Puan')->formatStateUsing(fn ($state) => str_repeat('⭐', (int) $state)),
                Tables\Columns\IconColumn::make('is_featured')->label('Öne Çıkan')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->reorderable('sort_order')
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
