<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\AkunResource\Pages;
use App\Models\Akun;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AkunResource extends Resource
{
    protected static ?string $model = Akun::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Data Akun';
    protected static ?string $modelLabel = 'Akun';
    protected static ?string $navigationGroup = 'Manajemen Pengguna';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pribadi')
                    ->description('Data dasar pengguna')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('nama')
                                    ->label('Nama Lengkap')
                                    ->required()
                                    ->placeholder('Masukkan nama lengkap'),
                                Forms\Components\TextInput::make('nomor')
                                    ->label('Nomor Identitas')
                                    ->required(),
                                Forms\Components\TextInput::make('agama')
                                    ->label('Agama')
                                    ->required(),
                                Forms\Components\TextInput::make('email')
                                    ->label('Alamat Email')
                                    ->email()
                                    ->required(),
                                Forms\Components\TextInput::make('tempat_lahir')
                                    ->label('Tempat Lahir')
                                    ->required(),
                                Forms\Components\DatePicker::make('tanggal_lahir')
                                    ->label('Tanggal Lahir')
                                    ->required(),
                            ]),
                    ])->columns(1),

                Forms\Components\Section::make('Kontak Darurat')
                    ->description('Informasi untuk keadaan darurat')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('kontak_rekan')
                                    ->label('Nomor Rekan')
                                    ->required(),
                                Forms\Components\TextInput::make('hubungan_rekan')
                                    ->label('Hubungan dengan Rekan')
                                    ->required(),
                            ]),
                    ]),

                Forms\Components\Section::make('Data Kendaraan')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('kendaraan')
                                    ->label('Jenis Kendaraan')
                                    ->required(),
                                Forms\Components\TextInput::make('plat_kendaraan')
                                    ->label('Plat Nomor')
                                    ->placeholder('Contoh: B 1234 CD')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('verifikasi_pemilik')
                                    ->label('Status Pemilik')
                                    ->required(),
                            ]),
                    ]),

                Forms\Components\Section::make('Keamanan')
                    ->schema([
                        Forms\Components\TextInput::make('password')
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
                Tables\Columns\TextColumn::make('nama')
                    ->searchable()
                    ->sortable()
                    ->label('Nama'),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->copyable()
                    ->label('Email'),
                Tables\Columns\TextColumn::make('nomor')
                    ->label('Nomor ID')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tanggal_lahir')
                    ->date('d M Y')
                    ->sortable()
                    ->label('Tgl Lahir'),
                Tables\Columns\BadgeColumn::make('verifikasi_pemilik')
                    ->colors([
                        'success' => 'Terverifikasi',
                        'danger' => fn ($state): bool => $state !== 'Terverifikasi',
                    ])
                    ->label('Status Pemilik'),
                Tables\Columns\TextColumn::make('kendaraan')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('plat_kendaraan')
                    ->label('Plat')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y - H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Add filter if needed
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->label('Ubah'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus Terpilih'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAkuns::route('/'),
            'create' => Pages\CreateAkun::route('/create'),
            'edit' => Pages\EditAkun::route('/{record}/edit'),
        ];
    }
}