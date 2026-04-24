@extends('layouts.app')

@section('content')

<div class="card p-4 task-card">
    <h3 class="mb-3">✏ Modifier la tâche</h3>

    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ $task->title }}">
        </div>

        <div class="mb-3">
            <textarea name="description" class="form-control">
                {{ $task->description }}
            </textarea>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox"
                   name="completed"
                   class="form-check-input"
                   {{ $task->completed ? 'checked' : '' }}>
            <label class="form-check-label">Terminée</label>
        </div>

        <button class="btn btn-success">
            💾 Mettre à jour
        </button>

        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
            Annuler
        </a>
    </form>
</div>

@endsection