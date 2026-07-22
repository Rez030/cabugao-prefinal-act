@php $isEdit = isset($room); @endphp

<form method="POST"
      action="{{ $isEdit ? route('rooms.update', $room) : route('rooms.store') }}"
      enctype="multipart/form-data"
      class="room-form">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="room-form-grid">

        <div class="form-group">
            <label for="room_number">
                <span class="form-label-text">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    Room Number
                </span>
            </label>
            <input
                type="text"
                name="room_number"
                id="room_number"
                value="{{ old('room_number', $room->room_number ?? '') }}"
                placeholder="e.g. 301"
                maxlength="20"
                required
            >
            @error('room_number')<small class="error-text">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
            <label for="room_type_id">
                <span class="form-label-text">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                    Room Type
                </span>
            </label>
            <div class="select-wrapper">
                <select name="room_type_id" id="room_type_id" required>
                    <option value="" disabled {{ old('room_type_id', $room->room_type_id ?? '') == '' ? 'selected' : '' }}>— Select type —</option>
                    @foreach($roomTypes as $type)
                        <option
                            value="{{ $type->id }}"
                            data-price="{{ $type->base_price }}"
                            data-max="{{ $type->max_occupancy }}"
                            {{ old('room_type_id', $room->room_type_id ?? '') == $type->id ? 'selected' : '' }}
                        >
                            {{ $type->name }} — ₱{{ number_format($type->base_price, 2) }}/night
                        </option>
                    @endforeach
                </select>
                <span class="select-chevron">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </span>
            </div>
            @error('room_type_id')<small class="error-text">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
            <label for="floor">
                <span class="form-label-text">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                    Floor
                </span>
            </label>
            <input
                type="number"
                name="floor"
                id="floor"
                value="{{ old('floor', $room->floor ?? '') }}"
                min="0"
                max="99"
                placeholder="e.g. 3"
                required
            >
            @error('floor')<small class="error-text">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
            <label for="status">
                <span class="form-label-text">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Status
                </span>
            </label>
            <div class="select-wrapper">
                <select name="status" id="status">
                    @php $currentStatus = old('status', $room->status ?? 'available'); @endphp
                    <option value="available" {{ $currentStatus === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="occupied" {{ $currentStatus === 'occupied' ? 'selected' : '' }}>Occupied</option>
                    <option value="maintenance" {{ $currentStatus === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
                <span class="select-chevron">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </span>
            </div>
            @error('status')<small class="error-text">{{ $message }}</small>@enderror
        </div>

        <div class="form-group form-group-full">
            <label for="image">
                <span class="form-label-text">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    Room Image
                </span>
            </label>

            @if($isEdit && $room->image)
                <div class="room-img-preview" id="img-preview">
                    <img src="{{ asset('storage/' . $room->image) }}" alt="Current room image">
                    <label class="room-img-remove">
                        <input type="checkbox" name="remove_image" value="1">
                        <span>Remove image</span>
                    </label>
                </div>
            @endif

            <input
                type="file"
                name="image"
                id="image"
                accept="image/jpeg,image/png,image/webp"
                class="file-input"
            >
            <small class="form-hint">JPEG, PNG, or WebP — max 3 MB</small>
            @error('image')<small class="error-text">{{ $message }}</small>@enderror
        </div>

    </div>

    <div class="room-form-actions">
        <a href="{{ route('rooms.index') }}" class="btn-back">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            Back to Rooms
        </a>
        <button class="btn-save" type="submit">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            {{ $isEdit ? 'Update Room' : 'Create Room' }}
        </button>
    </div>
</form>

<style>
    .room-form { max-width: 720px; }

    .room-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 28px;
    }

    .form-group { display: grid; gap: 8px; }
    .form-group-full { grid-column: 1 / -1; }

    .form-label-text {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.71rem;
        text-transform: uppercase;
        letter-spacing: 0.16em;
        color: var(--text-muted);
        font-weight: 600;
    }
    .form-label-text svg { opacity: 0.7; }

    .select-wrapper { position: relative; }
    .select-wrapper select {
        padding-right: 36px;
        appearance: none;
        -webkit-appearance: none;
        background-image: none;
        width: 100%;
    }
    .select-chevron {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        pointer-events: none;
        display: flex;
    }

    .form-hint {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.75rem;
        color: var(--text-faint);
        margin-top: 2px;
    }

    .error-text {
        color: #dc2626;
        font-size: 0.78rem;
    }

    .room-img-preview {
        margin-bottom: 12px;
    }
    .room-img-preview img {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-soft);
    }
    .room-img-remove {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
        font-size: 0.78rem;
        color: var(--text-muted);
        cursor: pointer;
    }
    .room-img-remove input[type="checkbox"] {
        accent-color: var(--gold);
    }

    .file-input {
        display: block;
        padding: 12px 0;
        font-size: 0.85rem;
        color: var(--text-muted);
    }
    .file-input::file-selector-button {
        padding: 8px 18px;
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-sm);
        background: var(--surface);
        color: var(--text-primary);
        font-family: inherit;
        font-size: 0.78rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .file-input::file-selector-button:hover {
        border-color: var(--gold);
        background: var(--gold-dim);
        color: var(--gold);
    }

    .room-form-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.80rem;
        color: var(--text-muted);
        padding: 9px 16px;
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-sm);
        background: transparent;
        text-decoration: none;
        transition: all 0.2s ease;
        font-weight: 500;
    }
    .btn-back:hover { color: var(--text-primary); background: var(--surface-hover); border-color: var(--border); }

    .btn-save {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 13px 32px;
        background: var(--gold);
        color: var(--navy);
        border: none;
        border-radius: var(--radius-sm);
        font-family: 'Inter', sans-serif;
        font-size: 0.83rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        cursor: pointer;
        box-shadow: 0 4px 20px rgba(201,168,76,0.30);
        transition: all 0.2s ease;
    }
    .btn-save:hover {
        background: var(--gold-light);
        box-shadow: 0 6px 28px rgba(201,168,76,0.45);
        transform: translateY(-1px);
    }
    .btn-save:active { transform: translateY(0); }

    @media (max-width: 600px) {
        .room-form-grid { grid-template-columns: 1fr; }
        .room-form-actions { flex-direction: column; align-items: stretch; }
        .btn-back, .btn-save { justify-content: center; }
    }
</style>
