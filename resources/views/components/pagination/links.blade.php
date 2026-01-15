@props(['links'])
<ul class="flex items-center -space-x-px h-8 text-sm pagination-links">
    <li>
        <a href="@if ($links && $links->previousPageUrl()) {{ $links->previousPageUrl() }}@else javascript:void(0) @endif"
            class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-e-0 border-gray-300 rounded-s-lg hover:bg-gray-100 hover:text-gray-700">
            <span class="sr-only">Previous</span>
            <svg class="w-2.5 h-2.5 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 6 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5 1 1 5l4 4" />
            </svg>
        </a>
    </li>

    <!-- Numeric pagination links -->
    @if($links)
    @for ($i = 1; $i <= $links->lastPage(); $i++)
        <li>
            @if ($links->currentPage() == $i)
            <a href="{{ $links->url($i) }}"
                class="flex items-center justify-center px-3 h-8 leading-tight text-white hover:text-white bg-primary">{{ $i }}</a>
            @else
            <a href="{{ $links->url($i) }}"
                class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">{{ $i }}</a>
            @endif
        </li>
    @endfor
    @endif

    <li>
        <a href="@if ($links && $links->nextPageUrl()) {{ $links->nextPageUrl() }} @else javascript:void(0) @endif"
            class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 rounded-e-lg hover:bg-gray-100 hover:text-gray-700">
            <span class="sr-only">Next</span>
            <svg class="w-2.5 h-2.5 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                fill="none" viewBox="0 0 6 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="m1 9 4-4-4-4" />
            </svg>
        </a>
    </li>
</ul>
