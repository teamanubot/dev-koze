<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\FeedbackResource\Pages;
use App\Models\Feedback;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;


class FeedbackResource extends Resource
{
    protected static ?string $model = Feedback::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationGroup = 'Manajemen Penghuni';
    protected static ?string $navigationLabel = 'Feedback';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Feedback')
                    ->schema([
                        Forms\Components\Select::make('pelaporan_id')
                            ->label('Terkait Laporan')
                            ->options(
                                \App\Models\Pelaporan::where('status', 'diproses')
                                    ->where('penerima', Auth::guard('web')->user()->name)
                                    ->pluck('judul', 'id')
                            )
                            ->required(),
                        Forms\Components\Textarea::make('pengirim')
                            ->label('Pengirim')
                            ->default(fn() => Auth::guard('web')->user()?->name)
                            ->disabled()
                            ->dehydrated(true),

                        Forms\Components\Select::make('tipe_pengirim')
                            ->label('Tipe Pengirim')
                            ->options([
                                'admin' => 'Admin',
                                'penghuni' => 'Penghuni',
                            ])
                            ->default('admin')
                            ->disabled()
                            ->dehydrated(true),

                        Forms\Components\Textarea::make('pesan')
                            ->label('Pesan Balasan')
                            ->required()
                            ->columnSpanFull()
                            ->rows(4),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pelaporan.judul')
                    ->label('Laporan')
                    ->limit(30)
                    ->searchable(),

                Tables\Columns\TextColumn::make('pengirim')
                    ->label('Pengirim'),

                Tables\Columns\BadgeColumn::make('tipe_pengirim')
                    ->label('Tipe')
                    ->colors([
                        'primary' => 'admin',
                        'info' => 'penghuni',
                    ]),

                Tables\Columns\TextColumn::make('pesan')
                    ->label('Isi Feedback')
                    ->limit(40),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu Dibuat')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y - H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Optional: filter by tipe_pengirim or laporan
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

    public static function getRelations(): array
    {
        return [
            // Tambah komentar atau attachment kalau ada
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFeedback::route('/'),
            'create' => Pages\CreateFeedback::route('/create'),
            'edit' => Pages\EditFeedback::route('/{record}/edit'),
        ];
    }
}
