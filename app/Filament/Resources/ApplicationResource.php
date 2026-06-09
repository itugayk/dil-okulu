<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApplicationResource\Pages;
use App\Models\Application;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ApplicationResource extends Resource
{
    protected static ?string $model = Application::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';

    protected static ?string $navigationGroup = 'Başvurular';

    protected static ?string $navigationLabel = 'Kayıt / Başvurular';

    protected static ?string $modelLabel = 'Başvuru';

    protected static ?string $pluralModelLabel = 'Başvurular';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', 'yeni')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Başvuran Bilgileri')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name')->label('Ad Soyad')->required(),
                        Forms\Components\TextInput::make('email')->label('E-posta')->email()->required(),
                        Forms\Components\TextInput::make('phone')->label('Telefon'),
                        Forms\Components\TextInput::make('language')->label('İlgilendiği Dil'),
                        Forms\Components\Select::make('program_id')->label('Program')->relationship('program', 'title')->searchable()->preload(),
                        Forms\Components\Select::make('package_id')->label('Paket')->relationship('package', 'name')->searchable()->preload(),
                        Forms\Components\TextInput::make('preferred_mode')->label('Tercih (Online/Yüz yüze)'),
                        Forms\Components\TextInput::make('level')->label('Seviye Testi Sonucu'),
                        Forms\Components\TextInput::make('test_score')->label('Test Puanı')->numeric(),
                        Forms\Components\Textarea::make('message')->label('Mesaj')->rows(3)->columnSpanFull(),
                    ]),
                Forms\Components\Section::make('Yönetim')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Durum')
                            ->options([
                                'yeni' => 'Yeni',
                                'arandı' => 'Arandı',
                                'kayıt' => 'Kayıt Oldu',
                                'iptal' => 'İptal',
                            ])
                            ->default('yeni')
                            ->required(),
                        Forms\Components\Select::make('source')
                            ->label('Kaynak')
                            ->options([
                                'registration' => 'Kayıt Formu',
                                'level_test' => 'Seviye Testi',
                                'contact' => 'İletişim',
                            ])
                            ->default('registration'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->label('Tarih')->dateTime('d.m.Y H:i')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Ad Soyad')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('email')->label('E-posta')->searchable()->copyable(),
                Tables\Columns\TextColumn::make('phone')->label('Telefon'),
                Tables\Columns\TextColumn::make('language')->label('Dil')->badge()->color('info'),
                Tables\Columns\TextColumn::make('level')->label('Seviye')->badge()->color('warning')->placeholder('—'),
                Tables\Columns\TextColumn::make('source')->label('Kaynak')->badge()->formatStateUsing(fn ($state) => match ($state) {
                    'level_test' => 'Seviye Testi', 'registration' => 'Kayıt', 'contact' => 'İletişim', default => $state,
                }),
                Tables\Columns\SelectColumn::make('status')
                    ->label('Durum')
                    ->options([
                        'yeni' => 'Yeni', 'arandı' => 'Arandı', 'kayıt' => 'Kayıt Oldu', 'iptal' => 'İptal',
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->label('Durum')->options([
                    'yeni' => 'Yeni', 'arandı' => 'Arandı', 'kayıt' => 'Kayıt Oldu', 'iptal' => 'İptal',
                ]),
                Tables\Filters\SelectFilter::make('source')->label('Kaynak')->options([
                    'registration' => 'Kayıt', 'level_test' => 'Seviye Testi', 'contact' => 'İletişim',
                ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListApplications::route('/'),
            'create' => Pages\CreateApplication::route('/create'),
            'edit' => Pages\EditApplication::route('/{record}/edit'),
        ];
    }
}
