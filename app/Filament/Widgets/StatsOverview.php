<?php

namespace App\Filament\Widgets;

use App\Models\Application;
use App\Models\BlogPost;
use App\Models\Instructor;
use App\Models\Program;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Toplam Başvuru', Application::count())
                ->description(Application::where('status', 'yeni')->count() . ' yeni başvuru')
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color('warning'),
            Stat::make('Seviye Testi Tamamlayan', Application::where('source', 'level_test')->count())
                ->description('Test üzerinden gelen aday')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('info'),
            Stat::make('Aktif Program', Program::where('is_active', true)->count())
                ->description(Instructor::where('is_active', true)->count() . ' eğitmen')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),
            Stat::make('Blog Yazısı', BlogPost::count())
                ->description(BlogPost::where('is_published', true)->count() . ' yayında')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('success'),
        ];
    }
}
