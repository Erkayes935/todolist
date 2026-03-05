<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreTodoRequest;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Todo::query();

        if ($request->status == 'completed') {
            $query->where('is_completed', true);
        }

        if ($request->status == 'pending') {
            $query->where('is_completed', false);
        }

        $todos = $query->latest()->paginate(5);

        return view('todos.index', compact('todos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('todos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTodoRequest $request)
    {
        Todo::create([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'is_completed' => false,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('todos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        $todo = Todo::findOrFail($todo->id);
        return view('todos.show', compact('todo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Todo $todo)
    {
        $todo = Todo::findOrFail($todo->id);
        return view('todos.edit', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'due_date' => 'nullable|date',
            'is_completed' => 'nullable|boolean'
        ]);

        $todo = Todo::findOrFail($id);

        $todo->update([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'is_completed' => $request->has('is_completed')
        ]);

        return redirect()->route('todos.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function complete($id)
    {
        $todo = Todo::findOrFail($id);

        $todo->update([
            'is_completed' => !$todo->is_completed
        ]);

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        $todo = Todo::findOrFail($todo->id);
        $todo->delete();

        return redirect()->back();
    }

    // Custom methods for filtering todos
    public function pending()
    {
        $todos = Todo::where('is_completed', false)->get();
        return view('todos.index', compact('todos'));
    }

    public function completed()
    {
        $todos = Todo::where('is_completed', true)->get();
        return view('todos.index', compact('todos'));
    }
}
