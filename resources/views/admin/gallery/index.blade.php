@extends('admin.layouts.app')
@section('title', 'Galerie')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-images" style="color:var(--secondary)"></i> Galerie photos</span>
        <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajouter</a>
    </div>
    @if($items->isEmpty())
    <p style="text-align:center;padding:30px;color:var(--text-light)">Aucune photo. <a href="{{ route('admin.gallery.create') }}">Ajouter la première</a></p>
    @else
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;padding-top:8px">
        @foreach($items as $item)
        <div style="background:#faf5ef;border-radius:10px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.07)">
            <img src="{{ Storage::url($item->image) }}" style="width:100%;height:140px;object-fit:cover;display:block">
            <div style="padding:12px">
                <div style="font-size:.82rem;font-weight:500;color:var(--dark);margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    {{ $item->caption_en ?: '(sans légende)' }}
                </div>
                <div style="display:flex;gap:6px;margin-top:8px">
                    <a href="{{ route('admin.gallery.edit', $item) }}" class="btn btn-sm btn-warning" style="flex:1;justify-content:center"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
