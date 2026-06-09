<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestQuestionResource\Pages;
use App\Models\TestQuestion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestQuestionResource extends Resource
{
    protected static ?string $model = TestQuestion::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationGroup = 'Eğitim İçeriği';

    protected static ?string $navigationLabel = 'Seviye Testi Soruları';

    protected static ?string $modelLabel = 'Test Sorusu';

    protected static ?string $pluralModelLabel = 'Seviye Testi Soruları';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Soru')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('language')
                            ->label('Dil')
                            ->options([
                                'İngilizce' => 'İngilizce',
                                'Almanca' => 'Almanca',
                                'Fransızca' => 'Fransızca',
                            ])
                            ->default('İngilizce')
                            ->required(),
                        Forms\Components\Select::make('level')
                            ->label('Seviye (ölçtüğü)')
                            ->options([
                                'A1' => 'A1', 'A2' => 'A2', 'B1' => 'B1', 'B2' => 'B2', 'C1' => 'C1',
                            ])
                            ->default('A1')
                            ->required(),
                        Forms\Components\Textarea::make('question')
                            ->label('Soru Metni')
                            ->required()
                            ->rows(2)
                            ->columnSpanFull(),
                        Forms\Components\Repeater::make('options')
                            ->label('Seçenekler')
                            ->simple(
                                Forms\Components\TextInput::make('option')->required()->hiddenLabel()
                            )
                            ->minItems(2)
                            ->maxItems(6)
                            ->defaultItems(4)
                            ->reorderable(false)
                            ->columnSpanFull()
                            ->helperText('Doğru cevabın sırasını aşağıda 0’dan başlayarak belirtin (ilk seçenek = 0).'),
                        Forms\Components\TextInput::make('correct_index')
                            ->label('Doğru Cevap Sırası (0’dan başlar)')
                            ->numeric()
                            ->minValue(0)
                            ->required(),
                        Forms\Components\TextInput::make('points')
                            ->label('Puan')
                            ->numeric()
                            ->default(1),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                        Forms\Components\TextInput::make('sort_order')
                            ->label('Sıra (zorluk)')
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
                Tables\Columns\TextColumn::make('sort_order')->label('#')->sortable(),
                Tables\Columns\TextColumn::make('question')->label('Soru')->limit(60)->searchable()->wrap(),
                Tables\Columns\TextColumn::make('language')->label('Dil')->badge()->color('info'),
                Tables\Columns\TextColumn::make('level')->label('Seviye')->badge()->color('warning'),
                Tables\Columns\TextColumn::make('correct_index')->label('Doğru #'),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('language')->label('Dil')->options([
                    'İngilizce' => 'İngilizce', 'Almanca' => 'Almanca', 'Fransızca' => 'Fransızca',
                ]),
                Tables\Filters\SelectFilter::make('level')->label('Seviye')->options([
                    'A1' => 'A1', 'A2' => 'A2', 'B1' => 'B1', 'B2' => 'B2', 'C1' => 'C1',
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
            'index' => Pages\ListTestQuestions::route('/'),
            'create' => Pages\CreateTestQuestion::route('/create'),
            'edit' => Pages\EditTestQuestion::route('/{record}/edit'),
        ];
    }
}
