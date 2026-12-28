<?php
/**
 * Plugin Name: Multiple Form Instances Add-on for Gravity Forms
 * Description: Run multiple instances of the same Gravity Forms form on a single page (with AJAX) without conflicts. Unofficial add-on.
 * Author: Nikunj
 * Author URI: https://github.com/nikunj8866/
 * Version: 1.4
 * License: GPL2
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once plugin_dir_path(__FILE__) . 'includes/class-gravity-forms-multiple-form-instances-ads.php';
/**
 * The main plugin class.
 *
 * The first copy of a form keeps its form ID. Every further copy gets a random ID,
 * which is used in the page (HTML IDs, classes and scripts), while field names,
 * submitted values and everything the server reads keep the real form ID.
 */
class Gravity_Forms_Multiple_Form_Instances {

	/**
	 * IDs given out during this request, grouped by form ID. The first copy uses the form ID.
	 *
	 * @var array
	 */
	private $instances = array();

	/**
	 * Hooks the plugin into Gravity Forms.
	 */
	public function __construct() {
		add_filter( 'gform_get_form_filter', array( $this, 'gform_get_form_filter_multiple' ), 10, 2 );
		add_filter( 'gform_get_form_confirmation_filter', array( $this, 'filter_confirmation' ), 10, 2 );
		add_filter( 'gform_footer_init_scripts_filter', array( $this, 'filter_footer_scripts' ), 10, 2 );
		add_filter( 'gform_ajax_submission_result', array( $this, 'filter_ajax_result' ) );
		add_filter( 'gform_tabindex', array( $this, 'filter_tabindex' ), 5, 2 );
		add_filter( 'gform_form_settings_fields', array( $this, 'add_form_setting' ) );
		add_action( 'init', array( $this, 'restore_form_id' ), 0 );
	}

	/**
	 * Replaces the form ID with a unique ID in the form markup.
	 *
	 * @param string $form_string The form HTML.
	 * @param array  $form        The form settings.
	 * @return string
	 */
	public function gform_get_form_filter_multiple( $form_string, $form ) {
		if ( ! $this->is_enabled( $form ) ) {
			return $form_string;
		}

		$form_id   = absint( $form['id'] );
		$random_id = $this->get_random_id( $form_id );

		$this->instances[ $form_id ][] = $random_id;

		return $this->replace_form_id( $this->add_original_id_classes( $form_string, $form_id ), $form_id, $random_id );
	}

	/**
	 * Turns off the numbered tab order, which makes the Tab key jump between forms.
	 *
	 * Without it, browsers follow the order of the fields on the page.
	 *
	 * @param int|bool $tabindex The first tab index.
	 * @param array    $form     The form settings.
	 * @return int|bool
	 */
	public function filter_tabindex( $tabindex, $form = array() ) {
		return $this->is_enabled( $form ) ? 0 : $tabindex;
	}

	/**
	 * Adds a switch to the form settings that turns the plugin off for one form.
	 *
	 * @param array $fields The form settings sections.
	 * @return array
	 */
	public function add_form_setting( $fields ) {
		$fields['mfigf'] = array(
			'title'  => esc_html__( 'Multiple Form Instances', 'multiple-gf-form-on-single-page' ),
			'fields' => array(
				array(
					'name'    => 'mfigfDisabled',
					'type'    => 'toggle',
					'label'   => esc_html__( 'Turn off multiple instances for this form', 'multiple-gf-form-on-single-page' ),
					'tooltip' => esc_html__( 'Use this if the form conflicts with another add-on. The form will then only work once per page.', 'multiple-gf-form-on-single-page' ),
				),
			),
		);

		return $fields;
	}

