<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Schedule;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of user's enrollments
     */
    public function index()
    {
        $enrollments = Enrollment::where('user_id', auth()->id())
            ->with('schedule.teacher')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalEnrolled = $enrollments->where('status', 'approved')->count();

        return view('enrollments.index', compact('enrollments', 'totalEnrolled'));
    }

    /**
     * Show the form for registering to extracurricular activities
     */
    public function create()
    {
        // Count approved enrollments for current user
        $approvedCount = Enrollment::where('user_id', auth()->id())
            ->where('status', 'approved')
            ->count();

        // Check if user has reached limit (4 extracurriculars)
        if ($approvedCount >= 4) {
            return redirect()->route('enrollments.index')
                ->with('error', 'Anda sudah mencapai batas maksimal 4 kegiatan ekstrakurikuler.');
        }

        // Get all schedules
        $schedules = Schedule::with('teacher')->orderBy('day')->get();

        // Get user's current enrollments (to avoid re-registering)
        $userScheduleIds = Enrollment::where('user_id', auth()->id())
            ->pluck('schedule_id')
            ->toArray();

        return view('enrollments.create', compact('schedules', 'userScheduleIds', 'approvedCount'));
    }

    /**
     * Store a new enrollment
     */
    public function store(Request $request)
    {
        // Check if user already at limit of approved enrollments
        $approvedCount = Enrollment::where('user_id', auth()->id())
            ->where('status', 'approved')
            ->count();

        if ($approvedCount >= 4) {
            return redirect()->route('enrollments.index')
                ->with('error', 'Anda sudah mencapai batas maksimal 4 kegiatan ekstrakurikuler.');
        }

        $data = $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
        ]);

        // Check if already enrolled in this schedule
        $existing = Enrollment::where('user_id', auth()->id())
            ->where('schedule_id', $data['schedule_id'])
            ->first();

        if ($existing) {
            return redirect()->route('enrollments.index')
                ->with('error', 'Anda sudah mendaftar untuk kegiatan ini.');
        }

        Enrollment::create([
            'user_id' => auth()->id(),
            'schedule_id' => $data['schedule_id'],
            'status' => 'pending',
        ]);

        return redirect()->route('enrollments.index')
            ->with('success', 'Pendaftaran berhasil! Menunggu persetujuan admin.');
    }

    /**
     * Cancel an enrollment (only if pending)
     */
    public function destroy($id)
    {
        $enrollment = Enrollment::findOrFail($id);

        // Only allow owner to cancel, and only if pending
        if ($enrollment->user_id !== auth()->id() || $enrollment->status !== 'pending') {
            return redirect()->route('enrollments.index')
                ->with('error', 'Anda tidak dapat membatalkan pendaftaran ini.');
        }

        $enrollment->delete();

        return redirect()->route('enrollments.index')
            ->with('success', 'Pendaftaran dibatalkan.');
    }

    /**
     * Admin: List all pending enrollments for approval
     */
    public function adminList()
    {
        $this->authorize('isAdmin');

        $enrollments = Enrollment::with(['user', 'schedule.teacher'])
            ->orderBy('status')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('enrollments.admin-list', compact('enrollments'));
    }

    /**
     * Admin: Approve an enrollment
     */
    public function approve($id)
    {
        $this->authorize('isAdmin');

        $enrollment = Enrollment::findOrFail($id);
        $enrollment->update(['status' => 'approved']);

        return redirect()->route('admin.enrollments.admin-list')
            ->with('success', 'Pendaftaran disetujui.');
    }

    /**
     * Admin: Reject an enrollment
     */
    public function reject($id)
    {
        $this->authorize('isAdmin');

        $enrollment = Enrollment::findOrFail($id);
        $enrollment->update(['status' => 'rejected']);

        return redirect()->route('admin.enrollments.admin-list')
            ->with('success', 'Pendaftaran ditolak.');
    }

    /**
     * Helper to check if user is admin
     */
    protected function authorize($capability)
    {
        if ($capability === 'isAdmin' && auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
    }
}
