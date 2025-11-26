import './bootstrap';

// Small UX enhancements: fade-in sections and lightweight button ripple
document.addEventListener('DOMContentLoaded', () => {
	const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	if (!prefersReduced) {
		// Reveal elements with .fade-in-up when they enter viewport
		const faders = document.querySelectorAll('.fade-in-up');
		const io = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					io.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12 });
		faders.forEach(el => io.observe(el));

		// Small floating effect for elements marked with .animate-float (already CSS-driven)
	} else {
		// If reduced motion, make elements visible immediately
		document.querySelectorAll('.fade-in-up').forEach(el => el.classList.add('is-visible'));
	}

	// Button ripple for .btn-primary (progressive enhancement)
	document.addEventListener('click', (e) => {
		const btn = e.target.closest('.btn-primary');
		if (!btn) return;
		const rect = btn.getBoundingClientRect();
		const ripple = document.createElement('span');
		ripple.className = 'ripple';
		const size = Math.max(rect.width, rect.height) * 1.6;
		ripple.style.position = 'absolute';
		ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
		ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
		ripple.style.width = ripple.style.height = size + 'px';
		ripple.style.background = 'rgba(255,255,255,0.18)';
		ripple.style.borderRadius = '50%';
		ripple.style.transform = 'scale(0)';
		ripple.style.pointerEvents = 'none';
		ripple.style.transition = 'transform .5s ease, opacity .6s ease';
		ripple.style.opacity = '1';
		ripple.style.zIndex = '0';
		btn.style.position = btn.style.position || 'relative';
		btn.appendChild(ripple);
		requestAnimationFrame(() => {
			ripple.style.transform = 'scale(1)';
			ripple.style.opacity = '0';
		});
		setTimeout(() => ripple.remove(), 700);
	});
});

