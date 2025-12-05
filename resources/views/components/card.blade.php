@props(['highlight' => false])

<div @class(['highlight' => $highlight , 'card']) ">
    <div class="card-header">
        {{ $header }}
    </div>
    <div class="card-body">
        {{ $slot }}
    </div>
    <a {{ $attributes }} class="btn">View Details</a>
</div>