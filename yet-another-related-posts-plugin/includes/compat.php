<?php
/**
 * Functions to ensure compatibility with WordPress 3.7 or higher.
 *
 * @package yarpp
 *
 * @since 5.19
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'wp_get_additional_image_sizes' ) ) {
	/**
	 * Fetch additional image sizes.
	 *
	 * @since 5.19
	 *
	 * @global array $_wp_additional_image_sizes
	 *
	 * @return array Additional images sizes.
	 */
	function wp_get_additional_image_sizes() {
		global $_wp_additional_image_sizes;
		if ( ! $_wp_additional_image_sizes ) {
			$_wp_additional_image_sizes = array();// phpcs:ignore.
		}
		return $_wp_additional_image_sizes;
	}
}

if ( ! function_exists( 'wp_parse_list' ) ) {
	/**
	 * Converts a comma- or space-separated list of scalar values to an array.
	 *
	 * @since 5.1.0
	 *
	 * @param array|string $list List of values.
	 * @return array Array of values.
	 */
	function wp_parse_list( $list ) {
		if ( ! is_array( $list ) ) {
			return preg_split( '/[\s,]+/', $list, -1, PREG_SPLIT_NO_EMPTY );
		}
		return $list;
	}
}

if ( ! function_exists( 'wp_json_encode' ) ) {
	/**
	 * Encodes a value as JSON. WordPress 4.1 and later have their own version.
	 *
	 * @since 5.30.12
	 *
	 * @param mixed $data    Value to encode.
	 * @param int   $options Optional. Options for json_encode().
	 * @return string|false JSON, or false if the value can't be encoded.
	 */
	function wp_json_encode( $data, $options = 0 ) {
		return json_encode( $data, $options ); // phpcs:ignore WordPress.WP.AlternativeFunctions.json_encode_json_encode
	}
}
