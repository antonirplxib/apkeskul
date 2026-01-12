<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    /**
     * Display a listing of participants
     */
    public function index()
    {
        $participants = [];
        
        return view('participants.index', compact('participants'));
    }

    /**
     * Display the specified participant
     */
    public function show($id)
    {
        return view('participants.show', ['participant' => $id]);
    }
}
