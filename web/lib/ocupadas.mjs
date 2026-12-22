import { bookedNights } from './calendario.mjs';

// Solo lee los días ocupados de Booking. El alojamiento guarda la respuesta
// 15 minutos para no consultar Booking en cada visita.
export async function ocupadas(enlace = process.env.BOOKING_ICAL_URL, opciones = {}) {
    try {
        const response = await fetch(enlace.trim(), { ...opciones, signal: AbortSignal.timeout(8000) });
        if (!response.ok) throw new Error(`Booking ha respondido ${response.status}.`);
        const noches = bookedNights(await response.text(), new Date().toISOString().slice(0, 10));

        return Response.json({ noches }, {
            headers: {
                'Cache-Control': 'public, max-age=300',
                'Netlify-CDN-Cache-Control': 'public, durable, max-age=900, stale-while-revalidate=86400, stale-if-error=86400',
                'Vercel-CDN-Cache-Control': 'public, max-age=900, stale-while-revalidate=86400, stale-if-error=86400',
            },
        });
    } catch (error) {
        // El enlace es privado: solo se registra el tipo de error.
        console.warn('No se pudo leer el calendario de Booking:', error.name);

        return Response.json({ error: 'no-disponible' }, { status: 503, headers: { 'Cache-Control': 'no-store' } });
    }
}
