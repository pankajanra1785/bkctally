(function ($) {
	"use strict";

	function sstCloseMobileNav() {
		$(".sst-header").removeClass("is-nav-open");
		$("body").removeClass("sst-nav-locked");
		$("#sst-nav-toggle").attr("aria-expanded", "false").attr("aria-label", sstTheme.navOpenLabel || "Open menu");
	}

	$(document).ready(function () {
		var $toggle = $("#sst-nav-toggle");
		var $header = $(".sst-header");

		$toggle.on("click", function (e) {
			e.preventDefault();
			var open = !$header.hasClass("is-nav-open");
			$header.toggleClass("is-nav-open", open);
			$("body").toggleClass("sst-nav-locked", open);
			$(this).attr("aria-expanded", open ? "true" : "false");
			$(this).attr("aria-label", open ? (sstTheme.navCloseLabel || "Close menu") : (sstTheme.navOpenLabel || "Open menu"));
		});

		$(".sst-primary-menu a").on("click", function () {
			if (window.matchMedia("(max-width: 960px)").matches) {
				sstCloseMobileNav();
			}
		});

		$(document).on("click", function (e) {
			if (!window.matchMedia("(max-width: 960px)").matches) {
				return;
			}
			if ($(e.target).closest(".sst-header").length) {
				return;
			}
			sstCloseMobileNav();
		});

		$(document).on("keydown", function (e) {
			if (e.key === "Escape") {
				sstCloseMobileNav();
			}
		});

		$(window).on("resize", function () {
			if (window.matchMedia("(min-width: 961px)").matches) {
				sstCloseMobileNav();
			}
		});

		$(".sst-tab-btn").on("click", function () {
			var target = $(this).data("tab-target");
			$(".sst-tab-btn").removeClass("is-active");
			$(this).addClass("is-active");
			$(".sst-tab-panel").removeClass("is-active");
			$("#" + target).addClass("is-active");
		});

		$(document).on("click", ".sst-lightbox-trigger", function (e) {
			e.preventDefault();
			var image = $(this).attr("data-full") || $(this).attr("href");
			$("#sst-lightbox .sst-lightbox-image").attr("src", image);
			$("#sst-lightbox").addClass("is-open").attr("aria-hidden", "false");
		});

		$(document).on("click", ".sst-lightbox-close, #sst-lightbox", function (e) {
			if ($(e.target).is(".sst-lightbox-image")) return;
			$("#sst-lightbox").removeClass("is-open").attr("aria-hidden", "true");
			$("#sst-lightbox .sst-lightbox-image").attr("src", "");
		});
	});
})(jQuery);
