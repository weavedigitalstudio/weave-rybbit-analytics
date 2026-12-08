<?php
/**
 * Phone and email link click events.
 *
 * Rybbit's outbound link tracking compares hostnames, and tel: and mailto:
 * links have none, so taps on a phone number or email address are never
 * recorded. For most client sites those taps are the conversion. This sends
 * a `phone_click` or `email_click` custom event with the number or address,
 * so sites with several branches can tell them apart.
 *
 * @package WeaveRybbitAnalytics
 */

declare( strict_types=1 );

namespace WeaveRybbitAnalytics\ContactClicks;

use WeaveRybbitAnalytics\SettingsPage;
use WeaveRybbitAnalytics\TrackingScript;

defined( 'ABSPATH' ) || exit;

/**
 * Print the click listener in the footer.
 *
 * One delegated listener on document, so links added later (menus, popups,
 * page builder modules) are covered. It waits for window.rybbit rather than
 * assuming the deferred tracker has loaded.
 */
function output_listener(): void {
	$settings = SettingsPage\get_settings();

	if ( empty( $settings['track_contact_clicks'] ) || ! TrackingScript\should_track( $settings ) ) {
		return;
	}
	?>
<script data-no-optimize="1" data-no-defer="1" data-cfasync="false">
(function () {
	document.addEventListener('click', function (e) {
		var link = e.target && e.target.closest ? e.target.closest('a[href^="tel:"], a[href^="mailto:"]') : null;
		if (!link || !window.rybbit || typeof window.rybbit.event !== 'function') { return; }
		var href = link.getAttribute('href') || '';
		var value = href.replace(/^(tel|mailto):/i, '').split('?')[0];
		try { value = decodeURIComponent(value); } catch (err) { /* keep the raw value */ }
		value = value.trim();
		if (/^tel:/i.test(href)) {
			window.rybbit.event('phone_click', { number: value });
		} else {
			window.rybbit.event('email_click', { email: value });
		}
	}, true);
})();
</script>
	<?php
}
add_action( 'wp_footer', __NAMESPACE__ . '\output_listener', 20 );
