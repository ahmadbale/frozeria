<?php

namespace App\Filament\Resources\Barangs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Filament\Support\Colors\Color;

class BarangsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                TextColumn::make('kode_barang')
                    ->searchable()
                    ->alignCenter(),
                TextColumn::make('nama_barang')
                    ->alignCenter()
                    ->wrap() 
                    ->lineClamp(2)
                    ->searchable(),
                TextColumn::make('jenis_barang')
                    ->alignCenter()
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
                TextColumn::make('jumlah_stok')
                    ->numeric()
                    ->sortable()
                   ->alignCenter(),
                TextColumn::make('harga')
                 ->alignCenter()
                     ->money('IDR', locale: 'id')
                    ->label('Harga')
                    ->sortable(),
                // TextColumn::make('tanggal_masuk')
                //     ->date()
                //     ->sortable(),
                ImageColumn::make('gambar')
                    ->alignCenter()
                    ->label('Gambar')
                    ->disk('public')
                    ->square() // Bentuk kotak
                    ->size(100)
                    ->defaultImageUrl(url('/images/no-image.png')),
                // TextColumn::make('keterangan')
                //     ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
