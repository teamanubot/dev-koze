<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PemilikResource\Pages;
use App\Models\Pemilik;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class PemilikResource extends Resource
{
    protected static ?string $model = Pemilik::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?string $navigationLabel = 'Data Pemilik';
    protected static ?string $modelLabel = 'Pemilik';
    protected static ?string $navigationGroup = 'Manajemen Pengguna';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Pribadi')
                    ->description('Data lengkap pemilik akun')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('nama')
                                ->label('Nama Lengkap')
                                ->required()
                                ->placeholder('Contoh: John Doe'),
                            TextInput::make('nik')
                                ->label('NIK')
                                ->required()
                                ->unique(ignoreRecord: true),
                            TextInput::make('nomor')
                                ->label('Nomor Telepon')
                                ->tel()
                                ->required(),
                            TextInput::make('email')
                                ->label('Email')
                                ->email()
                                ->required()
                                ->unique(ignoreRecord: true),
                            TextInput::make('alamat')
                                ->label('Alamat Lengkap')
                                ->required()
                                ->columnSpanFull(),
                            TextInput::make('agama')
                                ->label('Agama'),
                            TextInput::make('tempat_lahir')
                                ->label('Tempat Lahir')
                                ->required(),
                            DatePicker::make('tanggal_lahir')
                                ->label('Tanggal Lahir')
                                ->required(),
                        ]),
                        FileUpload::make('image')
                            ->label('Foto Profil')
                            ->image()
                            ->directory('pemilik-images')
                            ->imageEditor()
                            ->columnSpanFull(),
                    ]),

                Section::make('Informasi Bank')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('bank')
                                ->label('Bank')
                                ->options([
                                    'bca' => 'BCA',
                                    'bni' => 'BNI',
                                    'bri' => 'BRI',
                                    'mandiri' => 'Mandiri',
                                ])
                                ->required(),
                            TextInput::make('norek')
                                ->label('Nomor Rekening')
                                ->required(),
                        ]),
                    ]),

                Section::make('Keamanan Akun')
                    ->schema([
                        TextInput::make('password')
                            ->password()
                            ->label('Kata Sandi')
                            ->required()
                            ->revealable()
                            ->autocomplete('new-password'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->circular()
                    ->size(50),
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('nomor')
                    ->label('No. Telepon')
                    ->searchable(),
                TextColumn::make('bank')
                    ->label('Bank')
                    ->sortable(),
                TextColumn::make('norek')
                    ->label('No. Rekening')
                    ->copyable(),
                TextColumn::make('tanggal_lahir')
                    ->label('Tgl Lahir')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y - H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y - H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()->label('Ubah'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('Hapus Terpilih'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPemiliks::route('/'),
            'create' => Pages\CreatePemilik::route('/create'),
            'edit' => Pages\EditPemilik::route('/{record}/edit'),
        ];
    }
}
