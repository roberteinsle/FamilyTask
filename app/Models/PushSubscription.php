<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A browser that allowed push notifications. Only PushSubscriptionService
 * writes these (forceFill); keys are what the browser handed out and are
 * useless without the server's VAPID private key.
 *
 * @property int $id
 * @property int $user_id
 * @property string $endpoint
 * @property string $endpoint_hash
 * @property string $public_key
 * @property string $auth_token
 * @property string $content_encoding
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User $user
 */
class PushSubscription extends Model
{
    protected $fillable = [];

    protected $hidden = ['endpoint', 'public_key', 'auth_token'];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
