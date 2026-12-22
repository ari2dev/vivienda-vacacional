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
