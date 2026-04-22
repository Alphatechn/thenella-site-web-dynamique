@extends('admin.layouts.app')
@section('title', 'Modifier le titre')

@section('content')
<form action="{{ route('admin.music.update', $music) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.music._form', ['music' => $music])
    <div style="display:flex;gap:12px">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Mettre à jour</button>
        <a href="{{ route('admin.music.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection
