<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Display a listing of schedules
     */
    public function index()
    {
        $schedules = [];
        
        return view('schedules.index', compact('schedules'));
    }

    /**
     * Display the specified schedule
     */
    public function show($id)
    {
        return view('schedules.show', ['schedule' => $id]);
    }
}
