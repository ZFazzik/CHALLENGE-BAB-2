@props(['items'])

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">

        @foreach ($items as $item)

            <li class="breadcrumb-item">
                <a href="{{ $item['url'] }}">
                    {{ $item['label'] }}
                </a>
            </li>

        @endforeach

    </ol>
</nav>
