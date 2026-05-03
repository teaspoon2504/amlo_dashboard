<?php

namespace App\Http\Controllers;

use App\Models\Officer;
use App\Models\Task;
use App\Models\Wilayah;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    public function wilayah(Request $request)
    {
        $user = $request->user();
        $wilayahs = Wilayah::orderBy('code')->get();
        return view('dashboard.wilayah', ['user' => $user, 'wilayahs' => $wilayahs]);
    }

    public function assessment(Request $request)
    {
        $user = $request->user();
        $wilayahs = Wilayah::orderBy('code')->get();
        $tasks = Task::all();
        return view('dashboard.assessment', [
            'user' => $user,
            'wilayahs' => $wilayahs,
            'tasks' => $tasks,
        ]);
    }

    public function storeFeedback(Request $request, Task $task)
    {
        $validated = $request->validate([
            'kanpus_feedback' => 'nullable|string',
        ]);

        $task->update($validated);

        return redirect()->back()->with('success', "Feedback untuk \"{$task->name}\" berhasil disimpan.");
    }
}
