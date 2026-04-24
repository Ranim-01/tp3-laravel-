@extends('layouts.app')

@section('content')

<div class="card p-4 task-card">
    <h3 class="mb-3">➕ Ajouter une tâche</h3>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Titre">
        </div>

        <div class="mb-3">
            <textarea name="description" class="form-control" placeholder="Description"></textarea>
        </div>

        <button class="btn btn-primary">
            💾 Ajouter
        </button>

        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
            Annuler
        </a>
    </form>
</div>

@endsection