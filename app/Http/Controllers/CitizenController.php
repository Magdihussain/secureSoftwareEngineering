<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class CitizenController extends Controller
{
    public function index(Request $request)
    {
        $complaints = Complaint::where('citizen_id', $request->user()->id)
            ->latest()->get();

        return view('citizen.complaints.index', compact('complaints'));
    }

    public function create()
    {
        return view('citizen.complaints.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'description' => ['required', 'string', 'min:10'],
        ]);

        Complaint::create([
            'citizen_id' => $request->user()->id,
            'description' => $data['description'],
            'status' => 'submitted',
        ]);

        return redirect()->route('citizen.complaints.index')
            ->with('success', 'Complaint submitted successfully.');
    }
}
