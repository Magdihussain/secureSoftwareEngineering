<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class ProsecutorController extends Controller
{
    public function index()
    {
        $complaints = Complaint::where('status', 'in_prosecutor')->latest()->get();
        return view('prosecutor.complaints.index', compact('complaints'));
    }

    public function forwardToCourt($id, Request $request)
    {
        $complaint = Complaint::findOrFail($id);

        if ($complaint->status !== 'in_prosecutor') {
            return back()->with('error', 'Complaint must be in prosecutor stage.');
        }

        $data = $request->validate([
            'prosecutor_notes' => ['nullable','string','max:2000'],
        ]);

        $complaint->update([
            'prosecutor_notes' => $data['prosecutor_notes'] ?? null,
            'status' => 'in_court',
        ]);

        return back()->with('success', 'Complaint forwarded to Court.');
    }
}
