<?php

declare(strict_types=1);

namespace App\Domains\Notifications\Services;

use App\Models\PushSubscription;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

final class WebPushDeliveryService
{
    public function isConfigured(): bool
    {
        $pub = (string) config('webpush.vapid.public_key', '');
        $priv = (string) config('webpush.vapid.private_key', '');

        return $pub !== '' && $priv !== '';
    }

    public function sendToUser(User $user, string $title, string $body): void
    {
        if (! $this->isConfigured()) {
            return;
        }

        $subscriptions = $user->pushSubscriptions()->get();
        if ($subscriptions->isEmpty()) {
            return;
        }

        if (! class_exists(WebPush::class)) {
            Log::warning('web_push.package_missing', ['hint' => 'composer require minishlink/web-push']);

            return;
        }

        $webPush = new WebPush([
            'VAPID' => [
                'subject' => (string) config('webpush.vapid.subject'),
                'publicKey' => (string) config('webpush.vapid.public_key'),
                'privateKey' => (string) config('webpush.vapid.private_key'),
            ],
        ]);

        $payload = json_encode([
            'title' => $title,
            'body' => $body,
            'tag' => 'ladys-'.now()->timestamp,
        ], JSON_THROW_ON_ERROR);

        foreach ($subscriptions as $row) {
            try {
                $subscription = Subscription::create([
                    'endpoint' => $row->endpoint,
                    'keys' => [
                        'p256dh' => $row->public_key,
                        'auth' => $row->auth_token,
                    ],
                    'contentEncoding' => $row->content_encoding,
                ]);
            } catch (\Throwable $e) {
                Log::warning('web_push.subscription_invalid', ['user_id' => $user->id, 'error' => $e->getMessage()]);
                $row->delete();

                continue;
            }

            $webPush->queueNotification($subscription, $payload);
        }

        foreach ($webPush->flush() as $report) {
            if ($report->isSuccess()) {
                continue;
            }

            $endpoint = $report->getEndpoint();
            if ($report->isSubscriptionExpired()) {
                PushSubscription::query()->where('endpoint', $endpoint)->delete();
            }

            Log::notice('web_push.send_failed', [
                'endpoint' => $endpoint,
                'reason' => $report->getReason(),
            ]);
        }
    }
}
