<form method="POST" action="{{ isset($guest) ? route('guests.update', $guest) : route('guests.store') }}" class="form-stack">
    @csrf
    @if(isset($guest))
        @method('PUT')
    @endif

    <label>
        <span>Full name</span>
        <input type="text" name="full_name" value="{{ old('full_name', $guest->full_name ?? '') }}">
        @error('full_name')<small class="error-text">{{ $message }}</small>@enderror
    </label>

    <label>
        <span>Email</span>
        <input type="email" name="email" value="{{ old('email', $guest->email ?? '') }}">
        @error('email')<small class="error-text">{{ $message }}</small>@enderror
    </label>

    <label>
        <span>Phone</span>
        <input type="text" name="phone" value="{{ old('phone', $guest->phone ?? '') }}">
        @error('phone')<small class="error-text">{{ $message }}</small>@enderror
    </label>

    <button class="button" type="submit">Save</button>
</form>
