<?php

namespace App\Services\Whatsapp;

use App\Exceptions\WhatsAppException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * Contoh integrasi Fonnte. Sebelum dipakai di produksi, cocokkan nama header/parameter
 * dengan dokumentasi resmi provider yang Anda pilih. Provider lain tinggal dibuatkan
 * kelas serupa yang meng-implement WhatsAppGateway.
 */
class FonnteWhatsAppGateway implements WhatsAppGateway
{
    public function __construct(
        private readonly ?string $token,
        private readonly string $endpoint,
    ) {
    }

    public function send(string $phone, string $message): void
    {
        if (blank($this->token)) {
            throw new WhatsAppException('FONNTE_TOKEN belum diatur di file .env');
        }

        try {
            $response = Http::withHeaders(['Authorization' => $this->token])
                ->asForm()
                ->timeout(10)
                ->post($this->endpoint, [
                    'target'      => $phone,
                    'message'     => $message,
                    'countryCode' => '62',
                ]);
        } catch (ConnectionException $e) {
            throw new WhatsAppException('Tidak dapat terhubung ke gateway WhatsApp.', 0, $e);
        }

        if ($response->failed() || $response->json('status') === false) {
            throw new WhatsAppException('Gateway WhatsApp menolak permintaan: '.$response->body());
        }
    }
}