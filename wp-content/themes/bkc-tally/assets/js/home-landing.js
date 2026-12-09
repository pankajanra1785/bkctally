(function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if (!reduceMotion && 'IntersectionObserver' in window) {
		var nodes = document.querySelectorAll('.bkc-home__reveal');
		if (nodes.length) {
			var obs = new IntersectionObserver(
				function (entries) {
					entries.forEach(function (en) {
						if (en.isIntersecting) {
							en.target.classList.add('is-visible');
							obs.unobserve(en.target);
						}
					});
				},
				{ rootMargin: '0px 0px -8% 0px', threshold: 0.08 }
			);
			nodes.forEach(function (n) {
				obs.observe(n);
			});
		}
	} else {
		document.querySelectorAll('.bkc-home__reveal').forEach(function (n) {
			n.classList.add('is-visible');
		});
	}
})();
