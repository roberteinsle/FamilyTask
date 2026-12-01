<?php

namespace App\Services\Push;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;
use Psr\Http\Client\ClientInterface;
use Throwable;

/**
 * Web Push via VAPID (minishlink/web-push). Without keys it does nothing.
 * Subscriptions the push service reports as gone (404/410) are deleted.
 * Failures are logged without endpoint or content and never break the
 * action that triggered the push.
 */
class WebPushSender implements PushSender
{
    /** @param  ClientInterface|null  $http  tests pass a mocked client */
    public function __construct(private PushSubscriptionService $subscriptions, private ?ClientInterface $http = null) {}

    public static function configured(): bool
    {
        return filled(config('familytask.push.public_key')) && filled(config('familytask.push.private_key'));
    }

    public function send(iterable $subscriptions, PushMessage $message): void
    {
        if (! self::configured()) {
            return;
        }

        try {
            $webPush = new WebPush([
                'VAPID' => [
                    'subject' => (string) config('familytask.push.subject'),
                    'publicKey' => (string) config('familytask.push.public_key'),
                    'privateKey' => (string) config('familytask.push.private_key'),
                ],
            ], ['TTL' => 86400, 'urgency' => 'normal'], $this->http ?? new Client(['timeout' => 5, 'connect_timeout' => 3]));

            $payload = (string) json_encode($message->toArray());

            foreach ($subscriptions as $subscription) {
                $webPush->queueNotification(new Subscription(
                    $subscription->endpoint,
                    $subscription->public_key,
                    $subscription->auth_token,
                    $subscription->content_encoding,
                ), $payload);
            }

            foreach ($webPush->flush() as $report) {
                if ($report->isSubscriptionExpired()) {
                    $this->subscriptions->forgetEndpoint($report->getEndpoint());
                } elseif (! $report->isSuccess()) {
                    Log::warning('Web push failed', ['status' => $report->getResponse()?->getStatusCode()]);
                }
            }
        } catch (Throwable $e) {
            Log::warning('Web push failed', ['error' => $e::class]);
        }
    }
}
