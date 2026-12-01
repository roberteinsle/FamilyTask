<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

/** A browser's PushSubscription as JSON (subscription.toJSON()). */
class PushSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        if ($this->isMethod('delete')) {
            return ['endpoint' => ['required', 'string', 'max:1000']];
        }

        return [
            // Push services only use https; this also keeps the server from posting to internal addresses.
            'endpoint' => ['required', 'string', 'max:1000', 'url:https', function (string $attribute, mixed $value, Closure $fail) {
                if (! self::isPushService((string) $value)) {
                    $fail(__('This is not a known push service.'));
                }
            }],
            'keys.p256dh' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z0-9_-]+={0,2}$/'],
            'keys.auth' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z0-9_-]+={0,2}$/'],
            'content_encoding' => ['sometimes', 'string', 'in:aes128gcm,aesgcm'],
        ];
    }

    public static function isPushService(string $endpoint): bool
    {
        $host = strtolower((string) parse_url($endpoint, PHP_URL_HOST));
        if ($host === '' || parse_url($endpoint, PHP_URL_PORT) !== null) {
            return false;
        }

        /** @var list<string> $allowed */
        $allowed = config('familytask.push.allowed_hosts', []);
        foreach ($allowed as $suffix) {
            if ($host === $suffix || str_ends_with($host, '.'.$suffix)) {
                return true;
            }
        }

        return false;
    }
}
