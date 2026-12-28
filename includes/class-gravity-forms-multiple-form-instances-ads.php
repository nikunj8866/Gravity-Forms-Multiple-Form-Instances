<?php
/**
 * Add this code to your Multiple Form Instances Add-on for Gravity Forms plugin
 * This will display a dismissible admin notice promoting your Broken Image Fallback plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Gravity_Forms_Multiple_Form_Instances_Ads {

	private $notice_key  = 'mfigf_broken_image_fallback_notice';
	private $plugin_slug = 'broken-image-fallback'; // Replace with actual slug

	public function __construct() {
		add_action( 'admin_notices', array( $this, 'display_promotion_notice' ) );
		add_action( 'wp_ajax_dismiss_mfigf_promotion', array( $this, 'dismiss_notice' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Display the promotion notice
	 */
	public function display_promotion_notice() {
		// Only show on admin pages
		if ( ! is_admin() ) {
			return;
		}

		// Don't show if already dismissed
		if ( get_option( $this->notice_key . '_dismissed', false ) ) {
			return;
		}

		// Don't show if the promoted plugin is already installed
		if ( $this->is_plugin_installed() ) {
			return;
		}

		// Only show to users who can install plugins
		if ( ! current_user_can( 'install_plugins' ) ) {
			return;
		}

		// Only show on specific pages (optional - remove to show everywhere)
		$screen = get_current_screen();
		if ( ! in_array( $screen->id, array( 'plugins', 'dashboard', 'forms_page_gf_settings' ) ) ) {
			return;
		}

		$this->render_notice();
	}

	/**
	 * Render the actual notice HTML
	 */
	private function render_notice() {
		?>
		<div class="notice notice-info is-dismissible mfigf-promotion-notice">
			<div class="notice-content">
				<div class="notice-icon">
					<span class="dashicons dashicons-format-image"></span>
				</div>
				<div class="notice-text">
					<h3>New Plugin: Broken Image Fallback</h3>
					<p>
						<strong>Automatically handle broken images on your WordPress site!</strong> 
						Our new plugin replaces broken images with custom fallbacks, improving user experience and site professionalism.
					</p>
					<p class="features">
						✓ Automatic broken image detection &nbsp;|&nbsp; 
						✓ Custom fallback images &nbsp;|&nbsp; 
						✓ Lightweight & fast &nbsp;|&nbsp; 
						✓ Easy setup
					</p>
				</div>
				<div class="notice-actions">
					<a href="<?php echo esc_url( $this->get_plugin_install_url() ); ?>" class="button button-primary">
						Install Now
					</a>
					<a href="<?php echo esc_url( $this->get_plugin_info_url() ); ?>" class="button button-secondary" target="_blank">
						Learn More
					</a>
				</div>
			</div>
			<button type="button" class="notice-dismiss mfigf-dismiss-notice">
				<span class="screen-reader-text">Dismiss this notice.</span>
			</button>
		</div>
		<?php
	}

	/**
	 * Check if the promoted plugin is already installed
	 */
	private function is_plugin_installed() {
		$plugins = get_plugins();
		foreach ( $plugins as $plugin_path => $plugin_data ) {
			if ( strpos( $plugin_path, $this->plugin_slug ) !== false ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Get plugin installation URL
	 */
	private function get_plugin_install_url() {
		return wp_nonce_url(
			admin_url( 'update.php?action=install-plugin&plugin=' . $this->plugin_slug ),
			'install-plugin_' . $this->plugin_slug
		);
	}

	/**
	 * Get plugin information URL
	 */
	private function get_plugin_info_url() {
		return 'https://wordpress.org/plugins/' . $this->plugin_slug . '/';
	}

	/**
	 * Handle AJAX request to dismiss notice
	 */
	public function dismiss_notice() {
		// Verify nonce for security
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'mfigf_dismiss_nonce' ) ) {
			wp_die( 'Security check failed' );
		}

		// Mark notice as dismissed
		update_option( $this->notice_key . '_dismissed', true );

		wp_send_json_success();
	}

	/**
	 * Enqueue CSS and JS assets for notice functionality
	 */
	public function enqueue_assets() {
		// Only enqueue if notice hasn't been dismissed
		if ( get_option( $this->notice_key . '_dismissed', false ) ) {
			return;
		}

		$plugin_url     = plugin_dir_url( __DIR__ );
		$plugin_version = $this->get_plugin_version();

		// Enqueue CSS
		wp_enqueue_style(
			'mfigf-promotion-notice',
			$plugin_url . 'css/promotion-notice.css',
			array(),
			$plugin_version
		);

		// Enqueue JavaScript
		wp_enqueue_script(
			'mfigf-promotion-notice',
			$plugin_url . 'js/promotion-notice.js',
			array( 'jquery' ),
			$plugin_version,
			true
		);

		// Localize script for AJAX
		wp_localize_script(
			'mfigf-promotion-notice',
			'mfigf_promotion',
			array(
				'ajaxurl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'mfigf_dismiss_nonce' ),
			)
		);
	}

	/**
	 * Get plugin version
	 */
	private function get_plugin_version() {
		if ( ! function_exists( 'get_plugin_data' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$plugin_data = get_plugin_data( dirname( __DIR__, 1 ) . '/gf-multiple-form-instances.php' );
		return isset( $plugin_data['Version'] ) ? $plugin_data['Version'] : '1.1';
	}
}

// Initialize the promotion notice
new Gravity_Forms_Multiple_Form_Instances_Ads();

/**
 * Optional: Add a settings page section
 * Add this to your existing settings page
 */
function mfigf_add_other_plugins_section() {
	?>
	<div class="postbox mfigf-other-plugins-section">
		<h3 class="hndle"><span><?php esc_html_e( 'Our Other WordPress Plugins', 'multiple-gf-form-on-single-page' ); ?></span></h3>
		<div class="inside">
			<div class="mfigf-plugin-item">
				<div class="plugin-icon">
					<span class="dashicons dashicons-format-image"></span>
				</div>
				<div class="plugin-info">
					<h4>Broken Image Fallback</h4>
					<p>
						Automatically replace broken images with custom fallbacks. Keep your site looking professional even when images fail to load.
					</p>
				</div>
				<div>
					<a href="https://wordpress.org/plugins/broken-image-fallback/" target="_blank" class="button button-secondary">
						View Plugin
					</a>
				</div>
			</div>
		</div>
	</div>
	<?php
}
