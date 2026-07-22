<div id="innkeep-flash-container" style="position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:10px;max-width:400px;width:100%;pointer-events:none;">
@if(session('success'))
    <div class="innkeep-toast" style="pointer-events:auto;display:flex;align-items:flex-start;gap:12px;padding:14px 16px;background:#F0FDF4;border:1px solid #BBF7D0;border-left:4px solid #059669;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.08);font-family:'Inter',sans-serif;animation:innkeep-slide-in .35s cubic-bezier(.16,1,.3,1) forwards;">
        <div style="width:28px;height:28px;border-radius:50%;background:#059669;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="fa-solid fa-check" style="color:#fff;font-size:12px;"></i>
        </div>
        <div style="flex:1;min-width:0;">
            <p style="margin:0;font-size:13px;font-weight:600;color:#065F46;line-height:1.4;">{{ session('success') }}</p>
        </div>
        <button onclick="innkeepDismiss(this)" aria-label="Dismiss" style="width:24px;height:24px;border:none;background:transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#059669;border-radius:6px;flex-shrink:0;transition:background .15s;">
            <i class="fa-solid fa-xmark" style="font-size:13px;"></i>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="innkeep-toast" style="pointer-events:auto;display:flex;align-items:flex-start;gap:12px;padding:14px 16px;background:#FEF2F2;border:1px solid #FECACA;border-left:4px solid #DC2626;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.08);font-family:'Inter',sans-serif;animation:innkeep-slide-in .35s cubic-bezier(.16,1,.3,1) forwards;">
        <div style="width:28px;height:28px;border-radius:50%;background:#DC2626;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="fa-solid fa-xmark" style="color:#fff;font-size:13px;"></i>
        </div>
        <div style="flex:1;min-width:0;">
            <p style="margin:0;font-size:13px;font-weight:600;color:#991B1B;line-height:1.4;">{{ session('error') }}</p>
        </div>
        <button onclick="innkeepDismiss(this)" aria-label="Dismiss" style="width:24px;height:24px;border:none;background:transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#DC2626;border-radius:6px;flex-shrink:0;transition:background .15s;">
            <i class="fa-solid fa-xmark" style="font-size:13px;"></i>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="innkeep-toast" style="pointer-events:auto;display:flex;align-items:flex-start;gap:12px;padding:14px 16px;background:#FEF2F2;border:1px solid #FECACA;border-left:4px solid #DC2626;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.08);font-family:'Inter',sans-serif;animation:innkeep-slide-in .35s cubic-bezier(.16,1,.3,1) forwards;">
        <div style="width:28px;height:28px;border-radius:50%;background:#DC2626;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="fa-solid fa-triangle-exclamation" style="color:#fff;font-size:12px;"></i>
        </div>
        <div style="flex:1;min-width:0;">
            <p style="margin:0 0 4px;font-size:13px;font-weight:600;color:#991B1B;line-height:1.4;">Validation Error</p>
            <ul style="margin:0;padding-left:16px;">
                @foreach($errors->all() as $error)
                    <li style="font-size:12px;color:#991B1B;line-height:1.5;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button onclick="innkeepDismiss(this)" aria-label="Dismiss" style="width:24px;height:24px;border:none;background:transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#DC2626;border-radius:6px;flex-shrink:0;transition:background .15s;">
            <i class="fa-solid fa-xmark" style="font-size:13px;"></i>
        </button>
    </div>
@endif
</div>

<style>
@keyframes innkeep-slide-in {
    from { opacity: 0; transform: translateX(60px); }
    to { opacity: 1; transform: translateX(0); }
}
@keyframes innkeep-slide-out {
    from { opacity: 1; transform: translateX(0); max-height:300px;margin-bottom:0; }
    to { opacity: 0; transform: translateX(60px); max-height:0;margin-bottom:-10px;padding-top:0;padding-bottom:0;border-width:0; }
}
</style>

<script>
(function() {
    window.innkeepDismiss = function(btn) {
        var el = btn.closest('.innkeep-toast');
        if (el && !el.dataset.dismissing) {
            el.dataset.dismissing = '1';
            el.style.animation = 'innkeep-slide-out .3s cubic-bezier(.16,1,.3,1) forwards';
            el.addEventListener('animationend', function() { el.remove(); });
        }
    };

    var container = document.getElementById('innkeep-flash-container');
    if (!container) return;

    container.querySelectorAll('.innkeep-toast').forEach(function(el, i) {
        var isSuccess = el.style.borderLeftColor === 'rgb(5, 150, 105)';
        var delay = isSuccess ? 5000 : 8000;
        setTimeout(function() {
            if (el && !el.dataset.dismissing) {
                el.dataset.dismissing = '1';
                el.style.animation = 'innkeep-slide-out .3s cubic-bezier(.16,1,.3,1) forwards';
                el.addEventListener('animationend', function() { el.remove(); });
            }
        }, delay + (i * 150));
    });
})();
</script>
