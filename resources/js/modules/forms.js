/**
 * Form submissions via the REST API.
 *
 * Handles every [data-form] form: native validation first, then a
 * JSON POST to estatein/v1/forms with the REST nonce. Status text
 * lands in [data-form-status] (aria-live). Also auto-submits the
 * archive filter selects ([data-auto-submit]).
 */

function config() {
	return window.estatein || { restUrl: '/wp-json/estatein/v1', restNonce: '' };
}

async function submitForm(form) {
	const status = form.querySelector('[data-form-status]');
	const button = form.querySelector('[type="submit"]');
	const setStatus = (text, isError) => {
		if (!status) return;
		status.textContent = text;
		status.classList.toggle('is-error', Boolean(isError));
	};

	const data = Object.fromEntries(new FormData(form).entries());
	data.form = form.dataset.form;

	button?.setAttribute('disabled', '');
	setStatus('…', false);

	try {
		const response = await fetch(`${config().restUrl}/forms`, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': config().restNonce,
			},
			body: JSON.stringify(data),
		});
		const payload = await response.json();

		if (!response.ok) {
			throw new Error(payload?.message || 'Request failed');
		}

		setStatus(payload.message || 'Thank you!', false);
		form.reset();
	} catch (error) {
		setStatus(error.message, true);
	} finally {
		button?.removeAttribute('disabled');
	}
}

function initForm(form) {
	form.addEventListener('submit', (event) => {
		event.preventDefault();

		if (!form.checkValidity()) {
			form.reportValidity();
			return;
		}

		submitForm(form);
	});
}

export default function init(nodes) {
	nodes.forEach(initForm);

	// Filter selects submit their (GET) form on change.
	document.querySelectorAll('[data-auto-submit]').forEach((select) => {
		select.addEventListener('change', () => select.form?.submit());
	});
}
