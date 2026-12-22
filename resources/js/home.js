const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
const clamp = (value, min = 0, max = 1) => Math.min(max, Math.max(min, value));
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- Cabecera y portada ---------- */

const top = $('[data-top]');
const burger = $('[data-burger]');
const toggleMenu = (open) => {
    top.classList.toggle('open', open);
    burger.setAttribute('aria-expanded', open);
};

burger.addEventListener('click', () => toggleMenu(!top.classList.contains('open')));
$('#menu').addEventListener('click', () => toggleMenu(false));
document.addEventListener('keydown', (event) => { if (event.key === 'Escape') toggleMenu(false); });

const windowSection = $('[data-window]');
const room = $('.room', windowSection);
const title = $('.window-title', windowSection);
const ending = $('.window-end', windowSection);
const outside = $('.outside', windowSection);

const renderWindow = () => {
    const progress = clamp(scrollY / (windowSection.offsetHeight - innerHeight));
    const zoom = clamp(progress / 0.72);
    const fade = clamp((progress - 0.5) / 0.2);
    const end = clamp((progress - 0.68) / 0.12);

    // Con movimiento reducido no hay zoom, solo un fundido.
    room.style.transform = reducedMotion ? 'none' : `scale(${1 + 3.4 * zoom ** 2.2})`;
    room.style.opacity = 1 - fade;
    room.style.visibility = fade === 1 ? 'hidden' : 'visible';
    outside.style.transform = reducedMotion ? 'none' : `scale(${1.18 - 0.18 * clamp((progress - 0.45) / 0.55)})`;
    title.style.opacity = 1 - clamp(progress / 0.22);
    title.style.transform = reducedMotion ? 'none' : `translateY(${progress * 160}px)`;
    ending.style.opacity = end;
    ending.style.visibility = end > 0 ? 'visible' : 'hidden';
    top.classList.toggle('solid', scrollY > windowSection.offsetHeight - 80);
};

let frame = 0;
const queueWindow = () => {
    frame ||= requestAnimationFrame(() => { frame = 0; renderWindow(); });
};
addEventListener('scroll', queueWindow, { passive: true });
addEventListener('resize', queueWindow);
renderWindow();

/* ---------- Novedades ---------- */

const panels = $$('.panel');
const openPanel = (panel) => panels.forEach((item) => item.setAttribute('aria-expanded', item === panel));

panels.forEach((panel) => {
    panel.addEventListener('click', () => openPanel(panel));
    panel.addEventListener('focus', () => openPanel(panel));
    panel.addEventListener('pointerenter', (event) => { if (event.pointerType === 'mouse') openPanel(panel); });
});

/* ---------- Recorrido en vídeo ---------- */

const video = $('[data-tour]');
const sound = $('[data-sound]');
const chapters = $$('[data-chapters] button').map((button) => ({ button, start: Number(button.dataset.time) }));
let pausedByUser = false;
let pausedByScroll = false;
let localCopy = null;

const canSeekTo = (time) => Array.from({ length: video.seekable.length })
    .some((_, index) => time >= video.seekable.start(index) && time <= video.seekable.end(index));

const metadata = () => new Promise((resolve) => {
    if (video.readyState >= 1) return resolve();
    video.addEventListener('loadedmetadata', resolve, { once: true });
    video.load();
});

// Algunos servidores (como el de "php artisan serve") no permiten saltar dentro
// del vídeo. En ese caso se descarga entero una vez y se salta en local.
const seek = async (time) => {
    await metadata();
    if (!canSeekTo(time)) {
        localCopy ||= fetch(video.currentSrc).then((response) => response.blob()).then((blob) => URL.createObjectURL(blob));
        const url = await localCopy;
        if (video.src !== url) {
            video.src = url;
            await metadata();
        }
    }
    video.currentTime = time;
};

const play = () => video.play().catch(() => {});

chapters.forEach(({ button, start }) => button.addEventListener('click', async () => {
    pausedByUser = false;
    if (innerWidth <= 800) video.scrollIntoView({ block: 'center', behavior: reducedMotion ? 'auto' : 'smooth' });
    await seek(start);
    play();
}));

