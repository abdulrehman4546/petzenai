<?php
/**
 * Indexing helpers: category-hub sitemap, duplicate-page redirects/exclusion, IndexNow key file.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/** IndexNow key (public by design — it is served at /<key>.txt to prove site ownership). */
if ( ! defined( 'PZ_INDEXNOW_KEY' ) ) define( 'PZ_INDEXNOW_KEY', 'a65fc239e578d8cc9d569a9044d8b8e2' );

/** Slugs of top-level pages that are legitimately NOT tool duplicates. */
function pz_core_page_slugs() {
    return [ 'about', 'blog', 'contact', 'privacy-policy', 'terms-of-service', 'tools' ];
}

/**
 * If a page duplicates a tool, return the canonical /tools/<slug>/ URL; '/' for the default sample page;
 * '' when not a duplicate. Covers two shapes, both seen on this site:
 *   - a top-level page shadowing a tool (e.g. /dog-zoomies-guide-2/ vs /tools/dog-zoomies-guide/)
 *   - a stray numbered duplicate INSIDE /tools/ itself (e.g. /tools/dog-separation-anxiety-training-2/
 *     vs /tools/dog-separation-anxiety-training/ — same parent, so it needs its own check below).
 */
function pz_duplicate_target( $post ) {
    if ( ! $post || $post->post_type !== 'page' ) return '';
    $slug = $post->post_name;

    if ( (int) $post->post_parent === 0 ) {
        // The default sample page is a duplicate of the homepage unless it IS the static front page.
        if ( $slug === 'sample-page' ) return ( (int) $post->ID === (int) get_option( 'page_on_front' ) ) ? '' : home_url( '/' );
        if ( in_array( $slug, pz_core_page_slugs(), true ) ) return '';
    }

    require_once get_template_directory() . '/inc/tool-registry.php';
    static $known = null;
    if ( $known === null ) $known = array_flip( array_column( pz_get_all_tools(), 'slug' ) );
    $base = preg_replace( '/-\d+$/', '', $slug );

    if ( (int) $post->post_parent === 0 ) {
        if ( isset( $known[ $slug ] ) ) return home_url( '/tools/' . $slug . '/' );
        if ( isset( $known[ $base ] ) ) return home_url( '/tools/' . $base . '/' );
        return '';
    }

    // Child of /tools/: only a duplicate if ITS OWN slug isn't a real registry tool but the de-numbered
    // base is (so a genuinely different tool that just happens to end in a number is left alone).
    static $tools_parent_id = null;
    if ( $tools_parent_id === null ) { $p = get_page_by_path( 'tools' ); $tools_parent_id = $p ? (int) $p->ID : 0; }
    if ( $tools_parent_id && (int) $post->post_parent === $tools_parent_id && ! isset( $known[ $slug ] ) && isset( $known[ $base ] ) ) {
        return home_url( '/tools/' . $base . '/' );
    }
    return '';
}

/** 301 duplicates to their canonical URL. */
add_action( 'template_redirect', function () {
    // Pre-restructure URLs (everything used to live at site root before the /tools/ prefix): GSC's
    // "Not found (404)" report keeps surfacing old root-level paths that Google still has indexed.
    // Rather than hand-maintain a retired-slug list, redirect any such 404 straight to /tools/<path>/
    // whenever that page actually exists (covers both registry tools and older standalone /tools/ pages),
    // falling back to a small alias map for the handful that were renamed outright.
    if ( is_404() && in_array( $_SERVER['REQUEST_METHOD'] ?? '', [ 'GET', 'HEAD' ], true ) ) {
        global $wp;
        $path = trim( (string) ( $wp->request ?? '' ), '/' );
        // Renamed/merged slugs: old root path => current destination (relative to home_url()).
        $aliases = [
            'puppy-vaccination-schedule'          => 'tools/pet-vaccination-schedule/',
            'what-pet-should-i-get-quiz'          => 'tools/what-pet-should-i-get/',
            'pet-name-generator'                  => 'tools/ai-pet-name-generator/',
            'dog-body-language-ai'                => 'tools/dog-body-language-guide/',
            'how-many-calories-should-a-cat-eat'  => 'tools/cat-calorie-calculator/',
            'how-much-should-i-feed-my-dog'       => 'blog/how-much-to-feed-dog/',
            'dog-feeding-chart-by-weight'         => 'tools/pet-food-portion-calculator/',
        ];
        if ( $path !== '' && strpos( $path, '/' ) === false ) {
            if ( isset( $aliases[ $path ] ) ) {
                wp_safe_redirect( home_url( '/' . $aliases[ $path ] ), 301 );
                exit;
            }
            if ( get_page_by_path( 'tools/' . $path ) ) {
                wp_safe_redirect( home_url( '/tools/' . $path . '/' ), 301 );
                exit;
            }
        }
    }
    // Front page reachable at a second URL (e.g. /sample-page/) -> 301 to the root.
    if ( is_front_page() && ! is_paged() ) {
        $path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
        $base = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
        if ( $base !== '' && strpos( $path, $base ) === 0 ) $path = trim( substr( $path, strlen( $base ) ), '/' );
        if ( $path !== '' && $path !== 'index.php' && empty( $_GET ) ) { wp_redirect( home_url( '/' ), 301 ); exit; }
        return;
    }
    if ( ! is_page() ) return;
    $target = pz_duplicate_target( get_queried_object() );
    if ( $target ) { wp_redirect( $target, 301 ); exit; }
}, 1 );

