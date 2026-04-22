@extends('admin.layouts.app')
@section('title', 'Réalisations')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-trophy" style="color:var(--secondary)"></i> Réalisations</span>
        <a href="{{ route('admin.achievements.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajouter</a>
    </div>
    @if($achievements->isEmpty())
    <p style="text-align:center;padding:30px;color:var(--text-light)">Aucune réalisation. <a href="{{ route('admin.achievements.create') }}">Ajouter la première</a></p>
    @else
    <div class="table-responsive">
        <table>
            <thead><tr><th>Icône</th><th>Titre EN / FR</th><th>Description</th><th>Ordre</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach($achievements as $ach)
            <tr>
                <td>
                    <div style="width:42px;height:42px;background:linear-gradient(135deg,#f8f0e0,#f0e0c0);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:var(--secondary)">
                        <i class="{{ $ach->icon }}"></i>
                    </div>
                </td>
                <td>
                    <strong>{{ $ach->title_en }}</strong><br>
                    <small style="color:var(--text-light)">{{ $ach->title_fr }}</small>
                </td>
                <td style="max-width:220px;font-size:.83rem;color:var(--text-light)">
                    {{ Str::limit($ach->description_en, 80) }}
                </td>
                <td>{{ $ach->order }}</td>
                <td>
                    <a href="{{ route('admin.achievements.edit', $ach) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.achievements.destroy', $ach) }}" method="POST" style="display:inline" onsubmit="return confirm('Supprimer cette réalisation ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
