@props([
    'href' => '#',
    'active' => false,
])

<a
    href="{{ $href }}"
    @class([
        'group flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-bold transition duration-200',
        'bg-slate-950 text-white shadow-sm shadow-slate-950/10' => $active,
        'text-slate-600 hover:bg-slate-100 hover:text-slate-950' => ! $active,
    ])
>
    <span
        @class([
            'grid h-7 w-7 shrink-0 place-items-center rounded-xl transition',
            'bg-white/15 text-white' => $active,
            'bg-slate-100 text-slate-400 group-hover:bg-white group-hover:text-blue-600' => ! $active,
        ])
    >
        <span @class([
            'h-2 w-2 rounded-full',
            'bg-white' => $active,
            'bg-current' => ! $active,
        ])></span>
    </span>

    <span class="truncate">
        {{ $slot }}
    </span>
</a>
