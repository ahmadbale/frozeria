<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use App\Filament\Resources\Barangs\BarangResource;
use Filament\Tables;
use Filament\Actions\CreateAction;
use Filament\Actions\ViewAction;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

use Filament\Tables\Table;
use Filament\Support\Colors\Color;
use Filament\Widgets\TableWidget as BaseWidget;

class BarangsTableWidget extends BaseWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';
    
     private function getKategoriColor($kategoriId): string
    {
        $colors = [
            1 => 'info',      
            2 => 'success',   
            3 => 'warning',   
            4 => 'warning',    
            5 => 'primary',      
            6 => 'danger',      
        ];

        return $colors[$kategoriId] ?? 'gray';
    }
    protected static ?string $heading = 'Daftar Barang';

    public function table(Table $table): Table
    {
        return $table
            ->query(Barang::query()->with('kategori'))
            ->defaultSort('created_at', 'desc')
            ->defaultPaginationPageOption(10)
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Barang')
                    ->url(BarangResource::getUrl('create')),
            ])
            ->columns([
                TextColumn::make('nama_barang')
                    ->label('Nama Barang')
                    ->searchable()
                    ->limit(30),
                TextColumn::make('kategori.nama_kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn(Barang $record) => $this->getKategoriColor($record->kategori_id))
                    ->searchable(),
                TextColumn::make('jumlah_stok')
                    ->label('Stok')
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),
                TextColumn::make('satuan')
                    ->label('Satuan')
                    ->alignCenter(),
                TextColumn::make('harga_jual')
                    ->label('Harga Jual')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->alignRight(),
            ])
            ->filters([
                SelectFilter::make('kategori_id')
                    ->label('Filter Kategori')
                    ->relationship('kategori', 'nama_kategori')
                    ->preload()
                    ->placeholder('Semua Kategori'),
            ])
            ->recordUrl(fn(Barang $record) => BarangResource::getUrl('edit', ['record' => $record]))
            ->recordActions([
                ActionGroup::make([
                ViewAction::make()
                    ->url(fn(Barang $record) => BarangResource::getUrl('view', ['record' => $record])),
                EditAction::make()
                    ->url(fn(Barang $record) => BarangResource::getUrl('edit', ['record' => $record])),
                DeleteAction::make(),
            ])
            ]);
    }
}

