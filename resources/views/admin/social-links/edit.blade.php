@extends('admin.layouts.app')
@section('title', 'Modifier le réseau social')

@section('content')
<form action="{{ route('admin.social-links.update', $socialLink) }}" method="POST">
    @csrf @method('PUT')
    @include('admin.social-links._form', ['socialLink' => $socialLink])
    <div style="display:flex;gap:12px">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Mettre à jour</button>
        <a href="{{ route('admin.social-links.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection
