@props(['user', 'size' => 40])
@if($user->photo_url)
    <x-image class="avatar" :src="$user->photo_url" alt="Foto de {{ $user->name }}" fallback="avatar" style="--avatar-size:{{ $size }}px" loading="lazy" />
@else
    <span class="avatar avatar-initial" role="img" aria-label="Inicial de {{ $user->name }}" style="--avatar-size:{{ $size }}px">
        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
    </span>
@endif