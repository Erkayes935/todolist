<!DOCTYPE html>
<html>
<head>
    <title>Todo List</title>
</head>
<body>

<h1>Todo List</h1>

<a href="{{ route('todos.index') }}">All</a> |
<a href="{{ route('todos.index', ['status' => 'completed']) }}">Completed</a> |
<a href="{{ route('todos.index', ['status' => 'pending']) }}">Pending</a>

<a href="{{ route('todos.create') }}">Add Todo</a>

<hr>

<ul>
@foreach($todos as $todo)
    <li>
        <b>{{ $todo->title }}</b> - {{ $todo->description }}

        @if($todo->is_completed)
        <span style="color:green">Completed</span>
        @else
        <span style="color:red">Pending</span>
        @endif

        <form action="{{ route('todos.complete', $todo->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('PATCH')
            <button type="submit">Complete</button>
        </form>

        <a href="{{ route('todos.show', $todo->id) }}">View</a>
        <a href="{{ route('todos.edit', $todo->id) }}">Edit</a>

        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </li>
@endforeach
</ul>
{{ $todos->links() }}
</body>
</html>
