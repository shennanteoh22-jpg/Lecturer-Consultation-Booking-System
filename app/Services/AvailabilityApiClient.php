<?php
/*
 * Author: Teoh Shen Nan
 * Module: Lecturer Availability Management
 */
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AvailabilityApiClient
{
    private const BASE_URL = 'http://127.0.0.1:8001/api/availability/available';

    public function fetchSlots(string $token): array
    {
        $requestId = (string) Str::uuid();

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(10)
            ->get(self::BASE_URL, [
                'request_id' => $requestId,
            ])
            ->throw();

        return $response->json() ?? [];
    }
}