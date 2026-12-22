import assert from 'node:assert/strict';
import test from 'node:test';
import { bookedNights } from './calendario.mjs';

const calendar = (...events) => `BEGIN:VCALENDAR\r\n${events.map((event) => `BEGIN:VEVENT\r\n${event}\r\nEND:VEVENT\r\n`).join('')}END:VCALENDAR\r\n`;

test('las noches van de la entrada a la víspera de la salida, desde hoy', () => {
    const text = calendar('DTSTART;VALUE=DATE:20270228\r\nDTEND;VALUE=DATE:20270302', 'DTSTART;VALUE=DATE:20260101\r\nDTEND;VALUE=DATE:20260105');
    assert.deepEqual(bookedNights(text, '2027-01-01'), ['2027-02-28', '2027-03-01']);
});

test('sin fecha de salida ocupa una noche y lo cancelado no cuenta', () => {
    const text = calendar('DTSTART;VALUE=DATE:20270511', 'STATUS:CANCELLED\r\nDTSTART;VALUE=DATE:20270601\r\nDTEND;VALUE=DATE:20270603');
    assert.deepEqual(bookedNights(text, '2027-01-01'), ['2027-05-11']);
});

test('una respuesta que no es un calendario se rechaza', () => {
    assert.throws(() => bookedNights('<html>Login</html>', '2027-01-01'));
});
