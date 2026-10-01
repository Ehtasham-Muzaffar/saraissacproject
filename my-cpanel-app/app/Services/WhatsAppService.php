<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Generate a wa.me link for manual messaging.
     */
    public static function generateWaLink(string $phone, string $message): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Ensure Pakistani format
        if (str_starts_with($phone, '03')) {
            $phone = '92' . substr($phone, 1);
        }

        return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
    }

    /**
     * Send a WhatsApp message via Cloud API (if configured).
     */
    public static function sendMessage(string $phone, string $message): bool
    {
        $token = config('services.whatsapp.token');
        $phoneNumberId = config('services.whatsapp.phone_number_id');

        if (!$token || !$phoneNumberId) {
            Log::warning("WhatsApp Cloud API not configured. Message to {$phone} not sent.");
            return false;
        }

        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '03')) {
            $phone = '92' . substr($phone, 1);
        }

        $response = Http::withToken($token)
            ->post("https://graph.facebook.com/v17.0/{$phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $phone,
                'type' => 'text',
                'text' => [
                    'body' => $message
                ]
            ]);

        if ($response->failed()) {
            Log::error("WhatsApp API Error: " . $response->body());
            return false;
        }

        return true;
    }
}
