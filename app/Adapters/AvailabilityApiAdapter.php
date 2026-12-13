<?php
/*
 * Author: Tan Jia Xin
 * Module: Appointment Booking Management
 * Design Pattern: Adapter Pattern
 */
namespace App\Adapters;

use App\Contracts\AvailabilityProviderInterface;
use App\Services\AvailabilityApiClient;

class AvailabilityApiAdapter implements AvailabilityProviderInterface
{
    public function __construct(
        private readonly AvailabilityApiClient $client
    ) {}

    public function getAvailableSlots(string $token): array
    {
        $rawData = $this->client->fetchSlots($token);

        $items = $rawData['data'] ?? (array_is_list($rawData) ? $rawData : []);

        return array_values(array_map(
            fn (array $slot): array => $this->transformSlot($slot),
            $items
        ));
    }

    private function transformSlot(array $slot): array
    {
        $startTime = $this->formatTime($slot['start_time'] ?? '');
        $endTime = $this->formatTime($slot['end_time'] ?? '');

        $timeRange = ($startTime !== '' && $endTime !== '')
            ? "{$startTime} - {$endTime}"
            : ($startTime ?: $endTime);

        $status = $slot['status'] ?? null;
        $isAvailable = $status === 'available';

       return [
    'slot_id'      => $slot['id'] ?? null,
    'lecturer_id'  => $slot['lecturer_id'] ?? null,
    'lecturer_name' => $slot['lecturer']['name'] ?? 'Unknown Lecturer',
    'date'         => $slot['consultation_date'] ?? null,
    'time'         => $timeRange,
    'venue'        => $slot['location'] ?? null,
    'is_available' => $isAvailable,
];
    }

    private function formatTime(string $time): string
    {
        if ($time === '') {
            return '';
        }

        return substr($time, 0, 5);
    }
}