<?php

namespace App\Filament\Resources\PaymentWebhookEvents;

use App\Filament\Concerns\HasResourcePermission;
use App\Filament\Resources\PaymentWebhookEvents\Pages\ListPaymentWebhookEvents;
use App\Filament\Resources\PaymentWebhookEvents\Schemas\PaymentWebhookEventForm;
use App\Filament\Resources\PaymentWebhookEvents\Tables\PaymentWebhookEventsTable;
use App\Models\PaymentWebhookEvent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PaymentWebhookEventResource extends Resource
{
    use HasResourcePermission;

    protected static string $permission = 'manage orders';

    protected static ?string $model = PaymentWebhookEvent::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;

    protected static \UnitEnum|string|null $navigationGroup = 'Sales & finance';

    protected static ?int $navigationSort = 30;

    public static function getNavigationLabel(): string
    {
        return 'Payment webhook history';
    }

    public static function getModelLabel(): string
    {
        return 'Payment webhook event';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return PaymentWebhookEventForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaymentWebhookEventsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return ['index' => ListPaymentWebhookEvents::route('/')];
    }
}
