<?php

namespace App\Modules\Contracts;

use App\Models\Member;

/**
 * A small card on the home page. The widget gets the signed-in member and
 * only shows data of that member's family.
 */
interface HomeWidget
{
    /** Blade view that renders the card. */
    public function view(): string;

    /**
     * Data for the view.
     *
     * @return array<string, mixed>
     */
    public function data(Member $me): array;
}
