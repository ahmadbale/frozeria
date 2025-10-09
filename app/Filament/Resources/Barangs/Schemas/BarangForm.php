<?php

namespace App\Filament\Resources\Barangs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class BarangForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_barang')
                    ->required(),
                TextInput::make('nama_barang')
                    ->required(),
                Select::make('supplier_id')
                    ->label('Supplier')
                    ->relationship('supplier','nama_supplier')
                    ->searchable()
                    ->preload()
                    ->required()
                ->placeholder('Pilih Supplier')
                ->helperText('Pilih supplier dari daftar yang tersedia.'),
                Select::make('jenis_barang')
                    ->options([
            'Elektronik' => 'Elektronik',
            'Furniture' => 'Furniture',
            'Pakaian' => 'Pakaian',
            'Makanan' => 'Makanan',
            'Minuman' => 'Minuman',
            'Alat Tulis' => 'Alat tulis',
            'Lainnya' => 'Lainnya',
        ])
                    ->required(),
                TextInput::make('jumlah_stok')
                    ->required()
                    ->numeric(),
                TextInput::make('harga')
                    ->required()
                    ->numeric(),
                DatePicker::make('tanggal_masuk')
                    ->required(),
                FileUpload::make('gambar')
                    ->label('Gambar Barang')
                    ->image()
                    ->disk('public')
                    ->directory('barang')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/gif']),
                TextInput::make('keterangan'),
            ])
            ;
    }
}
