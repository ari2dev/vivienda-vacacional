

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const guestQuestionnaire = document.querySelector('[data-guest-questionnaire]');

if (guestQuestionnaire) {
	const secondGuest = guestQuestionnaire.querySelector('[data-second-guest]');
	const secondFields = guestQuestionnaire.querySelectorAll('[data-second-field]');

	guestQuestionnaire.querySelectorAll('[data-guest-count]').forEach((radio) => {
		radio.addEventListener('change', () => {
			const hasSecondGuest = radio.value === '2' && radio.checked;
			secondGuest.classList.toggle('hidden', !hasSecondGuest);
			secondFields.forEach((field) => { field.required = hasSecondGuest; });
		});
	});
}

document.querySelectorAll('[data-copy-link]').forEach((button) => {
	button.addEventListener('click', async () => {
		await navigator.clipboard.writeText(button.dataset.copyLink);
		const originalLabel = button.textContent;
		button.textContent = 'Enlace copiado';
		setTimeout(() => { button.textContent = originalLabel; }, 1800);
	});
});

const slider = document.querySelector('[data-gallery-slider]');

if (slider) {
	const track = slider.querySelector('[data-slider-track]');
	const slides = [...track.querySelectorAll('img')];
	const counter = slider.querySelector('[data-slider-count]');
	let activeSlide = 0;

	const renderSlide = () => {
		track.style.transform = `translateX(-${activeSlide * 100}%)`;
		counter.textContent = `${String(activeSlide + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
	};

	slider.querySelector('[data-slider-prev]').addEventListener('click', () => {
		activeSlide = (activeSlide - 1 + slides.length) % slides.length;
		renderSlide();
	});
	slider.querySelector('[data-slider-next]').addEventListener('click', () => {
		activeSlide = (activeSlide + 1) % slides.length;
		renderSlide();
	});
}

const calendar = document.querySelector('[data-calendar]');

if (calendar) {
	const monthLabel = calendar.querySelector('[data-month]');
	const daysContainer = calendar.querySelector('[data-days]');
	const current = new Date(2026, 8, 1);
	const monthNames = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
	const bookedDates = new Set(JSON.parse(calendar.dataset.booked || '[]'));

	const renderCalendar = () => {
		const year = current.getFullYear();
		const month = current.getMonth();
		const firstDay = (new Date(year, month, 1).getDay() + 6) % 7;
		const daysInMonth = new Date(year, month + 1, 0).getDate();
		monthLabel.textContent = `${monthNames[month]} ${year}`;
		daysContainer.innerHTML = '';
		for (let index = 0; index < firstDay; index += 1) daysContainer.insertAdjacentHTML('beforeend', '<span class="empty"></span>');
		for (let day = 1; day <= daysInMonth; day += 1) {
			const dateKey = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
			const button = document.createElement('button');
			button.type = 'button'; button.textContent = day; button.className = bookedDates.has(dateKey) ? 'booked' : '';
			button.disabled = bookedDates.has(dateKey);
			button.addEventListener('click', () => { calendar.querySelectorAll('.selected').forEach((selected) => selected.classList.remove('selected')); button.classList.add('selected'); calendar.querySelector('.calendar-hint').textContent = `Llegada seleccionada: ${day} de ${monthNames[month]}`; });
			daysContainer.appendChild(button);
		}
	};
	calendar.querySelector('[data-prev]').addEventListener('click', () => { current.setMonth(current.getMonth() - 1); renderCalendar(); });
	calendar.querySelector('[data-next]').addEventListener('click', () => { current.setMonth(current.getMonth() + 1); renderCalendar(); });
	renderCalendar();
}
