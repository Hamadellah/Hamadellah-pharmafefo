<?php

namespace App\Enum;

/**
 * The possible states of a stock batch (lot).
 *
 * ACTIVE   : usable stock
 * EXPIRED  : the expiry date has passed
 * RETURNED : sent back to the supplier
 * EMPTY    : quantity reached 0
 */
enum BatchStatus: string
{
    case ACTIVE   = 'ACTIVE';
    case EXPIRED  = 'EXPIRED';
    case RETURNED = 'RETURNED';
    case EMPTY    = 'EMPTY';

    /**
     * A nice human label to show in the interface.
     */
    public function label(): string
    {
        return match ($this) {
            BatchStatus::ACTIVE   => 'Actif',
            BatchStatus::EXPIRED  => 'Expire',
            BatchStatus::RETURNED => 'Retourne',
            BatchStatus::EMPTY    => 'Vide',
        };
    }
}
