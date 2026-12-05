<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class AppointmentService {

    public function createAppointment($id, $data): Appointment {
        return DB::transaction(function () use ($id, $data) {
        $conflicts = Appointment::where('user_id', $id)
                                  ->where('status', '!=', 'cancelled')
             ->where(function ($query) use ($data) {
                 $query->where('starts_at', '<', $data['ends_at'])
                     ->where('ends_at', '>', $data['starts_at']);

             })
            ->lockForUpdate()
            ->exists();
        if($conflicts) {
            throw ValidationException::withMessages([
                'starts_at' => 'Time slot already taken'
            ]);
        }

       return Appointment::create([
            'user_id' => $id,
            'purpose' => $data['purpose'],
            'starts_at' => Carbon::parse($data['starts_at'])->utc(),
            'ends_at' => Carbon::parse($data['ends_at'])->utc(),
            'notes' => $data['notes'],
            'status' => $data['status'],
        ]);
        });

    }

    public function updateAppointment() {

    }
}
