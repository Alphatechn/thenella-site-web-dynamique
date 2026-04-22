@extends('admin.layouts.app')
@section('title', 'Modifier la réalisation')

@section('content')
<form action="{{ route('admin.achievements.update', $achievement) }}" method="POST">
    @csrf @method('PUT')
    @include('admin.achievements._form', ['achievement' => $achievement])
    <div style="display:flex;gap:12px">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Mettre à jour</button>
        <a href="{{ route('admin.achievements.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection
