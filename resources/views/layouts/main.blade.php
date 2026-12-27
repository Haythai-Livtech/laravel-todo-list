<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My To-Do List</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #eef2f7; color: #1d2b3a; max-width: 560px; margin: 40px auto; padding: 0 16px; }
        form { margin: 0; }
        .row { display: flex; gap: 8px; align-items: center; background: #fff; padding: 10px; margin-bottom: 8px; border-radius: 6px; }
        input[type=text] { flex: 1; padding: 8px; }
        .title { flex: 1; overflow-wrap: anywhere; }
        .done { text-decoration: line-through; color: #6b7785; }
        button, a { padding: 6px 12px; border: 0; border-radius: 4px; background: #2457d6; color: #fff; text-decoration: none; cursor: pointer; font-size: 14px; }
        .delete { background: #b3261e; }
        .error { color: #b3261e; }
    </style>
</head>
<body>
    <h1>My To-Do List</h1>
    @error('title') <p class="error">{{ $message }}</p> @enderror
    @yield('content')
</body>
</html>
