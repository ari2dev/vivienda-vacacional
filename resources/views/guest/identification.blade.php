<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Datos de huéspedes · Villa con espectaculares vistas</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('villa-mark.svg') }}">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f1ea] text-[#192522]">
<main class="mx-auto max-w-xl px-6 py-12 md:py-20">
    <a class="font-mono text-xs uppercase tracking-widest" href="/">← Villa con espectaculares vistas</a>
    <div class="mt-12 border-t border-[#19252233] pt-8">
        <p class="font-mono text-xs uppercase tracking-widest text-[#637164]">Formulario de llegada</p>
        <h1 class="mt-6 font-serif text-5xl leading-none">Prepara tu<br><em>estancia.</em></h1>
        <p class="mt-7 leading-relaxed">Rellena los datos y sube las dos caras del DNI de todas las personas que se alojarán, del {{ optional($reservation->check_in)->format('d/m/Y') }} al {{ optional($reservation->check_out)->format('d/m/Y') }}.</p>
        @if (session('status'))<div class="mt-8 bg-[#dfe6dc] p-4 text-sm">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="mt-8 border border-red-300 bg-red-50 p-4 text-sm text-red-800"><p class="font-semibold">Revisa los datos enviados:</p><ul class="mt-2 list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('guest.store', $reservation->guest_token) }}" enctype="multipart/form-data" class="mt-10 space-y-6" data-guest-questionnaire>@csrf
            <fieldset><legend class="font-mono text-xs uppercase tracking-widest">¿Cuántas personas se alojarán?</legend><div class="mt-3 grid grid-cols-2 gap-3"><label class="cursor-pointer border border-[#19252255] p-4"><input type="radio" name="guest_count" value="1" checked data-guest-count> <span class="ml-2 text-sm">Una persona</span></label><label class="cursor-pointer border border-[#19252255] p-4"><input type="radio" name="guest_count" value="2" data-guest-count> <span class="ml-2 text-sm">Dos personas</span></label></div></fieldset>
            <div class="guest-form-block border-t border-[#19252233] pt-6"><p class="font-mono text-xs uppercase tracking-widest text-[#637164]">Huésped 1</p><div class="mt-4 space-y-4"><input name="guests[1][full_name]" required placeholder="Nombre completo" class="w-full border-0 border-b border-[#19252255] bg-transparent px-0 py-3 focus:border-[#192522] focus:ring-0"><input name="guests[1][email]" required type="email" placeholder="Email" class="w-full border-0 border-b border-[#19252255] bg-transparent px-0 py-3 focus:border-[#192522] focus:ring-0"><input name="guests[1][dni]" required placeholder="DNI / documento de identidad" class="w-full border-0 border-b border-[#19252255] bg-transparent px-0 py-3 focus:border-[#192522] focus:ring-0"><label class="block font-mono text-xs uppercase tracking-widest">DNI delantero<input name="guests[1][dni_photo_front]" type="file" accept="image/jpeg,image/png,image/webp" capture="environment" required class="mt-2 block w-full border border-[#19252255] bg-transparent px-3 py-3 text-sm"></label><label class="block font-mono text-xs uppercase tracking-widest">DNI trasero<input name="guests[1][dni_photo_back]" type="file" accept="image/jpeg,image/png,image/webp" capture="environment" required class="mt-2 block w-full border border-[#19252255] bg-transparent px-3 py-3 text-sm"></label></div></div>
            <div class="guest-form-block hidden border-t border-[#19252233] pt-6" data-second-guest><p class="font-mono text-xs uppercase tracking-widest text-[#637164]">Huésped 2</p><div class="mt-4 space-y-4"><input name="guests[2][full_name]" data-second-field placeholder="Nombre completo" class="w-full border-0 border-b border-[#19252255] bg-transparent px-0 py-3 focus:border-[#192522] focus:ring-0"><input name="guests[2][email]" data-second-field type="email" placeholder="Email" class="w-full border-0 border-b border-[#19252255] bg-transparent px-0 py-3 focus:border-[#192522] focus:ring-0"><input name="guests[2][dni]" data-second-field placeholder="DNI / documento de identidad" class="w-full border-0 border-b border-[#19252255] bg-transparent px-0 py-3 focus:border-[#192522] focus:ring-0"><label class="block font-mono text-xs uppercase tracking-widest">DNI delantero<input name="guests[2][dni_photo_front]" data-second-field type="file" accept="image/jpeg,image/png,image/webp" capture="environment" class="mt-2 block w-full border border-[#19252255] bg-transparent px-3 py-3 text-sm"></label><label class="block font-mono text-xs uppercase tracking-widest">DNI trasero<input name="guests[2][dni_photo_back]" data-second-field type="file" accept="image/jpeg,image/png,image/webp" capture="environment" class="mt-2 block w-full border border-[#19252255] bg-transparent px-3 py-3 text-sm"></label></div></div>
            <button class="mt-2 bg-[#192522] px-6 py-4 font-mono text-xs uppercase tracking-widest text-white">Enviar datos y documentación <span aria-hidden="true">↗</span></button>
        </form>
        <p class="mt-8 text-xs leading-relaxed text-gray-500">Los datos y fotografías se almacenan de forma privada y solo los consulta el administrador de la villa.</p>
    </div>
</main>
</body>
</html>
