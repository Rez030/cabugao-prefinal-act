<form method="POST" action="{{ isset($roomType) ? route('room-types.update', $roomType) : route('room-types.store') }}" class="form-stack" id="room-type-form">
    @csrf
    @if(isset($roomType))
        @method('PUT')
    @endif

    <label>
        <span>Name</span>
        <input type="text" name="name" value="{{ old('name', $roomType->name ?? '') }}" placeholder="e.g. Deluxe, Suite, Family…">
        @error('name')<small class="error-text">{{ $message }}</small>@enderror
    </label>

    <label>
        <span>Description</span>
        <textarea name="description" placeholder="Brief description of this room type…">{{ old('description', $roomType->description ?? '') }}</textarea>
        @error('description')<small class="error-text">{{ $message }}</small>@enderror
    </label>

    <label>
        <span>Base Price (₱ per night)</span>
        <input type="number" step="0.01" min="0" name="base_price"
               value="{{ old('base_price', $roomType->base_price ?? '') }}"
               placeholder="0.00">
        @error('base_price')<small class="error-text">{{ $message }}</small>@enderror
    </label>

    {{-- Max Occupancy with visual stepper and quick-select presets --}}
    <div>
        <label for="max_occupancy_input">
            <span>Max Occupancy (guests)</span>
        </label>

        {{-- Quick-select preset buttons --}}
        <div class="occ-presets" id="occ-presets">
            @php
                $presets = [
                    1 => ['label' => '1',  'sub' => 'Single'],
                    2 => ['label' => '2',  'sub' => 'Double'],
                    3 => ['label' => '3',  'sub' => 'Triple'],
                    4 => ['label' => '4',  'sub' => 'Quad'],
                    6 => ['label' => '6',  'sub' => 'Family'],
                    8 => ['label' => '8',  'sub' => 'Large'],
                ];
                $currentOcc = old('max_occupancy', $roomType->max_occupancy ?? 2);
            @endphp
            @foreach($presets as $val => $preset)
                <button type="button"
                        class="occ-preset-btn {{ (int)$currentOcc === $val ? 'active' : '' }}"
                        data-value="{{ $val }}">
                    <span class="occ-preset-num">{{ $preset['label'] }}</span>
                    <span class="occ-preset-sub">{{ $preset['sub'] }}</span>
                </button>
            @endforeach
        </div>

        {{-- Stepper for custom values --}}
        <div class="occ-stepper-row">
            <button type="button" class="occ-step-btn" id="occ-minus" aria-label="Decrease">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </button>
            <input type="number"
                   name="max_occupancy"
                   id="max_occupancy_input"
                   min="1"
                   max="20"
                   value="{{ old('max_occupancy', $roomType->max_occupancy ?? 2) }}"
                   class="occ-stepper-input"
                   readonly>
            <button type="button" class="occ-step-btn" id="occ-plus" aria-label="Increase">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </button>
            <span class="occ-guest-icons" id="occ-icons"></span>
        </div>

        <small class="occ-hint" id="occ-hint"></small>
        @error('max_occupancy')<small class="error-text">{{ $message }}</small>@enderror
    </div>

    <button class="button" type="submit">Save Room Type</button>
</form>

<style>
    /* ── Occupancy presets ── */
    .occ-presets {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 10px 0 12px;
    }

    .occ-preset-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
        padding: 10px 16px;
        background: var(--surface);
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-sm);
        cursor: pointer;
        transition: all 0.2s ease;
        font-family: inherit;
        min-width: 64px;
    }
    .occ-preset-btn:hover {
        background: var(--surface-hover);
        border-color: var(--border);
    }
    .occ-preset-btn.active {
        background: var(--gold-dim);
        border-color: var(--gold);
    }
    .occ-preset-num {
        font-family: 'JetBrains Mono', monospace;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1;
    }
    .occ-preset-btn.active .occ-preset-num { color: var(--gold); }
    .occ-preset-sub {
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.10em;
        color: var(--text-faint);
        font-weight: 600;
    }
    .occ-preset-btn.active .occ-preset-sub { color: var(--gold-light); }

    /* ── Stepper row ── */
    .occ-stepper-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
    }
    .occ-step-btn {
        width: 36px; height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--surface);
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-sm);
        color: var(--text-muted);
        cursor: pointer;
        transition: all 0.2s;
        flex-shrink: 0;
        font-family: inherit;
    }
    .occ-step-btn:hover { background: var(--gold-dim); color: var(--gold); border-color: var(--gold); }
    .occ-step-btn:disabled { opacity: 0.3; cursor: not-allowed; }

    .occ-stepper-input {
        width: 64px;
        background: rgba(255,255,255,0.06);
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-sm);
        color: var(--gold);
        font-family: 'JetBrains Mono', monospace;
        font-size: 1.3rem;
        font-weight: 700;
        text-align: center;
        padding: 8px 4px;
        -moz-appearance: textfield;
    }
    .occ-stepper-input::-webkit-outer-spin-button,
    .occ-stepper-input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .occ-stepper-input:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 3px rgba(201,168,76,0.15); }

    .occ-guest-icons {
        font-size: 1.2rem;
        letter-spacing: 2px;
        flex: 1;
    }

    .occ-hint {
        font-size: 0.75rem;
        color: var(--text-faint);
        display: block;
        margin-top: 2px;
    }
</style>

<script>
    const occInput  = document.getElementById('max_occupancy_input');
    const occMinus  = document.getElementById('occ-minus');
    const occPlus   = document.getElementById('occ-plus');
    const occIcons  = document.getElementById('occ-icons');
    const occHint   = document.getElementById('occ-hint');
    const presetBtns = document.querySelectorAll('.occ-preset-btn');

    const hints = {
        1:  'Single occupancy — ideal for solo travellers.',
        2:  'Double occupancy — perfect for couples.',
        3:  'Triple occupancy — great for small groups.',
        4:  'Quad occupancy — fits a family of four.',
        5:  'Fits up to 5 guests.',
        6:  'Large family room — up to 6 guests.',
        7:  'Fits up to 7 guests.',
        8:  'Large group room — up to 8 guests.',
    };

    function getIcon(n) {
        // Use person emoji, cap display at 8
        return '👤'.repeat(Math.min(n, 8)) + (n > 8 ? ` +${n - 8}` : '');
    }

    function updateOccUI(val) {
        val = Math.max(1, Math.min(20, parseInt(val) || 1));
        occInput.value = val;
        occMinus.disabled = val <= 1;
        occPlus.disabled  = val >= 20;
        occIcons.textContent = getIcon(val);
        occHint.textContent  = hints[val] || `Accommodates up to ${val} guests.`;

        // Sync preset buttons
        presetBtns.forEach(btn => {
            btn.classList.toggle('active', parseInt(btn.dataset.value) === val);
        });
    }

    occMinus.addEventListener('click', () => updateOccUI(parseInt(occInput.value) - 1));
    occPlus.addEventListener('click',  () => updateOccUI(parseInt(occInput.value) + 1));

    presetBtns.forEach(btn => {
        btn.addEventListener('click', () => updateOccUI(parseInt(btn.dataset.value)));
    });

    // Init on load
    updateOccUI(occInput.value);
</script>
