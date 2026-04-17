<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with('lead');

        if(auth()->user()->role!='admin')
            $query->where('assigned_to',auth()->id());

        if($request->due_date)
            $query->whereDate('due_date',$request->due_date);

        return $query->paginate(10);
    }

    public function store(Request $req)
    {
        return Task::create($req->all());
    }

    public function show(Task $task)
    {
        return $task;
    }

    public function update(Request $req, Task $task)
    {
        $task->update($req->all());
        return $task;
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return ['msg'=>'Deleted'];
    }
}
