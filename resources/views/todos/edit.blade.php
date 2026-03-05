<!DOCTYPE html>
<html>
<head>
    <title>Edit Todo</title>
</head>
<body>

<h1>Edit Todo</h1>

<form action="{{ route('todos.update', $todo->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>Title</label><br>
        <input type="text" name="title" value="{{ $todo->title }}" required>
    </div>

    <br>

    <div>
        <label>Description</label><br>
        <textarea name="description">{{ $todo->description }}</textarea>
    </div>

    <br>

    <div>
        <label>Due Date</label><br>
        <input type="date" name="due_date" value="{{ $todo->due_date }}">
    </div>

    <br>

    <button type="submit">Update Todo</button>

</form>

<br>

<a href="{{ route('todos.index') }}">Back</a>

</body>
</html>
