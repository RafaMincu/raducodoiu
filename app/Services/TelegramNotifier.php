<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramNotifier
{
    public function sendNewLeadAlert(int $leadId, string $firstName): bool
    {
        $botToken = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (!filled($botToken) || !filled($chatId)) {
            Log::warning('Telegram notification skipped because its bot is not configured.');

            return false;
        }

        $leadUrl = route('quiz-leads.index', ['lead' => $leadId]) . '#lead-' . $leadId;
        $host = strtolower((string) parse_url($leadUrl, PHP_URL_HOST));
        $scheme = strtolower((string) parse_url($leadUrl, PHP_URL_SCHEME));
        $linkIncluded = $this->isPubliclyReachableUrl($leadUrl, $host, $scheme);
        $message = [
            'chat_id' => $chatId,
            'text' => 'Ai primit o evaluare nouă de la ' . $firstName . '.',
            'disable_web_page_preview' => true,
        ];

        if ($linkIncluded) {
            $message['reply_markup'] = [
                'inline_keyboard' => [[
                    [
                        'text' => 'Deschide evaluarea',
                        'url' => $leadUrl,
                    ],
                ]],
            ];
        } else {
            Log::notice('Telegram direct link omitted because the application URL is not publicly reachable.', [
                'host' => $host,
            ]);
        }

        try {
            $response = Http::timeout(5)->post(
                'https://api.telegram.org/bot'.$botToken.'/sendMessage',
                $message
            );
        } catch (ConnectionException $exception) {
            Log::error('Telegram notification could not be delivered because the connection failed.', [
                'exception_type' => $exception::class,
            ]);

            return false;
        }

        if (!$response->successful() || $response->json('ok') !== true) {
            Log::error('Telegram rejected an admin notification.', [
                'http_status' => $response->status(),
            ]);

            return false;
        }

        Log::info('Telegram admin notification accepted.', [
            'lead_id' => $leadId,
            'telegram_message_id' => $response->json('result.message_id'),
        ]);

        return $linkIncluded;
    }

    private function isPubliclyReachableUrl(string $url, string $host, string $scheme): bool
    {
        if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
            return false;
        }

        if (preg_match('/(^|\.)(localhost|local|test|internal)$/', $host) === 1) {
            return false;
        }

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return filter_var(
                $host,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            ) !== false;
        }

        return true;
    }
}
