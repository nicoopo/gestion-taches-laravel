@extends('tasks.layout')

@section('title', 'Liste des tâches')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Liste des tâches</h3>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter une tâche
        </a>
    </div>

    @if($tasks->isEmpty())
        <div class="alert alert-info">
            Aucune tâche trouvée. Ajoutez une nouvelle tâche pour commencer.
        </div>
    @else
        <div class="list-group">
            @foreach($tasks as $task)
                <div class="list-group-item task-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1">{{ $task->title }}</h5>
                            @if($task->description)
                                <p class="mb-1 text-muted">{{ Str::limit($task->description, 100) }}</p>
                            @endif
                            <div class="mt-2">
                                <span class="badge status-badge 
                                    @if($task->status == 'à faire') status-a-faire
                                    @elseif($task->status == 'en cours') status-en-cours
                                    @else status-terminee
                                    @endif">
                                    {{ ucfirst($task->status) }}
                                </span>
                                <small class="text-muted ms-2">
                                    Créée le: {{ $task->created_at->format('d/m/Y H:i') }}
                                </small>
                                @if($task->created_at != $task->updated_at)
                                    <small class="text-muted ms-2">
                                        Modifiée le: {{ $task->updated_at->format('d/m/Y H:i') }}
                                    </small>
                                @endif
                            </div>
                        </div>
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-eye"></i> Voir
                            </a>
                            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i> Modifier
                            </a>
                            @if($task->status != 'terminée')
                                <form action="{{ route('tasks.complete', $task->id) }}" method="POST">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="btn btn-outline-success" 
                                            onclick="return confirm('Marquer cette tâche comme terminée?')">
                                        <i class="bi bi-check-circle"></i> Terminer
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" 
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche?')">
                                    <i class="bi bi-trash"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection