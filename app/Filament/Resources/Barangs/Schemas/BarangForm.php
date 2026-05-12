<?php

namespace App\Filament\Resources\Barangs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BarangForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('kategori_id')
                    ->label('Kategori')
                    ->relationship('kategori', 'nama_kategori')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->placeholder('Pilih Kategori'),
                TextInput::make('nama_barang')
                    ->required()
                    ->label('Nama Barang'),
                TextInput::make('satuan')
                    ->label('Satuan')
                    ->placeholder('Contoh: kg, pcs, box, dll'),
                TextInput::make('jumlah_stok')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->label('Jumlah Stok'),
                TextInput::make('stok_minimum')
                    ->numeric()
                    ->default(0)
                    ->label('Stok Minimum'),
                TextInput::make('harga_jual')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->label('Harga Jual'),
                TextInput::make('harga_beli')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->label('Harga Beli'),
                TextInput::make('berat_ukuran')
                    ->label('Berat/Ukuran')
                    ->placeholder('Contoh: 500g, 30x20x10cm'),
                TextInput::make('lokasi_simpan')
                    ->label('Lokasi Simpan')
                    ->placeholder('Contoh: Rak A1, Gudang Utama'),
                FileUpload::make('foto')
                    ->label('Foto Barang')
                    ->image()
                    ->disk('public')
                    ->directory('barang')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/gif']),
                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->rows(4),
            ])
            ;
    }
}
