<?php

use PHPUnit\Framework\TestCase;

class Test_Form_Instances extends TestCase {

	const HTML = "<div class='x gform_wrapper ' id='gform_wrapper_5'><form id='gform_5' action='/#gf_5'>"
		. "<label for='input_5_1'>Name</label><input name='input_1' id='input_5_1' />"
		. "<input type='hidden' name='gform_submit' value='5' />"
		. "<input type='hidden' name='gform_field_values' value='' /></form></div>";

	protected function setUp(): void {
		$_POST    = array();
		$_REQUEST = array();

		$GLOBALS['mfigf_test_ajax'] = false;
		unset( $GLOBALS['mfigf_test_filters']['gform_multiple_instances_enabled'] );

		$instances = new ReflectionProperty( Gravity_Forms_Multiple_Form_Instances::class, 'instances' );
		if ( PHP_VERSION_ID < 80100 ) {
			$instances->setAccessible( true );
		}
		$instances->setValue( $GLOBALS['gravity_forms_multiple_form_instances'], array() );
		unset( $GLOBALS['mfigf_test_filters']['gform_multiple_instances_strings'] );
	}

	/**
	 * Renders a second or later copy, which gets a random ID.
	 */
	private function render() {
		apply_filters( 'gform_get_form_filter', '', array( 'id' => 5 ) );
		return apply_filters( 'gform_get_form_filter', self::HTML, array( 'id' => 5 ) );
	}

	private function random_id( $html ) {
		$this->assertSame( 1, preg_match( "/name='gform_random_id' value='(\d+)'/", $html, $m ) );
		return $m[1];
	}

	public function test_replaces_form_id_in_html_ids() {
		$html = $this->render();
		$id   = $this->random_id( $html );

		$this->assertStringContainsString( "id='gform_wrapper_$id'", $html );
		$this->assertStringContainsString( "id='gform_$id'", $html );
		$this->assertStringContainsString( "for='input_{$id}_1'", $html );
		$this->assertStringContainsString( "id='input_{$id}_1'", $html );
		$this->assertStringContainsString( "#gf_$id'", $html );
		$this->assertStringContainsString( 'gform_wrapper_original_id_5', $html );
	}

	public function test_keeps_submitted_names_and_form_id() {
		$html = $this->render();

		$this->assertStringContainsString( "name='input_1'", $html );
		$this->assertStringContainsString( "name='gform_submit' value='5'", $html );
	}

	public function test_two_instances_get_different_ids() {
		$this->assertNotSame( $this->random_id( $this->render() ), $this->random_id( $this->render() ) );
	}

	public function test_reuses_submitted_random_id() {
		$_POST['gform_random_id'] = '4242';
		$this->assertSame( '4242', $this->random_id( $this->render() ) );
	}

	public function test_submitted_random_id_is_sanitised() {
		$_POST['gform_random_id'] = "77'><script>";
		$html                     = $this->render();
		$this->assertSame( '77', $this->random_id( $html ) );
		$this->assertStringNotContainsString( '<script>', $html );
	}

	public function test_strings_can_be_filtered() {
		add_filter(
			'gform_multiple_instances_strings',
			function ( $strings ) {
				$strings['Name'] = 'Full name';
				return $strings;
			}
		);
		$this->assertStringContainsString( '>Full name</label>', $this->render() );
	}

	/**
	 * Runs markup through the form filter with a known ID.
	 */
	private function replace( $html ) {
		$_POST['gform_random_id'] = '4242';
		apply_filters( 'gform_get_form_filter', '', array( 'id' => 5 ) );
		return apply_filters( 'gform_get_form_filter', $html, array( 'id' => 5 ) );
	}

	/**
	 * @dataProvider data_replaced
	 */
	public function test_replaces_id_in_current_markup( $html, $expected ) {
		$this->assertStringContainsString( $expected, $this->replace( $html ) );
	}

	public function data_replaced() {
		return array(
			array( '<div id="field_5_1" class="gfield">', 'id="field_4242_1" class="field_original_id_5_1 gfield"' ),
			array( "<form id='x' data-formid='5'>", "data-formid='4242'" ),
			array( "<input data-js='gform_submission_method_5' />", "data-js='gform_submission_method_4242'" ),
			array( "<input id='gform_source_page_number_5' />", "id='gform_source_page_number_4242'" ),
			array( "<button id='datepicker_toggle_input_5_6'>", "id='datepicker_toggle_input_4242_6'" ),
			array( "<iframe name='gform_ajax_frame_5'>", "name='gform_ajax_frame_4242'" ),
			array( '<a href="#field_5_1">', 'href="#field_4242_1"' ),
			array( '<script>document.getElementById( "gform_wrapper_5" )</script>', '"gform_wrapper_4242"' ),
			array( '<script>gform.core.triggerPostRenderEvents( 5, 1 );</script>', 'triggerPostRenderEvents( 4242, 1 )' ),
			array( '<script>gf_apply_rules(5, [4], true);</script>', 'gf_apply_rules(4242, [4], true)' ),
			array( '<script>if(formId == 5) {}</script>', 'if(formId == 4242)' ),
			array( '<script>[{ formId: "5", currentPage: "1" }]</script>', 'formId: "4242", currentPage: "1"' ),
			array( '<script>gf_global["number_formats"][5] = {}</script>', '["number_formats"][4242]' ),
			array( "<script>jQuery(document).trigger('gform_page_loaded', [5, current_page]);</script>", '[4242, current_page]' ),
			array(
				"<div data-settings='{&quot;multipart_params&quot;:{&quot;form_id&quot;:5,&quot;field_id&quot;:7}}'>",
				'&quot;form_id&quot;:4242,&quot;mfigf_form_id&quot;:5,&quot;field_id&quot;:7',
			),
		);
	}

