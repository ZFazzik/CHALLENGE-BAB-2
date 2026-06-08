@props(['title'])

<div class="card border-0 shadow-sm h-100 rounded-4">

    <div class="card-header bg-white border-0 fw-bold fs-5">
        {{ $title }}
    </div>

    <div class="card-body">
        {{ $slot }}
    </div>

</div>
