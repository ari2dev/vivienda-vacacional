import { bookedNights } from '../../lib/calendario.mjs';

export const config = { path: '/api/ocupadas' };

// Solo lee los días ocupados de Booking. Netlify guarda la respuesta 15 minutos
// y, si Booking falla, sigue usando la última buena durante un día.
export default async () => {
    try {
        const response = await fetch(process.env.BOOKING_ICAL_URL.trim(), { signal: AbortSignal.timeout(8000) });
        if (!response.ok) throw new Error(`Booking ha respondido ${response.status}.`);
        const noches = bookedNights(await response.text(), new Date().toISOString().slice(0, 10));

        return Response.json({ noches }, {
            headers: {
                'Cache-Control': 'public, max-age=300',
                'Netlify-CDN-Cache-Control': 'public, durable, max-age=900, stale-while-revalidate=86400, stale-if-error=86400',
            },
        });
    } catch (error) {
        // El enlace es privado: solo se registra el tipo de error.
        console.warn('No se pudo leer el calendario de Booking:', error.name);

        return Response.json({ error: 'no-disponible' }, { status: 503, headers: { 'Cache-Control': 'no-store' } });
    }
};
