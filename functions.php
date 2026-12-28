<?php
/**
 * Safaie Imperial theme setup, asset enqueueing, and dark mode persistence.
 *
 * @package SafaieImperial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'safaie_imperial_setup' ) ) {
	/**
	 * Register block theme supports and editor stylesheet so the Block Editor
	 * renders custom theme classes and typography identically to the frontend.
	 */
	function safaie_imperial_setup() {
		add_theme_support( 'wp-block-styles' );
		add_editor_style( 'style.css' );
	}
}
add_action( 'after_setup_theme', 'safaie_imperial_setup' );

if ( ! function_exists( 'safaie_imperial_enqueue_styles' ) ) {
	/**
	 * Enqueue the theme stylesheet on the frontend.
	 */
	function safaie_imperial_enqueue_styles() {
		wp_enqueue_style(
			'safaie-imperial-style',
			get_stylesheet_uri(),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'safaie_imperial_enqueue_styles' );

if ( ! function_exists( 'safaie_imperial_dark_mode_head_script' ) ) {
	/**
	 * Apply saved colour mode before first paint to prevent any flash on navigation.
	 */
	function safaie_imperial_dark_mode_head_script() {
		echo "<script>(function(){try{if(localStorage.getItem('ms-theme')==='dark'){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();</script>\n";
	}
}
add_action( 'wp_head', 'safaie_imperial_dark_mode_head_script', 1 );

if ( ! function_exists( 'safaie_imperial_dark_mode_toggle_script' ) ) {
	/**
	 * Wire the site-wide header theme toggle button, persist preference in
	 * localStorage, and keep Back/Forward cache and open tabs synchronised.
	 */
	function safaie_imperial_dark_mode_toggle_script() {
		?>
<script>
(function () {
	var KEY = 'ms-theme';
	function applyFromStorage() {
		try {
			if (localStorage.getItem(KEY) === 'dark') {
				document.documentElement.setAttribute('data-theme', 'dark');
			} else {
				document.documentElement.removeAttribute('data-theme');
			}
		} catch (e) {}
	}
	function syncButtons() {
		var dark = document.documentElement.getAttribute('data-theme') === 'dark';
		var label = dark ? 'Light' : 'Dark';
		var title = dark ? 'Switch to light mode' : 'Switch to dark mode';
		document.querySelectorAll('[data-ms-theme-toggle]').forEach(function (btn) {
			btn.setAttribute('aria-pressed', dark ? 'true' : 'false');
			btn.setAttribute('aria-label', title);
			btn.setAttribute('title', title);
			var textEl = btn.querySelector('.ms-theme-toggle__label');
			if (textEl) {
				textEl.textContent = label;
			}
		});
	}
	document.addEventListener('click', function (e) {
		var btn = e.target && e.target.closest ? e.target.closest('[data-ms-theme-toggle]') : null;
		if (!btn) {
			return;
		}
		var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
		if (next === 'dark') {
			document.documentElement.setAttribute('data-theme', 'dark');
		} else {
			document.documentElement.removeAttribute('data-theme');
		}
		try {
			localStorage.setItem(KEY, next);
		} catch (err) {}
		syncButtons();
	});
	window.addEventListener('pageshow', function () {
		applyFromStorage();
		syncButtons();
	});
	window.addEventListener('storage', function (e) {
		if (e.key === KEY) {
			applyFromStorage();
			syncButtons();
		}
	});
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', syncButtons);
	} else {
		syncButtons();
	}
})();
</script>
		<?php
	}
}
add_action( 'wp_footer', 'safaie_imperial_dark_mode_toggle_script', 20 );
