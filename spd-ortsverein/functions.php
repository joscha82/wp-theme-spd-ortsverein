<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'after_setup_theme', function () {
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'style.css' );
} );

add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'spd-ortsverein-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );
} );

// Eigene Kategorie fuer die Block-Patterns
add_action( 'init', function () {
    register_block_pattern_category( 'spd-ortsverein', array(
        'label' => __( 'SPD Ortsverein', 'spd-ortsverein' ),
    ) );
} );

// Eigene Block-Kategorie (fuer den Inserter)
add_filter( 'block_categories_all', function ( $categories ) {
    array_unshift( $categories, array(
        'slug'  => 'spd-ortsverein',
        'title' => __( 'SPD Ortsverein', 'spd-ortsverein' ),
        'icon'  => null,
    ) );
    return $categories;
} );

// Eigene Bloecke registrieren (buildless: Editor-Skript mit expliziten Abhaengigkeiten)
add_action( 'init', function () {
    $version = wp_get_theme()->get( 'Version' );

    wp_register_script(
        'spd-hero-card-editor',
        get_theme_file_uri( 'blocks/hero-card/edit.js' ),
        array( 'wp-blocks', 'wp-block-editor', 'wp-element', 'wp-components', 'wp-i18n' ),
        $version,
        true
    );

    register_block_type( get_theme_file_path( 'blocks/hero-card' ) );

    wp_register_script(
        'spd-download-card-editor',
        get_theme_file_uri( 'blocks/download-card/edit.js' ),
        array( 'wp-blocks', 'wp-block-editor', 'wp-element', 'wp-components', 'wp-i18n' ),
        $version,
        true
    );

    register_block_type( get_theme_file_path( 'blocks/download-card' ) );
} );

/**
 * Theme-Selbstupdate aus öffentlichen GitHub-Releases (ohne Plugin, ohne Token).
 * Zeigt neue Versionen unter "Dashboard > Aktualisierungen" an und aktualisiert per Klick.
 */
if ( ! defined( 'SPD_OV_GH_REPO' ) ) {
    define( 'SPD_OV_GH_REPO', 'joscha82/wp-theme-spd-ortsverein' );
}

/**
 * Liefert das neueste Release von GitHub (gecacht), oder den String 'none'.
 *
 * @return array|string {version, package, url} oder 'none'.
 */
function spd_ov_get_latest_release( $force = false ) {
    $cache_key = 'spd_ov_latest_release';
    $cached    = get_transient( $cache_key );
    if ( ! $force && false !== $cached ) {
        return $cached;
    }

    $response = wp_remote_get(
        'https://api.github.com/repos/' . SPD_OV_GH_REPO . '/releases/latest',
        array(
            'timeout' => 10,
            'headers' => array(
                'Accept'     => 'application/vnd.github+json',
                'User-Agent' => 'spd-ortsverein-theme-updater',
            ),
        )
    );

    if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
        set_transient( $cache_key, 'none', 15 * MINUTE_IN_SECONDS );
        return 'none';
    }

    $data = json_decode( wp_remote_retrieve_body( $response ), true );
    if ( empty( $data['tag_name'] ) ) {
        set_transient( $cache_key, 'none', 15 * MINUTE_IN_SECONDS );
        return 'none';
    }

    // Das von der GitHub-Action gebaute ZIP-Asset suchen (oberster Ordner = Theme-Slug).
    $package = '';
    if ( ! empty( $data['assets'] ) && is_array( $data['assets'] ) ) {
        foreach ( $data['assets'] as $asset ) {
            if ( ! empty( $asset['browser_download_url'] ) && '.zip' === substr( (string) $asset['name'], -4 ) ) {
                $package = $asset['browser_download_url'];
                break;
            }
        }
    }

    $release = array(
        'version' => ltrim( (string) $data['tag_name'], 'vV' ),
        'package' => $package,
        'url'     => ! empty( $data['html_url'] ) ? $data['html_url'] : '',
    );

    set_transient( $cache_key, $release, HOUR_IN_SECONDS );
    return $release;
}

add_filter( 'pre_set_site_transient_update_themes', function ( $transient ) {
    if ( empty( $transient ) || ! is_object( $transient ) ) {
        return $transient;
    }

    // Bei "Erneut pruefen" (force-check) den eigenen Cache ueberspringen.
    $force   = ! empty( $_GET['force-check'] ); // phpcs:ignore WordPress.Security.NonceVerification
    $release = spd_ov_get_latest_release( $force );
    if ( 'none' === $release || empty( $release['package'] ) ) {
        return $transient;
    }

    $slug    = get_template();
    $current = wp_get_theme( $slug )->get( 'Version' );

    $item = array(
        'theme'       => $slug,
        'new_version' => $release['version'],
        'url'         => $release['url'],
        'package'     => $release['package'],
    );

    if ( version_compare( $release['version'], $current, '>' ) ) {
        $transient->response[ $slug ] = $item;
    } else {
        $item['new_version']            = $current;
        $transient->no_update[ $slug ]  = $item;
    }

    return $transient;
} );

// Cache nach einem Update leeren, damit der Hinweis sofort verschwindet.
add_action( 'upgrader_process_complete', function ( $upgrader, $options ) {
    if ( isset( $options['type'] ) && 'theme' === $options['type'] ) {
        delete_transient( 'spd_ov_latest_release' );
    }
}, 10, 2 );
