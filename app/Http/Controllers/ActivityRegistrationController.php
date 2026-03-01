<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityRegistrationController extends Controller
{
    public function store(Request $request, Activity $activity)
    {
        $this->middleware('auth');

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        if ($activity->date && $activity->date->isPast()) {
            return back()->with('error', 'Pendaftaran ditutup. Kegiatan sudah berlangsung/selesai.');
        }

        ActivityRegistration::firstOrCreate(
            ['activity_id' => $activity->id, 'user_id' => $user->id],
            ['status' => 'registered']
        );

        return back()->with('success', 'Pendaftaran berhasil. Anda terdaftar sebagai peserta.');
    }
}

