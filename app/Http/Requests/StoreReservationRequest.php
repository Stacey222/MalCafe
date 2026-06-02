<?php

namespace App\Http\Requests;

use App\Services\ReservationAvailabilityService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'reservation_time' => ['required', 'date_format:H:i'],
            'guest_count' => ['required', 'integer', 'min:1'],
            'seating_area' => ['required', 'in:indoor,outdoor'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $available = app(ReservationAvailabilityService::class)->isAvailable(
                    $this->input('reservation_date'),
                    $this->input('reservation_time'),
                    $this->input('seating_area'),
                    (int) $this->input('guest_count')
                );

                if (! $available) {
                    $validator->errors()->add('reservation_time', 'Slot ini sudah penuh. Silakan pilih waktu atau area lain.');
                }
            },
        ];
    }
}