video.addEventListener('timeupdate', () => {
    chapters.forEach(({ button, start }, index) => {
        const end = chapters[index + 1]?.start ?? video.duration;
        const active = video.currentTime >= start - 0.05 && video.currentTime < end;
        button.toggleAttribute('aria-current', false);
        if (active) button.setAttribute('aria-current', 'true');
        button.style.setProperty('--fill', active ? clamp((video.currentTime - start) / (end - start)) : 0);
    });
});

video.addEventListener('pause', () => { if (!pausedByScroll) pausedByUser = true; });
video.addEventListener('play', () => { pausedByUser = false; });
video.addEventListener('volumechange', () => {
    sound.setAttribute('aria-pressed', !video.muted);
    sound.textContent = video.muted ? 'Activar sonido' : 'Silenciar';
});
sound.addEventListener('click', () => {
    video.muted = !video.muted;
    if (!video.muted) play();
});

new IntersectionObserver(([entry]) => {
    if (entry.isIntersecting) {
        pausedByScroll = false;
        if (!reducedMotion && !pausedByUser) play();
    } else if (!video.paused) {
        pausedByScroll = true;
        video.pause();
    }
}, { threshold: 0.35 }).observe(video);

/* ---------- Un día aquí ---------- */

const day = $('[data-day]');
const hourInput = $('#hora');
const moments = $$('[data-hour]', day).map((element) => ({ element, hour: Number(element.dataset.hour), clock: $('time', element) }));

// hora, cielo arriba, cielo abajo, mar
const skies = [
    [7, '#e58f7b', '#ffd9a0', '#4b7f98'],
    [9.5, '#7cc4ee', '#fff0cf', '#2f86ad'],
    [13, '#3f9fe6', '#cdeeff', '#1c75a8'],
    [17, '#5aa6e0', '#ffe9bd', '#23729c'],
    [19.5, '#e88a6a', '#ffcf8a', '#5a6f91'],
    [21, '#3a2b5c', '#b4627a', '#2b2c50'],
    [23.5, '#0f1230', '#2a2c57', '#0c1230'],
];
const channels = (hex) => [1, 3, 5].map((index) => parseInt(hex.slice(index, index + 2), 16));
const mix = (from, to, amount) => {
    const target = channels(to);
    return `rgb(${channels(from).map((value, index) => Math.round(value + (target[index] - value) * amount)).join(' ')})`;
};

const renderDay = () => {
    const hour = Number(hourInput.value);
    const index = clamp(skies.findIndex(([start]) => start > hour) - 1, 0, skies.length - 2);
    const [from, to] = [skies[index], skies[index + 1]];
    const amount = clamp((hour - from[0]) / (to[0] - from[0]));
    const night = clamp((hour - 20.2) / 1);
    const minutes = Math.round((hour * 60) / 5) * 5;
    const clock = `${Math.floor(minutes / 60)}:${String(minutes % 60).padStart(2, '0')}`;
    const current = moments.reduce((best, moment) => (Math.abs(moment.hour - hour) < Math.abs(best.hour - hour) ? moment : best));

    ['--sky-a', '--sky-b', '--sea-c'].forEach((name, position) => day.style.setProperty(name, mix(from[position + 1], to[position + 1], amount)));
    day.style.setProperty('--night', night);
    day.style.setProperty('--fg', hour > 20.1 ? '#ffffff' : 'var(--ink)');
    // El mar queda al este: el sol sale del agua y se pierde por encima de la casa.
    day.style.setProperty('--sun-y', `${74 - (hour - 7) * 15}%`);
    day.style.setProperty('--sun-x', `${54 + (hour - 7) * 3}%`);
    day.style.setProperty('--glint', 0.55 * clamp((12.5 - hour) / 1.5));
    hourInput.setAttribute('aria-valuetext', `${clock}, ${$('h3', current.element).textContent}`);
    moments.forEach((moment) => {
        moment.element.classList.toggle('on', moment === current);
        moment.clock.textContent = clock;
    });
};
hourInput.addEventListener('input', renderDay);
renderDay();

/* ---------- Galería ---------- */

const photos = $$('[data-photos] button');
const more = $('[data-more]');
const lightbox = $('[data-lightbox]');
const lightImage = $('[data-light-image]');
const FIRST_PHOTOS = 11;
let filter = '';
let showAll = false;
let visible = photos;
let current = 0;

