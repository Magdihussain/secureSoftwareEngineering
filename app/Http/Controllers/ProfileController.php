<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class PoliceController extends Controller
{
    public function index()
    {
        // الشرطة تشوف الشكاوى الجديدة أو التي قيد المعالجة لديهم
        $complaints = Complaint::whereIn('status', ['submitted','in_police'])
            ->latest()->get();

        return view('police.complaints.index', compact('complaints'));
    }

    public function pickup($id, Request $request)
    {
        $complaint = Complaint::findOrFail($id);

        if (!in_array($complaint->status, ['submitted','in_police'], true)) {
            return back()->with('error', 'Complaint is not available for police handling.');
        }

        $complaint->update([
            'status' => 'in_police',
        ]);

        return back()->with('success', 'Complaint picked up by Police.');
    }

    public function forwardToProsecutor($id, Request $request)
    {
        $complaint = Complaint::findOrFail($id);

        if ($complaint->status !== 'in_police') {
            return back()->with('error', 'Complaint must be in police stage.');
        }

        $data = $request->validate([
            'police_notes' => ['nullable','string','max:2000'],
        ]);

        $complaint->update([
            'police_notes' => $data['police_notes'] ?? null,
            'status' => 'in_prosecutor',
        ]);

        return back()->with('success', 'Complaint forwarded to Prosecutor.');
    }
}
