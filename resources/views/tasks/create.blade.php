@extends('layouts.dashboard')

@section('main')
    <div class="tm-header">
        <div>
            <p class="tm-eyebrow">Tasks</p>
            <h1 class="tm-title">Create Task</h1>
        </div>
        <a href="{{ route('tasks.index') }}" class="tm-btn tm-btn--ghost">Back to Dashboard</a>
    </div>

    @if($errors->any())
        <div class="tm-alert tm-alert--error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tasks.store') }}" method="POST" class="tm-form-card">
        @csrf

        <div class="tm-field">
            <label for="title">Title</label>
            <input id="title" type="text" name="title" class="tm-input" required>
        </div>

        <div class="tm-field">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="tm-textarea"></textarea>
        </div>

        <div class="tm-field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" class="tm-select" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="tm-field">
            <label for="due_date">Due Date</label>
            <input id="due_date" type="date" name="due_date" class="tm-input" required>
        </div>

        <div class="tm-form-actions">
            <button class="tm-btn" type="submit">Save Task</button>
            <a href="{{ route('tasks.index') }}" class="tm-btn tm-btn--ghost">Cancel</a>
        </div>
    </form>
@endsection