/** Keep duplicates out of the Rank Math sitemap. */
add_filter( 'rank_math/sitemap/entry', function ( $url, $type, $object ) {
    if ( $type === 'post' && is_object( $object ) && ( pz_duplicate_target( $object ) || pz_is_noindexed_generic_tool( $object ) ) ) return false;
    return $url;
}, 10, 3 );

/** Advertise a sitemap of tool-category hub pages (they are virtual routes, so Rank Math can't see them). */
add_filter( 'rank_math/sitemap/index', function ( $xml ) {
    return $xml . '<sitemap><loc>' . esc_url( home_url( '/pz-sitemap-hubs.xml' ) ) . '</loc></sitemap>';
} );

/** Serve the hubs sitemap and the IndexNow key file before WordPress routes the request. */
add_action( 'init', function () {
    $path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
    $base = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
    if ( $base !== '' && strpos( $path, $base . '/' ) === 0 ) $path = substr( $path, strlen( $base ) + 1 );

    if ( $path === PZ_INDEXNOW_KEY . '.txt' ) {
        header( 'Content-Type: text/plain; charset=utf-8' );
        echo PZ_INDEXNOW_KEY;
        exit;
    }

    if ( $path === 'pz-sitemap-hubs.xml' ) {
        require_once get_template_directory() . '/inc/tool-registry.php';
        $counts = [];
        foreach ( pz_get_published_tools() as $t ) { $counts[ $t['cat'] ] = true; }
        header( 'Content-Type: application/xml; charset=utf-8' );
        header( 'X-Robots-Tag: noindex, follow' );
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ( array_keys( $counts ) as $slug ) {
            echo '<url><loc>' . esc_url( home_url( '/tools/' . $slug . '/' ) ) . '</loc></url>' . "\n";
        }
        echo '</urlset>';
        exit;
    }
}, 1 );


/* ============================================================
   Category hub SEO — each /tools/<category>/ gets its own title, description, canonical and schema
   (they are virtual routes on the "tools" page, so Rank Math would otherwise reuse the /tools/ values).
   ============================================================ */

/** Current category hub info, or null when not on a hub. */
function pz_current_hub() {
    static $cache = [];
    $slug = sanitize_key( (string) get_query_var( 'pz_cat' ) );
    if ( $slug === '' ) return null;
    if ( isset( $cache[ $slug ] ) ) return $cache[ $slug ];
    require_once get_template_directory() . '/inc/tool-registry.php';
    $cats = pz_get_tool_categories();
    if ( ! isset( $cats[ $slug ] ) ) return $cache[ $slug ] = null;
    $tools = array_values( array_filter( pz_get_published_tools(), function ( $t ) use ( $slug ) { return $t['cat'] === $slug; } ) );
    if ( ! $tools ) return $cache[ $slug ] = null;
    $types = [];
    foreach ( $tools as $t ) { $types[ $t['type'] ] = ( $types[ $t['type'] ] ?? 0 ) + 1; }
    return $cache[ $slug ] = [ 'slug' => $slug, 'label' => $cats[ $slug ]['label'], 'tools' => $tools, 'count' => count( $tools ), 'types' => $types, 'url' => home_url( '/tools/' . $slug . '/' ) ];
}

/** Shorten to $max chars at a word boundary. */
function pz_trim_chars( $text, $max ) {
    $text = trim( preg_replace( '/\s+/', ' ', $text ) );
    if ( mb_strlen( $text ) <= $max ) return $text;
    $cut = mb_substr( $text, 0, $max - 1 );
    return rtrim( mb_substr( $cut, 0, mb_strrpos( $cut, ' ' ) ?: $max - 1 ), " ,;:-—" ) . '…';
}

/** Updated metadata for pages whose purpose has changed from the stored WordPress text. */
function pz_revised_page_metadata() {
    if ( ! is_page() || ! ( $post = get_queried_object() ) ) return null;
    $pages = [
        'pet-age-calculator' => [ 'Pet Age Calculator in Human Years', 'Compare an adult cat or medium-sized dog’s age with the AVMA reference chart for ages 1 to 16 years.' ],
        'pet-exercise-calculator' => [ 'Pet Exercise Planner', 'Add up the time your healthy dog already spends walking or your cat spends playing, and make a daily activity plan.' ],
        'pet-vaccination-schedule' => [ 'Pet Vaccination Record Planner', 'Use the date your veterinary clinic gave you to create a calendar reminder for your dog or cat’s vaccination follow-up.' ],
        'aquarium-size-calculator' => [ 'Fish Tank Size Guide: Space and Stocking', 'Choose an aquarium by adult fish size, swimming space, group needs and filtration.' ],
        'reptile-feeding-calculator' => [ 'Reptile Feeding Guide: Foods and Schedules', 'Learn why food and feeding frequency vary by reptile species and how to track feeding and changes in appetite.' ],
        'guinea-pig-food-calculator' => [ 'Guinea Pig Feeding Guide: Hay, Pellets and Greens', 'Plan a guinea pig diet around hay, measured pellets, leafy greens and sources of vitamin C.' ],
    ];
    return $pages[ $post->post_name ] ?? null;
}

/** Replace stale titles when page content no longer supports the old promise. */
function pz_static_title_override() {
    if ( ! is_page() ) return '';
    if ( $metadata = pz_revised_page_metadata() ) return $metadata[0] . ' | PetZenAI';
    $q = get_queried_object();
    $map = [ 'ai-pet-name-generator' => 'Pet Name Generator: Ideas for Dogs, Cats & More | PetZenAI',
             'what-pet-should-i-get'  => 'What Pet Should I Get? Free Pet Match Quiz | PetZenAI',
             'corn-snake-care-guide'  => 'How to Handle a Corn Snake: Care Guide | PetZenAI' ];
    if ( ! $q || empty( $q->post_name ) ) return '';
    if ( isset( $map[ $q->post_name ] ) ) return $map[ $q->post_name ];
    $tool = pz_seo_tools_by_slug()[ $q->post_name ] ?? null;
    return ! empty( $tool['guide_only'] ) ? $tool['title'] . ' | PetZenAI' : '';
}

add_filter( 'rank_math/frontend/title', function ( $title ) {
    $title = pz_scrub_claims( (string) $title );
    if ( $t = pz_static_title_override() ) return $t;
    if ( ( $ov = pz_current_tool_override() ) && $ov['title'] !== '' ) return $ov['title'];
    if ( $hub = pz_current_hub() ) {
        foreach ( [ ' Free Calculators & Guides', ' Free Guides & Tools', ' Free Tools' ] as $tail ) {
            $t = $hub['label'] . ' Tools: ' . $hub['count'] . $tail . ' | PetZenAI';
            if ( mb_strlen( $t ) <= 60 ) return $t;
        }
        return $hub['label'] . ' Tools | PetZenAI';
    }
    if ( is_front_page() ) return 'PetZenAI — Free Pet Care Tools & Calculators';
    // Blog posts: "<Title> | PetZenAI" (Rank Math's default was "<Title> - petzenai"); drop the brand when it would pass 60 chars.
    if ( is_singular( 'post' ) ) {
        // Shorter search titles (<= 60 chars) for older posts whose on-page headline is too long for the results page.
        static $short = [
            'cat-litter-box-complete-guide'           => 'Cat Litter Box Guide: Diagnose & Fix Accidents | PetZenAI',
            'dog-grooming-at-home-guide'              => 'Dog Grooming at Home: Step-by-Step Guide | PetZenAI',
            'freshwater-aquarium-setup-beginners'     => 'Freshwater Fish Tank Setup for Beginners | PetZenAI',
            'dog-dental-care-guide'                   => 'Dog Dental Care: How to Clean Your Dog’s Teeth | PetZenAI',
            'guinea-pig-care-guide'                   => 'Guinea Pig Care Guide for Beginners | PetZenAI',
            'dog-vaccination-schedule-guide'          => 'Dog Vaccination Schedule for Puppies & Adults | PetZenAI',
            'what-pet-should-i-get-guide'             => 'What Pet Should I Get? Choosing the Right Pet | PetZenAI',
            'puppy-socialization-guide'               => 'Puppy Socialization Guide: Raise a Confident Dog',
            'traveling-with-pets-guide'               => 'Traveling With Pets: A Complete Safety Guide | PetZenAI',
            'signs-your-pet-is-sick'                  => 'Signs Your Pet Is Sick: 15 Warning Signs | PetZenAI',
            'how-much-exercise-does-a-dog-need'       => 'How Much Exercise Does a Dog Need? By Breed | PetZenAI',
            'how-much-to-feed-dog'                    => 'How Much Should I Feed My Dog? By Weight & Age',
            'new-puppy-checklist-everything-you-need' => 'New Puppy Checklist: Everything You Need | PetZenAI',
            'how-to-choose-a-vet-guide'               => 'How to Choose a Vet: Finding the Right Clinic | PetZenAI',
            'dog-separation-anxiety-treatment'        => 'Dog Separation Anxiety: Signs and Treatment | PetZenAI',
            'cat-nutrition-guide'                     => 'Cat Nutrition Guide: What to Feed Your Cat | PetZenAI',
            'how-to-introduce-new-pet-to-home'        => 'How to Introduce a New Pet to Your Home | PetZenAI',
            'hamster-care-guide-beginners'            => 'Hamster Cage & Care Guide for Beginners | PetZenAI',
            'dog-anxiety-signs-causes-solutions'      => 'Dog Anxiety: Signs, Causes and Solutions | PetZenAI',
            'budgerigar-care-guide'                   => 'Budgerigar Care Guide: Cage, Diet & Health Signs | PetZenAI',
            'how-to-potty-train-a-puppy'              => 'How to Potty Train a Puppy: Step-by-Step | PetZenAI',
            'dog-flea-tick-prevention-guide'          => 'Dog Flea and Tick Prevention Guide | PetZenAI',
        ];
        $slug = get_post_field( 'post_name', get_queried_object_id() );
        if ( isset( $short[ $slug ] ) ) return $short[ $slug ];
        $t = trim( wp_strip_all_tags( html_entity_decode( get_the_title( get_queried_object_id() ), ENT_QUOTES, 'UTF-8' ) ) );
        if ( $t !== '' ) return mb_strlen( $t . ' | PetZenAI' ) <= 60 ? $t . ' | PetZenAI' : $t;
    }
    if ( is_page() && ( $post = get_queried_object() ) && pz_get_original_tool_guide( $post->post_name ) ) {
        $tool = pz_seo_tools_by_slug()[ $post->post_name ];
        $name = $tool['title'];
        return mb_strlen( $name . ' | PetZenAI' ) <= 60 ? $name . ' | PetZenAI' : $name;
    }
    // Tool pages: "<Title> | <Category> | PetZenAI" is often > 60 chars; drop the category segment first.
    if ( is_page() && mb_strlen( $title ) > 60 ) {
        $parts = array_map( 'trim', explode( '|', $title ) );
        if ( count( $parts ) === 3 ) {
            $short = $parts[0] . ' | ' . $parts[2];
            if ( mb_strlen( $short ) <= 60 ) return $short;
            return pz_trim_chars( $parts[0], 60 );
        }
        // "<Title> | PetZenAI" still too long -> keep the (more valuable) title alone.
        if ( count( $parts ) === 2 && mb_strlen( $parts[0] ) >= 30 ) return $parts[0];
    }
    return $title;
}, 20 );

add_filter( 'rank_math/frontend/description', function ( $desc ) {
    $desc = pz_scrub_claims( (string) $desc ); // stored descriptions can still carry old claims
    if ( $metadata = pz_revised_page_metadata() ) return $metadata[1];
    if ( ( $ov = pz_current_tool_override() ) && $ov['description'] !== '' ) return $ov['description'];
    if ( $hub = pz_current_hub() ) {
        $sing = [ 'calculator', 'guide', 'checker', 'tracker' ];
        $bits = [];
        foreach ( $hub['types'] as $ty => $n ) { $bits[] = $n . ' ' . $ty . ( $n === 1 ? '' : 's' ); }
        $text = 'Browse ' . $hub['count'] . ' free ' . strtolower( $hub['label'] ) . ' tools: ' . implode( ', ', $bits ) . '. Instant results in your browser, no sign-up needed.';
        return pz_trim_chars( $text, 158 );
    }
    // Tool pages: replace the stored boilerplate ("Comprehensive Dog guide: … vet-reviewed advice …") with a
    // specific, claim-free description; keep hand-written ones but cap them at SERP length.
    if ( is_page() && ( $post = get_queried_object() ) && ! empty( $post->post_name ) ) {
        if ( ! function_exists( 'pz_get_tool_data' ) ) require_once get_template_directory() . '/inc/tool-renderer.php';
        $tool = function_exists( 'pz_get_tool_data' ) ? pz_get_tool_data( $post->post_name ) : null;
        if ( $tool ) return pz_tool_meta_description( $tool, $desc );
    }
    if ( is_front_page() && mb_strlen( $desc ) < 110 ) {
        return 'Free pet care calculators, trackers and guides for dogs, cats, birds, rabbits, fish and more — 300 tools in one place, instant results, no sign-up.';
    }
    return $desc;
}, 20 );

