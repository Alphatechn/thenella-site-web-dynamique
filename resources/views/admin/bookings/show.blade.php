@extends('admin.layouts.app')
@section('title', 'Détail de la réservation')

@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;align-items:start">
    {{-- Détails --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-file-alt" style="color:var(--secondary)"></i> Détails de la demande</span>
            <span class="badge badge-{{ $booking->status }}">
                @if($booking->status==='pending') ⏳ En attente
                @elseif($booking->status==='confirmed') ✅ Confirmée
                @else ❌ Annulée
                @endif
            </span>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
            <div>
                <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.8px;color:var(--text-light);margin-bottom:4px">Nom complet</div>
                <div style="font-weight:600;color:var(--dark)">{{ $booking->name }}</div>
            </div>
            <div>
                <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.8px;color:var(--text-light);margin-bottom:4px">Email</div>
                <a href="mailto:{{ $booking->email }}" style="color:var(--primary);font-weight:500">{{ $booking->email }}</a>
            </div>
            <div>
                <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.8px;color:var(--text-light);margin-bottom:4px">Téléphone</div>
                <div style="font-weight:500">{{ $booking->phone ?: 'Non renseigné' }}</div>
            </div>
            <div>
                <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.8px;color:var(--text-light);margin-bottom:4px">Type d'événement</div>
                <div style="font-weight:500">{{ ucfirst(str_replace('-',' ',$booking->event_type)) }}</div>
            </div>
            <div>
                <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.8px;color:var(--text-light);margin-bottom:4px">Date de la demande</div>
                <div>{{ $booking->created_at->format('d/m/Y à H:i') }}</div>
            </div>
            <div>
                <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.8px;color:var(--text-light);margin-bottom:4px">Dernière mise à jour</div>
                <div>{{ $booking->updated_at->format('d/m/Y à H:i') }}</div>
            </div>
        </div>

        @if($booking->message)
        <div style="margin-top:24px;padding:16px;background:#f8f5f0;border-radius:8px;border-left:3px solid var(--secondary)">
            <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.8px;color:var(--text-light);margin-bottom:8px">Message</div>
            <p style="color:var(--dark);line-height:1.7">{{ $booking->message }}</p>
        </div>
        @endif
    </div>

    {{-- Actions --}}
    <div>
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fas fa-cog" style="color:var(--secondary)"></i> Actions</span>
            </div>

            <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" style="margin-bottom:16px">
                @csrf @method('PATCH')
                <div class="form-group">
                    <label>Changer le statut</label>
                    <select name="status">
                        <option value="pending"   {{ $booking->status==='pending'   ? 'selected':'' }}>⏳ En attente</option>
                        <option value="confirmed" {{ $booking->status==='confirmed' ? 'selected':'' }}>✅ Confirmée</option>
                        <option value="cancelled" {{ $booking->status==='cancelled' ? 'selected':'' }}>❌ Annulée</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%"><i class="fas fa-save"></i> Mettre à jour</button>
            </form>

            <a href="mailto:{{ $booking->email }}?subject=Réservation THENELLA Ministries" class="btn btn-success" style="width:100%;justify-content:center;margin-bottom:10px">
                <i class="fas fa-envelope"></i> Répondre par email
            </a>

            @if($booking->phone)
            <a href="tel:{{ $booking->phone }}" class="btn btn-secondary" style="width:100%;justify-content:center;margin-bottom:10px">
                <i class="fas fa-phone"></i> Appeler
            </a>
            @endif

            <hr style="border:none;border-top:1px solid #f0e0d0;margin:16px 0">

            <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Supprimer définitivement cette demande ?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger" style="width:100%;justify-content:center">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </form>
        </div>

        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary" style="width:100%;justify-content:center;margin-top:4px">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>
</div>
@endsection
