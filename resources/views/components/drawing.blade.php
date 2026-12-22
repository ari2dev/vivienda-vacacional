@props(['name'])

{{-- Dibujos provisionales de las novedades hasta tener sus fotos. --}}
<svg viewBox="0 0 800 800" preserveAspectRatio="xMidYMax slice" aria-hidden="true" {{ $attributes }}>
    @switch($name)
        @case('barbacoa')
            <circle cx="590" cy="330" r="105" fill="#f0ae1f" />
            <path d="M-600 470h2000v330H-600z" fill="#7d2a1c" />
            <path d="M190 505h420v295H190z" fill="#f3e4d6" /><path d="M540 505h70v295h-70z" fill="#d9bfa9" />
            <path d="M300 640q100-90 200 0v160H300z" fill="#2b1519" />
            <path d="M165 380h70v125h-70zM565 380h70v125h-70z" fill="#a83a20" />
            <path d="M165 420h70M165 462h70M565 420h70M565 462h70" stroke="#f3c7a4" stroke-width="5" />
            <path d="M150 500h500v34H150z" fill="#2b1519" />
            <path d="M262 500c-24-54 28-66 20-112 42 28 38 62 58 72 4-34 34-52 28-94 52 40 38 78 62 98 6-24 22-32 22-58 40 38 32 66 24 94z" fill="#f0ae1f" />
            <path d="M320 500c-8-30 20-38 20-62 26 20 24 40 40 62zM410 500c-2-22 16-28 18-46 18 18 16 32 14 46z" fill="#fff0c2" />
            <path d="M225 424h350M260 414v20M310 414v20M360 414v20M410 414v20M460 414v20M510 414v20" stroke="#2b1519" stroke-width="9" stroke-linecap="round" />
            @break
        @case('nevera')
            <path d="M-600 700h2000v100H-600z" fill="#8a5a3c" />
            <ellipse cx="420" cy="706" rx="230" ry="16" fill="#5d3a26" />
            <rect x="240" y="250" width="320" height="450" rx="26" fill="#fff" />
            <path d="M500 250h34a26 26 0 0 1 26 26v398a26 26 0 0 1-26 26h-34z" fill="#d5e6e3" />
            <path d="M240 392h320" stroke="#2b1519" stroke-width="6" />
            <path d="M276 312v50M276 424v96" stroke="#2b1519" stroke-width="14" stroke-linecap="round" />
            <path d="M390 292h76v60h-76z" fill="#1f7fb0" /><path d="M390 330q38-22 76 0v22h-76z" fill="#f0ae1f" />
            <circle cx="428" cy="290" r="8" fill="#cf4a24" />
            <path d="M330 250v-62q0-10 8-18v-32h26v32q8 8 8 18v62z" fill="#637a3a" /><path d="M330 204h42v26h-42z" fill="#fff" />
            <circle cx="440" cy="222" r="29" fill="#f0ae1f" /><circle cx="492" cy="226" r="25" fill="#cf4a24" />
            @break
        @case('aparcamiento')
            <path d="M-600 480h2000v110H-600z" fill="#14577d" />
            <path d="M-600 580h2000v220H-600z" fill="#d9a766" />
            <path d="M-600 530h2000M-600 562h2000" stroke="#fff" stroke-width="12" />
            <path d="M40 510v80M150 510v80M260 510v80M650 510v80M760 510v80M-70 510v80M870 510v80" stroke="#fff" stroke-width="14" />
            <path d="M618 300v380" stroke="#2b1519" stroke-width="16" /><rect x="548" y="250" width="140" height="140" rx="20" fill="#fff" />
            <path d="M598 362v-86h28a27 27 0 0 1 0 54h-28" fill="none" stroke="#1f7fb0" stroke-width="18" />
            <ellipse cx="330" cy="722" rx="260" ry="15" fill="#a87840" />
            <path d="M90 690v-70q0-32 36-38l66-10 62-76q14-16 38-16h112q22 0 36 16l58 74 58 12q34 8 34 42v66z" fill="#f0ae1f" />
            <path d="M90 650h500v40H90z" fill="#c98a0d" />
            <path d="M226 570l48-58q8-8 20-8h36v66zM350 504h50q12 0 20 9l42 57H350z" fill="#dff4ff" />
            <circle cx="200" cy="690" r="46" fill="#2b1519" /><circle cx="482" cy="690" r="46" fill="#2b1519" /><circle cx="200" cy="690" r="18" fill="#fff" /><circle cx="482" cy="690" r="18" fill="#fff" />
            <path d="M566 616h24v24h-24z" fill="#fff" />
            @break
    @endswitch
</svg>