add_filter( 'rank_math/frontend/canonical', function ( $canonical ) {
    if ( is_home() || is_page( 'blog' ) ) {
        $page = max( (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
        if ( $page > 1 ) return strtok( get_pagenum_link( $page, false ), '?' );
    }
    $hub = pz_current_hub();
    return $hub ? $hub['url'] : $canonical;
}, 20 );

/** CollectionPage + ItemList + BreadcrumbList for hubs. */
add_action( 'wp_head', function () {
    $hub = pz_current_hub();
    if ( ! $hub ) return;
    $items = [];
    foreach ( $hub['tools'] as $i => $t ) {
        $items[] = [ '@type' => 'ListItem', 'position' => $i + 1, 'url' => home_url( '/tools/' . $t['slug'] . '/' ), 'name' => $t['title'] ];
    }
    $graph = [
        '@context' => 'https://schema.org',
        '@graph'   => [
            [
                '@type' => 'CollectionPage', '@id' => $hub['url'] . '#collection', 'url' => $hub['url'],
                'name' => $hub['label'] . ' Tools', 'isPartOf' => [ '@id' => home_url( '/#website' ) ],
                'mainEntity' => [ '@type' => 'ItemList', 'numberOfItems' => $hub['count'], 'itemListElement' => $items ],
            ],
            [
                '@type' => 'BreadcrumbList', '@id' => $hub['url'] . '#breadcrumb',
                'itemListElement' => [
                    [ '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ],
                    [ '@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => home_url( '/tools/' ) ],
                    [ '@type' => 'ListItem', 'position' => 3, 'name' => $hub['label'], 'item' => $hub['url'] ],
                ],
            ],
        ],
    ];
    echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 30 );


/**
 * Stored tool descriptions that are templated boilerplate rather than written for the page: old claim text
 * ("vet-reviewed", "Comprehensive Dog guide: …") and the auto-generated "Free Cat cat daily calorie calculator.
 * calculator with instant personalized results. No sign-up required." pattern.
 */
function pz_is_boilerplate_tool_desc( $desc ) {
    $desc = (string) $desc;
    return $desc === ''
        || stripos( $desc, 'vet-reviewed' ) !== false || stripos( $desc, 'vet-backed' ) !== false || stripos( $desc, 'vet-informed' ) !== false
        || stripos( $desc, 'Comprehensive ' ) === 0
        || (bool) preg_match( '/^Free .+ with instant personali[sz]ed results\. No sign-up required\.?$/i', trim( $desc ) );
}

/** Final meta description for a tool page (also reused for the tool's JSON-LD description, inc/schema-graph.php). */
function pz_tool_meta_description( $tool, $stored ) {
    if ( ! empty( $tool['guide_only'] ) ) return pz_trim_chars( pz_tool_description( $tool ), 158 );
    if ( ( $ov = pz_current_tool_override() ) && $ov['description'] !== '' ) return $ov['description'];
    $guide = pz_get_original_tool_guide( $tool['slug'] );
    if ( $guide ) return pz_trim_chars( $guide['intro'], 158 );
    return pz_trim_chars( pz_is_boilerplate_tool_desc( $stored ) ? pz_tool_description( $tool ) : (string) $stored, 158 );
}

/** Specific, claim-free meta description for a tool (by type). */
function pz_tool_description( $tool ) {
    // Hand-written, keyword-targeted descriptions for pages that have been individually polished.
    static $custom = [
        'dog-bathing-frequency-calculator' => 'How often should you bathe your dog? Get a personalized schedule by coat type, breed, activity and season — plus shampoo dosage and a free calendar reminder.',
        'cat-dental-care-guide' => 'Cat dental care guide: how to introduce brushing, pick a safe cat toothpaste, and spot early signs of dental disease at home.',
        'hamster-wheel-size-guide' => 'Hamster wheel size guide: the right diameter for Syrian vs. dwarf hamsters, plus how to tell if your current wheel is too small.',
        'cat-nail-trimming-guide' => 'Cat nail trimming guide: how often to trim, where to cut safely, and what to do if you nick the quick.',
        'how-often-brush-cat' => 'How often should you brush your cat? A coat-type and season-based schedule for shorthaired and longhaired cats.',
        'cat-bathing-guide' => 'How to bathe a cat step by step: when a bath is actually needed, safe shampoo, and how to keep the process calm.',
        'parrot-feeding-guide' => 'Parrot feeding guide: why pellets and fresh vegetables should anchor the diet, why seed should stay a treat, and foods parrots should never eat.',
        'budgie-care-guide' => 'Budgie care guide: cage size, flock needs, and daily diet basics for keeping a happy, healthy pet budgie or parakeet.',
        'cockatiel-care-guide' => 'Check cockatiel cage dimensions in inches and centimeters, test the space around perches, and plan feeding and daily care.',
        'bird-food-portion-calculator' => 'Plan pet bird food portions by species, track weight and leftovers, and know when to ask an avian veterinarian about diet changes.',
        'rabbit-food-portion-calculator' => 'Plan an adult rabbit’s meals around unlimited grass hay, leafy greens and measured pellets. Learn what to track when changing the diet.',
        'cat-lifespan-calculator' => 'Learn what affects a cat’s lifespan, why individual cats vary, and what to discuss with your vet as your cat ages.',
        'cat-deworming-schedule' => 'Learn how age, outdoor access and parasite exposure shape a cat’s deworming plan and what to discuss with your vet.',
        'cat-vet-visit-frequency' => 'Learn how to plan routine vet visits for kittens, adult cats and seniors, and what signs can mean your cat needs a sooner appointment.',
        'bird-toxic-foods-guide' => 'Foods toxic to birds: avocado, chocolate, caffeine, alcohol, and onion or garlic — what to keep away from your pet bird.',
        'bird-temperature-guide' => 'Ideal temperature for pet birds: the general comfort range, why stability matters, and how to avoid drafts and swings.',
        'how-to-tame-a-bird' => 'How to tame a pet bird step by step: building trust from hand-feeding treats through the bars to a reliable step-up.',
        'bird-molting-guide' => 'Bird molting guide: what a normal molt looks like, why blood feathers can bleed, and when feather loss needs a vet visit.',
        'bird-lifespan-guide' => 'Pet bird lifespan by species: how long budgies, cockatiels, lovebirds, and large parrots like African greys typically live.',
        'african-grey-parrot-care' => 'African grey parrot care: meeting their above-average intelligence with enrichment, plus diet, cage, and bonding basics.',
        'lovebird-care-guide' => 'Lovebird care guide: their intense pair-bonding instinct, cage size, daily diet, and handling a nippy, bold temperament.',
        'cockatoo-care-guide' => 'Cockatoo care guide: their constant need for physical contact, high volume, and avoiding feather-destructive behavior.',
        'canary-care-guide' => 'Set up a canary cage, choose a formulated diet, and learn what to watch when your canary sings less or changes its routine.',
        'bird-egg-incubation-guide' => 'Bird egg incubation guide: temperature, humidity, turning eggs, and checking fertility by candling.',
        'bird-sleep-requirements-guide' => 'How much sleep pet birds need, why 10-12 hours of darkness matters, and signs of sleep deprivation.',
        'bird-feather-plucking-guide' => 'Bird feather plucking causes: behavioral, medical, and environmental triggers, and when to see an avian vet.',
        'finch-care-guide' => 'Plan a flight cage for pet finches, check that each bird can reach food, and learn the basics of a formulated finch diet.',
        'corn-snake-care-guide' => 'Learn how to handle a corn snake gently, when to wait, and how to use a three-session handling log to record its response.',
        'fish-disease-checker' => 'Know which changes in swimming, breathing, appetite, and skin to record when aquarium fish look unwell, and when to ask an aquatic vet.',
        'goldfish-care-guide' => 'Set up a goldfish tank with room to swim, suitable filtration, and a feeding routine. Learn what to watch as your goldfish grows.',
        'reptile-uvb-lighting-guide' => 'Learn how reptile UVB bulb type, distance, mesh, and the basking area affect exposure, and what to check before replacing a bulb.',
        'saltwater-aquarium-guide' => 'Plan a first saltwater aquarium with the right equipment, a way to measure salinity, and time to cycle the tank before adding fish.',
        'tropical-fish-care-guide' => 'Plan a freshwater tropical tank, cycle the filter, choose compatible fish, and build a routine for feeding and water changes.',
        'turtle-care-guide' => 'Plan an aquatic pet turtle enclosure with swimming space, filtration, and a dry basking area. Learn the basics of diet and daily care.',
    ];
    if ( isset( $custom[ $tool['slug'] ] ) ) return $custom[ $tool['slug'] ];
    $title  = trim( preg_replace( '/\s*[:|—-]\s*(Complete|Step[- ]by[- ]Step)?.*$/u', '', $tool['title'] ) ) ?: $tool['title'];
    $animal = ( $tool['animal'] ?? 'all' ) === 'all' ? 'pet' : str_replace( '-', ' ', $tool['animal'] );
    switch ( $tool['type'] ?? 'guide' ) {
        case 'calculator':
            return $tool['title'] . ' — enter your ' . $animal . '’s details for an instant, personalised result. Free, no sign-up needed.';
        case 'checker':
            return $tool['title'] . ' — answer a few questions to see what the signs may mean and when to call the vet. Free and instant.';
        case 'tracker':
            return $tool['title'] . ' — keep a simple record, spot changes early and bring clear notes to your vet. Free, no sign-up.';
        default:
            return $tool['title'] . ' — practical steps, common mistakes and warning signs for ' . $animal . ' owners. Free to read.';
    }
}


/**
 * Customizer values saved in the live database can still contain old, unverifiable claims
 * ("vet-formulated", "Vet-Approved", "peer-reviewed", "50K+"). Scrub them on read so the theme
 * defaults and the database agree.
 */
function pz_scrub_claims( $value ) {
    if ( ! is_string( $value ) || $value === '' ) return $value;
    static $map = [
        '/Science-based diet planning and vet-formulated tools/i'                         => 'Free diet planning and pet care tools',
        '/\bFree,? vet-reviewed /'                                                         => 'Free ',
        '/\bfree,? vet-reviewed /'                                                         => 'free ',
        '/Vet[- ]Approved Tools/i'                                                          => 'Free Pet Care Tools',
        '/Free,? vet-formulated /'                                                          => 'Free ',
        '/(free,? )?vet-formulated (calculators|tools|pet care tools)/i'                  => 'free $2',
        '/\s*[-—]?\s*Vet[- ](Approved|Reviewed|Formulated)( Tools)?/i'                      => '',
        '/peer-reviewed (nutritional |veterinary )?(research|science)( and veterinary guidelines)?/i' => 'standard, widely published pet-care formulas',
        '/\bTrusted by 50K\+/i'                                                             => '',
        '/\s*Used by 50,000\+ pet owners\.?/i'                                              => '',
        '/\bExpert[- ]written (pet care )?(articles|guides)/i'                               => 'Pet care $2',
        '/\s*Updated weekly by pet care specialists\.?/i'                                   => '',
        '/\bExpert Guides for\b/'                                                           => 'Guides for',
        '/\s+from PetZenAI veterinary experts/i'                                             => ' from PetZenAI',
    ];
    foreach ( $map as $pat => $rep ) { $value = preg_replace( $pat, $rep, $value ); }
    return trim( $value );
}
foreach ( [ 'petzenai_hero_desc', 'petzenai_why_badge', 'petzenai_why_feat1_desc', 'petzenai_footer_desc', 'petzenai_seo_description', 'petzenai_hero_seo_title' ] as $pz_mod ) {
    add_filter( 'theme_mod_' . $pz_mod, 'pz_scrub_claims' );
}


/** Same scrub for "description" values inside Rank Math's JSON-LD graph. */
add_filter( 'rank_math/json_ld', function ( $data ) {
    if ( is_array( $data ) ) {
        array_walk_recursive( $data, function ( &$v, $k ) {
            if ( $k === 'description' && is_string( $v ) ) { $v = pz_scrub_claims( $v ); }
        } );
    }
    return $data;
}, 99 );


/* ============================================================
   Optional: noindex tools that still run on the shared template
   ------------------------------------------------------------
   Tools without dedicated content send "noindex, follow" and are left out of the sitemap.
   Adding a dedicated guide or calculator makes the tool eligible for indexing.
   Default is ON (owner chose to fix content quality before applying to AdSense). It can now be switched, and each tool
   overridden, from WordPress admin > PetZenAI SEO (inc/seo-panel.php); the constant is only the fallback.
   ============================================================ */
if ( ! defined( 'PZ_NOINDEX_GENERIC' ) ) define( 'PZ_NOINDEX_GENERIC', true );

/** True when the page is a registry tool that has no tool-specific content. */
function pz_is_generic_tool( $post ) {
    if ( ! $post || empty( $post->post_name ) || $post->post_type !== 'page' ) return false;
    require_once get_template_directory() . '/inc/tool-registry.php';
    static $generic = null;
    if ( $generic === null ) {
        $generic = [];
        foreach ( pz_get_all_tools() as $t ) { if ( empty( $t['calc'] ) ) $generic[ $t['slug'] ] = true; }
    }
    return isset( $generic[ $post->post_name ] );
}

function pz_is_noindexed_generic_tool( $post ) {
    // The SEO control panel (inc/seo-logic.php) decides: per-tool override first, then the global switch.
    if ( function_exists( 'pz_tool_is_noindexed' ) ) return pz_tool_is_noindexed( $post );
    return PZ_NOINDEX_GENERIC && pz_is_generic_tool( $post );
}

/** Saved override (title / description / keyword / index) for the tool page being viewed, or null. */
function pz_current_tool_override() {
    if ( ! function_exists( 'pz_seo_override_for' ) || ! is_page() ) return null;
    $q = get_queried_object();
    if ( ! $q || empty( $q->post_name ) ) return null;
    $tools = pz_seo_tools_by_slug();
    return isset( $tools[ $q->post_name ] ) ? pz_seo_override_for( $q->post_name ) : null;
}

add_filter( 'rank_math/frontend/robots', function ( $robots ) {
    if ( is_page() && pz_is_noindexed_generic_tool( get_queried_object() ) ) {
        $robots['index'] = 'noindex';
    }
    return $robots;
}, 20 );


/**
 * FAQPage JSON-LD for blog posts, read from the post's own "Frequently Asked Questions" section (h3 question + p answers
 * up to the next h2). Gives answer engines a clean question/answer list; nothing is output when a post has no FAQ.
 */
function pz_post_faq_pairs( $html ) {
    if ( ! preg_match( '/<h2[^>]*>\s*Frequently Asked Questions\s*<\/h2>(.*?)(?=<h2|\z)/is', (string) $html, $m ) ) return [];
    preg_match_all( '/<h3[^>]*>(.*?)<\/h3>(.*?)(?=<h3|\z)/is', $m[1], $qs, PREG_SET_ORDER );
    $out = [];
    foreach ( $qs as $q ) {
        $question = trim( html_entity_decode( wp_strip_all_tags( $q[1] ), ENT_QUOTES, 'UTF-8' ) );
        preg_match_all( '/<p[^>]*>(.*?)<\/p>/is', $q[2], $ps );
        $answer = trim( html_entity_decode( wp_strip_all_tags( implode( ' ', $ps[1] ) ), ENT_QUOTES, 'UTF-8' ) );
        if ( $question !== '' && $answer !== '' ) $out[] = [ $question, $answer ];
    }
    return $out;
}

add_action( 'wp_head', function () {
    if ( ! is_singular( 'post' ) ) return;
    $pairs = pz_post_faq_pairs( get_post_field( 'post_content', get_queried_object_id() ) );
    if ( count( $pairs ) < 2 ) return;
    $items = [];
    foreach ( $pairs as $p ) {
        $items[] = [ '@type' => 'Question', 'name' => $p[0], 'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $p[1] ] ];
    }
    $data = [ '@context' => 'https://schema.org', '@type' => 'FAQPage', '@id' => get_permalink() . '#faq', 'isPartOf' => [ '@id' => get_permalink() . '#webpage' ], 'mainEntity' => $items ];
    echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 31 );

/** Social descriptions and site name: same claim scrub as the meta description, brand spelled "PetZenAI". */
foreach ( [ 'rank_math/opengraph/facebook/og_description', 'rank_math/opengraph/twitter/twitter_description', 'rank_math/opengraph/facebook/og_title', 'rank_math/opengraph/twitter/twitter_title' ] as $pz_og ) {
    add_filter( $pz_og, 'pz_scrub_claims', 30 );
}
foreach ( [ 'rank_math/opengraph/facebook/og_description', 'rank_math/opengraph/twitter/twitter_description' ] as $pz_og_desc ) {
    add_filter( $pz_og_desc, function ( $description ) {
        $metadata = pz_revised_page_metadata();
        return $metadata ? $metadata[1] : $description;
    }, 20 );
}
add_filter( 'rank_math/opengraph/facebook/og_site_name', function ( $name ) {
    return strtolower( (string) $name ) === 'petzenai' ? 'PetZenAI' : $name;
} );

/** Social titles for blog posts: plain post title (no "- petzenai" suffix). */
add_filter( 'rank_math/opengraph/facebook/og_title', function ( $title ) {
    return is_singular( 'post' ) ? trim( wp_strip_all_tags( html_entity_decode( get_the_title( get_queried_object_id() ), ENT_QUOTES, 'UTF-8' ) ) ) : ( pz_static_title_override() ?: $title );
}, 20 );
add_filter( 'rank_math/opengraph/twitter/twitter_title', function ( $title ) {
    return is_singular( 'post' ) ? trim( wp_strip_all_tags( html_entity_decode( get_the_title( get_queried_object_id() ), ENT_QUOTES, 'UTF-8' ) ) ) : ( pz_static_title_override() ?: $title );
}, 20 );
