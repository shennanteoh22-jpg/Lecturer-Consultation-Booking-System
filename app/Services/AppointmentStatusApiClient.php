<?php
/*
 * Author: Tan Jia Xin
 * Module: Appointment Booking Management
 * Design Pattern: Adapter Pattern
 */
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AppointmentStatusApiClient
{
    private const BASE_URL = 'http://127.0.0.1:8001/api/appointments/status';

    public function fetchStatuses(string $token): array
    {
        $requestId = (string) Str::uuid();

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(10)
            ->get(self::BASE_URL, [
                'request_id' => $requestId,
            ])
            ->throw();

        return $response->json();
    }
}