const renderGallery = () => {
    const matching = photos.filter((photo) => !filter || photo.dataset.category === filter);
    const limited = !filter && !showAll && matching.length > FIRST_PHOTOS;
    visible = limited ? matching.slice(0, FIRST_PHOTOS) : matching;
    photos.forEach((photo) => {
        photo.hidden = !visible.includes(photo);
        photo.classList.toggle('wide', !filter && photo === photos[0]);
    });
    more.parentElement.hidden = !limited;
    visible = matching;
};

const showPhoto = (index) => {
    current = (index + visible.length) % visible.length;
    const image = $('img', visible[current]);
    lightImage.src = image.srcset ? image.srcset.split(', ').at(-1).split(' ')[0] : image.src;
    lightImage.alt = image.alt;
    $('[data-light-caption]').textContent = `${image.alt} (${current + 1} de ${visible.length})`;
};

$$('[data-filter]').forEach((button) => button.addEventListener('click', () => {
    filter = button.dataset.filter;
    $$('[data-filter]').forEach((item) => item.setAttribute('aria-pressed', item === button));
    renderGallery();
}));
more.addEventListener('click', () => {
    showAll = true;
    renderGallery();
    photos[FIRST_PHOTOS]?.focus({ preventScroll: true });
});
photos.forEach((photo) => photo.addEventListener('click', () => {
    showPhoto(visible.indexOf(photo));
    lightbox.showModal();
}));
$('[data-light-close]').addEventListener('click', () => lightbox.close());
$('[data-light-prev]').addEventListener('click', () => showPhoto(current - 1));
$('[data-light-next]').addEventListener('click', () => showPhoto(current + 1));
lightbox.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowLeft') showPhoto(current - 1);
    if (event.key === 'ArrowRight') showPhoto(current + 1);
});
let touchStart = null;
lightImage.addEventListener('touchstart', (event) => {
    touchStart = event.touches.length === 1 ? event.touches[0].clientX : null;
}, { passive: true });
lightImage.addEventListener('touchend', (event) => {
    if (touchStart === null) return;
    const distance = event.changedTouches[0].clientX - touchStart;
    if (Math.abs(distance) > 50) showPhoto(current + (distance < 0 ? 1 : -1));
    touchStart = null;
});
renderGallery();

/* ---------- Calendario y reserva ---------- */

const calendar = $('[data-calendar]');
const request = $('[data-request]');
const checkIn = $('#entrada');
const checkOut = $('#salida');
const guests = $('#huespedes');
const summary = $('[data-summary]');
const previousMonth = $('[data-prev]', calendar);
let booked = new Set();

const pad = (number) => String(number).padStart(2, '0');
const keyOf = (year, month, date) => `${year}-${pad(month + 1)}-${pad(date)}`;
const now = new Date();
const today = keyOf(now.getFullYear(), now.getMonth(), now.getDate());
const toUtc = (key) => new Date(`${key}T00:00:00Z`);
const nextDay = (key) => new Date(toUtc(key).getTime() + 864e5).toISOString().slice(0, 10);
const nightsBetween = (from, to) => Math.round((toUtc(to) - toUtc(from)) / 864e5);
const format = (key, options) => new Intl.DateTimeFormat('es-ES', { timeZone: 'UTC', ...options }).format(toUtc(key));
const isFree = (from, to) => {
    for (let night = from; night < to; night = nextDay(night)) if (booked.has(night)) return false;
    return true;
};
const canStart = (key) => key >= today && !booked.has(key);
const canEnd = (key) => checkIn.value && !checkOut.value && key > checkIn.value && isFree(checkIn.value, key);

checkIn.min = today;
checkOut.min = nextDay(today);

let shown = new Date(now.getFullYear(), now.getMonth(), 1);

// WhatsApp y email se abren con las fechas ya escritas.
const renderContact = (hasDates) => {
    const people = guests.value === '1' ? '1 persona' : '2 personas';
    const long = { day: 'numeric', month: 'long', year: 'numeric' };
    const stay = hasDates ? ` del ${format(checkIn.value, long)} al ${format(checkOut.value, long)}` : '';
    const text = encodeURIComponent(`Hola, me gustaría solicitar una reserva en La Cabaña${stay} para ${people}. ¿Me la podéis confirmar?`);
    const links = {
        whatsapp: `https://wa.me/${request.dataset.whatsapp}?text=${text}`,
        email: `mailto:${request.dataset.email}?subject=${encodeURIComponent('Reserva en La Cabaña')}&body=${text}`,
    };
    $$('[data-contact]', request).forEach((link) => { link.href = links[link.dataset.contact]; });
};