	/**
	 * @dataProvider data_kept
	 */
	public function test_leaves_other_values_alone( $html ) {
		$this->assertSame( $html, $this->replace( $html ) );
	}

	public function data_kept() {
		return array(
			'other form'       => array( "<div id='gform_wrapper_55'>" ),
			'field name'       => array( "<input name='input_5' />" ),
			'server names'     => array( "<input name='is_submit_5' value='1' /><input name='gform_target_page_number_5' />" ),
			'typed value'      => array( '<input value="field_5_1 gform_5" />' ),
			'page text'        => array( '<textarea>field_5_1</textarea><p>gform_5 and 5 < 6 isn\'t code</p>' ),
			'choice value'     => array( '<script>x = {"value":"field_5_1"}</script>' ),
			'list field class' => array( "<td class='gfield_list_5_cell1'>" ),
			'rich text editor' => array( '<div id="wp-input_5_8-wrap"><textarea id="input_5_8"></textarea></div>' ),
		);
	}

	public function test_footer_scripts_are_repeated_for_every_copy() {
		$ids     = array( $this->random_id( $this->render() ), $this->random_id( $this->render() ) );
		$scripts = apply_filters( 'gform_footer_init_scripts_filter', '<script>gf_apply_rules(5, [4], true);</script>', array( 'id' => 5 ) );

		foreach ( $ids as $id ) {
			$this->assertStringContainsString( "gf_apply_rules($id, ", $scripts );
		}
		// The first copy keeps the form ID. Each render() adds one more copy that isn't checked here.
		$this->assertStringContainsString( 'gf_apply_rules(5, ', $scripts );
	}

	public function test_confirmation_uses_submitted_id() {
		$_POST = array(
			'gform_random_id' => '4242',
			'gform_submit'    => '5',
		);
		$html  = "<div id='gform_confirmation_wrapper_5'>Thanks</div>";

		$this->assertSame( "<div id='gform_confirmation_wrapper_4242'>Thanks</div>", apply_filters( 'gform_get_form_confirmation_filter', $html, array( 'id' => 5 ) ) );
		$this->assertSame( $html, apply_filters( 'gform_get_form_confirmation_filter', $html, array( 'id' => 6 ) ) );
	}

	public function test_first_copy_keeps_the_form_id() {
		$html = apply_filters( 'gform_get_form_filter', self::HTML, array( 'id' => 5 ) );
		$this->assertSame( str_replace( ' gform_wrapper ', ' gform_wrapper gform_wrapper_original_id_5 ', self::HTML ), $html );
	}

	public function test_ajax_submission_of_the_first_copy_keeps_the_form_id() {
		$GLOBALS['mfigf_test_ajax'] = true;
		$_POST                      = array( 'gform_submit' => '5' );
		$this->assertStringContainsString( "id='gform_5'", apply_filters( 'gform_get_form_filter', self::HTML, array( 'id' => 5 ) ) );
	}

	public function test_form_loaded_by_ajax_gets_a_random_id() {
		$GLOBALS['mfigf_test_ajax'] = true;
		$this->assertStringNotContainsString( "id='gform_5'", apply_filters( 'gform_get_form_filter', self::HTML, array( 'id' => 5 ) ) );
	}

	public function test_can_be_turned_off() {
		$form = array(
			'id'            => 5,
			'mfigfDisabled' => '1',
		);
		apply_filters( 'gform_get_form_filter', self::HTML, $form );
		$this->assertSame( self::HTML, apply_filters( 'gform_get_form_filter', self::HTML, $form ) );
		$this->assertSame( 3, apply_filters( 'gform_tabindex', 3, $form ) );

		add_filter( 'gform_multiple_instances_enabled', function () {
			return false;
		} );
		$this->assertSame( self::HTML, apply_filters( 'gform_get_form_filter', self::HTML, array( 'id' => 5 ) ) );
	}

	public function test_removes_numbered_tab_order() {
		$this->assertSame( 0, apply_filters( 'gform_tabindex', 1, array( 'id' => 5 ) ) );
	}

	public function test_only_one_copy_keeps_the_submitted_id_on_a_full_page_load() {
		$_POST = array(
			'gform_random_id' => '4242',
			'gform_submit'    => '5',
		);
		$this->assertSame( '4242', $this->random_id( $this->render() ) );
		$this->assertNotSame( '4242', $this->random_id( $this->render() ) );
	}

	public function test_restores_real_form_id_for_the_server() {
		$_POST = array(
			'form_id'         => '4242',
			'gform_random_id' => '4242',
			'gform_submit'    => '5',
		);
		$GLOBALS['gravity_forms_multiple_form_instances']->restore_form_id();
		$this->assertSame( '5', $_POST['form_id'] );
		$this->assertSame( '5', $_REQUEST['form_id'] );
	}

	public function test_leaves_unrelated_form_id_requests_alone() {
		$_POST = array( 'form_id' => '9' );
		$GLOBALS['gravity_forms_multiple_form_instances']->restore_form_id();
		$this->assertSame( array( 'form_id' => '9' ), $_POST );
	}

	public function test_filter_receives_both_ids() {
		$seen = array();
		add_filter(
			'gform_multiple_instances_strings',
			function ( $strings, $form_id, $random_id ) use ( &$seen ) {
				$seen = array( $form_id, $random_id );
				return $strings;
			}
		);
		$this->replace( self::HTML );
		$this->assertSame( array( 5, 4242 ), $seen );
	}
}
