@extends('tasks.layout')

@section('title', 'Détails de la tâche')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Détails de la tâche</h3>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">{{ $task->title }}</h5>
            
            <div class="mb-3">
                <span class="badge status-badge 
                    @if($task->status == 'à faire') status-a-faire
                    @elseif($task->status == 'en cours') status-en-cours
                    @else status-terminee
                    @endif">
                    {{ ucfirst($task->status) }}
                </span>
            </div>

            @if($task->description)
                <div class="mb-4">
                    <h6>Description:</h6>
                    <p class="card-text">{{ $task->description }}</p>
                </div>
            @endif

            <div class="mb-3">
                <small class="text-muted">
                    <strong>Créée le:</strong> {{ $task->created_at->format('d/m/Y H:i') }}<br>
                    <strong>Modifiée le:</strong> {{ $task->updated_at->format('d/m/Y H:i') }}
                </small>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-primary">
                    <i class="bi bi-pencil"></i> Modifier
                </a>
                @if($task->status != 'terminée')
                    <form action="{{ route('tasks.complete', $task->id) }}" method="POST">
                        @csrf
                        @method('POST')
                        <button type="submit" class="btn btn-success" 
                                onclick="return confirm('Marquer cette tâche comme terminée?')">
                            <i class="bi bi-check-circle"></i> Terminer
                        </button>
                    </form>
                @endif
                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche?')">
                        <i class="bi bi-trash"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection