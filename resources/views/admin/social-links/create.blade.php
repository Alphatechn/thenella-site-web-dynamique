@extends('admin.layouts.app')
@section('title', 'Ajouter un réseau social')

@section('content')
<form action="{{ route('admin.social-links.store') }}" method="POST">
    @csrf
    @include('admin.social-links._form', ['socialLink' => null])
    <div style="display:flex;gap:12px">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
        <a href="{{ route('admin.social-links.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection
