/**
 * Site header: scroll state, mobile drawer, backdrop, mega-friendly submenus.
 */
(function () {
	"use strict";

	function onReady(fn) {
		if (document.readyState === "loading") {
			document.addEventListener("DOMContentLoaded", fn);
		} else {
			fn();
		}
	}

	function mqMobile() {
		return window.matchMedia("(max-width: 782px)").matches;
	}

	/** Distance from viewport top to bottom of header — drawer top + body offset when header is fixed. */
	function updateHeaderMetrics(header) {
		if (!header) {
			return;
		}
		var bottom = header.getBoundingClientRect().bottom;
		var px = Math.max(0, Math.round(bottom)) + "px";
		header.style.setProperty("--bkc-nav-top", px);
		document.documentElement.style.setProperty("--bkc-nav-top", px);
	}

	function closeMenu(header, btn, nav, backdrop) {
		if (nav) {
			nav.classList.remove("is-open");
		}
		if (btn) {
			btn.setAttribute("aria-expanded", "false");
		}
		if (header) {
			header.classList.remove("nav-open");
		}
		if (backdrop) {
			backdrop.setAttribute("aria-hidden", "true");
		}
		document.body.classList.remove("bkc-nav-open");
	}

	function openMenu(header, btn, nav, backdrop) {
		updateHeaderMetrics(header);
		if (nav) {
			nav.classList.add("is-open");
		}
		if (btn) {
			btn.setAttribute("aria-expanded", "true");
		}
		if (header) {
			header.classList.add("nav-open");
		}
		if (backdrop) {
			backdrop.setAttribute("aria-hidden", "false");
		}
		document.body.classList.add("bkc-nav-open");
	}

	function initMobileSubmenus(nav) {
		if (!nav || !mqMobile()) {
			return;
		}
		var root = nav.querySelector(".main-navigation__list, ul.menu");
		if (!root) {
			return;
		}
		var items = root.querySelectorAll("li.menu-item-has-children");
		items.forEach(function (li) {
			if (li.dataset.bkcExpandInit === "1") {
				return;
			}
			var directA = li.querySelector(":scope > a");
			var directSub = li.querySelector(":scope > .sub-menu");
			if (!directA || !directSub) {
				return;
			}
			li.dataset.bkcExpandInit = "1";
			var row = document.createElement("span");
			row.className = "bkc-nav-item__row";
			directA.parentNode.insertBefore(row, directA);
			row.appendChild(directA);
			var btn = document.createElement("button");
			btn.type = "button";
			btn.className = "bkc-nav-expand";
			btn.setAttribute("aria-expanded", "false");
			btn.setAttribute("aria-label", "Toggle submenu");
			row.appendChild(btn);

			function toggleSub(open) {
				if (typeof open === "undefined") {
					open = !li.classList.contains("is-sub-open");
				}
				li.classList.toggle("is-sub-open", open);
				btn.setAttribute("aria-expanded", open ? "true" : "false");
			}

			btn.addEventListener("click", function (e) {
				e.preventDefault();
				e.stopPropagation();
				toggleSub();
			});

			directA.addEventListener("click", function (e) {
				if (!mqMobile()) {
					return;
				}
				var href = (directA.getAttribute("href") || "").trim();
				if (href === "#" || href === "") {
					e.preventDefault();
					toggleSub();
				}
			});
		});
	}

	function clearSubmenuState(nav) {
		if (!nav) {
			return;
		}
		nav.querySelectorAll("li.is-sub-open").forEach(function (li) {
			li.classList.remove("is-sub-open");
		});
		nav.querySelectorAll(".bkc-nav-expand").forEach(function (b) {
			b.setAttribute("aria-expanded", "false");
		});
	}

	onReady(function () {
		var header = document.getElementById("site-header");
		var btn = document.querySelector(".menu-toggle");
		var nav = document.querySelector("#site-navigation");
		var backdrop = document.getElementById("site-header-backdrop");

		function updateOffset() {
			updateHeaderMetrics(header);
		}

		window.addEventListener("resize", function () {
			updateOffset();
			if (!mqMobile()) {
				closeMenu(header, btn, nav, backdrop);
				if (nav) {
					clearSubmenuState(nav);
				}
			} else if (nav) {
				initMobileSubmenus(nav);
			}
		});

		window.addEventListener("orientationchange", updateOffset);

		if (btn && nav) {
			btn.addEventListener("click", function () {
				var willOpen = !nav.classList.contains("is-open");
				if (willOpen) {
					openMenu(header, btn, nav, backdrop);
					initMobileSubmenus(nav);
				} else {
					closeMenu(header, btn, nav, backdrop);
				}
			});
		}

		if (backdrop && header) {
			backdrop.addEventListener("click", function () {
				closeMenu(header, btn, nav, backdrop);
			});
		}

		document.addEventListener("keydown", function (e) {
			if (e.key === "Escape" && nav && nav.classList.contains("is-open")) {
				closeMenu(header, btn, nav, backdrop);
				if (btn) {
					btn.focus();
				}
			}
		});

		if (header) {
			updateOffset();
			window.addEventListener("load", updateOffset);
			if (typeof ResizeObserver !== "undefined") {
				var ro = new ResizeObserver(function () {
					updateOffset();
				});
				ro.observe(header);
			}
		}

		if (mqMobile() && nav) {
			initMobileSubmenus(nav);
		}

		var scrollThreshold = 16;
		function onScroll() {
			if (!header) {
				return;
			}
			var y = window.scrollY || document.documentElement.scrollTop;
			header.classList.toggle("site-header--scrolled", y > scrollThreshold);
			if (mqMobile()) {
				updateHeaderMetrics(header);
			} else if (nav && nav.classList.contains("is-open")) {
				updateHeaderMetrics(header);
			}
		}

		if (header) {
			onScroll();
			window.addEventListener("scroll", onScroll, { passive: true });
		}
	});

	document.addEventListener("submit", function (e) {
		var form = e.target;
		if (!form || !form.classList || !form.classList.contains("bkc-inquiry")) {
			return;
		}
		var wa = form.getAttribute("data-whatsapp");
		if (!wa) {
			return;
		}
		var pre = form.getAttribute("data-whatsapp-preface") || "";
		var nameEl = form.querySelector('[name="bkc_name"]');
		var phoneEl = form.querySelector('[name="bkc_phone"]');
		var emailEl = form.querySelector('[name="bkc_email"]');
		var msgEl = form.querySelector('[name="bkc_message"]');
		var lines = [];
		if (pre) {
			lines.push(pre);
		}
		if (nameEl && nameEl.value) {
			lines.push("Name: " + nameEl.value);
		}
		if (phoneEl && phoneEl.value) {
			lines.push("Phone: " + phoneEl.value);
		}
		if (emailEl && emailEl.value) {
			lines.push("Email: " + emailEl.value);
		}
		if (msgEl && msgEl.value) {
			lines.push("Message: " + msgEl.value);
		}
		var text = lines.join("\n");
		if (!text.trim()) {
			return;
		}
		window.open("https://wa.me/" + wa + "?text=" + encodeURIComponent(text), "_blank", "noopener,noreferrer");
	});
})();
