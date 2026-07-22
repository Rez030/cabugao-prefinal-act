<div class="wiz-stepper">
    <div class="wiz-stepper-inner">
        @foreach($steps as $num => $step)
            <div class="wiz-stepper-step {{ $step['done'] ? 'done' : '' }} {{ $step['active'] ? 'active' : '' }}">
                <div class="wiz-stepper-indicator">
                    @if($step['done'])
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    @else
                        <span>{{ $num }}</span>
                    @endif
                </div>
                <div class="wiz-stepper-text">
                    <span class="wiz-stepper-num">Step {{ $num }}</span>
                    <span class="wiz-stepper-label">{{ $step['label'] }}</span>
                </div>
            </div>
            @if(!$loop->last)
                <div class="wiz-stepper-connector {{ $step['done'] ? 'done' : '' }}"></div>
            @endif
        @endforeach
    </div>
</div>
