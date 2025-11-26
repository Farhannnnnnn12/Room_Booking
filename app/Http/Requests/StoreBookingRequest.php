<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        return $user && ($user->isStudent() || $user->isLecturer());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'room_id' => ['required', 'exists:rooms,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'purpose' => ['required', 'string', 'max:500'],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->has('room_id') && $this->has('booking_date') && 
                $this->has('start_time') && $this->has('end_time')) {
                
                $roomId = $this->input('room_id');
                $bookingDate = $this->input('booking_date');
                $startTime = $this->input('start_time');
                $endTime = $this->input('end_time');

                // Cek tabrakan jadwal
                $conflict = \App\Models\Booking::where('room_id', $roomId)
                    ->where('booking_date', $bookingDate)
                    ->where('status', 'approved')
                    ->where(function ($query) use ($startTime, $endTime) {
                        $query->where(function ($q) use ($startTime, $endTime) {
                            // Start time dalam range yang sudah ada
                            $q->where('start_time', '<=', $startTime)
                              ->where('end_time', '>', $startTime);
                        })->orWhere(function ($q) use ($startTime, $endTime) {
                            // End time dalam range yang sudah ada
                            $q->where('start_time', '<', $endTime)
                              ->where('end_time', '>=', $endTime);
                        })->orWhere(function ($q) use ($startTime, $endTime) {
                            // Range baru mencakup range yang sudah ada
                            $q->where('start_time', '>=', $startTime)
                              ->where('end_time', '<=', $endTime);
                        });
                    })
                    ->exists();

                if ($conflict) {
                    $validator->errors()->add('booking_date', 'Ruangan sudah dipesan pada waktu tersebut. Silakan pilih waktu lain.');
                }
            }
        });
    }
}
