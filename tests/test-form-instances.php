<?php

use PHPUnit\Framework\TestCase;

class Test_Form_Instances extends TestCase {

	const HTML = "<div class='x gform_wrapper ' id='gform_wrapper_5'><form id='gform_5' action='/#gf_5'>"
		. "<label for='input_5_1'>Name</label><input name='input_1' id='input_5_1' />"
		. "<input type='hidden' name='gform_submit' value='5' />"
		. "<input type='hidden' name='gform_field_values' value='' /></form></div>";

	protected function setUp(): void {
		$_POST = array();
		unset( $GLOBALS['mfigf_test_filters']['gform_multiple_instances_strings'] );
	}

	private function render() {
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
}
