AOS.init();
window.addEventListener('scroll', () => {
			const scrollY = window.scrollY;
			const bg = document.querySelector('.hero-background');
			if (bg) {
				bg.style.transform = `translateY(${scrollY * 0.30}px)`;   // 0.32 = 
			}

		}, { passive: true });
// Section visible hone par run hoga
		const observer = new IntersectionObserver(entries => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					animateCounters();
				}
			});
		}, { threshold: 0.4 });

		observer.observe(document.querySelector('.head-counter'));
		const boxes = document.querySelectorAll('.head-counter-bx');

		const obs = new IntersectionObserver(entries => {
			entries.forEach(e => {
				if (e.isIntersecting) {
					e.target.classList.add('show');
				}
			});
		}, { threshold: 0.3 });

		boxes.forEach(b => obs.observe(b));
