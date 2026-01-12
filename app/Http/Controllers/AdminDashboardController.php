<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    protected function authorizeAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }
    }

    public function index()
    {
        $this->authorizeAdmin();

        $teachers = Teacher::orderBy('name')->get();
        $schedules = Schedule::with('teacher')->orderBy('date', 'desc')->get();

        return view('admin.dashboard', compact('teachers', 'schedules'));
    }

    public function teachersIndex()
    {
        $this->authorizeAdmin();

        $teachers = Teacher::orderBy('name')->get();
        return view('admin.teachers.index', compact('teachers'));
    }

    public function storeTeacher(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50', 'unique:teachers'],
            'activity_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:teachers,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $teacher = Teacher::create([
            'name' => $validated['name'],
            'nip' => $validated['nip'] ?? null,
            'activity_name' => $validated['activity_name'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        return back()->with('success', 'Guru berhasil ditambahkan.');
    }

    public function storeSchedule(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'teacher_id' => ['required', 'exists:teachers,id'],
            'activity_name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $teacher = Teacher::find($validated['teacher_id']);

        $schedule = Schedule::create([
            'teacher_id' => $teacher->id,
            'teacher_name' => $teacher->name,
            'activity_name' => $validated['activity_name'],
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'location' => $validated['location'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Jadwal berhasil dibuat.');
    }

    public function editTeacher($id)
    {
        $this->authorizeAdmin();

        $teacher = Teacher::findOrFail($id);
        return view('admin.edit-teacher', compact('teacher'));
    }

    public function updateTeacher(Request $request, $id)
    {
        $this->authorizeAdmin();

        $teacher = Teacher::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50', 'unique:teachers,nip,' . $teacher->id],
            'activity_name' => ['nullable', 'string', 'max:255'],
        ]);

        $teacher->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Guru berhasil diperbarui.');
    }

    public function destroyTeacher($id)
    {
        $this->authorizeAdmin();

        $teacher = Teacher::findOrFail($id);
        $teacher->delete();

        return back()->with('success', 'Guru berhasil dihapus.');
    }

    public function editSchedule($id)
    {
        $this->authorizeAdmin();

        $schedule = Schedule::findOrFail($id);
        $teachers = Teacher::orderBy('name')->get();
        return view('admin.edit-schedule', compact('schedule', 'teachers'));
    }

    public function updateSchedule(Request $request, $id)
    {
        $this->authorizeAdmin();

        $schedule = Schedule::findOrFail($id);

        $validated = $request->validate([
            'teacher_id' => ['required', 'exists:teachers,id'],
            'activity_name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $teacher = Teacher::findOrFail($validated['teacher_id']);

        $schedule->update([
            'teacher_id' => $teacher->id,
            'teacher_name' => $teacher->name,
            'activity_name' => $validated['activity_name'],
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'location' => $validated['location'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroySchedule($id)
    {
        $this->authorizeAdmin();

        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return back()->with('success', 'Jadwal berhasil dihapus.');
    }
}
