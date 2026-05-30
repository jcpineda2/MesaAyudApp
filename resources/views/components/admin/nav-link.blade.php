@props([
    'href' => '#',
    'active' => false,
])

<a
    href="{{ $href }}"
    @class([
        'group flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-bold transition',
        'bg-slate-900 text-white shadow-sm' => $active,
        'text-slate-600 hover:bg-slate-100 hover:text-slate-950' => ! $active,
    ])
>
    <span
        @class([
            'h-2.5 w-2.5 rounded-full',
            'bg-white' => $active,
            'bg-slate-300 group-hover:bg-slate-500' => ! $active,
        ])
    ></span>

    <span>
        {{ $slot }}
    </span>
</a>
