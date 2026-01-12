<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    /**
     * Display a listing of grades for current user
     */
    public function index()
    {
        $user = auth()->user();
        
        // Admin melihat semua nilai, siswa hanya nilai mereka sendiri
        if ($user->role === 'admin') {
            $grades = Grade::with('user')
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $grades = Grade::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('grades.index', compact('grades', 'user'));
    }

    /**
     * Export grades to Excel/CSV
     */
    public function export()
    {
        $user = auth()->user();
        
        // Admin export semua nilai, siswa export nilai mereka saja
        if ($user->role === 'admin') {
            $grades = Grade::with('user')
                ->orderBy('created_at', 'desc')
                ->get();
            $filename = 'Nilai_ESKUL_Semua_' . date('Y-m-d') . '.csv';
        } else {
            $grades = Grade::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
            $filename = 'Nilai_ESKUL_' . str_replace(' ', '_', $user->name) . '_' . date('Y-m-d') . '.csv';
        }

        $headers = array(
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        );

        $columns = $user->role === 'admin' 
            ? array('No', 'Nama Siswa', 'Nama Kegiatan', 'Nilai', 'Catatan', 'Tanggal Penilaian')
            : array('No', 'Nama Kegiatan', 'Nilai', 'Catatan', 'Tanggal Penilaian');

        $callback = function() use ($grades, $columns, $user) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns, ';');

            $no = 1;
            foreach ($grades as $grade) {
                if ($user->role === 'admin') {
                    fputcsv($file, array(
                        $no++,
                        $grade->user->name,
                        $grade->activity_name,
                        $grade->value,
                        $grade->notes ?? '-',
                        $grade->graded_at ? $grade->graded_at->format('d-m-Y H:i') : '-'
                    ), ';');
                } else {
                    fputcsv($file, array(
                        $no++,
                        $grade->activity_name,
                        $grade->value,
                        $grade->notes ?? '-',
                        $grade->graded_at ? $grade->graded_at->format('d-m-Y H:i') : '-'
                    ), ';');
                }
            }

            fclose($file);
        };

        ob_start();
        $callback();
        $csv = ob_get_clean();

        return response($csv, 200, $headers);
    }

    /**
     * Show grade detail
     */
    public function show($id)
    {
        $user = auth()->user();
        $grade = Grade::where('user_id', $user->id)->findOrFail($id);

        return view('grades.show', compact('grade', 'user'));
    }

    /**
     * Show form for creating a new grade
     */
    public function create()
    {
        return view('grades.create');
    }

    /**
     * Store a newly created grade in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'activity_name' => ['required', 'string', 'max:255'],
            'value' => ['required', 'numeric', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['graded_by'] = auth()->id();
        $validated['graded_at'] = now();

        Grade::create($validated);

        return redirect()->route('grades.index')->with('success', 'Nilai berhasil ditambahkan!');
    }

    /**
     * Show form for editing a grade
     */
    public function edit($id)
    {
        $grade = Grade::findOrFail($id);
        
        // Only allow editing if user is admin or grade owner's teacher
        if (auth()->user()->role !== 'admin' && auth()->id() !== $grade->graded_by) {
            abort(403);
        }

        return view('grades.edit', compact('grade'));
    }

    /**
     * Update the specified grade in storage
     */
    public function update(Request $request, $id)
    {
        $grade = Grade::findOrFail($id);

        // Only allow updating if user is admin or grade owner's teacher
        if (auth()->user()->role !== 'admin' && auth()->id() !== $grade->graded_by) {
            abort(403);
        }

        $validated = $request->validate([
            'activity_name' => ['required', 'string', 'max:255'],
            'value' => ['required', 'numeric', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['graded_by'] = auth()->id();
        $validated['graded_at'] = now();

        $grade->update($validated);

        return redirect()->route('grades.index')->with('success', 'Nilai berhasil diperbarui!');
    }

    /**
     * Remove the specified grade from storage
     */
    public function destroy($id)
    {
        $grade = Grade::findOrFail($id);

        // Only allow deleting if user is admin or grade owner's teacher
        if (auth()->user()->role !== 'admin' && auth()->id() !== $grade->graded_by) {
            abort(403);
        }

        $grade->delete();

        return redirect()->route('grades.index')->with('success', 'Nilai berhasil dihapus!');
    }
}
