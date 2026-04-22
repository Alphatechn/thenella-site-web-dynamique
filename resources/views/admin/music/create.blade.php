@extends('admin.layouts.app')
@section('title', 'Ajouter un titre musical')

@section('content')
<form action="{{ route('admin.music.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.music._form')
    <div style="display:flex;gap:12px">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
        <a href="{{ route('admin.music.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection
