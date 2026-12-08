<?php
/**
 * Analytics page: the site's Rybbit dashboard inside wp-admin.
 *
 * Frames the site's private dashboard link (Rybbit: Site settings >
 * Dashboard Embed), the same way the Plausible plugin frames its shared
 * link. No API key is stored on the site: the private link only shows that
 * one site's dashboard, read-only.
 *
 * The page is a top-level "Analytics" item directly under Dashboard, shown
 * only once a link is saved. Admins, Editors and Website Owners see it
 * (edit_pages); the plugin's settings stay admin-only. On sites running the
 * Weave Dashboard, whose owner menu is an allowlist, the item adds itself to
 * that list after Dashboard.
 *
 * @package WeaveRybbitAnalytics
 */

declare( strict_types=1 );

namespace WeaveRybbitAnalytics\DashboardPage;

use WeaveRybbitAnalytics\SettingsPage;

defined( 'ABSPATH' ) || exit;

const SLUG = 'weave-rybbit-dashboard';

/**
 * Saved base link, or '' when the page is off.
 */
function base_url(): string {
	return (string) ( SettingsPage\get_settings()['dashboard_url'] ?? '' );
}

/**
 * Is a dashboard link configured?
 */
function enabled(): bool {
	return '' !== base_url();
}

/**
 * Who can see the page.
 */
function capability(): string {
	/**
	 * Filters the capability needed to view the Analytics page.
	 *
	 * @param string $cap Default edit_pages: Administrators, Editors and the
	 *                    Website Owner role (built on Editor).
	 */
	return (string) apply_filters( 'weave_rybbit_analytics_dashboard_capability', 'edit_pages' );
}

/**
 * The URL to frame: the saved base plus Rybbit's embed parameters.
 */
function embed_url(): string {
	$range  = (string) ( SettingsPage\get_settings()['dashboard_range'] ?? 'last-30-days' );
	$bucket = in_array( $range, [ 'today' ], true ) ? 'hour' : 'day';

	$url = add_query_arg(
		[
			'embed'       => 'true',
			'theme'       => 'light',
			'hideSidebar' => 'true',
			'wellKnown'   => $range,
			'bucket'      => $bucket,
		],
		base_url()
	);

	/**
	 * Filters the framed dashboard URL.
	 *
	 * @param string $url Embed URL.
	 */
	return (string) apply_filters( 'weave_rybbit_analytics_dashboard_embed_url', $url );
}

/**
 * Register the top-level Analytics menu item, under Dashboard.
 */
function add_page(): void {
	if ( ! enabled() ) {
		return;
	}

	add_menu_page(
		__( 'Analytics', 'weave-rybbit-analytics' ),
		__( 'Analytics', 'weave-rybbit-analytics' ),
		capability(),
		SLUG,
		__NAMESPACE__ . '\render',
		'dashicons-chart-area',
		3
	);
}
add_action( 'admin_menu', __NAMESPACE__ . '\add_page' );

/**
 * Keep the item in the Weave Dashboard owner menu, right after Dashboard.
 *
 * @param array $items Owner menu items keyed by id.
 * @return array
 */
function owner_menu( $items ) {
	if ( ! is_array( $items ) || ! enabled() || ! function_exists( 'WeaveDashboard\OwnerMenu\insert_after' ) ) {
		return $items;
	}

	return \WeaveDashboard\OwnerMenu\insert_after( $items, 'dashboard', 'rybbit_analytics', [ 'slug' => SLUG ] );
}
add_filter( 'weave_dashboard_owner_menu', __NAMESPACE__ . '\owner_menu' );

/**
 * Render the page.
 */
function render(): void {
	if ( ! current_user_can( capability() ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'weave-rybbit-analytics' ) );
	}
	?>
	<div class="wrap weave-rybbit-dashboard">
		<h1 class="screen-reader-text"><?php esc_html_e( 'Analytics', 'weave-rybbit-analytics' ); ?></h1>
		<iframe
			src="<?php echo esc_url( embed_url() ); ?>"
			title="<?php esc_attr_e( 'Website analytics', 'weave-rybbit-analytics' ); ?>"
			loading="eager"
			referrerpolicy="no-referrer"
		></iframe>
	</div>
	<?php
}

/**
 * Full-height frame on this screen only.
 *
 * @param string $hook Current screen hook.
 */
function enqueue( string $hook ): void {
	if ( 'toplevel_page_' . SLUG !== $hook ) {
		return;
	}

	wp_register_style( 'weave-rybbit-dashboard', false, [], WEAVE_RYBBIT_ANALYTICS_VERSION );
	wp_enqueue_style( 'weave-rybbit-dashboard' );
	wp_add_inline_style(
		'weave-rybbit-dashboard',
		'#wpcontent{padding-left:0}#wpbody-content{padding-bottom:0}'
		. '.weave-rybbit-dashboard{margin:0}'
		. '.weave-rybbit-dashboard iframe{display:block;width:100%;height:calc(100vh - 32px);border:0;background:#fff}'
		. '@media screen and (max-width:782px){.weave-rybbit-dashboard iframe{height:calc(100vh - 46px)}}'
		. '#wpfooter{display:none}'
	);
}
add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\enqueue' );
