<?php

namespace App\Services;

use App\Models\Pengaduan;

class TicketService
{
    /**
     * Generate unique ticket number: SIAP-YYYYMMDD-XXXX
     */
    public static function generate(): string
    {
        $date = now()->format('Ymd');
        $prefix = "SIAP-{$date}-";

        $lastTicket = Pengaduan::where('ticket_number', 'like', "{$prefix}%")
            ->orderBy('ticket_number', 'desc')
            ->first();

        if ($lastTicket) {
            $lastNumber = (int) substr($lastTicket->ticket_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
