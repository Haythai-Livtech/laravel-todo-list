@extends('layouts.main')

@section('content')
    <form class="row" method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf @method('PUT')
        <input type="text" name="title" value="{{ old('title', $task->title) }}">
        <button>Save</button>
        <a href="{{ route('tasks.index') }}">Cancel</a>
    </form>
@endsection
