/**
 * Footer: smooth scroll to top.
 */
(function () {
	function prefersReducedMotion() {
		return window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
	}

	document.addEventListener("DOMContentLoaded", function () {
		var btn = document.querySelector(".site-footer__back-top");
		if (!btn) {
			return;
		}
		btn.addEventListener("click", function () {
			var behavior = prefersReducedMotion() ? "auto" : "smooth";
			window.scrollTo({ top: 0, behavior: behavior });
		});
	});
})();
