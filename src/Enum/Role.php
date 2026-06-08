<?php

namespace App\Enum;

/**
 * The three user roles of the application.
 *
 * This is a simple PHP 8 "enum": a fixed list of allowed values.
 * We use the role to decide what each user is allowed to do.
 */
enum Role: string
{
    case PREPARATEUR = 'PREPARATEUR';
    case PHARMACIEN  = 'PHARMACIEN';
    case ADMIN       = 'ADMIN';

    /**
     * A nice human label to show in the interface.
     */
    public function label(): string
    {
        return match ($this) {
            Role::PREPARATEUR => 'Preparateur',
            Role::PHARMACIEN  => 'Pharmacien',
            Role::ADMIN       => 'Administrateur',
        };
    }
}
