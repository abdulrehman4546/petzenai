<?php
/**
 * Tool-specific content for: Oscar Fish Care Guide: Tank & Feeding (registry key: oscar_fish_care_guide).
 * Registry type is 'guide' and uses a dedicated static widget, pz_render_guide_oscar_fish_care_guide(),
 * in inc/tool-renderer.php. Oscars are a large, territorial cichlid — distinct from the smaller
 * community species covered in guppy-care-guide.php and the broad heating-only focus of
 * tropical-fish-care-guide.php. Kept at 74-81°F / pH 6.0-8.0 here, consistent with the 75-80°F
 * tropical range and not contradicting it.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_oscar_fish_care_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Oscars (Astronotus ocellatus) are a large South American cichlid that can reach 12-16 inches, so they outgrow a starter tank fast and need at least a 55-gallon setup once grown. They're territorial, especially toward their own species, and strong enough swimmers and diggers that they'll rearrange gravel and uproot plants on their own. Expect a long-term commitment too — a well-kept Oscar commonly lives a decade or more.</div>
<?php }

function pz_what_is_oscar_fish_care_guide() {
    ob_start(); ?>
    <p>The Oscar is a large freshwater cichlid native to South America, prized by hobbyists for its personality as much as its size. Unlike the small schooling fish many beginners start with, a single Oscar can eventually need as much space as a whole community tank, which makes tank size the first thing to plan around rather than an afterthought.</p>
    <p>This guide covers the tank size an adult Oscar actually needs, their territorial temperament, their habit of digging and rearranging the substrate and décor, their omnivorous feeding needs, and the water conditions that keep them healthy over a lifespan that can run well past a decade.</p>
    <?php return ob_get_clean();
}

function pz_why_important_oscar_fish_care_guide() {
    ob_start(); ?>
    <p>Oscars are sold small, but planning around their adult size and temperament from day one avoids the most common problems owners run into later.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">📏</span>
        <div><strong>They grow far past the tank they're sold in</strong><p>An Oscar can reach 12-16 inches as an adult, so a tank that looks generous for a juvenile quickly becomes undersized — plan for a 55-gallon tank minimum, more if keeping a pair.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">⚔️</span>
        <div><strong>Territorial behavior is strongest toward other Oscars</strong><p>Two Oscars crowded into too small a space will often fight seriously; tankmates need to be chosen and sized carefully, not added casually.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🪨</span>
        <div><strong>They physically redecorate their own tank</strong><p>Oscars are known for digging and moving substrate, plants, and loose décor around — anything not secured or heavy enough will likely end up relocated.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🧹</span>
        <div><strong>Messy eating habits demand strong filtration</strong><p>Oscars eat with enthusiasm and produce a fair amount of waste, so filtration needs to be sized up accordingly to keep water quality stable.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_oscar_fish_care_guide() {
    return [
        ['title' => 'Plan for the adult size, not the juvenile size', 'desc' => 'Start with at least a 55-gallon tank even while the fish is still small, since an Oscar can reach 12-16 inches and growing into an undersized tank later means a stressful, costly upgrade.'],
        ['title' => 'Set up strong, oversized filtration', 'desc' => 'Oscars are messy eaters that generate significant waste, so filtration rated above the tank\'s actual size helps keep ammonia and nitrite in check.'],
        ['title' => 'Secure heavy décor and anchor plants well', 'desc' => 'Expect an Oscar to dig and push substrate and loose items around; heavier rock and well-anchored décor hold up better than light gravel and floating plants.'],
        ['title' => 'Feed a varied omnivore diet', 'desc' => 'Offer a quality pellet as the base, supplemented with occasional protein sources, rather than relying on one single food type.'],
        ['title' => 'Keep water in the 74-81°F range with a pH between 6.0 and 8.0', 'desc' => 'Stable temperature and pH within this range matter more than chasing one exact number, and regular water testing helps catch drift early.'],
        ['title' => 'Choose tankmates carefully, or keep the Oscar alone', 'desc' => 'Given their territorial nature, especially with their own species, match tankmates for size and temperament, or house a single Oscar on its own.'],
    ];
}

function pz_tips_oscar_fish_care_guide() {
    return [
        ['Budget for a bigger tank before buying the fish, not after', 'Since an Oscar will outgrow a small starter tank within its first year or two, sizing the tank for the adult fish from the start avoids a disruptive upgrade later.'],
        ['Expect your Oscar to recognize you over time', 'Many owners report their Oscar becoming noticeably responsive to its owner\'s presence, which is part of what makes the species popular despite its demanding size needs.'],
        ['Don\'t take substrate rearranging personally', 'An Oscar moving gravel or uprooting a plant isn\'t a sign of a problem — it\'s normal digging behavior for the species and worth planning décor around rather than fighting.'],
        ['Test water parameters on a regular schedule', 'Because Oscars produce more waste than smaller fish, regular testing catches ammonia or pH drift before it becomes a bigger problem.'],
        ['Plan for a long-term commitment', 'A well-kept Oscar commonly lives a decade or more, so this is a longer-term pet than many smaller community fish.'],
    ];
}

function pz_mistakes_oscar_fish_care_guide() {
    return [
        ['❌ Keeping an adult Oscar in a tank sized for the juvenile', 'A tank that looked fine for a young Oscar becomes cramped once it reaches its adult 12-16 inch size, affecting both its health and behavior.'],
        ['❌ Housing two Oscars in a tank too small for both', 'Territorial conflict between Oscars is far more likely when they don\'t have enough space to establish their own areas.'],
        ['❌ Using light gravel and delicate plants expecting them to stay put', 'An Oscar\'s digging habit will move light substrate and uproot delicate plants, so heavier décor holds up better.'],
        ['❌ Underpowering the filter for the tank size', 'Because Oscars are messy eaters, a filter rated only for the tank\'s exact volume often isn\'t enough to keep water quality stable.'],
        ['❌ Feeding a single food type long-term', 'Relying only on one pellet or one protein source skips the dietary variety an omnivore like the Oscar benefits from.'],
    ];
}

function pz_faq_oscar_fish_care_guide() {
    return [
        ['How big of a tank does an Oscar fish need?', 'At least 55 gallons once the fish reaches adult size, since Oscars can grow to 12-16 inches — more room is needed for a pair or for tankmates.'],
        ['Are Oscar fish aggressive?', 'They\'re territorial, particularly toward other Oscars, and can be aggressive if crowded; careful tankmate selection or keeping a single Oscar alone works better than assuming they\'ll get along with anything.'],
        ['What do Oscar fish eat?', 'Oscars are omnivores that do well on a quality pellet as a base, supplemented with occasional protein sources, rather than a single repetitive food.'],
        ['What temperature and pH do Oscar fish need?', 'A range of about 74-81°F with a pH between 6.0 and 8.0 is commonly cited, with stability mattering more than hitting one exact number.'],
        ['How long do Oscar fish live?', 'A well-kept Oscar commonly lives a decade or more, making it a longer-term commitment than many smaller community fish.'],
        ['Why does my Oscar keep digging up the substrate?', 'Oscars are known for rearranging gravel, plants, and loose décor as normal behavior, not a sign of a problem — planning with heavier, well-anchored décor works with this trait rather than against it.'],
    ];
}
