<?php

namespace App\Services\Family;

use RuntimeException;

/** Thrown inside a transaction when the invited member was taken in the meantime. */
class InvitationAlreadyUsed extends RuntimeException {}
