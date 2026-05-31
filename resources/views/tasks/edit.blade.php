@extends('layouts.dashboard')

@section('main')
    <div class="tm-header">
        <div>
            <p class="tm-eyebrow">Tasks</p>
            <h1 class="tm-title">Edit Task</h1>
            <p class="tm-muted">Update task details and due date.</p>
        </div>
        <a href="{{ route('tasks.index') }}" class="tm-btn tm-btn--ghost">Back to Dashboard</a>
    </div>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="tm-form-card">
        @csrf
        @method('PUT')

        <div class="tm-field">
            <label for="title">Title</label>
            <input id="title" type="text" name="title" class="tm-input" value="{{ $task->title }}" required>
        </div>

        <div class="tm-field">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="tm-textarea">{{ $task->description }}</textarea>
        </div>

        <div class="tm-field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" class="tm-select" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $task->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="tm-field">
            <label for="due_date">Due Date</label>
            <input id="due_date" type="date" name="due_date" class="tm-input" value="{{ $task->due_date }}" required>
        </div>

        <div class="tm-form-actions">
            <button class="tm-btn" type="submit">Update Task</button>
            <a href="{{ route('tasks.index') }}" class="tm-btn tm-btn--ghost">Cancel</a>
        </div>
    </form>
@endsection