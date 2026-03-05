<!DOCTYPE html>
<html>
<head>
    <title>Create Todo</title>
</head>
<body>

<h1>Add Todo</h1>

<form action="{{ route('todos.store') }}" method="POST">
    @csrf

    <div>
        <label>Title</label><br>
        <input type="text" name="title" required>
    </div>

    <br>

    <div>
        <label>Description</label><br>
        <textarea name="description"></textarea>
    </div>

    <br>

    <div>
        <label>Due Date</label><br>
        <input type="date" name="due_date">
    </div>

    <br>

    <button type="submit">Save Todo</button>

</form>

<br>

<a href="{{ route('todos.index') }}">Back</a>

</body>
</html>
