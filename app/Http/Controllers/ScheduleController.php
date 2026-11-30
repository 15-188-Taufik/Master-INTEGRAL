<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Training;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Training $training)
    {
        $schedules = Schedule::where('training_id', $training->id)
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('schedules.index', compact('training', 'schedules'));
    }

    public function store(Request $request, Training $training)
    {
        $validated = $request->validate([
            'date'             => 'required|date',
            'start_time'       => 'required|date_format:H:i',
            'end_time'         => 'required|date_format:H:i|after:start_time',
            'activity'         => 'required|string|max:255',
            'pic'              => 'required|string|max:255',
            'location'         => 'nullable|string|max:255',
            'attendance_open'  => 'nullable|date_format:H:i',
            'attendance_close' => 'nullable|date_format:H:i|after:attendance_open',
        ]);

        $validated['training_id'] = $training->id;

        Schedule::create($validated);

        return redirect()->route('schedules.index', $training->id)
            ->with('success', 'Jadwal sesi berhasil ditambahkan.');
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'date'             => 'required|date',
            'start_time'       => 'required|date_format:H:i',
            'end_time'         => 'required|date_format:H:i|after:start_time',
            'activity'         => 'required|string|max:255',
            'pic'              => 'required|string|max:255',
            'location'         => 'nullable|string|max:255',
            'attendance_open'  => 'nullable|date_format:H:i',
            'attendance_close' => 'nullable|date_format:H:i|after:attendance_open',
        ]);

        $schedule->update($validated);

        return redirect()->route('schedules.index', $schedule->training_id)
            ->with('success', 'Jadwal sesi berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $trainingId = $schedule->training_id;
        $schedule->delete();

        return redirect()->route('schedules.index', $trainingId)
            ->with('success', 'Jadwal sesi berhasil dihapus.');
    }
}