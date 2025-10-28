<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
  public function index(Request $request)
  {
    $user = $request->user();
    if (! $user) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    // Return all tasks so any authenticated user can view others' tasks
    return response()->json(Task::all());
  }

  public function store(Request $request)
  {
    $data = $request->validate([
      'title' => 'required|string|max:255',
      'description' => 'nullable|string',
      'status' => 'nullable|in:pending,in-progress,done',
    ]);
    $user = $request->user();
    if (! $user) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    // Ensure we explicitly set the user_id in case the relationship is not resolved
    $task = Task::create(array_merge($data, ['user_id' => $user->id]));

    return response()->json($task, 201);
  }

  public function show(Request $request, Task $task)
  {
    $user = $request->user();
    if (! $user) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    // Any authenticated user may view a task
    return response()->json($task);
  }

  public function update(Request $request, Task $task)
  {
    $user = $request->user();
    if (! $user) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    // Any authenticated user may update any task
    $data = $request->validate([
      'title' => 'sometimes|required|string|max:255',
      'description' => 'nullable|string',
      'status' => 'nullable|in:pending,in-progress,done',
    ]);

    $task->update($data);

    return response()->json($task);
  }

  public function destroy(Request $request, Task $task)
  {
    $user = $request->user();
    if (! $user) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    // Any authenticated user may delete any task
    $task->delete();
    return response()->json(['message' => 'Task deleted']);
  }

  protected function authorizeOwnership($user, Task $task)
  {
    if (! $user || $task->user_id !== $user->id) {
      abort(response()->json(['message' => 'Forbidden'], 403));
    }
  }
}
