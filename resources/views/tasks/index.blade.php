@extends('layouts.app')

@section('title', 'Mes Tâches')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📋 Mes Tâches</h2>

    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        ➕ Nouvelle Tâche
    </a>
</div>

@forelse($tasks as $task)

<div class="card mb-3 task-card {{ $task->completed ? 'border-success' : '' }}">
    <div class="card-body">

        <h5 class="{{ $task->completed ? 'text-decoration-line-through text-success' : '' }}">
            {{ $task->title }}
        </h5>

        <p class="text-muted">
            {{ $task->description }}
        </p>

        <div class="d-flex gap-2">

            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm">
                ✏ Modifier
            </a>

            <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Supprimer cette tâche ?')">
                    🗑 Supprimer
                </button>
            </form>

        </div>

    </div>
</div>

@empty

<div class="alert alert-info">
    Aucune tâche 😴
</div>

@endforelse

@endsection