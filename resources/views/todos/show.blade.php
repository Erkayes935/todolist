<!DOCTYPE html>
<html>
<head>
    <title>Todo Detail</title>
</head>
<body>

<h1>Todo Detail</h1>

<div>
    <strong>Title:</strong><br>
    {{ $todo->title }}
</div>

<br>

<div>
    <strong>Description:</strong><br>
    {{ $todo->description ?? 'No description' }}
</div>

<br>

<div>
    <strong>Status:</strong><br>
    @if($todo->is_completed)
        Completed ✅
    @else
        Pending ⏳
    @endif
</div>

<br>

<div>
    <strong>Due Date:</strong><br>
    {{ $todo->due_date ?? 'No deadline' }}
</div>

<br>

<div>
    <strong>Created At:</strong><br>
    {{ $todo->created_at }}
</div>

<br>

<a href="{{ route('todos.edit', $todo->id) }}">Edit</a>

<form action="{{ route('todos.destroy', $todo->id) }}" method="POST" style="display:inline">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>

<br><br>

<a href="{{ route('todos.index') }}">Back to List</a>

</body>
</html>
