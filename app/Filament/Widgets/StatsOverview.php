<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use App\Models\Kategori;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();
        $stokMenipis = Barang::where('jumlah_stok', '<', 20)->where('jumlah_stok', '>', 0)->count();
        $stokHabis = Barang::where('jumlah_stok', 0)->count();

        return [
            Stat::make('Total Barang', $totalBarang)
                ->description('Jumlah barang keseluruhan')
                ->icon('heroicon-o-squares-2x2')
                ->color('info'),
            Stat::make('Total Kategori', $totalKategori)
                ->description('Jumlah kategori barang')
                ->icon('heroicon-o-tag')
                ->color('success'),
            Stat::make('Stok Menipis', $stokMenipis)
                ->description('Stok barang hampir habis')
                ->icon('heroicon-o-exclamation-triangle')
                ->color('warning'),
            Stat::make('Stok Habis', $stokHabis)
                ->description('Barang yang harus diisi ulang')
                ->icon('heroicon-o-x-circle')
                ->color('danger'),
        ];
    }
}
