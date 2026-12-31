/**
 * Handle special cases for survey initialization.
 */
function configureSurveyTabListener() {
	/**
	 * When the page is `page=wpcf7`, trigger the survey only the user is in our own tab `Actions`.
	 */
	const actionsTab = document.querySelector( '#redirect-panel-tab' );
	if ( ! actionsTab ) {
		return;
	}

	window.dispatchEvent(
		new CustomEvent( 'themeisle:survey:trigger:cancel' )
	);
	actionsTab.addEventListener( 'click', () => {
		window.tsdk_formbricks?.init( {} );
	} );
}
window.addEventListener(
	'themeisle:survey:loaded',
	configureSurveyTabListener
);
