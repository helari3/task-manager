@extends('layouts.dashboard')

@section('main')
    @php
        $totalTasks = $pendingTasks->count() + $completedTasks->count();
        $pendingCount = $pendingTasks->count();
        $completedCount = $completedTasks->count();
        $overdueCount = $pendingTasks->filter(function ($task) {
            return $task->due_date < now()->toDateString();
        })->count();
        $totalSafe = max($totalTasks, 1);
        $pendingPercent = min(100, (int) round(($pendingCount / $totalSafe) * 100));
        $completedPercent = min(100, (int) round(($completedCount / $totalSafe) * 100));
        $overduePercent = min(100, (int) round(($overdueCount / $totalSafe) * 100));
    @endphp

    <div class="tm-header">
        <div>
            <p class="tm-eyebrow">Welcome back</p>
            <h1 class="tm-title">Task Dashboard</h1>
        </div>

        <div class="tm-actions">
            <a href="{{ route('tasks.create') }}" class="tm-btn">Add New Task</a>
            <div class="tm-chip-group">
                <a href="{{ route('tasks.index') }}" class="tm-chip {{ request('status') ? '' : 'is-active' }}">All</a>
                <a href="{{ route('tasks.index', ['status' => 'pending']) }}" class="tm-chip {{ request('status') === 'pending' ? 'is-active' : '' }}">Pending</a>
                <a href="{{ route('tasks.index', ['status' => 'completed']) }}" class="tm-chip {{ request('status') === 'completed' ? 'is-active' : '' }}">Completed</a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="tm-alert tm-alert--success">
            {{ session('success') }}
        </div>
    @endif

    <section class="tm-card-row">
        <article class="tm-card tm-card--teal">
            <h3>Pending Tasks</h3>
            <strong>{{ $pendingCount }}</strong>
            <div class="tm-progress">
                <span style="width: {{ $pendingPercent }}%"></span>
            </div>
        </article>

        <article class="tm-card tm-card--green">
            <h3>Completed Tasks</h3>
            <strong>{{ $completedCount }}</strong>
            <div class="tm-progress">
                <span style="width: {{ $completedPercent }}%"></span>
            </div>
        </article>

        <article class="tm-card tm-card--yellow">
            <h3>Overdue Tasks</h3>
            <strong>{{ $overdueCount }}</strong>
            <div class="tm-progress">
                <span style="width: {{ $overduePercent }}%"></span>
            </div>
        </article>
    </section>

    <div class="tm-grid">
        <section class="tm-section">
            <h2>Task Summary</h2>
            <div class="tm-summary-grid">
                <div class="tm-summary-card">
                    <strong>{{ $totalTasks }}</strong>
                    <span>Total tasks</span>
                </div>
                <div class="tm-summary-card">
                    <strong>{{ $pendingCount }}</strong>
                    <span>Pending</span>
                </div>
                <div class="tm-summary-card">
                    <strong>{{ $completedCount }}</strong>
                    <span>Completed</span>
                </div>
                <div class="tm-summary-card">
                    <strong>{{ $overdueCount }}</strong>
                    <span>Overdue</span>
                </div>
            </div>
        </section>

        <section class="tm-section">
            <h2>Upcoming Tasks</h2>
            <div class="tm-list">
                @forelse($pendingTasks->take(4) as $task)
                    <div class="tm-list-item">
                        <div>
                            <div class="tm-list-title">{{ $task->title }}</div>
                            <div class="tm-list-meta">
                                {{ $task->category->name }} - Due {{ \Illuminate\Support\Carbon::parse($task->due_date)->format('M d') }}
                            </div>
                        </div>
                        <div class="tm-list-actions">
                            <form action="{{ route('tasks.toggle', $task->id) }}" method="POST" class="tm-inline-form">
                                @csrf
                                @method('PATCH')
                                <button class="tm-action" type="submit">Complete</button>
                            </form>
                            <a href="{{ route('tasks.edit', $task->id) }}" class="tm-action tm-action--warn">Edit</a>
                        </div>
                    </div>
                @empty
                    <div class="tm-list-item">
                        <div class="tm-list-title">No pending tasks.</div>
                        <div class="tm-list-meta">You are all caught up.</div>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="tm-section tm-section--span-2">
            <h2>Completed Tasks</h2>
            <div class="tm-list">
                @forelse($completedTasks->take(6) as $task)
                    <div class="tm-list-item">
                        <div>
                            <div class="tm-list-title"><del>{{ $task->title }}</del></div>
                            <div class="tm-list-meta">Completed - {{ $task->category->name }}</div>
                        </div>
                        <div class="tm-list-actions">
                            <form action="{{ route('tasks.toggle', $task->id) }}" method="POST" class="tm-inline-form">
                                @csrf
                                @method('PATCH')
                                <button class="tm-action" type="submit">Mark Pending</button>
                            </form>
                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="tm-inline-form">
                                @csrf
                                @method('DELETE')
                                <button class="tm-action tm-action--danger" type="submit">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="tm-list-item">
                        <div class="tm-list-title">No completed tasks yet.</div>
                        <div class="tm-list-meta">Finish a task to see it here.</div>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection

@section('panel')
    <div class="tm-panel-header">
        <span>Schedule</span>
        <span>{{ now()->format('F Y') }}</span>
    </div>

    @forelse($pendingTasks->take(6) as $task)
        <div class="tm-panel-item">
            <div class="tm-panel-date">{{ \Illuminate\Support\Carbon::parse($task->due_date)->format('M d') }}</div>
            <div class="tm-panel-title">{{ $task->title }}</div>
        </div>
    @empty
        <div class="tm-panel-item">
            <div class="tm-panel-date">No upcoming tasks</div>
            <div class="tm-panel-title">Add a new task to get started.</div>
        </div>
    @endforelse
@endsection