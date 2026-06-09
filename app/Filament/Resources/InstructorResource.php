<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InstructorResource\Pages;
use App\Models\Instructor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InstructorResource extends Resource
{
    protected static ?string $model = Instructor::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Eğitim İçeriği';

    protected static ?string $navigationLabel = 'Eğitmenler';

    protected static ?string $modelLabel = 'Eğitmen';

    protected static ?string $pluralModelLabel = 'Eğitmenler';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Ad Soyad')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('title')
                            ->label('Ünvan')
                            ->placeholder('Kıdemli İngilizce Eğitmeni'),
                        Forms\Components\Select::make('languages')
                            ->label('Diller')
                            ->multiple()
                            ->options([
                                'İngilizce' => 'İngilizce',
                                'Almanca' => 'Almanca',
                                'Fransızca' => 'Fransızca',
                            ]),
                        Forms\Components\TextInput::make('experience_years')
                            ->label('Deneyim (yıl)')
                            ->numeric(),
                        Forms\Components\FileUpload::make('photo')
                            ->label('Fotoğraf')
                            ->image()
                            ->directory('instructors')
                            ->imageEditor(),
                        Forms\Components\TagsInput::make('certifications')
                            ->label('Sertifikalar')
                            ->placeholder('CELTA, TESOL...'),
                        Forms\Components\Textarea::make('bio')
                            ->label('Biyografi')
                            ->rows(4)
                            ->columnSpanFull(),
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
                Tables\Columns\ImageColumn::make('photo')->label('Foto')->circular()->defaultImageUrl(url('/images/avatar-placeholder.png')),
                Tables\Columns\TextColumn::make('name')->label('Eğitmen')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('title')->label('Ünvan')->limit(40),
                Tables\Columns\TextColumn::make('languages')->label('Diller')->badge(),
                Tables\Columns\TextColumn::make('experience_years')->label('Deneyim')->suffix(' yıl'),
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
            'index' => Pages\ListInstructors::route('/'),
            'create' => Pages\CreateInstructor::route('/create'),
            'edit' => Pages\EditInstructor::route('/{record}/edit'),
        ];
    }
}
