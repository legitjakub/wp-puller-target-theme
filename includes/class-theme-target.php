<?php
/**
 * Target theme resolver for WP Puller.
 *
 * @package WP_Puller
 * @since 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * WP_Puller_Theme_Target Class.
 */
class WP_Puller_Theme_Target {

    /**
     * Get the configured target theme stylesheet.
     *
     * Falls back to the active theme for backward compatibility.
     *
     * @return string
     */
    public static function get_stylesheet() {
        $active = get_stylesheet();
        $saved  = sanitize_text_field( get_option( 'wp_puller_target_theme', $active ) );

        if ( empty( $saved ) || ! self::exists( $saved ) ) {
            return $active;
        }

        return $saved;
    }

    /**
     * Get the configured target theme object.
     *
     * @return WP_Theme
     */
    public static function get_theme() {
        return wp_get_theme( self::get_stylesheet() );
    }

    /**
     * Check whether a theme stylesheet is installed.
     *
     * @param string $stylesheet Theme stylesheet.
     * @return bool
     */
    public static function exists( $stylesheet ) {
        $stylesheet = sanitize_text_field( $stylesheet );

        if ( empty( $stylesheet ) ) {
            return false;
        }

        $themes = wp_get_themes();

        return isset( $themes[ $stylesheet ] );
    }

    /**
     * Get all installed themes.
     *
     * @return WP_Theme[]
     */
    public static function get_available_themes() {
        $themes = wp_get_themes();

        uasort( $themes, function( $first, $second ) {
            return strcasecmp( $first->get( 'Name' ), $second->get( 'Name' ) );
        } );

        return $themes;
    }
}
