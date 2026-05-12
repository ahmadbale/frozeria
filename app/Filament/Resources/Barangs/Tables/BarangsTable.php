<?php

namespace App\Filament\Resources\Barangs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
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
                ImageColumn::make('foto')
                    ->alignCenter()
                    ->label('Foto')
                    ->disk('public')
                    ->square()
                    ->size(100)
                    ->defaultImageUrl(url('/images/no-image.png')),
                TextColumn::make('nama_barang')
                    ->alignCenter()
                    ->wrap()
                    ->lineClamp(2)
                    ->searchable(),

                TextColumn::make('jumlah_stok')
                    ->numeric()
                    ->sortable()
                    ->alignCenter()
                    ->label('Stok'),
                TextColumn::make('satuan')
                    ->alignCenter()
                    ->label('Satuan'),
                TextColumn::make('harga_jual')
                    ->alignCenter()
                    ->money('IDR', locale: 'id')
                    ->label('Harga Jual')
                    ->sortable(),
                TextColumn::make('harga_beli')
                    ->alignCenter()
                    ->money('IDR', locale: 'id')
                    ->label('Harga Beli')
                    ->sortable(),
                TextColumn::make('lokasi_simpan')
                    ->alignCenter()
                    ->label('Lokasi'),
                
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
            ActionGroup::make([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
