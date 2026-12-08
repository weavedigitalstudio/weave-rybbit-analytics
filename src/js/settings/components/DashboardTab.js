/**
 * Analytics Dashboard tab.
 *
 * The site's Rybbit private dashboard link, framed on the Analytics page
 * under Dashboard in wp-admin, and the date range it opens on.
 */
import {
	PanelBody,
	PanelRow,
	TextControl,
	SelectControl,
	Button,
	ExternalLink,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

const RANGES = [
	{ label: __( 'Today', 'weave-rybbit-analytics' ), value: 'today' },
	{ label: __( 'Last 7 days', 'weave-rybbit-analytics' ), value: 'last-7-days' },
	{ label: __( 'Last 30 days', 'weave-rybbit-analytics' ), value: 'last-30-days' },
	{ label: __( 'This month', 'weave-rybbit-analytics' ), value: 'this-month' },
	{ label: __( 'Last month', 'weave-rybbit-analytics' ), value: 'last-month' },
	{ label: __( 'This year', 'weave-rybbit-analytics' ), value: 'this-year' },
];

export default function DashboardTab( {
	settings,
	setSettings,
	saveSettings,
	isSaving,
} ) {
	const updateSetting = ( key, value ) => {
		setSettings( { ...settings, [ key ]: value } );
	};

	const pageUrl = window.weaveRybbitAnalytics?.dashboardPageUrl;

	return (
		<div style={ { marginTop: '16px' } }>
			<PanelBody
				title={ __( 'Analytics Page', 'weave-rybbit-analytics' ) }
				initialOpen
			>
				<PanelRow>
					<TextControl
						__nextHasNoMarginBottom
						label={ __( 'Private dashboard link', 'weave-rybbit-analytics' ) }
						help={ __(
							'In Rybbit: Site settings > Dashboard Embed, turn on the private link and paste the "Try it out" link or the iframe code here. Once saved, an Analytics item appears under Dashboard for Administrators, Editors and Website Owners. Leave blank to hide it. Anyone with this link can view the read-only dashboard, so do not share it elsewhere.',
							'weave-rybbit-analytics'
						) }
						value={ settings.dashboard_url || '' }
						onChange={ ( value ) =>
							updateSetting( 'dashboard_url', value )
						}
					/>
				</PanelRow>
				<PanelRow>
					<SelectControl
						__nextHasNoMarginBottom
						label={ __( 'Opens on', 'weave-rybbit-analytics' ) }
						value={ settings.dashboard_range || 'last-30-days' }
						options={ RANGES }
						onChange={ ( value ) =>
							updateSetting( 'dashboard_range', value )
						}
					/>
				</PanelRow>
				{ settings.dashboard_url && pageUrl && (
					<PanelRow>
						<ExternalLink href={ pageUrl }>
							{ __( 'Open the Analytics page', 'weave-rybbit-analytics' ) }
						</ExternalLink>
					</PanelRow>
				) }
			</PanelBody>

			<div style={ { marginTop: '16px' } }>
				<Button
					variant="primary"
					isBusy={ isSaving }
					disabled={ isSaving }
					onClick={ () => saveSettings( settings ) }
				>
					{ isSaving
						? __( 'Saving…', 'weave-rybbit-analytics' )
						: __( 'Save Settings', 'weave-rybbit-analytics' ) }
				</Button>
			</div>
		</div>
	);
}
