@extends('admin.layouts.app')
@section('title', 'Ajouter une réalisation')

@section('content')
<form action="{{ route('admin.achievements.store') }}" method="POST">
    @csrf
    @include('admin.achievements._form')
    <div style="display:flex;gap:12px">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
        <a href="{{ route('admin.achievements.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection
