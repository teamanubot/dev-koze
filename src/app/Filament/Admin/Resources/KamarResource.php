<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\KamarResource\Pages;
use App\Models\Kamar;
use App\Models\Pemilik;
use App\Models\Unit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KamarResource extends Resource
{
    protected static ?string $model = Kamar::class;

    protected static ?string $navigationIcon = 'heroicon-o-home-modern';
    protected static ?string $navigationLabel = 'Data Kamar';
    protected static ?string $modelLabel = 'Kamar';
    protected static ?string $navigationGroup = 'Manajemen Properti';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Dasar')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('pemilik_id')
                                    ->label('Pemilik')
                                    ->relationship('pemilik', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                Forms\Components\Select::make('unit_id')
                                    ->label('Unit')
                                    ->relationship('unit', 'nama_unit')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                            ]),

                        Forms\Components\TextInput::make('no_kamar')
                            ->label('Nomor Kamar')
                            ->required()
                            ->placeholder('Contoh: A-01'),
                    ]),

                Forms\Components\Section::make('Deskripsi dan Gambar')
                    ->collapsible()
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->label('Foto Kamar')
                            ->image()
                            ->multiple()
                            ->imageEditor()
                            ->reorderable()
                            ->directory('kamar')
                            ->getUploadedFileNameForStorageUsing(function ($file, $component) {
                                $imageId = str()->uuid();
                                $unitId = $component->getContainer()->getLivewire()->data['unit_id'] ?? 'unknown';
                                $ext = $file->getClientOriginalExtension();

                                return "{$imageId}/{$unitId}-{$imageId}.{$ext}";
                            })
                            ->columnSpanFull()
                            ->required(),

                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->required()
                            ->rows(4)
                            ->placeholder('Tulis deskripsi kamar...'),
                    ]),

                Forms\Components\Section::make('Harga & Status')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('harga')
                                    ->label('Harga per Bulan')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->required(),

                                Forms\Components\Select::make('status')
                                    ->label('Status')
                                    ->options([
                                        'tersedia' => 'Tersedia',
                                        'tidak_tersedia' => 'Tidak Tersedia',
                                    ])
                                    ->required()
                                    ->native(false),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pemilik.name')
                    ->label('Pemilik')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('unit.nama_unit')
                    ->label('Unit')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\ImageColumn::make('image.0') // hanya gambar pertama
                    ->label('Foto')
                    ->circular()
                    ->height(50),

                Tables\Columns\TextColumn::make('no_kamar')
                    ->label('No. Kamar')
                    ->searchable(),

                Tables\Columns\TextColumn::make('harga')
                    ->label('Harga')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'success' => 'tersedia',
                        'danger' => 'tidak_tersedia',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y - H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y - H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Future filters like status, harga range, etc.
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->label('Ubah'),
                Tables\Actions\Action::make('unduh_foto')
                    ->label('Unduh Foto')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function (Kamar $record) {
                        $fileName = "{$record->unit->nama_unit} - Kamar {$record->no_kamar}.zip";
                        $zipPath = storage_path("app/public/{$fileName}");

                        $zip = new \ZipArchive();

                        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
                            throw new \Exception("Tidak bisa membuat file ZIP: {$fileName}");
                        }

                        foreach ($record->image as $imagePath) {
                            $fullImagePath = storage_path("app/public/{$imagePath}"); // FIXED path
                            if (file_exists($fullImagePath)) {
                                $zip->addFile($fullImagePath, basename($imagePath)); // simpan nama file saja
                            }
                        }

                        $zip->close();

                        return response()->download(public_path("storage/{$fileName}"))->deleteFileAfterSend();
                    })
                    ->visible(fn(Kamar $record) => is_array($record->image) && count($record->image) > 0)

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus Terpilih'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKamars::route('/'),
            'create' => Pages\CreateKamar::route('/create'),
            'edit' => Pages\EditKamar::route('/{record}/edit'),
        ];
    }
}
