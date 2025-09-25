/**
 * Promotion Notice JavaScript
 * Multiple Form Instances Add-on for Gravity Forms
 */

(function ($) {
	'use strict';

	/**
	 * Initialize promotion notice functionality
	 */
	function initPromotionNotice() {
		// Handle dismiss button click
		$( document ).on(
			'click',
			'.mfigf-promotion-notice .notice-dismiss, .mfigf-dismiss-notice',
			function (e) {
				e.preventDefault();

				var $notice = $( this ).closest( '.mfigf-promotion-notice' );

				// Make AJAX request to dismiss notice
				$.ajax(
				{
					url: ajaxurl,
					type: 'POST',
					data: {
						action: 'dismiss_mfigf_promotion',
						nonce: mfigf_promotion.nonce
					},
					beforeSend: function () {
						// Add loading state
						$notice.find( '.notice-actions .button' ).prop( 'disabled', true );
					},
					success: function (response) {
						if (response.success) {
							// Fade out the notice
							$notice.fadeOut(
							300,
							function () {
								$( this ).remove();
							}
								);
						} else {
							// Handle error
							console.error( 'Failed to dismiss notice:', response.data );
							$notice.find( '.notice-actions .button' ).prop( 'disabled', false );
						}
					},
					error: function (xhr, status, error) {
						// Handle AJAX error
						console.error( 'AJAX error:', error );
						$notice.find( '.notice-actions .button' ).prop( 'disabled', false );
					}
				}
				);
			}
			);

		// Handle install button click
		$( document ).on(
			'click',
			'.mfigf-promotion-notice .button-primary',
			function (e) {
				var $button      = $( this );
				var originalText = $button.text();

				// Update button state
				$button.text( 'Installing...' ).prop( 'disabled', true );

				// Re-enable after a delay (in case the page redirects)
				setTimeout(
				function () {
					$button.text( originalText ).prop( 'disabled', false );
				},
				5000
				);
			}
			);
	}

	/**
	 * Initialize when document is ready
	 */
	$( document ).ready(
		function () {
			initPromotionNotice();
		}
		);

})( jQuery );
