@if(session('success') || session('error') || session('status') || session('message'))
    @php
        // Normalize message types
        $msg = session('success') ?? session('status') ?? session('message') ?? session('error');
        $type = session('success') ? 'success' : (session('error') ? 'error' : (session('status') ? 'success' : 'info'));
    @endphp

    <div id="flash-message" class="flash-popup flash-{{ $type }}" role="status" aria-live="polite">
        <div class="flash-body">
            <div class="flash-content">{!! nl2br(e($msg)) !!}</div>
            <button type="button" class="flash-close" aria-label="Close">&times;</button>
        </div>
    </div>
@endif
