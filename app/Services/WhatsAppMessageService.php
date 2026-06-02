<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\WebsiteSetting;

class WhatsAppMessageService
{
    public function normalizePhone(?string $phone): string
    {
        $number = preg_replace('/\D+/', '', (string) $phone);

        if (str_starts_with($number, '0')) {
            return '62'.substr($number, 1);
        }

        if (str_starts_with($number, '8')) {
            return '62'.$number;
        }

        return $number;
    }

    public function confirmationMessage(Reservation $reservation): string
    {
        $date = optional($reservation->reservation_date)->format('d M Y') ?? $reservation->reservation_date;

        return "Halo {$reservation->name}, reservasi MalCafe Anda telah dikonfirmasi.\n"
            ."Kode: {$reservation->reservation_code}\n"
            ."Tanggal: {$date}\n"
            ."Jam: {$reservation->reservation_time}\n"
            ."Tamu: {$reservation->guest_count}\n"
            ."Area: {$reservation->seating_area}\n"
            .'Mohon tunjukkan kode ini saat datang. Terima kasih.';
    }

    public function link(?string $phone, string $message): string
    {
        return 'https://wa.me/'.$this->normalizePhone($phone).'?text='.rawurlencode($message);
    }

    public function confirmationLink(Reservation $reservation): string
    {
        return $this->link($reservation->phone, $this->confirmationMessage($reservation));
    }

    public function ownerLink(string $message = 'Halo MalCafe, saya ingin bertanya.'): string
    {
        $setting = WebsiteSetting::current();

        return $this->link($setting->whatsapp, $message);
    }
}
