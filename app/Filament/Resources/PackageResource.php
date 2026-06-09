<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PackageResource\Pages;
use App\Models\Package;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PackageResource extends Resource
{
    protected static ?string $model = Package::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Eğitim İçeriği';

    protected static ?string $navigationLabel = 'Ders Paketleri';

    protected static ?string $modelLabel = 'Paket';

    protected static ?string $pluralModelLabel = 'Ders Paketleri';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Paket Bilgileri')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Paket Adı')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('type')
                            ->label('Tür')
                            ->options([
                                'Bireysel' => 'Bireysel',
                                'Grup' => 'Grup',
                                'Online' => 'Online',
                            ])
                            ->required(),
                        Forms\Components\Textarea::make('description')
                            ->label('Açıklama')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
                Forms\Components\Section::make('Fiyat & Kontenjan')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('price')
                            ->label('Fiyat (₺)')
                            ->numeric()
                            ->required()
                            ->prefix('₺'),
                        Forms\Components\TextInput::make('price_period')
                            ->label('Periyot')
                            ->default('aylık'),
                        Forms\Components\TextInput::make('quota')
                            ->label('Kontenjan')
                            ->numeric(),
                        Forms\Components\TextInput::make('duration')
                            ->label('Süre')
                            ->placeholder('8 hafta'),
                        Forms\Components\TextInput::make('lessons_info')
                            ->label('Ders Bilgisi')
                            ->placeholder('Haftada 3 ders'),
                        Forms\Components\TextInput::make('level_recommendation')
                            ->label('Önerilen Seviye')
                            ->placeholder('A1 - B2'),
                    ]),
                Forms\Components\Section::make('Özellikler & Yayın')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TagsInput::make('features')
                            ->label('Paket Özellikleri')
                            ->placeholder('Özellik ekle')
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('is_popular')
                            ->label('Popüler (öne çıkar)'),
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
                Tables\Columns\TextColumn::make('name')->label('Paket')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('type')->label('Tür')->badge()->color('info'),
                Tables\Columns\TextColumn::make('price')->label('Fiyat')->money('TRY', 0)->sortable(),
                Tables\Columns\TextColumn::make('price_period')->label('Periyot'),
                Tables\Columns\TextColumn::make('quota')->label('Kontenjan')->placeholder('—'),
                Tables\Columns\TextColumn::make('level_recommendation')->label('Seviye'),
                Tables\Columns\IconColumn::make('is_popular')->label('Popüler')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')->label('Tür')->options([
                    'Bireysel' => 'Bireysel', 'Grup' => 'Grup', 'Online' => 'Online',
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
            'index' => Pages\ListPackages::route('/'),
            'create' => Pages\CreatePackage::route('/create'),
            'edit' => Pages\EditPackage::route('/{record}/edit'),
        ];
    }
}
