<?php
/**
 * Google AdSense site code.
 *
 * Adds the AdSense loader and verification meta to eligible content pages so
 * Google can verify the site and, once approved, serve Auto ads / the consent message configured in AdSense.
 * No ad is displayed by this file; manual slots still come from petzenai_ad() and need slot ids.
 *
 * Publisher id: the value saved in WordPress admin > PetZenAI SEO (or the Customizer) if set, else the default below, which
 * must match /ads.txt.
 * Disable with: define( 'PZ_DISABLE_ADSENSE', true );
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/** The site's AdSense publisher id (the same one published in /ads.txt). */
if ( ! defined( 'PZ_ADSENSE_DEFAULT_PUB' ) ) define( 'PZ_ADSENSE_DEFAULT_PUB', 'pub-4975350284184584' );
/** Ids that were used by mistake earlier; never use them even if still saved in the database. */
if ( ! defined( 'PZ_ADSENSE_WRONG_PUBS' ) ) define( 'PZ_ADSENSE_WRONG_PUBS', 'pub-4379837532366669,pub-1736474691234357' );

function pz_adsense_client() {
    $id = preg_replace( '/^ca-/', '', trim( (string) get_theme_mod( 'petzenai_adsense_publisher_id', '' ) ) );
    if ( $id === '' || in_array( $id, explode( ',', PZ_ADSENSE_WRONG_PUBS ), true ) ) $id = PZ_ADSENSE_DEFAULT_PUB;
    if ( ! preg_match( '/^pub-\d{10,20}$/', $id ) ) $id = PZ_ADSENSE_DEFAULT_PUB;   // a malformed saved value falls back to the default
    return 'ca-' . $id;
}

/** Keep ad requests off navigation listings, utility pages and tools without dedicated content. */
function pz_adsense_page_eligible() {
    if ( defined( 'PZ_DISABLE_ADSENSE' ) && PZ_DISABLE_ADSENSE ) return false;
    if ( is_admin() || is_preview() || is_customize_preview() || is_404() || is_search() || is_feed() ) return false;
    if ( is_front_page() ) return true;
    if ( ! is_page() ) return is_singular( 'post' );
    // Virtual category hubs also resolve to the tools page.
    if ( is_page( [ 'tools', 'blog', 'about', 'contact', 'privacy-policy', 'terms-of-service' ] ) ) return false;

    $post = get_queried_object();
    if ( ! $post || empty( $post->post_name ) ) return true;
    $tool = pz_seo_tools_by_slug()[ $post->post_name ] ?? null;
    if ( ! $tool ) return true;
    if ( ! empty( $tool['guide_only'] ) || ! pz_tool_has_own_content( $tool ) || pz_tool_is_noindexed( $post ) ) return false;

    $renderer_prefixes = [ 'calculator' => 'pz_render_calc_', 'checker' => 'pz_render_checker_' ];
    $prefix = $renderer_prefixes[ $tool['type'] ] ?? '';
    if ( $prefix ) {
        if ( $tool['slug'] === 'pet-cost-calculator' ) return is_readable( __DIR__ . '/tools/pet-cost-calculator.php' );
        require_once get_template_directory() . '/inc/tool-renderer.php';
        return function_exists( $prefix . ( $tool['calc'] ?? '' ) );
    }

    return true;
}

add_action( 'wp_head', function () {
    if ( ! pz_adsense_page_eligible() ) return;
    $client = pz_adsense_client();
    echo '<meta name="google-adsense-account" content="' . esc_attr( $client ) . '">' . "\n";
    echo '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . esc_attr( $client ) . '" crossorigin="anonymous"></script>' . "\n";
}, 2 );
