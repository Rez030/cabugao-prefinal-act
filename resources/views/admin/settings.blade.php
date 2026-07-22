@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="db-hero">
        <div>
            <span class="eyebrow">Admin</span>
            <h1 class="db-hero-h1">Settings</h1>
            <p class="db-hero-sub">Configure your hotel management system.</p>
        </div>
    </div>

    <div class="settings-container">
        <div class="settings-section">
            <h2 class="settings-title">General Settings</h2>
            <p class="settings-desc">Configure basic hotel information and preferences.</p>
            
            <div class="settings-card">
                <div class="setting-item">
                    <label class="setting-label">Hotel Name</label>
                    <input type="text" class="setting-input" value="InnKeep Hotel" readonly>
                </div>
                <div class="setting-item">
                    <label class="setting-label">Contact Email</label>
                    <input type="email" class="setting-input" value="info@innkeep.com" readonly>
                </div>
                <div class="setting-item">
                    <label class="setting-label">Phone Number</label>
                    <input type="tel" class="setting-input" value="+1 234 567 890" readonly>
                </div>
            </div>
        </div>

        <div class="settings-section">
            <h2 class="settings-title">Booking Settings</h2>
            <p class="settings-desc">Configure booking-related preferences.</p>
            
            <div class="settings-card">
                <div class="setting-item">
                    <label class="setting-label">Default Check-in Time</label>
                    <input type="time" class="setting-input" value="14:00" readonly>
                </div>
                <div class="setting-item">
                    <label class="setting-label">Default Check-out Time</label>
                    <input type="time" class="setting-input" value="11:00" readonly>
                </div>
                <div class="setting-item">
                    <label class="setting-label">Cancellation Policy</label>
                    <select class="setting-input" disabled>
                        <option>24 hours before check-in</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="settings-section">
            <h2 class="settings-title">System Information</h2>
            <p class="settings-desc">View system details and version information.</p>
            
            <div class="settings-card">
                <div class="setting-item">
                    <label class="setting-label">Laravel Version</label>
                    <div class="setting-value">{{ app()->version() }}</div>
                </div>
                <div class="setting-item">
                    <label class="setting-label">PHP Version</label>
                    <div class="setting-value">{{ PHP_VERSION }}</div>
                </div>
                <div class="setting-item">
                    <label class="setting-label">Environment</label>
                    <div class="setting-value">{{ app()->environment() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.admin-page {
    max-width: 1000px;
    margin: 0 auto;
    padding: 24px;
}
.settings-container {
    display: grid;
    gap: 32px;
}
.settings-section {
    background: var(--bg-primary);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    padding: 32px;
}
.settings-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    color: var(--text-primary);
    margin-bottom: 8px;
}
.settings-desc {
    color: var(--text-secondary);
    margin-bottom: 24px;
}
.settings-card {
    display: grid;
    gap: 20px;
}
.setting-item {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.setting-label {
    font-size: .85rem;
    font-weight: 600;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: .05em;
}
.setting-input {
    padding: 12px 16px;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    font-size: .95rem;
    color: var(--text-primary);
    background: var(--bg-tertiary);
}
.setting-value {
    padding: 12px 16px;
    background: var(--bg-tertiary);
    border-radius: var(--radius);
    color: var(--text-primary);
    font-family: 'JetBrains Mono', monospace;
}
</style>
@endsection
