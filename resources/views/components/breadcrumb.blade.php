@props(['crumbs' => [], 'class' => ''])

@if(!empty($crumbs))
    <nav aria-label="Breadcrumb" class="{{ $class }}">
        <ol class="flex flex-wrap items-center gap-2 text-xs">
            @foreach($crumbs as $idx => $bc)
                @if($idx > 0)
                    <span class="opacity-60">/</span>
                @endif
                <li>
                    @if($idx < count($crumbs) - 1)
                        <a href="{{ $bc['url'] }}" class="hover:underline transition-colors">{{ $bc['name'] }}</a>
                    @else
                        <span class="font-bold opacity-90">{{ $bc['name'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
