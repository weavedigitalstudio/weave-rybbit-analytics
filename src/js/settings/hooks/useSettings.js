/**
 * Custom hook for reading and saving plugin settings.
 *
 * Uses the WordPress REST API settings endpoint (/wp/v2/settings)
 * which is exposed by register_setting() with show_in_rest in
 * inc/settings-page.php.
 */
import { useState, useEffect } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';

const OPTION_KEY = 'weave_rybbit_settings';

export function useSettings() {
	const [ settings, setSettings ] = useState( null );
	const [ isSaving, setIsSaving ] = useState( false );
	const [ notice, setNotice ] = useState( null );

	// Load settings on mount.
	useEffect( () => {
		apiFetch( { path: '/wp/v2/settings' } ).then( ( response ) => {
			// Options saved by an older version lack newer keys; fill them
			// from the PHP defaults so toggles show what is really in effect.
			setSettings( {
				...( window.weaveRybbitAnalytics?.defaults || {} ),
				...( response[ OPTION_KEY ] || {} ),
			} );
		} );
	}, [] );

	/**
	 * Save settings to the database via the REST API.
	 *
	 * @param {Object} newSettings The settings object to save.
	 */
	const saveSettings = async ( newSettings ) => {
		setIsSaving( true );
		setNotice( null );

		try {
			const response = await apiFetch( {
				path: '/wp/v2/settings',
				method: 'POST',
				data: { [ OPTION_KEY ]: newSettings },
			} );

			const saved = response[ OPTION_KEY ];
			setSettings( saved );

			// The server drops any dashboard link that is not a Rybbit
			// private link, so a pasted link that comes back empty was refused.
			if ( newSettings.dashboard_url && ! saved.dashboard_url ) {
				setNotice( {
					status: 'warning',
					message:
						'Settings saved, but the dashboard link was not a Rybbit private link (Site settings > Dashboard Embed), so it was cleared.',
				} );
			} else {
				setNotice( {
					status: 'success',
					message: 'Settings saved successfully.',
				} );
			}
		} catch ( error ) {
			setNotice( {
				status: 'error',
				message: error.message || 'Failed to save settings.',
			} );
		}

		setIsSaving( false );
	};

	return { settings, setSettings, saveSettings, isSaving, notice, setNotice };
}
