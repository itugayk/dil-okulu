<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProgramResource\Pages;
use App\Models\Program;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProgramResource extends Resource
{
    protected static ?string $model = Program::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'Eğitim İçeriği';

    protected static ?string $navigationLabel = 'Diller & Programlar';

    protected static ?string $modelLabel = 'Program';

    protected static ?string $pluralModelLabel = 'Diller & Programlar';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Program Bilgileri')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('language')
                            ->label('Dil')
                            ->options([
                                'İngilizce' => 'İngilizce',
                                'Almanca' => 'Almanca',
                                'Fransızca' => 'Fransızca',
                            ])
                            ->required(),
                        Forms\Components\Select::make('category')
                            ->label('Kategori')
                            ->options([
                                'Genel' => 'Genel',
                                'İş' => 'İş',
                                'Sınav Hazırlığı' => 'Sınav Hazırlığı',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('title')
                            ->label('Program Adı')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('icon')
                            ->label('İkon / Emoji')
                            ->maxLength(50)
                            ->helperText('Örn: 🇬🇧, 🎯'),
                        Forms\Components\TextInput::make('level_range')
                            ->label('Seviye Aralığı')
                            ->placeholder('A1 - C1'),
                        Forms\Components\TextInput::make('exam_type')
                            ->label('Sınav Tipi')
                            ->placeholder('IELTS / TOEFL / YDS'),
                        Forms\Components\Textarea::make('description')
                            ->label('Açıklama')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\TagsInput::make('highlights')
                            ->label('Öne Çıkanlar')
                            ->placeholder('Madde ekle')
                            ->columnSpanFull(),
                    ]),
                Forms\Components\Section::make('Yayın')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Toggle::make('is_featured')
                            ->label('Öne Çıkan'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                        Forms\Components\TextInput::make('sort_order')
                            ->label('Sıra')
                            ->numeric()
                            ->default(0),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('icon')->label(''),
                Tables\Columns\TextColumn::make('title')->label('Program')->searchable()->sortable()->weight('bold'),
                Tables\Columns\TextColumn::make('language')->label('Dil')->badge()->color('info'),
                Tables\Columns\TextColumn::make('category')->label('Kategori')->badge(),
                Tables\Columns\TextColumn::make('level_range')->label('Seviye'),
                Tables\Columns\TextColumn::make('exam_type')->label('Sınav')->badge()->color('warning')->placeholder('—'),
                Tables\Columns\IconColumn::make('is_featured')->label('Öne Çıkan')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('language')->label('Dil')->options([
                    'İngilizce' => 'İngilizce', 'Almanca' => 'Almanca', 'Fransızca' => 'Fransızca',
                ]),
                Tables\Filters\SelectFilter::make('category')->label('Kategori')->options([
                    'Genel' => 'Genel', 'İş' => 'İş', 'Sınav Hazırlığı' => 'Sınav Hazırlığı',
                ]),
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
            'index' => Pages\ListPrograms::route('/'),
            'create' => Pages\CreateProgram::route('/create'),
            'edit' => Pages\EditProgram::route('/{record}/edit'),
        ];
    }
}
