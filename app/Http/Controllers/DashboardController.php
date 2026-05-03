<?php

namespace App\Http\Controllers;

use App\Models\JobCategory;
use App\Models\Officer;
use App\Models\Penugasan;
use App\Models\Task;
use App\Models\Wilayah;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function beranda(Request $request)
    {
        $user = $request->user();
        $tasks = Task::all();
        $done = $tasks->where('status', 'done')->count();
        $active = $tasks->where('status', 'active')->count();
        $pending = $tasks->where('status', 'pending')->count();
        $avgProg = $tasks->avg('progress');

        $officers = Officer::all();
        $wilayahs = Wilayah::all();

        return view('dashboard.beranda', [
            'user' => $user,
            'tasks' => $tasks,
            'done' => $done,
            'active' => $active,
            'pending' => $pending,
            'avgProg' => $avgProg,
            'officers' => $officers,
            'wilayahs' => $wilayahs,
        ]);
    }

    public function todo(Request $request)
    {
        $user = $request->user();
        $tasks = Task::orderBy('id')->get();
        $filter = $request->query('filter', 'all');

        $filteredTasks = match ($filter) {
            'harian' => $tasks->where('tag', 'harian'),
            'bulanan' => $tasks->where('tag', 'bulanan'),
            'adhoc' => $tasks->where('tag', 'adhoc'),
            'semesteran' => $tasks->where('tag', 'semesteran'),
            'triwulan' => $tasks->where('tag', 'triwulan'),
            'done' => $tasks->where('status', 'done'),
            'pending' => $tasks->whereIn('status', ['pending', 'active']),
            default => $tasks,
        };

        return view('dashboard.todo', [
            'user' => $user,
            'tasks' => $tasks,
            'filteredTasks' => $filteredTasks,
        ]);
    }

    public function updateTask(Request $request, Task $task)
    {
        $validated = $request->validate([
            'progress' => 'integer|min:0|max:100',
            'status' => 'in:active,pending,done',
            'feedback' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->input('progress', 0) >= 100) {
            $validated['status'] = 'done';
        }

        $task->update($validated);

        return redirect()->back()->with('success', "Progress \"{$task->name}\" berhasil disimpan.");
    }

    public function laporan(Request $request)
    {
        $user = $request->user();
        $tasks = Task::orderBy('id')->get();
        return view('dashboard.laporan', ['user' => $user, 'tasks' => $tasks]);
    }

    public function performa(Request $request)
    {
        $user = $request->user();
        $tasks = Task::orderBy('id')->get();
        $categories = JobCategory::with('tasks')->get();
        $officers = Officer::all();
        return view('dashboard.performa', [
            'user' => $user,
            'tasks' => $tasks,
            'categories' => $categories,
            'officers' => $officers,
        ]);
    }

    public function jobdesc(Request $request)
    {
        $user = $request->user();
        $categories = JobCategory::with('tasks')->get();
        return view('dashboard.jobdesc', ['user' => $user, 'categories' => $categories]);
    }
}
