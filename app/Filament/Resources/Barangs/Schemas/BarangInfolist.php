<?php

namespace App\Filament\Resources\Barangs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;

class BarangInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('kode_barang'),
                TextEntry::make('nama_barang'),
                TextEntry::make('jenis_barang')
                    ->badge()
                    ->color(fn (string $state): string|array => match ($state) {
                        'Elektronik' => Color::Purple,
                        'Furniture' => Color::Green,
                        'Pakaian' => Color::Yellow,
                        'Makanan' => Color::Teal,
                        'Minuman' => Color::Blue,
                        'Alat Tulis' => Color::Red,
                        'Lainnya' => Color::Neutral,
                    }),
                TextEntry::make('jumlah_stok')
                    ->numeric(),
                TextEntry::make('harga')
                     ->money('IDR', locale: 'id')
                    ->label('Harga'),
                TextEntry::make('tanggal_masuk')
                    ->date(),
                ImageEntry::make('gambar')
                    ->label('Gambar Barang')
                    ->disk('public')
                    ->size(200)
                    ->defaultImageUrl(url('/images/no-image.png')),
                TextEntry::make('keterangan')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
