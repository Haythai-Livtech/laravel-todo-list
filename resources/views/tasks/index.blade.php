@extends('layouts.main')

@section('content')
    <form class="row" method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <input type="text" name="title" placeholder="What do you need to do?" value="{{ old('title') }}">
        <button>Add</button>
    </form>

    @forelse ($tasks as $task)
        <div class="row">
            <span class="title {{ $task->is_done ? 'done' : '' }}">{{ $task->title }}</span>
            <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                @csrf @method('PATCH')
                <button>{{ $task->is_done ? 'Undo' : 'Done' }}</button>
            </form>
            <a href="{{ route('tasks.edit', $task) }}">Edit</a>
            <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                @csrf @method('DELETE')
                <button class="delete">Delete</button>
            </form>
        </div>
    @empty
        <p>No tasks yet. Add your first one above.</p>
    @endforelse
@endsection
