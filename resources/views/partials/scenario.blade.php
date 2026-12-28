@php $t = \App\Models\Scenario::TYPES[$scenario->type]; @endphp

<div class="mb-2">
    <span class="badge text-bg-dark">{{ $t['label'] }}</span>
</div>

@if ($scenario->type === 'sms')
    <div class="phone">
        <div class="text-white-50 small mb-2">From: {{ $scenario->sender ?: 'Unknown number' }}</div>
        <div class="bubble">{{ $scenario->content }}</div>
    </div>

@elseif($scenario->type === 'email')
    <div class="mail p-3">
        <div class="small text-muted">From: <strong>{{ $scenario->sender }}</strong></div>
        <div class="fw-bold border-bottom pb-2 mb-2">{{ $scenario->title }}</div>
        <div>{!! nl2br(e($scenario->content)) !!}</div>
    </div>

@elseif($scenario->type === 'website')
    <div class="browser">
        <div class="bar">{{ $scenario->url }}</div>
        <div class="p-4">
            <h5>{{ $scenario->title }}</h5>
            <p class="mb-0">{!! nl2br(e($scenario->content)) !!}</p>
        </div>
    </div>

@else
    <div class="call">
        <div class="small text-white-50 mb-2">Incoming call {{ $scenario->sender ? '- ' . $scenario->sender : '' }}</div>
        <div class="fst-italic">“{{ $scenario->content }}”</div>
    </div>

@endif
