<?php

namespace App\Http\Services;

use Illuminate\Support\Facades\DB;
use App\Models\Appointment;
class AppointmentService {

    public function createAppointment($id, $data): Appointment {
        DB::transaction(function () use ($id, $data) {
            $conflicts = Appointment::where('starts_at', '>=', $data['starts_at'])
                                      ->where('ends_at', '<=', $data['ends_at'])

        });
    }
}
