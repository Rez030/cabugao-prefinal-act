@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <p class="eyebrow">Inventory</p>
        <h1>Room Types</h1>
    </div>
    <a class="button" href="{{ route('room-types.create') }}">Add Room Type</a>
</div>

<div class="rt-grid">
    @foreach($roomTypes as $roomType)
    <div class="rt-card">
        {{-- Cover image --}}
        <div class="rt-card-thumb">
            @if($roomType->image)
                <img src="{{ asset('storage/' . $roomType->image) }}" alt="{{ $roomType->name }}" loading="lazy">
            @else
                <div class="rt-card-thumb-fallback">
                    <i class="fa-solid fa-door-open"></i>
                </div>
            @endif
            <div class="rt-card-overlay"></div>
            <div class="rt-card-price">₱{{ number_format($roomType->base_price, 0) }}<span>/night</span></div>
        </div>

        {{-- Body --}}
        <div class="rt-card-body">
            <h3 class="rt-card-name">{{ $roomType->name }}</h3>
            @if($roomType->description)
                <p class="rt-card-desc">{{ Str::limit($roomType->description, 80) }}</p>
            @endif
            <div class="rt-card-meta">
                <span class="rt-meta-pill">
                    <i class="fa-solid fa-users"></i>
                    Max {{ $roomType->max_occupancy }} guest{{ $roomType->max_occupancy > 1 ? 's' : '' }}
                </span>
                <span class="rt-meta-pill">
                    <i class="fa-solid fa-door-open"></i>
                    {{ $roomType->rooms->count() ?? 0 }} rooms
                </span>
            </div>
        </div>

        {{-- Actions --}}
        <div class="rt-card-actions">
            <a href="{{ route('room-types.show', $roomType) }}" class="rt-btn-view">View</a>
            <a href="{{ route('room-types.edit', $roomType) }}" class="rt-btn-edit">Edit</a>
            <form action="{{ route('room-types.destroy', $roomType) }}" method="POST"
                  onsubmit="return confirm('Delete {{ $roomType->name }}?')" style="display:inline-flex">
                @csrf @method('DELETE')
                <button type="submit" class="rt-btn-del">Delete</button>
            </form>
        </div>
    </div>
    @endforeach
</div>

<style>
.rt-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 20px;
}
.rt-card {
    background: var(--surface);
    border: 1px solid var(--border-soft);
    border-radius: var(--radius-md);
    overflow: hidden;
    display: flex; flex-direction: column;
    transition: all .25s ease;
}
.rt-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 40px rgba(0,0,0,.35);
    border-color: var(--border);
}
.rt-card-thumb {
    height: 150px; position: relative; overflow: hidden; flex-shrink: 0;
    background: var(--navy-light);
}
.rt-card-thumb img {
    width: 100%; height: 100%; object-fit: cover; display: block;
    transition: transform .4s ease;
}
.rt-card:hover .rt-card-thumb img { transform: scale(1.04); }
.rt-card-thumb-fallback {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem; color: var(--text-faint);
    background: linear-gradient(135deg, var(--navy-light), var(--navy-mid));
}
.rt-card-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to bottom, transparent 40%, rgba(8,15,26,.8) 100%);
}
.rt-card-price {
    position: absolute; bottom: 10px; right: 12px;
    font-family: 'Playfair Display', serif;
    font-size: 1.05rem; color: #fff; font-weight: 700;
    text-shadow: 0 1px 8px rgba(0,0,0,.5);
}
.rt-card-price span { font-family: 'Inter', sans-serif; font-size: .65rem; color: rgba(255,255,255,.55); font-weight: 400; }

.rt-card-body { padding: 16px 18px; flex: 1; }
.rt-card-name { font-family: 'Playfair Display', serif; font-size: 1.05rem; color: var(--text-primary); margin-bottom: 6px; }
.rt-card-desc { font-size: .80rem; color: var(--text-muted); line-height: 1.55; margin-bottom: 12px; }
.rt-card-meta { display: flex; gap: 8px; flex-wrap: wrap; }
.rt-meta-pill {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: .68rem; letter-spacing: .08em; text-transform: uppercase;
    color: var(--text-muted); background: rgba(255,255,255,.04);
    border: 1px solid var(--border-soft); border-radius: 100px; padding: 3px 10px;
}
.rt-meta-pill i { color: var(--gold); font-size: .65rem; }

.rt-card-actions {
    display: flex; gap: 8px; padding: 12px 16px;
    border-top: 1px solid var(--border-soft);
    flex-wrap: wrap; align-items: center;
}
.rt-btn-view, .rt-btn-edit, .rt-btn-del {
    font-size: .73rem; font-weight: 500; padding: 5px 12px;
    border-radius: var(--radius-sm); border: 1px solid transparent;
    cursor: pointer; font-family: 'Inter', sans-serif;
    text-decoration: none; transition: all .18s ease;
    background: transparent;
}
.rt-btn-view { color: var(--text-muted); border-color: var(--border-soft); }
.rt-btn-view:hover { color: var(--gold-light); border-color: rgba(201,168,76,.3); background: var(--gold-dim); }
.rt-btn-edit { color: var(--text-muted); border-color: var(--border-soft); }
.rt-btn-edit:hover { color: var(--text-primary); background: var(--surface-hover); border-color: var(--border); }
.rt-btn-del  { color: rgba(240,112,112,.7); margin-left: auto; }
.rt-btn-del:hover { color: #F07070; background: rgba(192,57,43,.10); border-color: rgba(240,112,112,.3); }
</style>
@endsection
