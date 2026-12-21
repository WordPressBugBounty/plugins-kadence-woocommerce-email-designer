<?php
// Exit if accessed directly
if ( ! defined('ABSPATH') ) {
	exit;
}
/**
 * A class that extends WP_Customize_Setting so we can access
 * the protected updated method when importing options.
 *
 * @since 0.3
 */
class Kadence_Woomail_Import_Option extends WP_Customize_Setting {
	
	/**
	 * Import an option value for this setting.
	 *
	 * @since 0.3
	 * @since 1.5.20.1 Neutralizes Custom CSS before it is stored.
	 *
	 * @param mixed $value The option value.
	 * @return void
	 */
	public function import( $value ) {
		// An import does not run the setting's sanitize callback, so Custom CSS is neutralised here.
		if ( 'kt_woomail[custom_css]' === $this->id && is_string( $value ) ) {
			$value = Kadence_Woomail_Customizer::neutralize_css( $value );
		}

		$this->update( $value );
	}
}