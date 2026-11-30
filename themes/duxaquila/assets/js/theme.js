/* Dux Aquila – kleine Extras ohne Bibliotheken: Selbsttest, Betreuungs-Check, Runen. */
(() => {
	'use strict';

	/* Selbsttest: echte Messwerte aus dem Browser des Besuchers. */
	const ladezeit = document.querySelector('[data-dux-ladezeit]');
	const cookies = document.querySelector('[data-dux-cookies]');
	const messen = () => {
		if (ladezeit) {
			let ms = null;
			try {
				const nav = performance.getEntriesByType('navigation')[0];
				ms = nav && nav.domContentLoadedEventEnd > 0 ? nav.domContentLoadedEventEnd : performance.now();
			} catch (e) { /* ältere Browser */ }
			ladezeit.textContent = ms === null ? '–' : `${Math.round(ms)} ms`;
		}
		if (cookies) {
			let n = '–';
			try { n = String(document.cookie.split(';').filter((c) => c.trim()).length); } catch (e) { /* gesperrt */ }
			cookies.textContent = n;
		}
	};
	if (document.readyState === 'complete') messen();
	else window.addEventListener('load', messen, { once: true });

	/* Betreuungs-Check */
	document.querySelectorAll('[data-dux-check]').forEach((box) => {
		const antworten = {};
		const zeigen = (key) => box.querySelectorAll('[data-ergebnis]').forEach((el) => { el.hidden = el.dataset.ergebnis !== key; });
		box.querySelectorAll('.dux-check-frage').forEach((frage) => {
			frage.querySelectorAll('button[data-wert]').forEach((btn) => {
				btn.addEventListener('click', () => {
					antworten[frage.dataset.frage] = btn.dataset.wert === 'ja';
					frage.querySelectorAll('button[data-wert]').forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
					const a = antworten;
					if (!('server' in a && 'plaetze' in a && 'leitung' in a)) return zeigen('offen');
					if (!a.leitung) return zeigen('vorort');
					return zeigen(a.server || a.plaetze ? 'vertrag' : 'bedarf');
				});
			});
		});
	});

	/* Runen-Easter-Egg im Footer */
	document.querySelectorAll('[data-dux-runen]').forEach((btn) => {
		btn.addEventListener('click', () => btn.setAttribute('aria-pressed', String(btn.getAttribute('aria-pressed') !== 'true')));
	});
})();
