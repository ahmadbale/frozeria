<?php

namespace App\Filament\Resources\Kategoris\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class KategoriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_kategori')
                    ->label('Nama Kategori')
                    ->required()
                    ->unique(table: 'kategori', column: 'nama_kategori', ignoreRecord: true)
                    ->maxLength(255)
                    ->placeholder('Masukkan nama kategori'),
                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->rows(4)
                    ->placeholder('Masukkan deskripsi kategori'),
            ])
            ;
    }
}
