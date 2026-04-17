<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
{
    $query = Task::query();

    if(!auth()->user()->isAdmin()){
        $query->where('assigned_to', auth()->id());
    }

    // Filter by due date
    if($request->due_date){
        $query->whereDate('due_date', $request->due_date);
    }

    $tasks = $query->latest()->paginate(10);

    return view('admin.tasks.index', compact('tasks'));
}

    public function create()
    {
        return view('admin.tasks.create',[
            'leads'=>Lead::all(),
            'users'=>User::all()
        ]);
    }

    public function store(Request $r)
{
    $validated = $r->validate([
        'lead_id' => ['required','exists:leads,id'],
        'title' => ['required','string','max:255'],
        'description' => ['nullable','string'],
        'due_date' => ['required','date','after_or_equal:today'],
        'priority' => ['required','in:low,medium,high'],
        'assigned_to' => ['required','exists:users,id'],
    ]);

    Task::create($validated);

    return redirect()->route('admin.tasks.index')
        ->with('success','Task created successfully');
}

    public function edit(Task $task)
    {
        return view('admin.tasks.edit',[
            'task'=>$task,
            'leads'=>Lead::all(),
            'users'=>User::all()
        ]);
    }

    public function update(Request $r, Task $task)
{
    $validated = $r->validate([
        'lead_id' => ['required','exists:leads,id'],
        'title' => ['required','string','max:255'],
        'description' => ['nullable','string'],
        'due_date' => ['required','date','after_or_equal:today'],
        'priority' => ['required','in:low,medium,high'],
        'assigned_to' => ['required','exists:users,id'],
    ]);

    $task->update($validated);

    return back()->with('success','Task updated successfully');
}

    public function complete(Task $task)
{
    // only assigned user OR admin
    if(!auth()->user()->isAdmin() && $task->assigned_to != auth()->id()){
        abort(403);
    }

    $task->update([
        'is_completed' => !$task->is_completed
    ]);

    return back()->with('success','Task status updated');
}

    public function destroy(Task $task)
    {
        $task->delete();
        return back();
    }
}
