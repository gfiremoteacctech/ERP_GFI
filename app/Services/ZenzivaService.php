<?php

namespace App\Services;

use GuzzleHttp\Client;

class ZenzivaService
{
    protected $client;
    protected $userKey;
    protected $passKey;

    public function __construct()
    {
        $this->client = new Client();
        $this->userKey = env('ZENZIVA_USERKEY');
        $this->passKey = env('ZENZIVA_PASSKEY');
    }

    /**
     * Mengirim pesan WhatsApp melalui Zenziva
     * @param string $to - Nomor tujuan dalam format internasional (misalnya: 6281234567890)
     * @param string $message - Pesan yang akan dikirim
     * @return array - Respon dari API Zenziva
     */
    public function sendWhatsAppMessage($to, $message)
    {
        try {
            $response = $this->client->post('https://console.zenziva.net/wareguler/api/sendWA/', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'userkey' => $this->userKey,
                    'passkey' => $this->passKey,
                    'to' => $to,
                    'text' => $message,
                ]
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return [
                'error' => $e->getMessage(),
            ];
        }

    }

    /**
     * Mengirim pesan SMS melalui Zenziva
     * @param string $to - Nomor tujuan dalam format internasional (misalnya: 6281234567890)
     * @param string $message - Pesan yang akan dikirim
     * @return array - Respon dari API Zenziva
     */
    public function sendSMSMessage($to, $message)
    {
        $response = $this->client->post('https://console.zenziva.net/wareguler/api/sendSMS/', [
            'form_params' => [
                'userkey' => $this->userKey,
                'passkey' => $this->passKey,
                'to' => $to,
                'message' => $message,
            ]
        ]);

        return json_decode($response->getBody(), true);
    }
}
