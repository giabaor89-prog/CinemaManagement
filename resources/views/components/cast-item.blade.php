@props(['actor'])

<div class="group text-center cursor-default">
    <div class="aspect-square rounded-2xl overflow-hidden mb-3
                border border-white/8
                transition-all duration-300
                group-hover:border-[rgba(232,184,75,.5)]
                group-hover:shadow-[0_4px_20px_rgba(0,0,0,.6)]">
        <img src="{{ $actor['img'] }}"
             alt="{{ $actor['name'] }}"
             class="w-full h-full object-cover
                    transition-transform duration-400 group-hover:scale-110"
             loading="lazy"
             onerror="this.parentElement.innerHTML=
                 '<div class=\'w-full h-full bg-white/5 flex items-center
                  justify-center text-white/20 text-2xl\'>?</div>'">
    </div>
    <div class="text-xs font-semibold text-white/85 leading-tight mb-0.5 truncate px-1">
        {{ $actor['name'] }}
    </div>
    <div class="text-xs text-white/35 truncate px-1">
        {{ $actor['role'] }}
    </div>
</div>