const renderSummary = () => {
    const [from, to] = [checkIn.value, checkOut.value];
    let problem = '';
    if (from && booked.has(from)) problem = 'Ese día de entrada ya está reservado.';
    else if (from && to && to <= from) problem = 'La salida tiene que ser posterior a la entrada.';
    else if (from && to && !isFree(from, to)) problem = 'Hay noches ya reservadas entre esas fechas.';
    renderContact(!problem && from && to);

    if (problem) summary.textContent = problem;
    else if (from && to) {
        const nights = nightsBetween(from, to);
        const short = { day: 'numeric', month: 'long' };
        summary.textContent = `${nights} ${nights === 1 ? 'noche' : 'noches'}, del ${format(from, short)} al ${format(to, short)}`;
    } else if (from) summary.textContent = `Llegas el ${format(from, { weekday: 'long', day: 'numeric', month: 'long' })}. ¿Cuándo te vas?`;
    else summary.textContent = 'Toca el día de llegada en el calendario.';
};

const renderCalendar = () => {
    const months = [0, 1].map((offset) => {
        const first = new Date(shown.getFullYear(), shown.getMonth() + offset, 1);
        const [year, month] = [first.getFullYear(), first.getMonth()];
        const blanks = '<span></span>'.repeat((first.getDay() + 6) % 7);
        const days = Array.from({ length: new Date(year, month + 1, 0).getDate() }, (_, index) => {
            const key = keyOf(year, month, index + 1);
            const classes = [
                booked.has(key) && 'booked',
                key === checkIn.value && 'start',
                key === checkOut.value && 'end',
                checkOut.value && key > checkIn.value && key < checkOut.value && 'between',
            ].filter(Boolean).join(' ');
            const label = format(key, { day: 'numeric', month: 'long' }) + (booked.has(key) ? ', reservado' : '');
            return `<button type="button" data-key="${key}" class="${classes}" aria-label="${label}" aria-pressed="${/start|end/.test(classes)}" ${canStart(key) || canEnd(key) ? '' : 'disabled'}>${index + 1}</button>`;
        }).join('');
        const name = new Intl.DateTimeFormat('es-ES', { month: 'long', year: 'numeric' }).format(first);
        return `<div class="month"><h3>${name}</h3><div class="week" aria-hidden="true"><span>lu</span><span>ma</span><span>mi</span><span>ju</span><span>vi</span><span>sá</span><span>do</span></div><div class="days">${blanks}${days}</div></div>`;
    });
    $('[data-months]').innerHTML = months.join('');
    previousMonth.disabled = shown <= now;
    renderSummary();
};

const moveMonth = (offset) => {
    shown = new Date(shown.getFullYear(), shown.getMonth() + offset, 1);
    renderCalendar();
};
previousMonth.addEventListener('click', () => moveMonth(-1));
$('[data-next]', calendar).addEventListener('click', () => moveMonth(1));

calendar.addEventListener('click', (event) => {
    const key = event.target.closest('[data-key]')?.dataset.key;
    if (!key) return;
    if (canEnd(key)) checkOut.value = key;
    else if (canStart(key)) {
        checkIn.value = key;
        checkOut.value = '';
    }
    renderCalendar();
    $(`[data-key="${key}"]`, calendar)?.focus({ preventScroll: true });
});

[checkIn, checkOut].forEach((input) => input.addEventListener('change', () => {
    if (input.value) shown = new Date(Number(input.value.slice(0, 4)), Number(input.value.slice(5, 7)) - 1, 1);
    if (shown < now) shown = new Date(now.getFullYear(), now.getMonth(), 1);
    renderCalendar();
}));
guests.addEventListener('change', renderSummary);
renderCalendar();

// Los días ocupados llegan de Booking. Si no se pueden leer, se avisa en vez de darlos por libres.
const availability = $('[data-availability]');
const unavailableText = availability.textContent;
availability.textContent = 'Consultando los días libres…';

fetch('/api/ocupadas')
    .then((response) => (response.ok ? response.json() : Promise.reject(new Error(response.status))))
    .then(({ noches }) => {
        booked = new Set(noches);
        availability.hidden = true;
        $('[data-key-note]').hidden = false;
        renderCalendar();
    })
    .catch(() => { availability.textContent = unavailableText; });
