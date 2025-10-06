<?php

namespace App\Filament\Resources\Gudangs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Schemas\Schema;

class GudangForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('kode_gudang')
                ->label('Kode Gudang')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            TextInput::make('nama_gudang')
                ->label('Nama Gudang')
                ->required()
                ->maxLength(255),

            Select::make('lokasi')
                ->label('Lokasi')
                ->options([
                    'Malang' => 'Malang',
                    'Surabaya' => 'Surabaya',
                    'Sidoarjo' => 'Sidoarjo',
                    'Mojokerto' => 'Mojokerto',
                ])
                ->required(),

            TextInput::make('kapasitas')
                ->label('Kapasitas')
                ->numeric()
                ->required()
                ->minValue(0),

            Select::make('status')
                ->label('Status')
                ->options([
                    'Aktif' => 'Aktif',
                    'Tidak Aktif' => 'Tidak Aktif',
                ])
                ->default('Aktif')
                ->required(),

            Textarea::make('keterangan')
                ->label('Keterangan')
                ->rows(3)
                ->columnSpanFull(),
        ]);
    }
}
