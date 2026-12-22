import { ocupadas } from './lib/ocupadas.mjs';

/** Entrega solo el trozo pedido del vídeo: Safari en iPhone lo exige para reproducirlo. */
async function video(request, env) {
    const file = await env.ASSETS.fetch(new Request(request.url));
    const range = /^bytes=(\d*)-(\d*)$/.exec(request.headers.get('Range') ?? '');
    const headers = new Headers(file.headers);
    headers.set('Accept-Ranges', 'bytes');
    if (!file.ok || !range || (!range[1] && !range[2])) return new Response(file.body, { status: file.status, headers });

    const content = await file.arrayBuffer();
    const size = content.byteLength;
    const start = range[1] ? Number(range[1]) : Math.max(0, size - Number(range[2]));
    const end = range[1] && range[2] ? Math.min(Number(range[2]), size - 1) : size - 1;
    if (start > end) return new Response(null, { status: 416, headers: { 'Content-Range': `bytes */${size}` } });

    headers.set('Content-Range', `bytes ${start}-${end}/${size}`);
    headers.set('Content-Length', String(end - start + 1));

    return new Response(content.slice(start, end + 1), { status: 206, headers });
}

// Cloudflare sirve la web de web/sitio y solo llama a este archivo para /api/* y el vídeo.
export default {
    async fetch(request, env) {
        const { pathname } = new URL(request.url);
        if (pathname === '/images/web/recorrido.mp4') return video(request, env);
        if (pathname !== '/api/ocupadas') return new Response('No encontrado', { status: 404 });

        // Guarda 15 minutos la respuesta de Booking, pero nunca sus errores.
        return ocupadas(env.BOOKING_ICAL_URL, { cf: { cacheTtlByStatus: { '200-299': 900, '300-599': -1 } } });
    },
};
