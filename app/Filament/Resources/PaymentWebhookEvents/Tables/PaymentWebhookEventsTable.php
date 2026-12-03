<?php

namespace App\Filament\Resources\PaymentWebhookEvents\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentWebhookEventsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([TextColumn::make('event')->badge()->searchable(), TextColumn::make('event_id')->label('Razorpay event ID')->searchable()->copyable(), TextColumn::make('payment.order.order_number')->label('Order')->searchable(), TextColumn::make('payment.gateway_payment_id')->label('Payment ID')->searchable(), IconColumn::make('signature_verified')->label('Signature')->boolean(), TextColumn::make('processed_at')->dateTime()->sortable(), TextColumn::make('created_at')->dateTime()->sortable()])->filters([])->recordActions([])->toolbarActions([]);
    }
}
