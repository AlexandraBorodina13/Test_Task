<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Get - получить все задачи
    public function index()
    {
	return Task::all();
    }

    // Post - создать новую задачу
    public function store(Request $request)
    {
	$validated = $request->validate([
		'title' => 'required|string|max:255',
		'description' => 'nullable|string', 
		'status' => 'in:pending,in_progress,completed'
	]);

	$task = Task::create($validated);

	return response()->json($task, 201);
    }

    // Get получить одну задачу по ID
    public function show($id)
    {
	$task = Task::find($id);
	
	if (!$task){
		return response()->json(['message' => 'Task not found'], 404);
	}

	return $task;
    }

    // Put - обновить задачу
    public function update(Request $request, $id)
    {
	$task = Task::find($id);
	
	if(!$task){
		return response()->json(['messsage' => 'Task not found'], 404);
	}

	$validated = $request->validate([
		'title' => 'sometimes|string|max:255',
		'description' => 'sometimes|nullable|string',
		'status' => 'sometimes|in:pending,in_progress,completed'
	]);

	//if ($request->has('title')){
	//	$request->validate(['title' => 'string|max:255']);
	//	$task->title = $request->title;
	//}

	//if ($request->has('description')){
	//	$request->validate(['description' => 'nullable|string']);
	//	$task->description = $request->description;
	//}

	//if ($request->has('status')){
	//	$request->validate(['status' => 'in:pending,in_progress,completed']);
	//	$task->status = $request->status;
	//}
	

	//$task->update($validated);

	$task->fill($validated);
	$task->save();

	//return $task;

	return Task::find($id);
    }

    // Delete - удалить задачу
    public function destroy($id)
    {
	$task = Task::find($id);

	if (!$task){
		return response()->json(['message' => 'Task not found'], 404);
	}
	$task->delete();

	return response()->json(['message' => 'Task deleted successfuly']);
    }
}
