<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PelaporanResource\Pages;
use App\Models\Pelaporan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Facades\Filament;

class PelaporanResource extends Resource
{
    protected static ?string $model = Pelaporan::class;

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-circle';
    protected static ?string $navigationLabel = 'Pelaporan';
    protected static ?string $navigationGroup = 'Manajemen Penghuni';
    protected static ?string $modelLabel = 'Laporan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Pelaporan')
                    ->schema([
                        Forms\Components\Select::make('penghuni_id')
                            ->label('Penghuni')
                            ->options(
                                \App\Models\Penghuni::with('akun')->get()->pluck('akun.name', 'id')
                            )
                            ->preload() // untuk memuat seluruh opsi langsung (bukan async/load on scroll)
                            ->required(),

                        Forms\Components\Select::make('penerima')
                            ->label('Penerima Laporan')
                            ->options(
                                \App\Models\User::whereHas('roles', function ($query) {
                                    $query->where('guard_name', 'web');
                                })
                                    ->pluck('name', 'name') // key & value sama-sama nama
                                    ->toArray()
                            )
                            ->preload(),

                        Forms\Components\Select::make('kategori')
                            ->options([
                                'kerusakan' => 'Kerusakan',
                                'kebersihan' => 'Kebersihan',
                                'fasilitas' => 'Fasilitas',
                                'lainnya' => 'Lainnya',
                            ])
                            ->label('Kategori')
                            ->required(),

                        Forms\Components\Select::make('status')
                            ->options([
                                'menunggu' => 'Menunggu',
                                'diproses' => 'Diproses',
                                'selesai' => 'Selesai',
                            ])
                            ->label('Status')
                            ->required(),

                        Forms\Components\TextInput::make('judul')
                            ->label('Judul Laporan')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\DatePicker::make('tanggal_pengaduan')
                            ->label('Tanggal Pengaduan')
                            ->required(),

                        Forms\Components\FileUpload::make('image')
                            ->label('Lampiran Gambar')
                            ->image(),

                        Forms\Components\Textarea::make('pesan')
                            ->label('Pesan / Keterangan')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('penghuni.akun.name')
                    ->label('Penghuni')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('penerima')
                    ->label('Penerima Laporan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'kerusakan' => 'danger',
                        'kebersihan' => 'info',
                        'fasilitas' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'menunggu' => 'gray',
                        'diproses' => 'warning',
                        'selesai' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('tanggal_pengaduan')
                    ->label('Tanggal')
                    ->date('d M Y'),

                Tables\Columns\ImageColumn::make('image')
                    ->label('Foto')
                    ->circular()
                    ->height(50),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y - H:i')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y - H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Bisa tambahkan filter status/kategori jika dibutuhkan
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->label('Ubah'),
                Tables\Actions\Action::make('terima')
                    ->label('Terima')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Terima Laporan')
                    ->modalDescription('Apakah Anda yakin ingin menerima laporan ini? Ini akan mengubah status menjadi *diproses* dan menetapkan Anda sebagai penerima.')
                    ->modalSubmitActionLabel('Ya, Terima')
                    ->modalCancelActionLabel('Batal')
                    ->icon('heroicon-o-check-circle')
                    ->color('primary')
                    ->visible(fn($record) => $record->status === 'menunggu')
                    ->action(function ($record) {
                        $record->update([
                            'penerima' => Filament::auth()->user()->name,
                            'status' => 'diproses',
                        ]);
                    }),

                // Tombol SELESAI
                Tables\Actions\Action::make('selesai')
                    ->label('Selesai')
                    ->requiresConfirmation()
                    ->modalHeading('Selesaikan Laporan')
                    ->modalDescription('Yakin laporan ini sudah selesai ditangani? Tindakan ini tidak dapat dibatalkan.')
                    ->modalSubmitActionLabel('Tandai Selesai')
                    ->modalCancelActionLabel('Batal')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn($record) => $record->status === 'diproses')
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'selesai',
                        ]);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus Terpilih'),
                ]),
            ])
            ->defaultSort('tanggal_pengaduan', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            // Tambahkan relation manager jika pelaporan punya komentar/log misalnya
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPelaporans::route('/'),
            'create' => Pages\CreatePelaporan::route('/create'),
            'edit' => Pages\EditPelaporan::route('/{record}/edit'),
        ];
    }
}
