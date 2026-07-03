<?php

namespace App\Support;

class QrCodeHelper
{
    public static function base64Png(string $text, int $size = 120): ?string
    {
        $url = 'https://api.qrserver.com/v1/create-qr-code/?size='.$size.'x'.$size.'&format=png&data='.urlencode($text);

        $context = stream_context_create([
            'http' => ['timeout' => 5],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);

        $image = @file_get_contents($url, false, $context);

        return $image ? base64_encode($image) : null;
    }
}
