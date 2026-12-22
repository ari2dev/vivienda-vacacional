import assert from 'node:assert/strict';
import test from 'node:test';
import { bookedNights } from './calendario.mjs';

const calendar = (...events) => `BEGIN:VCALENDAR\r\n${events.map((event) => `BEGIN:VEVENT\r\n${event}\r\nEND:VEVENT\r\n`).join('')}END:VCALENDAR\r\n`;

test('bloquea la estancia y una noche antes y después, desde hoy', () => {
    const text = calendar('DTSTART;VALUE=DATE:20270228\r\nDTEND;VALUE=DATE:20270302', 'DTSTART;VALUE=DATE:20260101\r\nDTEND;VALUE=DATE:20260105');
    assert.deepEqual(bookedNights(text, '2027-01-01'), ['2027-02-27', '2027-02-28', '2027-03-01', '2027-03-02']);
});

test('sin fecha de salida ocupa una noche y lo cancelado no cuenta', () => {
    const text = calendar('DTSTART;VALUE=DATE:20270511', 'STATUS:CANCELLED\r\nDTSTART;VALUE=DATE:20270601\r\nDTEND;VALUE=DATE:20270603');
    assert.deepEqual(bookedNights(text, '2027-01-01'), ['2027-05-10', '2027-05-11', '2027-05-12']);
});

test('la noche libre tras una salida de hoy también se bloquea', () => {
    const text = calendar('DTSTART;VALUE=DATE:20270105\r\nDTEND;VALUE=DATE:20270108');
    assert.deepEqual(bookedNights(text, '2027-01-08'), ['2027-01-08']);
});

test('una respuesta que no es un calendario se rechaza', () => {
    assert.throws(() => bookedNights('<html>Login</html>', '2027-01-01'));
});
