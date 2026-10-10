/**
 * Optimize Health Clinic – site scripts (no dependencies).
 */
(function () {
	'use strict';

	window.ohcReady = true;
	var doc = document;
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function ready(fn) {
		if (doc.readyState !== 'loading') { fn(); } else { doc.addEventListener('DOMContentLoaded', fn); }
	}

	ready(function () {

		/* ---------- Header: shadow on scroll + mobile menu ---------- */
		var header = doc.getElementById('ohc-header');
		var burger = header ? header.querySelector('.ohc-burger') : null;
		function onScrollHeader() {
			if (header) { header.classList.toggle('is-scrolled', window.scrollY > 8); }
		}
		window.addEventListener('scroll', onScrollHeader, { passive: true });
		onScrollHeader();

		function closeMenu() {
			if (!header) { return; }
			header.classList.remove('is-open');
			if (burger) { burger.setAttribute('aria-expanded', 'false'); burger.setAttribute('aria-label', 'Open menu'); }
		}
		if (burger) {
			burger.addEventListener('click', function () {
				var open = !header.classList.contains('is-open');
				header.classList.toggle('is-open', open);
				burger.setAttribute('aria-expanded', open ? 'true' : 'false');
				burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
			});
			doc.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeMenu(); } });
			header.querySelectorAll('.ohc-nav a').forEach(function (a) { a.addEventListener('click', closeMenu); });
			doc.addEventListener('click', function (e) { if (header.classList.contains('is-open') && !header.contains(e.target)) { closeMenu(); } });
			window.addEventListener('resize', function () { if (window.innerWidth > 860) { closeMenu(); } });
		}

		/* ---------- Header: sliding pill under the active / hovered link ---------- */
		var navGroup = doc.querySelector('.ohc-nav__group');
		if (navGroup) {
			var pill = navGroup.querySelector('.ohc-nav__pill');
			var links = Array.prototype.slice.call(navGroup.querySelectorAll('.ohc-nav__list a'));
			var activeLink = navGroup.querySelector('.current-menu-item > a');
			var movePill = function (a) {
				if (!a || window.innerWidth <= 860) { pill.classList.remove('is-ready'); return; }
				var g = navGroup.getBoundingClientRect();
				var r = a.getBoundingClientRect();
				pill.style.left = (r.left - g.left) + 'px';
				pill.style.width = r.width + 'px';
				pill.classList.add('is-ready');
			};
			links.forEach(function (a) {
				a.addEventListener('mouseenter', function () { movePill(a); });
				a.addEventListener('focus', function () { movePill(a); });
			});
			navGroup.addEventListener('mouseleave', function () { movePill(activeLink); });
			window.addEventListener('resize', function () { movePill(activeLink); });
			if (doc.fonts && doc.fonts.ready) { doc.fonts.ready.then(function () { movePill(activeLink); }); }
			movePill(activeLink);
		}

		/* ---------- Scroll reveal ---------- */
		var revealEls = doc.querySelectorAll('.ohc-reveal, [data-ohc-steps]');
		if ('IntersectionObserver' in window && !reduceMotion) {
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						var el = entry.target;
						el.classList.add('is-visible');
						io.unobserve(el);
						// After the entrance finishes, drop the reveal class so hover effects (lift / tilt) work.
						if (el.classList.contains('ohc-reveal')) {
							var d = parseFloat(getComputedStyle(el).getPropertyValue('--d')) || 0;
							setTimeout(function () { el.classList.remove('ohc-reveal'); el.classList.add('is-revealed'); }, 900 + d * 90);
						}
					}
				});
			}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
			revealEls.forEach(function (el) { io.observe(el); });
		} else {
			revealEls.forEach(function (el) { el.classList.add('is-visible'); });
		}

		/* ---------- Count-up numbers ---------- */
		var counters = doc.querySelectorAll('[data-ohc-count]');
		function runCount(el) {
			var target = parseFloat(el.getAttribute('data-ohc-count'));
			var suffix = el.getAttribute('data-suffix') || '';
			if (isNaN(target)) { return; }
			if (reduceMotion) { el.textContent = target + suffix; return; }
			var start = performance.now();
			var dur = 1600;
			(function tick(now) {
				var p = Math.min((now - start) / dur, 1);
				var eased = 1 - Math.pow(1 - p, 3);
				el.textContent = Math.round(target * eased) + suffix;
				if (p < 1) { requestAnimationFrame(tick); }
			})(start);
		}
		if ('IntersectionObserver' in window) {
			var co = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) { runCount(entry.target); co.unobserve(entry.target); }
				});
			}, { threshold: 0.6 });
			counters.forEach(function (el) { co.observe(el); });
		}

		/* ---------- Home hero slider ---------- */
		var slider = doc.querySelector('.ohc-hero-slider');
		if (slider) {
			var slides = slider.querySelectorAll('.ohc-slide');
			var dots = slider.querySelectorAll('.ohc-dot');
			var current = 0;
			var timer = null;
			var show = function (i) {
				current = (i + slides.length) % slides.length;
				slides.forEach(function (s, k) {
					var on = k === current;
					s.classList.toggle('is-active', on);
					if (on) { s.removeAttribute('aria-hidden'); } else { s.setAttribute('aria-hidden', 'true'); }
					s.querySelectorAll('a').forEach(function (a) { if (on) { a.removeAttribute('tabindex'); } else { a.setAttribute('tabindex', '-1'); } });
				});
				dots.forEach(function (d, k) { d.classList.toggle('is-active', k === current); });
			};
			var start = function () { if (!reduceMotion && slides.length > 1) { stop(); timer = setInterval(function () { show(current + 1); }, 6000); } };
			var stop = function () { if (timer) { clearInterval(timer); timer = null; } };
			slider.querySelectorAll('[data-slide]').forEach(function (btn) {
				btn.addEventListener('click', function () {
					var v = btn.getAttribute('data-slide');
					if (v === 'next') { show(current + 1); } else if (v === 'prev') { show(current - 1); } else { show(parseInt(v, 10)); }
					start();
				});
			});
			slider.addEventListener('mouseenter', stop);
			slider.addEventListener('mouseleave', start);
			slider.addEventListener('focusin', stop);
			start();
		}

		/* ---------- Lazy YouTube video (loads only on click) ---------- */
		doc.addEventListener('click', function (e) {
			var btn = e.target.closest ? e.target.closest('.ohc-video__play') : null;
			if (!btn) { return; }
			var box = btn.closest('.ohc-video');
			var slide = box.closest('.ohc-vgal__slide');
			if (slide && !slide.classList.contains('is-active')) { return; }
			var id = box.getAttribute('data-video-id');
			if (!box.hasAttribute('data-thumb')) { box.setAttribute('data-thumb', box.innerHTML); }
			var iframe = doc.createElement('iframe');
			iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) + '?rel=0&autoplay=1';
			iframe.title = btn.getAttribute('aria-label') || 'Video';
			iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
			iframe.setAttribute('allowfullscreen', '');
			iframe.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
			box.innerHTML = '';
			box.appendChild(iframe);
		});

		/* ---------- Homepage video carousel ---------- */
		doc.querySelectorAll('[data-ohc-vgal]').forEach(function (gal) {
			var slides = Array.prototype.slice.call(gal.querySelectorAll('.ohc-vgal__slide'));
			var dots = Array.prototype.slice.call(gal.querySelectorAll('.ohc-vgal__dots .ohc-dot'));
			var real = parseInt(gal.getAttribute('data-count'), 10) || slides.length;
			var n = slides.length;
			var cur = 0;
			function stopVideo(slide) {
				var box = slide.querySelector('.ohc-video');
				if (box && box.hasAttribute('data-thumb') && box.querySelector('iframe')) { box.innerHTML = box.getAttribute('data-thumb'); }
			}
			function go(i) {
				cur = (i + n) % n;
				slides.forEach(function (s, k) {
					s.classList.remove('is-active', 'is-prev', 'is-next');
					if (k === cur) { s.classList.add('is-active'); }
					else {
						stopVideo(s);
						if (n > 1 && k === (cur - 1 + n) % n) { s.classList.add('is-prev'); }
						else if (n > 2 && k === (cur + 1) % n) { s.classList.add('is-next'); }
					}
					s.setAttribute('aria-hidden', k === cur ? 'false' : 'true');
					s.querySelectorAll('button').forEach(function (b) { if (k === cur) { b.removeAttribute('tabindex'); } else { b.setAttribute('tabindex', '-1'); } });
				});
				dots.forEach(function (d, k) { d.classList.toggle('is-active', k === cur % real); });
			}
			slides.forEach(function (s, k) {
				s.addEventListener('click', function () { if (!s.classList.contains('is-active')) { go(k); } });
			});
			gal.querySelectorAll('[data-vgal]').forEach(function (b) {
				b.addEventListener('click', function () {
					var v = b.getAttribute('data-vgal');
					if (v === 'next') { go(cur + 1); } else if (v === 'prev') { go(cur - 1); } else { go(parseInt(v, 10)); }
				});
			});
			var sx = null;
			gal.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
			gal.addEventListener('touchend', function (e) {
				if (sx === null) { return; }
				var dx = e.changedTouches[0].clientX - sx;
				if (Math.abs(dx) > 50) { go(dx < 0 ? cur + 1 : cur - 1); }
				sx = null;
			});
			go(0);
		});

		/* ---------- Domain / category explorer (kit pages) ---------- */
		doc.querySelectorAll('[data-ohc-dx]').forEach(function (dx) {
			var items = Array.prototype.slice.call(dx.querySelectorAll('.ohc-dx__item'));
			var dxDots = Array.prototype.slice.call(dx.querySelectorAll('.ohc-dx__dots .ohc-dot'));
			var label = (dx.getAttribute('data-label') || 'Item').toUpperCase();
			var total = items.length;
			var pad = function (n) { return (n < 10 ? '0' : '') + n; };
			var el = {
				content: dx.querySelector('[data-dx-content]'),
				mark: dx.querySelector('[data-dx-mark]'),
				icon: dx.querySelector('[data-dx-icon]'),
				count: dx.querySelector('[data-dx-count]'),
				heading: dx.querySelector('[data-dx-heading]'),
				desc: dx.querySelector('[data-dx-desc]')
			};
			var cur = 0;
			var timer = null;
			var inView = false;
			var hovering = false;

			dx.classList.add('is-ready');

			function render(i, animate) {
				cur = (i + total) % total;
				var item = items[cur];
				items.forEach(function (it, k) {
					var on = k === cur;
					it.classList.toggle('is-active', on);
					it.querySelector('.ohc-dx__tab').setAttribute('aria-selected', on ? 'true' : 'false');
				});
				dxDots.forEach(function (d, k) { d.classList.toggle('is-active', k === cur); });
				el.mark.textContent = pad(cur + 1);
				el.count.textContent = label + ' ' + pad(cur + 1) + ' / ' + pad(total);
				el.heading.textContent = item.querySelector('.ohc-dx__title').textContent;
				el.desc.textContent = item.querySelector('.ohc-dx__body p').textContent;
				var tpl = item.querySelector('template.ohc-dx__icon');
				if (tpl) { el.icon.innerHTML = tpl.innerHTML; }
				if (animate && !reduceMotion) {
					[el.content, el.mark].forEach(function (n) { n.classList.remove('is-swap'); void n.offsetWidth; n.classList.add('is-swap'); });
				}
			}
			function stop() { if (timer) { clearInterval(timer); timer = null; } dx.classList.remove('is-running'); }
			function start() {
				stop();
				if (reduceMotion || !inView || hovering || window.innerWidth <= 860) { return; }
				var bar = dx.querySelector('.ohc-dx__progress span');
				if (bar) { bar.style.animation = 'none'; void bar.offsetWidth; bar.style.animation = ''; }
				dx.classList.add('is-running');
				timer = setInterval(function () {
					render(cur + 1, true);
					if (bar) { bar.style.animation = 'none'; void bar.offsetWidth; bar.style.animation = ''; }
				}, 6000);
			}
			items.forEach(function (it, k) {
				it.querySelector('.ohc-dx__tab').addEventListener('click', function () { render(k, true); start(); });
			});
			dxDots.forEach(function (d, k) { d.addEventListener('click', function () { render(k, true); start(); }); });
			var prev = dx.querySelector('[data-dx="prev"]');
			var next = dx.querySelector('[data-dx="next"]');
			if (prev) { prev.addEventListener('click', function () { render(cur - 1, true); start(); }); }
			if (next) { next.addEventListener('click', function () { render(cur + 1, true); start(); }); }
			dx.addEventListener('mouseenter', function () { hovering = true; stop(); });
			dx.addEventListener('mouseleave', function () { hovering = false; start(); });
			if ('IntersectionObserver' in window) {
				new IntersectionObserver(function (entries) {
					inView = entries[0].isIntersecting;
					if (inView) { start(); } else { stop(); }
				}, { threshold: 0.35 }).observe(dx);
			}
		});

		/* ---------- Sticky order bar (kit pages) ---------- */
		var bar = doc.querySelector('[data-ohc-kit-bar]');
		var order = doc.getElementById('order');
		var finalCard = doc.getElementById('final-order');
		if (bar && order) {
			var barBtn = bar.querySelector('a');
			var updateBar = function () {
				var pastOrder = order.getBoundingClientRect().bottom < 0;
				var atFinal = finalCard ? finalCard.getBoundingClientRect().top < window.innerHeight * 0.85 : false;
				var show = pastOrder && !atFinal;
				bar.classList.toggle('is-visible', show);
				bar.setAttribute('aria-hidden', show ? 'false' : 'true');
				if (barBtn) { if (show) { barBtn.removeAttribute('tabindex'); } else { barBtn.setAttribute('tabindex', '-1'); } }
			};
			window.addEventListener('scroll', updateBar, { passive: true });
			window.addEventListener('resize', updateBar);
			updateBar();
		}

		/* =====================================================================
		   INTERACTION LAYER – cursor, buttons, cards, sections
		   (desktop pointer only for cursor/tilt; everything off with reduced motion)
		   ===================================================================== */
		var finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

		/* ---------- Scroll progress bar ---------- */
		var prog = doc.createElement('div');
		prog.className = 'ohc-progress';
		prog.setAttribute('aria-hidden', 'true');
		doc.body.appendChild(prog);
		var updateProg = function () {
			var h = doc.documentElement.scrollHeight - window.innerHeight;
			prog.style.transform = 'scaleX(' + (h > 0 ? Math.min(window.scrollY / h, 1) : 0) + ')';
		};
		window.addEventListener('scroll', updateProg, { passive: true });
		window.addEventListener('resize', updateProg);
		updateProg();

		/* ---------- Section heading heartbeat line ---------- */
		doc.querySelectorAll('.ohc-section-head .ohc-title').forEach(function (t) {
			if (t.parentNode.querySelector('.ohc-ecg')) { return; }
			var w = doc.createElement('div');
			w.className = 'ohc-ecg';
			w.setAttribute('aria-hidden', 'true');
			w.innerHTML = '<svg viewBox="0 0 160 24" width="160" height="24"><defs><linearGradient id="ohcEcg" x1="0" x2="1"><stop offset="0" stop-color="#3B82F6"/><stop offset="1" stop-color="#FF8C42"/></linearGradient></defs>' +
				'<path pathLength="1" d="M0 12h52l6-8 6 16 7-20 7 24 6-12h76" fill="none" stroke="url(#ohcEcg)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
			t.parentNode.insertBefore(w, t.nextSibling);
		});

		/* ---------- Floating "cells & molecules" in hero areas ---------- */
		if (!reduceMotion) {
			doc.querySelectorAll('.ohc-hero-slider, .ohc-hero, .ohc-page-hero').forEach(function (hero) {
				var layer = doc.createElement('div');
				layer.className = 'ohc-deco';
				layer.setAttribute('aria-hidden', 'true');
				layer.innerHTML =
					'<span class="ohc-deco__cell c1"></span><span class="ohc-deco__cell c2"></span><span class="ohc-deco__cell c3"></span>' +
					'<span class="ohc-deco__plus p1">+</span><span class="ohc-deco__plus p2">+</span>' +
					'<svg class="ohc-deco__helix" viewBox="0 0 60 240" width="60" height="240"><path d="M10 0C50 40 50 80 10 120S-30 200 10 240" /><path d="M50 0C10 40 10 80 50 120S90 200 50 240" />' +
					'<line x1="18" y1="20" x2="42" y2="20"/><line x1="26" y1="50" x2="34" y2="50"/><line x1="18" y1="80" x2="42" y2="80"/><line x1="18" y1="140" x2="42" y2="140"/><line x1="26" y1="170" x2="34" y2="170"/><line x1="18" y1="200" x2="42" y2="200"/></svg>';
				hero.insertBefore(layer, hero.firstChild);
				if (finePointer) {
					hero.addEventListener('mousemove', function (e) {
						var r = hero.getBoundingClientRect();
						var x = (e.clientX - r.left) / r.width - 0.5;
						var y = (e.clientY - r.top) / r.height - 0.5;
						layer.style.transform = 'translate3d(' + (x * -18) + 'px,' + (y * -14) + 'px,0)';
					});
					hero.addEventListener('mouseleave', function () { layer.style.transform = ''; });
				}
			});
		}

		if (finePointer && !reduceMotion) {

			/* ---------- Card 3D tilt + light glare ---------- */
			doc.querySelectorAll('.ohc-feature-card, .ohc-service-card, .ohc-kit-card, .ohc-benefit-card, .ohc-order-card').forEach(function (card) {
				card.classList.add('ohc-tilt');
				var max = card.classList.contains('ohc-order-card') ? 3 : 7;
				card.addEventListener('mousemove', function (e) {
					var r = card.getBoundingClientRect();
					var px = (e.clientX - r.left) / r.width;
					var py = (e.clientY - r.top) / r.height;
					card.style.setProperty('--rx', ((0.5 - py) * max).toFixed(2) + 'deg');
					card.style.setProperty('--ry', ((px - 0.5) * max).toFixed(2) + 'deg');
					card.style.setProperty('--gx', (px * 100).toFixed(1) + '%');
					card.style.setProperty('--gy', (py * 100).toFixed(1) + '%');
				});
				card.addEventListener('mouseleave', function () {
					card.style.setProperty('--rx', '0deg');
					card.style.setProperty('--ry', '0deg');
				});
			});

			/* ---------- Magnetic primary buttons ---------- */
			doc.querySelectorAll('.ohc-btn--primary').forEach(function (btn) {
				btn.addEventListener('mousemove', function (e) {
					var r = btn.getBoundingClientRect();
					btn.style.setProperty('--mx', ((e.clientX - r.left - r.width / 2) * 0.18).toFixed(1) + 'px');
					btn.style.setProperty('--my', ((e.clientY - r.top - r.height / 2) * 0.3).toFixed(1) + 'px');
				});
				btn.addEventListener('mouseleave', function () { btn.style.setProperty('--mx', '0px'); btn.style.setProperty('--my', '0px'); });
			});

			/* ---------- Custom cursor: dot + trailing ring ---------- */
			var dot = doc.createElement('div');
			var ring = doc.createElement('div');
			dot.className = 'ohc-cursor-dot';
			ring.className = 'ohc-cursor-ring';
			ring.innerHTML = '<span class="ohc-cursor-ring__label"></span>';
			dot.setAttribute('aria-hidden', 'true');
			ring.setAttribute('aria-hidden', 'true');
			doc.body.appendChild(ring);
			doc.body.appendChild(dot);
			doc.documentElement.classList.add('ohc-has-cursor');
			var label = ring.firstChild;
			var mx = -100, my = -100, rx = -100, ry = -100, shown = false;

			doc.addEventListener('mousemove', function (e) {
				mx = e.clientX; my = e.clientY;
				dot.style.transform = 'translate3d(' + mx + 'px,' + my + 'px,0)';
				if (!shown) { shown = true; rx = mx; ry = my; doc.documentElement.classList.add('ohc-cursor-on'); }
				var t = e.target;
				var text = '';
				var state = '';
				if (t.closest('input, textarea, select, iframe')) { state = 'text'; }
				else if (t.closest('.ohc-video__play, .ohc-vgal__slide.is-prev, .ohc-vgal__slide.is-next')) { state = 'media'; text = t.closest('.ohc-video__play') ? 'Play' : 'Next'; }
				else if (t.closest('.ohc-kit-card, .ohc-service-card__media')) { state = 'media'; text = 'View'; }
				else if (t.closest('a, button, [role="tab"], label, summary')) { state = 'link'; }
				ring.setAttribute('data-state', state);
				label.textContent = text;
			});
			doc.addEventListener('mouseleave', function () { shown = false; doc.documentElement.classList.remove('ohc-cursor-on'); });
			doc.addEventListener('mousedown', function () { ring.classList.add('is-down'); });
			doc.addEventListener('mouseup', function () { ring.classList.remove('is-down'); });
			(function loop() {
				rx += (mx - rx) * 0.18;
				ry += (my - ry) * 0.18;
				ring.style.transform = 'translate3d(' + rx.toFixed(1) + 'px,' + ry.toFixed(1) + 'px,0)';
				requestAnimationFrame(loop);
			})();
		}

		/* ---------- Footer: "Open now / Closed now" in clinic time (Youngstown, OH) ---------- */
		var openBox = doc.querySelector('[data-ohc-open]');
		if (openBox) {
			try {
				var parts = new Intl.DateTimeFormat('en-US', { timeZone: 'America/New_York', weekday: 'short', hour: 'numeric', minute: 'numeric', hour12: false }).formatToParts(new Date());
				var get = function (t) { var f = parts.filter(function (p) { return p.type === t; })[0]; return f ? f.value : ''; };
				var day = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].indexOf(get('weekday'));
				var mins = (parseInt(get('hour'), 10) % 24) * 60 + parseInt(get('minute'), 10);
				var toMin = function (t) {
					var m = /(\d{1,2})(?::(\d{2}))?\s*(am|pm)/i.exec(t);
					if (!m) { return null; }
					var h = parseInt(m[1], 10) % 12 + (/pm/i.test(m[3]) ? 12 : 0);
					return h * 60 + (m[2] ? parseInt(m[2], 10) : 0);
				};
				var isOpen = false, known = false, closeAt = '';
				doc.querySelectorAll('.ohc-footer__hours li[data-days]').forEach(function (li) {
					var days = li.getAttribute('data-days').split(',').map(Number);
					if (days.indexOf(day) === -1) { return; }
					li.classList.add('is-today');
					var hrs = li.getAttribute('data-hours') || '';
					var range = hrs.split(/\s*[-–]\s*/);
					known = true;
					if (range.length === 2) {
						var a = toMin(range[0]), b = toMin(range[1]);
						if (a !== null && b !== null && mins >= a && mins < b) { isOpen = true; closeAt = range[1].trim(); }
					}
				});
				if (known) {
					openBox.hidden = false;
					openBox.classList.toggle('is-closed', !isOpen);
					openBox.querySelector('[data-ohc-open-text]').textContent = isOpen ? 'Open now · until ' + closeAt : 'Closed now';
				}
			} catch (err) { /* leave hidden */ }
		}

		/* ---------- Back to top ---------- */
		var toTop = doc.querySelector('.ohc-to-top');
		if (toTop) {
			toTop.addEventListener('click', function (e) { e.preventDefault(); window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }); });
		}

		/* ---------- Form validation ---------- */
		doc.querySelectorAll('.ohc-form').forEach(function (form) {
			var setError = function (field, msg) {
				var wrap = field.closest('.ohc-form__field');
				var out = wrap ? wrap.querySelector('.ohc-form__error') : null;
				field.classList.toggle('is-invalid', !!msg);
				field.setAttribute('aria-invalid', msg ? 'true' : 'false');
				if (out) { out.textContent = msg || ''; }
			};
			var check = function (field) {
				var v = (field.value || '').trim();
				if (field.required && !v) { setError(field, 'This field is required.'); return false; }
				if (field.type === 'email' && v && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { setError(field, 'Please enter a valid email address.'); return false; }
				if (field.type === 'tel' && v && v.replace(/\D/g, '').length < 7) { setError(field, 'Please enter a valid phone number.'); return false; }
				setError(field, '');
				return true;
			};
			var fields = form.querySelectorAll('input:not([type=hidden]):not([name=ohc_website]), select, textarea');
			fields.forEach(function (f) {
				f.addEventListener('blur', function () { if (f.value) { check(f); } });
				f.addEventListener('input', function () { if (f.classList.contains('is-invalid')) { check(f); } });
			});
			form.addEventListener('submit', function (e) {
				var ok = true;
				var first = null;
				fields.forEach(function (f) { if (!check(f)) { ok = false; if (!first) { first = f; } } });
				if (!ok) { e.preventDefault(); if (first) { first.focus(); } return; }
				var btn = form.querySelector('.ohc-form__submit');
				if (btn) { btn.setAttribute('disabled', 'disabled'); btn.querySelector('span').textContent = 'Sending…'; }
			});
		});
	});
})();
