<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Teacher;
use Illuminate\Support\Facades\Schema;

class ActivityController extends Controller
{
    /**
     * Display a listing of activities (schedules)
     */
    public function index()
    {
        // If the `day` column exists, prefer ordering by it; otherwise fall back to date ordering.
        if (Schema::hasColumn('schedules', 'day')) {
            $activities = Schedule::with('teacher')->orderBy('day', 'asc')->orderBy('date', 'asc')->get();
        } else {
            $activities = Schedule::with('teacher')->orderBy('date', 'asc')->get();
        }

        return view('activities.index', compact('activities'));
    }

    /**
     * Show the form for creating a new activity
     */
    public function create()
    {
        $teachers = Teacher::orderBy('name')->get();

        return view('activities.create', compact('teachers'));
    }

    /**
     * Store a newly created activity in storage
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'activity_name' => 'required|string|max:255',
            'teacher_id' => 'nullable|exists:teachers,id',
            'day' => 'required|string|max:20',
            'start_time' => 'required',
            'end_time' => 'required',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $teacherName = null;
        if (!empty($data['teacher_id'])) {
            $teacher = Teacher::find($data['teacher_id']);
            $teacherName = $teacher ? $teacher->name : null;
        }

        $schedule = Schedule::create([
            'activity_name' => $data['activity_name'],
            'teacher_id' => $data['teacher_id'] ?? null,
            'teacher_name' => $teacherName,
            'day' => $data['day'],
            'date' => null,
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'location' => $data['location'] ?? null,
            'description' => $data['description'] ?? null,
        ]);

        return redirect()->route('activities.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    /**
     * Display the specified activity
     */
    public function show($id)
    {
        $activity = Schedule::with('teacher')->findOrFail($id);

        return view('activities.show', compact('activity'));
    }

    /**
     * Show the form for editing the specified activity
     */
    public function edit($id)
    {
        $activity = Schedule::findOrFail($id);
        $teachers = Teacher::orderBy('name')->get();

        return view('activities.edit', compact('activity', 'teachers'));
    }

    /**
     * Update the specified activity in storage
     */
    public function update(Request $request, $id)
    {
        $activity = Schedule::findOrFail($id);

        $data = $request->validate([
            'activity_name' => 'required|string|max:255',
            'teacher_id' => 'nullable|exists:teachers,id',
            'day' => 'required|string|max:20',
            'start_time' => 'required',
            'end_time' => 'required',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $teacherName = null;
        if (!empty($data['teacher_id'])) {
            $teacher = Teacher::find($data['teacher_id']);
            $teacherName = $teacher ? $teacher->name : null;
        }

        $activity->update([
            'activity_name' => $data['activity_name'],
            'teacher_id' => $data['teacher_id'] ?? null,
            'teacher_name' => $teacherName,
            'day' => $data['day'],
            'date' => null,
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'location' => $data['location'] ?? null,
            'description' => $data['description'] ?? null,
        ]);

        return redirect()->route('activities.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    /**
     * Remove the specified activity from storage
     */
    public function destroy($id)
    {
        $activity = Schedule::findOrFail($id);
        $activity->delete();

        return redirect()->route('activities.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
