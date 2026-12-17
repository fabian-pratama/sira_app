<?php

namespace App\Services\Whatsapp;

use App\Exceptions\WhatsAppException;

interface WhatsAppGateway
{
    /**
     * @param  string  $phone  nomor ternormalisasi, contoh 6281200000003
     * @throws WhatsAppException jika pengiriman gagal
     */
    public function send(string $phone, string $message): void;
}