	/**
	 * Whether the plugin should handle this form.
	 *
	 * @param array $form The form settings.
	 * @return bool
	 */
	private function is_enabled( $form ) {
		// GP Nested Forms loads its child forms in its own requests and finds them by form ID.
		$action  = isset( $_REQUEST['action'] ) && is_string( $_REQUEST['action'] ) ? sanitize_key( $_REQUEST['action'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$enabled = empty( $form['mfigfDisabled'] ) && 0 !== strpos( $action, 'gpnf_' );

		/**
		 * Filters whether the plugin handles a form.
		 *
		 * @param bool  $enabled Whether to give further copies of the form their own ID.
		 * @param array $form    The form settings.
		 */
		return (bool) apply_filters( 'gform_multiple_instances_enabled', $enabled, $form );
	}

	/**
	 * Replaces the form ID in the confirmation, so it matches the form it takes the place of.
	 *
	 * @param string $confirmation The confirmation HTML.
	 * @param array  $form         The form settings.
	 * @return string
	 */
	public function filter_confirmation( $confirmation, $form ) {
		$form_id   = absint( $form['id'] );
		$random_id = $this->get_submitted_id( $form_id );

		if ( ! $random_id || ! is_string( $confirmation ) ) {
			return $confirmation;
		}

		return $this->replace_form_id( $confirmation, $form_id, $random_id );
	}

	/**
	 * Repeats the footer scripts for every copy of the form.
	 *
	 * Gravity Forms prints these scripts once per form ID, after all copies are rendered.
	 *
	 * @param string $scripts The script tags.
	 * @param array  $form    The form settings.
	 * @return string
	 */
	public function filter_footer_scripts( $scripts, $form ) {
		$form_id = absint( $form['id'] );

		if ( empty( $this->instances[ $form_id ] ) ) {
			return $scripts;
		}

		$output = '';
		foreach ( array_unique( $this->instances[ $form_id ] ) as $random_id ) {
			$output .= $this->replace_form_id( $scripts, $form_id, $random_id );
		}

		return $output;
	}

	/**
	 * Replaces the form ID in the parts of an "ajax" submission response that skip the form filter.
	 *
	 * @param array $result The submission result.
	 * @return array
	 */
	public function filter_ajax_result( $result ) {
		$form_id   = isset( $result['form']['id'] ) ? absint( $result['form']['id'] ) : 0;
		$random_id = $this->get_submitted_id( $form_id );

		if ( ! $form_id || ! $random_id ) {
			return $result;
		}

		foreach ( array( 'page_markup', 'validation_summary' ) as $key ) {
			if ( ! empty( $result[ $key ] ) && is_string( $result[ $key ] ) ) {
				$result[ $key ] = $this->replace_form_id( $result[ $key ], $form_id, $random_id );
			}
		}

		return $result;
	}

	/**
	 * Gives Gravity Forms the real form ID back when its scripts send the random one.
	 *
	 * Applies to multi-file uploads and to the "ajax" submission method. Gravity Forms
	 * runs its own security checks on the restored ID afterwards.
	 */
	public function restore_form_id() {
		// phpcs:disable WordPress.Security.NonceVerification.Missing
		if ( empty( $_POST['form_id'] ) ) {
			return;
		}

		$form_id = 0;
		if ( isset( $_POST['mfigf_form_id'] ) ) {
			$form_id = absint( $_POST['mfigf_form_id'] );
		} elseif ( isset( $_POST['gform_random_id'], $_POST['gform_submit'] ) && absint( $_POST['form_id'] ) === absint( $_POST['gform_random_id'] ) ) {
			$form_id = absint( $_POST['gform_submit'] );
		}
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		if ( $form_id ) {
			$_POST['form_id']    = (string) $form_id;
			$_REQUEST['form_id'] = (string) $form_id;
		}
	}

	/**
	 * Returns the random ID submitted with this form, or 0.
	 *
	 * @param int $form_id The form ID.
	 * @return int
	 */
	private function get_submitted_id( $form_id ) {
		// phpcs:disable WordPress.Security.NonceVerification.Missing
		if ( ! isset( $_POST['gform_random_id'] ) ) {
			return 0;
		}

		// Another form on the page was submitted.
		if ( isset( $_POST['gform_submit'] ) && absint( $_POST['gform_submit'] ) !== $form_id ) {
			return 0;
		}

		return absint( $_POST['gform_random_id'] );
		// phpcs:enable WordPress.Security.NonceVerification.Missing
	}

	/**
	 * Returns the ID for the copy being rendered.
	 *
	 * The first copy on a page keeps the form ID, so custom CSS and other add-ons
	 * keep working. A submitted copy keeps the ID it had.
	 *
	 * @param int $form_id The form ID.
	 * @return int
	 */
	private function get_random_id( $form_id ) {
		$submitted_id = $this->get_submitted_id( $form_id );
		$used         = isset( $this->instances[ $form_id ] ) ? $this->instances[ $form_id ] : array();

		// phpcs:disable WordPress.Security.NonceVerification.Missing
		$is_submitted = isset( $_POST['gform_submit'] ) && absint( $_POST['gform_submit'] ) === $form_id;
		$is_ajax      = isset( $_POST['gform_ajax'] ) || wp_doing_ajax();
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		// The response replaces the copy that was submitted.
		if ( $is_submitted && $is_ajax ) {
			return $submitted_id ? $submitted_id : $form_id;
		}

		// A form loaded into the page later, such as in a popup, may already be on that page.
		if ( ! $is_ajax && ! in_array( $form_id, $used, true ) ) {
			return $form_id;
		}

		if ( $submitted_id && ! in_array( $submitted_id, $used, true ) ) {
			return $submitted_id;
		}

		return wp_rand( 100000, 999999999 );
	}

	/**
	 * Adds classes with the original IDs, so CSS can target every copy of a form or field.
	 *
	 * @param string $html    The form HTML.
	 * @param int    $form_id The form ID.
	 * @return string
	 */
	private function add_original_id_classes( $html, $form_id ) {
		$html   = str_replace( ' gform_wrapper ', ' gform_wrapper gform_wrapper_original_id_' . $form_id . ' ', $html );
		$result = preg_replace( '~(<[a-z]+\s+id=(["\'])field_(' . $form_id . '_\d+)\2[^>]*?\sclass=["\'])~i', '$1field_original_id_$3 ', $html );

		return null === $result ? $html : $result;
	}

	/**
	 * Replaces the form ID in a piece of Gravity Forms output.
	 *
	 * @param string $html      The HTML.
	 * @param int    $form_id   The form ID.
	 * @param int    $random_id The ID to use instead.
	 * @return string
	 */
	private function replace_form_id( $html, $form_id, $random_id ) {
		if ( $random_id === $form_id ) {
			return $html;
		}

		$random_field = "<input type='hidden' name='gform_random_id' value='" . $random_id . "' />";
		$values_field = "<input type='hidden' name='gform_field_values'";

		$strings = array(
			$values_field => $random_field . $values_field,
		);

		/**
		 * Filters extra strings to replace in the form markup and scripts.
		 *
		 * @param array $strings   Pairs of find => replace.
		 * @param int   $form_id   The original form ID.
		 * @param int   $random_id The ID used for this copy of the form.
		 */
		$strings = apply_filters( 'gform_multiple_instances_strings', $strings, $form_id, $random_id );

		foreach ( $strings as $find => $replace ) {
			$html = str_replace( $find, $replace, $html );
		}

		$patterns = $this->get_patterns( $html, $form_id );

		// Only look at scripts, styles and tags. Text on the page is never changed.
		$result = preg_replace_callback(
			'~<(script|style)\b[^>]*+>.*?</\1\s*>|<[a-z](?:[^>"\']++|"[^"]*+"|\'[^\']*+\')*+>~is',
			function ( $matches ) use ( $patterns, $random_id ) {
				return $this->replace_in_code( $matches[0], ! empty( $matches[1] ), $patterns, $random_id );
			},
			$html
		);

		if ( null === $result ) {
			return $html;
		}

		// Forms without the usual hidden fields, such as the "save and continue" email form.
		if ( false === strpos( $result, "name='gform_random_id'" ) ) {
			$with_field = preg_replace( '~<form\b[^>]*\bid=["\']gform_' . $random_id . '["\'][^>]*>~i', '$0' . $random_field, $result );
			$result     = null === $with_field ? $result : $with_field;
		}

		return $result;
	}

	/**
	 * Builds the patterns that find the form ID. Each one captures the text before the ID.
	 *
	 * @param string $html    The HTML that will be searched.
	 * @param int    $form_id The form ID.
	 * @return array
	 */
	private function get_patterns( $html, $form_id ) {
		// WordPress sets up rich text editors by their original ID, outside the form markup.
		$not_editor = '';
		if ( preg_match_all( '~\bwp-input_' . $form_id . '_(\d+)-wrap\b~', $html, $editors ) ) {
			$not_editor = '(?!input_' . $form_id . '_(?:' . implode( '|', array_unique( $editors[1] ) ) . ')\b)';
		}

		return array(
			// HTML IDs and classes, such as gform_wrapper_1 and gfield_price_1_2. List field classes hold a field ID, and the original ID class must stay.
			'~(?<![\w-])((?!gfield_list_|gform_wrapper_original_id_)(?:gforms?|gf|gfield|ginput|validation|live_validation|extensions)(?:_[a-z]+)*_)' . $form_id . '(?!\d)~i',
			// IDs that always have a field ID after the form ID. Field names, such as input_1, don't match.
			'~(?<![\w-])(' . $not_editor . '(?:[a-z]+_)*(?:input|field|choice|label)_)' . $form_id . '(?=_\d)~i',
			'~(\bdata-formid\s*=\s*["\']?)' . $form_id . '(?!\d)~',
			// Function calls with the form ID first, such as gf_apply_rules(1, ...).
			'~(\b(?:gform|gf_|GF)[\w.]*\(\s*["\']?)' . $form_id . '(?=["\']?\s*[,)])~',
			// Events, such as trigger('gform_page_loaded', [1, ...]).
			'~(\btrigger(?:Handler)?\(\s*["\']gform_\w+["\']\s*,\s*\[\s*["\']?)' . $form_id . '(?=["\']?\s*[,\]])~',
			// Settings stored by form ID, such as gf_global["number_formats"][1].
			'~(\b(?:gf_form_conditional_logic|number_formats|gfcalc|_gformPriceFields)["\']?\]?\[\s*["\']?)' . $form_id . '(?=["\']?\s*\])~',
			// formId: 1 and formId == 1.
			'~(\bformId(?:"|\'|&quot;)?\s*(?::|={2,3})\s*(?:"|\'|&quot;)?)' . $form_id . '(?!\d)~',
		);
	}

	/**
	 * Replaces the form ID in one script, style or tag.
	 *
	 * @param string $code      The script, style or tag.
	 * @param bool   $is_script Whether this is a script or style, not a single tag.
	 * @param array  $patterns  Patterns from get_patterns().
	 * @param int    $random_id The ID to use instead.
	 * @return string
	 */
	private function replace_in_code( $code, $is_script, $patterns, $random_id ) {
		// Leave submitted names, user-entered values and file URLs alone.
		$keep = $is_script
			? '~("(?:value|text)"\s*:\s*"(?:[^"\\\\]++|\\\\.)*+")~s'
			: '~(\s(?:value|placeholder|title|alt|src|name(?!=["\']gform_ajax_frame_)|href(?!=["\']\#))=(?:"[^"]*+"|\'[^\']*+\'))~i';

		$parts = preg_split( $keep, $code, -1, PREG_SPLIT_DELIM_CAPTURE );
		if ( false === $parts ) {
			return $code;
		}

		foreach ( $parts as $index => $part ) {
			// Odd parts are the ones to keep.
			if ( $index % 2 ) {
				continue;
			}

			// The uploader uses form_id both in the page and in its request, so send the real ID along.
			if ( ! $is_script && false !== strpos( $part, 'multipart_params' ) ) {
				$part = preg_replace( '~("|&quot;)form_id\1:("|&quot;|)(\d+)\2~', '$1form_id$1:' . $random_id . ',$1mfigf_form_id$1:$3', $part );
			}

			$replaced = preg_replace( $patterns, '${1}' . $random_id, $part );
			if ( null !== $replaced ) {
				$parts[ $index ] = $replaced;
			}
		}

		return implode( '', $parts );
	}
}

// initialize the plugin
global $gravity_forms_multiple_form_instances;
$gravity_forms_multiple_form_instances = new Gravity_Forms_Multiple_Form_Instances();
