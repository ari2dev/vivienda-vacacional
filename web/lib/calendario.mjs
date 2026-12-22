const DAY = 864e5;
const toKey = (time) => new Date(time).toISOString().slice(0, 10);
const toTime = (date) => Date.UTC(Number(date.slice(0, 4)), Number(date.slice(4, 6)) - 1, Number(date.slice(6, 8)));

/** Noches ocupadas de un calendario iCal. El día de salida queda libre. */
export function bookedNights(calendar, today) {
    if (!calendar.includes('BEGIN:VCALENDAR') || !calendar.includes('END:VCALENDAR')) {
        throw new Error('La respuesta no es un calendario iCal.');
    }

    const nights = new Set();
    const unfolded = calendar.replace(/\r?\n[ \t]/g, '');

    for (const [, event] of unfolded.matchAll(/BEGIN:VEVENT([\s\S]*?)END:VEVENT/g)) {
        if (/^STATUS:CANCELLED/im.test(event)) continue;

        const start = event.match(/^DTSTART[^:\r\n]*:(\d{8})/m);
        const end = event.match(/^DTEND[^:\r\n]*:(\d{8})/m);
        if (!start) throw new Error('Hay un evento sin fecha de inicio.');

        let night = toTime(start[1]);
        const checkOut = end ? toTime(end[1]) : night;
        do {
            if (toKey(night) >= today) nights.add(toKey(night));
            night += DAY;
        } while (night < checkOut);
    }

    return [...nights].sort();
}
