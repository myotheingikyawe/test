<?php
namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // LIST + SEARCH + FILTER
    public function index(Request $request)
    {
        $query = Task::query();

        // dd($request->search);
        // dd($request->status);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tasks = $query->latest()->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required'
        ]);

        Task::create([
            'title' => $request->title,
            'status' => 0
        ]);

        return redirect('/tasks');
    }

    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $task->update([
            'title' => $request->title
        ]);

        return redirect('/tasks');
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);

        if ($task->status == 0) {
            return back()->with('error', 'Cannot delete pending task');
        }

        $task->delete();

        return back()->with('success', 'Deleted successfully');
    }

    // TOGGLE
    public function complete($id)
    {
        $task = Task::findOrFail($id);
        $task->status = $task->status == 0 ? 1 : 0;
        $task->save();

        return back();
    }
}
