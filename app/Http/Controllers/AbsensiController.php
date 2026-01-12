<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $activities = collect(); // Empty collection for now
        
        if ($user->isAdmin()) {
            $absensis = Absensi::with(['user', 'inputBy'])
                ->when($request->date, function($query) use ($request) {
                    return $query->whereDate('tanggal', $request->date);
                })
                ->when($request->activity_id, function($query) use ($request) {
                    return $query->where('activity_id', $request->activity_id);
                })
                ->latest('tanggal')
                ->paginate(20);
        } else {
            $absensis = Absensi::with(['user'])
                ->where('input_by', $user->id)
                ->when($request->date, function($query) use ($request) {
                    return $query->whereDate('tanggal', $request->date);
                })
                ->when($request->activity_id, function($query) use ($request) {
                    return $query->where('activity_id', $request->activity_id);
                })
                ->latest('tanggal')
                ->paginate(20);
        }

        return view('absensi.index', compact('absensis', 'activities'));
    }

    public function create()
    {
        $activities = collect(); // Empty collection for now
        $students = User::where('role', 'siswa')->get();
        
        return view('absensi.create', compact('activities', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'siswa' => 'required|string',
            'activity_id' => 'nullable|integer',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,izin,sakit,alpa',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Absensi::create([
            'user_id' => $request->user_id,
            'siswa' => $request->siswa,
            'activity_id' => $request->activity_id,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
            'input_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Absensi berhasil dicatat!');
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'activity_id' => 'nullable|integer',
            'tanggal' => 'required|date',
            'absensi' => 'required|array',
            'absensi.*.user_id' => 'required|exists:users,id',
            'absensi.*.status' => 'required|in:hadir,izin,sakit,alpa',
        ]);

        foreach ($request->absensi as $absensiData) {
            Absensi::updateOrCreate(
                [
                    'user_id' => $absensiData['user_id'],
                    'activity_id' => $request->activity_id,
                    'tanggal' => $request->tanggal,
                ],
                [
                    'status' => $absensiData['status'],
                    'keterangan' => $absensiData['keterangan'] ?? null,
                    'input_by' => Auth::id(),
                ]
            );
        }

        return redirect()->route('absensi.index')->with('success', 'Absensi bulk berhasil disimpan!');
    }

    public function edit(Absensi $absensi)
    {
        $activities = collect(); // Empty collection for now
        
        return view('absensi.edit', compact('absensi', 'activities'));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $request->validate([
            'status' => 'required|in:hadir,izin,sakit,alpa',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $absensi->update([
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil diperbarui!');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil dihapus!');
    }

    public function report(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'activity_id' => 'nullable|integer',
        ]);

        $absensis = Absensi::with(['user'])
            ->whereBetween('tanggal', [$request->start_date, $request->end_date])
            ->when($request->activity_id, function($query) use ($request) {
                return $query->where('activity_id', $request->activity_id);
            })
            ->get();

        return view('absensi.report', compact('absensis'));
    }
}
