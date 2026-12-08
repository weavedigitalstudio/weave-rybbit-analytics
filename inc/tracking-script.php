<?php
/**
 * Frontend tracking script output.
 *
 * Outputs the Rybbit Analytics <script> tag in wp_head. Uses direct output
 * rather than wp_enqueue_script because Rybbit's auto-discovery parses its
 * own src attribute to determine the tracking endpoint.
 *
 * @package WeaveRybbitAnalytics
 */

declare( strict_types=1 );

namespace WeaveRybbitAnalytics\TrackingScript;

defined( 'ABSPATH' ) || exit;

/**
 * Should the current request be tracked?
 *
 * Shared by the script tag and the contact click listener so both follow the
 * same exclusions.
 *
 * @param array<string, mixed>|null $settings Settings, fetched when null.
 */
function should_track( ?array $settings = null ): bool {
	if ( is_admin() ) {
		return false;
	}

	$settings = $settings ?? \WeaveRybbitAnalytics\SettingsPage\get_settings();

	if ( '' === trim( (string) $settings['site_id'] ) ) {
		return false;
	}

	if ( ! empty( $settings['disable_for_logged_in'] ) && is_user_logged_in() ) {
		return false;
	}

	if ( ! empty( $settings['disable_for_admins'] ) && current_user_can( 'manage_options' ) ) {
		return false;
	}

	/**
	 * Filters whether Rybbit tracks the current request.
	 *
	 * @param bool                 $track    Default true once the checks above pass.
	 * @param array<string, mixed> $settings Plugin settings.
	 */
	return (bool) apply_filters( 'weave_rybbit_analytics_should_track', true, $settings );
}

/**
 * Output the Rybbit tracking script tag in wp_head.
 *
 * The site ID goes in the script URL (?siteId=) as well as data-site-id.
 * Script optimisers (LiteSpeed Cache, WP Rocket, Perfmatters) rebuild script
 * tags and can drop data-* attributes; the tracker reads ?siteId= first.
 * data-no-optimize and data-no-defer keep LiteSpeed Cache from folding the
 * script into its combined bundle, which on 8 Dec 2026 silently stopped all
 * tracking on canterburyrugbyleague.co.nz. data-cfasync keeps Cloudflare
 * Rocket Loader off it.
 */
function output_tracking_script(): void {
	$settings = \WeaveRybbitAnalytics\SettingsPage\get_settings();

	if ( ! should_track( $settings ) ) {
		return;
	}

	$site_id = trim( (string) $settings['site_id'] );

	// Build the script src.
	if ( ! empty( $settings['proxy_enabled'] ) ) {
		$proxy_path = '/' . trim( (string) $settings['proxy_path'], '/' );
		$src        = $proxy_path . '/script.js';
	} else {
		$instance_url = rtrim( (string) $settings['instance_url'], '/' );
		$src          = $instance_url . '/api/script.js';
	}

	$src = add_query_arg( 'siteId', rawurlencode( $site_id ), $src );

	// Build the loading attribute(s).
	$loading = $settings['script_loading'] ?? 'defer';

	printf(
		'<script src="%s" %s data-site-id="%s" data-no-optimize="1" data-no-defer="1" data-cfasync="false"></script>' . "\n",
		esc_url( $src ),
		esc_attr( $loading ),
		esc_attr( $site_id )
	);
}
add_action( 'wp_head', __NAMESPACE__ . '\output_tracking_script', 1 );
