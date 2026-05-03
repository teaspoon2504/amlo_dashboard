<?php

namespace App\Http\Controllers;

use App\Models\Officer;
use App\Models\Penugasan;
use Illuminate\Http\Request;

class OfficerController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $officers = Officer::all();
        return view('dashboard.officers', ['user' => $user, 'officers' => $officers]);
    }

    public function penugasan(Request $request)
    {
        $user = $request->user();
        $officers = Officer::all();
        $penugasans = Penugasan::with(['officer', 'assigner'])->latest()->get();
        return view('dashboard.penugasan', [
            'user' => $user,
            'officers' => $officers,
            'penugasans' => $penugasans,
        ]);
    }

    public function storePenugasan(Request $request)
    {
        $validated = $request->validate([
            'officer_id' => 'required|exists:officers,id',
            'task_name' => 'required|string',
            'due_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        Penugasan::create([
            'officer_id' => $validated['officer_id'],
            'user_id' => $request->user()->id,
            'task_name' => $validated['task_name'],
            'due_date' => $validated['due_date'],
            'status' => 'pending',
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Penugasan berhasil dikirim.');
    }
}
