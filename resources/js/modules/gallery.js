/**
 * Property gallery — scroll-snap main track (2-up desktop, 1-up
 * mobile), clickable thumbnail strip, prev/next arrows and dot
 * indicators, per the Property Details design.
 */

function initGallery(root) {
	const track = root.querySelector('[data-gallery-track]');
	const slides = Array.from(root.querySelectorAll('[data-gallery-slide]'));
	const thumbs = Array.from(root.querySelectorAll('[data-gallery-thumb]'));
	const dotsWrap = root.querySelector('[data-gallery-dots]');
	const prev = root.querySelector('[data-gallery-prev]');
	const next = root.querySelector('[data-gallery-next]');

	if (!track || slides.length === 0) return;

	let dots = [];

	if (dotsWrap) {
		dots = slides.map((_, index) => {
			const dot = document.createElement('span');
			dot.className = 'c-gallery__dot';
			if (index === 0) dot.classList.add('is-active');
			dotsWrap.appendChild(dot);
			return dot;
		});
	}

	const current = () => {
		const slideWidth = slides[0].getBoundingClientRect().width;
		return slideWidth > 0 ? Math.round(track.scrollLeft / slideWidth) : 0;
	};

	function update() {
		const index = current();
		thumbs.forEach((thumb, i) => thumb.classList.toggle('is-active', i === index));
		dots.forEach((dot, i) => dot.classList.toggle('is-active', i === index));
		if (prev) prev.disabled = index <= 0;
		if (next) next.disabled = index >= slides.length - 1;
	}

	function goTo(index) {
		const clamped = Math.min(Math.max(index, 0), slides.length - 1);
		const slideWidth = slides[0].getBoundingClientRect().width;
		const styles = getComputedStyle(track);
		const gap = parseFloat(styles.columnGap || styles.gap) || 0;
		track.scrollTo({ left: clamped * (slideWidth + gap), behavior: 'smooth' });
	}

	prev?.addEventListener('click', () => goTo(current() - 1));
	next?.addEventListener('click', () => goTo(current() + 1));
	thumbs.forEach((thumb) => {
		thumb.addEventListener('click', () => goTo(Number(thumb.dataset.galleryThumb)));
	});

	let raf = 0;
	track.addEventListener(
		'scroll',
		() => {
			cancelAnimationFrame(raf);
			raf = requestAnimationFrame(update);
		},
		{ passive: true }
	);

	update();
}

export default function init(nodes) {
	nodes.forEach(initGallery);
}
