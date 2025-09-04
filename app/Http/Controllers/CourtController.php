<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    public function index()
    {
        $complaints = Complaint::where('status', 'in_court')->latest()->get();
        return view('court.complaints.index', compact('complaints'));
    }

    public function makeDecision($id, Request $request)
    {
        $complaint = Complaint::findOrFail($id);

        if ($complaint->status !== 'in_court') {
            return back()->with('error', 'Complaint must be in court stage.');
        }

        $data = $request->validate([
            'court_decision' => ['required','string','min:5','max:5000'],
        ]);

        $complaint->update([
            'court_decision' => $data['court_decision'],
            'status' => 'closed',
        ]);

        return back()->with('success', 'Decision saved. Complaint is now closed.');
    }
}
