<?php

namespace App\Filament\Concerns;

trait HasResourcePermission
{
    public static function canViewAny(): bool
    {
        return (bool) auth()->user()?->can(static::$permission);
    }

    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    public static function canEdit($record): bool
    {
        return static::canViewAny();
    }

    public static function canDelete($record): bool
    {
        return static::canViewAny();
    }
}
