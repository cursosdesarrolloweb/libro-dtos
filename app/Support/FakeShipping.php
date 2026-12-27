<?php

namespace App\Support;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/** Responde en lugar de la API de la empresa de transporte y escribe en el log los datos que recibe. */
class FakeShipping
{
    public static function register(): void
    {
        Http::fake([
            config('services.shipping.url').'/*' => function (Request $request) {
                Log::info('La empresa de transporte ha recibido: '.json_encode($request->data(), JSON_UNESCAPED_UNICODE));

                return Http::response(['tracking_number' => 'ES-'.random_int(1000, 9999)]);
            },
        ]);
    }
}
