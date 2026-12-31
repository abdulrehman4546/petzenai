<?php
/**
 * Tool-specific content for: Tropical Fish Care Guide for Beginners (registry key: tropical_fish_care_guide).
 * Registry type changed from generic to a dedicated 'guide' widget (the default guide fallback asks for
 * pet name/age/breed/weight, which makes no sense here). Static widget is
 * pz_render_guide_tropical_fish_care_guide() in inc/tool-renderer.php.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_tropical_fish_care_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Plan a freshwater tropical tank around the fish you want to keep. Compare adult size, shared water conditions and group needs before buying. Prepare and cycle the tank before adding fish.</div>
<?php }

function pz_what_is_tropical_fish_care_guide() {
    ob_start(); ?>
    <p>Tropical freshwater fish come from different habitats. Check each species for temperature, pH, water hardness and adult size before choosing tankmates or equipment.</p>
    <h3>Compare two species before choosing tankmates</h3>
    <ol>
    <li>Write down each species’ adult size, group size, usual swimming zone and temperament.</li>
    <li>Compare temperature ranges in °F and °C, then check pH and water hardness. Mark any range that has little or no overlap.</li>
    <li>Check that the adult groups will have enough room and that the tank can maintain the shared conditions.</li>
    </ol>
    <p>For example, two species can prefer similar temperatures and still be a poor fit when one needs a larger group or distinctly different water hardness. Use the <a href="https://ornamentalfish.org/what-we-do/advice-information/care-sheets/caresheets-tropical-freshwater-fish/how-to-set-up-and-look-after-a-freshwater-tank-aquarium/">OATA freshwater setup guide</a> and the <a href="/tools/fish-tank-cycling-guide/">fish tank cycling guide</a> before stocking.</p>
    <?php return ob_get_clean();
}

function pz_why_important_tropical_fish_care_guide() {
    ob_start(); ?>
    <p>Treating "tropical fish" as a single type rather than a broad category is a common source of mismatched expectations for new keepers.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🌡️</span>
        <div><strong>Different fish need different water conditions</strong><p>Check the species’ care ranges and measure the aquarium’s water. The word tropical alone cannot tell you which fish are compatible.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🧩</span>
        <div><strong>Compatibility varies a lot within the category</strong><p>Two tropical species can both need the same temperature range yet still be a poor match for the same community tank due to temperament or size differences.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">📚</span>
        <div><strong>Category knowledge is a starting point, not a finish line</strong><p>Knowing the general tropical range helps with initial equipment choices, but each species still needs its own specific research.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🚫</span>
        <div><strong>Mixing tropical and coldwater species isn't recommended</strong><p>A coldwater species like goldfish doesn't share the tropical category's warm-water need, so combining the two in one tank typically doesn't work well.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_tropical_fish_care_guide() {
    return [
        ['title' => 'Record the needs of each species', 'desc' => 'Check the species’ temperature, water hardness, group size and adult swimming space before deciding if it suits your tank.'],
        ['title' => 'Set up a heater and thermometer as the category baseline', 'desc' => 'Since warm water is what defines the tropical category, reliable heating equipment is the first piece of equipment to get right.'],
        ['title' => 'Research compatibility beyond just shared temperature needs', 'desc' => 'Two tropical species sharing the same temperature range can still clash on temperament, size, or activity level in a community tank.'],
        ['title' => 'Start researching your specific species in depth', 'desc' => 'Use this category overview as a baseline, then move to species-specific feeding, tank size, and behavior details for the fish you actually choose.'],
        ['title' => 'Plan stocking around the mix of species you want', 'desc' => 'Building a community tank works best when species are chosen together for compatibility, rather than added one at a time without a plan.'],
        ['title' => 'Avoid combining tropical and coldwater categories', 'desc' => 'A species like goldfish that belongs to the coldwater category generally doesn\'t pair well with tropical tankmates.'],
    ];
}

function pz_tips_tropical_fish_care_guide() {
    return [
        ['Treat "tropical" as a starting filter, not a full care plan', 'It tells you the general temperature category, but not the specific tank size, diet, or temperament of any one species.'],
        ['Research compatibility as its own separate step', 'Shared temperature needs don\'t guarantee two species will get along or thrive together in the same tank.'],
        ['Build a stocking list before buying fish one at a time', 'Planning the full community in advance avoids ending up with mismatched or incompatible species later.'],
        ['Keep the category distinction in mind when reading general advice', 'Advice written for tropical fish broadly may not apply to coldwater species, and vice versa.'],
        ['Use species-specific guides as the next step after this overview', 'This page is meant to be a jumping-off point, not the final word on any single fish\'s care.'],
    ];
}

function pz_mistakes_tropical_fish_care_guide() {
    return [
        ['❌ Assuming "tropical fish" means one specific care routine', 'The category spans many species with different temperaments, sizes, and specific needs beyond the shared warm-water requirement.'],
        ['❌ Assuming all tropical fish share one temperature range', 'Use species-specific guidance and compare the ranges for the fish you want to keep together.'],
        ['❌ Assuming shared temperature needs mean good compatibility', 'Two tropical species can need the same water temperature yet still be a poor match for the same community tank.'],
        ['❌ Mixing tropical and coldwater species in the same tank', 'Coldwater species like goldfish don\'t share the tropical category\'s warm-water needs, making the pairing generally unsuitable.'],
        ['❌ Buying fish one at a time without a stocking plan', 'Adding species individually without considering overall compatibility can lead to a mismatched community tank.'],
    ];
}

function pz_faq_tropical_fish_care_guide() {
    return [
        ['What does tropical freshwater fish mean?', 'It describes fish from warm regions. Individual species still differ in the temperature and water conditions they need.'],
        ['Do all tropical fish have the same care needs?', 'No — beyond sharing a warm-water temperature need, tropical species vary widely in size, temperament, and specific care requirements.'],
        ['Can any tropical fish live together?', 'Not necessarily — shared temperature needs don\'t guarantee compatibility, so temperament and size still need separate research before combining species.'],
        ['Can tropical fish live with goldfish?', 'Generally not recommended, since goldfish are a coldwater species and don\'t share the tropical category\'s warm-water needs.'],
        ['Where should I go after reading a general tropical fish guide?', 'Move on to researching your specific chosen species in depth, since this type of overview is a starting point rather than complete species-specific care.'],
        ['Do tropical freshwater fish need a heater?', 'Many tanks need a thermostatic heater to maintain a stable range. Compare actual water readings with the requirements of the species you are keeping.'],
    ];
}
