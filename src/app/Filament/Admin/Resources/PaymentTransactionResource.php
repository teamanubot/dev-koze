<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PaymentTransactionResource\Pages;
use App\Models\PaymentTransaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PaymentTransactionResource extends Resource
{
    protected static ?string $model = PaymentTransaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?string $navigationLabel = 'Transaksi Pembayaran';
    protected static ?string $pluralLabel = 'Transaksi Pembayaran';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('penghuni_id')
                ->label('Penghuni')
                ->relationship('penghuni', 'id')
                ->getOptionLabelFromRecordUsing(fn($record) => $record->akun->name)
                ->searchable()
                ->required(),

            Forms\Components\TextInput::make('midtrans_order_id')
                ->label('Order ID')
                ->maxLength(255),

            Forms\Components\TextInput::make('midtrans_transaction_id')
                ->label('Transaction ID')
                ->maxLength(255),

            Forms\Components\TextInput::make('amount')
                ->label('Jumlah')
                ->numeric()
                ->prefix('Rp')
                ->required(),

            Forms\Components\TextInput::make('currency')
                ->default('IDR')
                ->maxLength(3)
                ->required(),

            Forms\Components\Select::make('payment_method')
                ->label('Metode Pembayaran')
                ->options([
                    'bank_transfer' => 'Bank Transfer',
                    'credit_card' => 'Kartu Kredit',
                    'gopay' => 'GoPay',
                    'shopeepay' => 'ShopeePay',
                ])
                ->searchable(),

            Forms\Components\Select::make('transaction_status')
                ->label('Status Transaksi')
                ->options([
                    'pending' => 'Pending',
                    'settlement' => 'Settlement',
                    'expire' => 'Expired',
                    'cancel' => 'Cancelled',
                ])
                ->required(),

            Forms\Components\DateTimePicker::make('transaction_time')
                ->label('Waktu Transaksi'),

            Forms\Components\DateTimePicker::make('settlement_time')
                ->label('Waktu Settlement'),

            Forms\Components\DateTimePicker::make('expiry_time')
                ->label('Waktu Expired'),

            Forms\Components\Textarea::make('raw_response')
                ->label('Raw Response')
                ->columnSpanFull()
                ->rows(6),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('penghuni.akun.name')
                    ->label('Nama Penghuni')
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('penghuni.akun', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        });
                    })
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        return $query->join('penghunis', 'payment_transactions.penghuni_id', '=', 'penghunis.id')
                            ->join('akuns', 'penghunis.akun_id', '=', 'akuns.id')
                            ->orderBy('akuns.name', $direction)
                            ->select('payment_transactions.*');
                    }),

                Tables\Columns\TextColumn::make('midtrans_order_id')
                    ->label('Order ID')
                    ->searchable(),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah')
                    ->money('IDR', true)
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Metode')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('transaction_status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'settlement',
                        'danger' => 'expire',
                        'gray' => 'cancel',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('transaction_time')
                    ->label('Waktu Transaksi')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('settlement_time')
                    ->label('Waktu Settlement')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('expiry_time')
                    ->label('Waktu Expired')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('transaction_status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'settlement' => 'Settlement',
                        'expire' => 'Expired',
                        'cancel' => 'Cancelled',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('transaction_time', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPaymentTransactions::route('/'),
            'create' => Pages\CreatePaymentTransaction::route('/create'),
            'edit' => Pages\EditPaymentTransaction::route('/{record}/edit'),
        ];
    }
}
