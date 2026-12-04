@props(['user' => null, 'size' => 32, 'avatar' => null])

@php
    $u = $user ?? auth()->user();
    $avatarKey = $avatar ?? ($u->avatar ?? null);
    $idx = null;
    if ($avatarKey && str_starts_with($avatarKey, 'avatar_')) {
        $n = (int) substr($avatarKey, 7);
        if ($n >= 0 && $n < 40) {
            $idx = $n;
        }
    }
    $initials = $u
        ? strtoupper(substr($u->nombre ?? 'U', 0, 1) . substr($u->apellido ?? '', 0, 1))
        : 'U';
@endphp

@if ($idx !== null)
    <img src="{{ asset('img/avatars/avatar_' . $idx . '.png') }}"
         alt="Avatar"
         {{ $attributes->merge(['class' => 'rounded-circle object-cover flex-shrink-0']) }}
         style="width:{{ $size }}px;height:{{ $size }}px;display:inline-block;object-fit:cover;" />
@else
    <span {{ $attributes->merge(['class' => 'd-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-bold flex-shrink-0']) }}
          style="width:{{ $size }}px;height:{{ $size }}px;font-size:{{ max(11, round($size * 0.4)) }}px;">
        {{ $initials }}
    </span>
@endif
