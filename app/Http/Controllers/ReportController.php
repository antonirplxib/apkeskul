<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display a listing of reports
     */
    public function index()
    {
        $reports = [];
        
        return view('reports.index', compact('reports'));
    }

    /**
     * Display the specified report
     */
    public function show($id)
    {
        return view('reports.show', ['report' => $id]);
    }
}
