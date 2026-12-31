<?php
/**
 * Tool-specific content for: Goldfish Care Guide: Tank Setup & Feeding (registry key: goldfish_care_guide).
 * Registry type changed from generic to a dedicated 'guide' widget (the default guide fallback asks for
 * pet name/age/breed/weight, which makes no sense here). Static widget is
 * pz_render_guide_goldfish_care_guide() in inc/tool-renderer.php.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_goldfish_care_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Plan a goldfish tank around the adult fish’s swimming space, waste output and filtration. Measure the actual water temperature before deciding whether it needs a heater.</div>
<?php }

function pz_what_is_goldfish_care_guide() {
    ob_start(); ?>
    <p>Goldfish generally suit cooler water than many tropical species. Check the needs of your variety and measure the water rather than assuming the aquarium stays at room temperature.</p>
    <h3>Compare tank capacity and filter fit</h3>
    <p>Read the model’s stated volume and check which gallon the label uses. A tank sold as 40 US gal is about 151 L. A label of 40 Imperial gal means about 182 L. These examples explain the units without suggesting a tank size for every goldfish.</p>
    <p>Write down the estimated adult size and whether you have a fancy or single-tail goldfish, then check the swimming space and the filter manufacturer’s rating. The <a href="https://www.rvc.ac.uk/Media/Default/Beaumont%20Sainsbury%20Animal%20Hospital/EXOTICS/Animal%20Care%20Factsheets/Goldfish%20care%20sheet%202024%20jh.pdf">Royal Veterinary College goldfish care sheet</a> explains why a large tank and suitable filtration matter.</p>
    <?php return ob_get_clean();
}

function pz_why_important_goldfish_care_guide() {
    ob_start(); ?>
    <p>Several widely held assumptions about goldfish don't match what the species actually needs, which leads to undersized, under-filtered setups.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">❄️</span>
        <div><strong>Check winter temperature swings</strong><p>Read the tank thermometer before dawn and in the evening, especially in a room that cools overnight. Ask what temperature range suits the fish you keep.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">💩</span>
        <div><strong>Goldfish produce a surprisingly high bioload</strong><p>Relative to their size, goldfish generate more waste than many other common aquarium fish, so filtration and tank size need to account for that, not just the fish's current length.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">📅</span>
        <div><strong>Goldfish can live a long time with proper care</strong><p>A lifespan of 10-15+ years is commonly cited for well-kept goldfish, though small-bowl keeping is a frequent reason that potential lifespan is cut short.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🐟</span>
        <div><strong>Fancy and common/comet varieties aren't identical to care for</strong><p>Fancy goldfish body shapes often swim less efficiently than sleeker common or comet types, which can affect feeding, tank layout, and what to watch for physically.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_goldfish_care_guide() {
    return [
        ['title' => 'Check water temperature before buying a heater', 'desc' => 'A room that cools at night can change the tank temperature. Compare thermometer readings with guidance for your goldfish variety.'],
        ['title' => 'Size the tank for bioload, not just current fish length', 'desc' => 'Because goldfish produce more waste than their size implies, plan for a larger tank and stronger filtration than you might for a similarly sized tropical fish.'],
        ['title' => 'Identify whether you have a fancy or common/comet variety', 'desc' => 'Fancy body shapes generally swim less efficiently, which can affect how you feed and what swimming changes are worth watching for.'],
        ['title' => 'Plan filtration with goldfish\'s waste output in mind', 'desc' => 'Stronger filtration than the tank size alone would suggest is a common recommendation specifically because of goldfish bioload.'],
        ['title' => 'Set realistic long-term expectations', 'desc' => 'Goldfish are often cited as living 10-15+ years or more, so their housing is more of a long-term commitment than a short-lived bowl fish.'],
        ['title' => 'Monitor water quality more closely than you might for a lighter-waste species', 'desc' => 'Given the higher bioload, periodic testing helps catch water quality issues before they build up.'],
    ];
}

function pz_tips_goldfish_care_guide() {
    return [
        ['Don\'t assume goldfish are a "beginner bowl fish"', 'Their actual space, filtration, and longevity needs are more demanding than the classic small-bowl image suggests.'],
        ['Match tank size to adult bioload, not juvenile size', 'Goldfish grow and keep producing more waste over a long lifespan, so plan ahead rather than sizing for the fish\'s current length.'],
        ['Research swimming ability before choosing fancy varieties', 'Some fancy body types are more prone to buoyancy or swimming difficulties than sleeker common or comet goldfish.'],
        ['Keep filtration maintenance consistent given the higher waste load', 'Goldfish tanks often benefit from more attentive filter upkeep than lighter-bioload species.'],
        ['Think in years, not months, when planning a goldfish\'s home', 'A well-kept goldfish\'s long potential lifespan makes the initial setup worth getting right from the start.'],
    ];
}

function pz_mistakes_goldfish_care_guide() {
    return [
        ['❌ Keeping goldfish in a small decorative bowl', 'This undersized setup doesn\'t account for their bioload or long-term growth, and is commonly linked to cutting their potential 10-15+ year lifespan short.'],
        ['❌ Sizing the tank only to the goldfish\'s current length', 'Goldfish bioload and growth mean a tank sized for the young fish often becomes inadequate as it matures.'],
        ['❌ Under-filtering because the tank "looks" big enough', 'Goldfish produce more waste than many similarly sized fish, so filtration needs often exceed what the tank size alone would suggest.'],
        ['❌ Assuming all goldfish varieties swim and behave the same', 'Fancy body types can have different swimming ability and care needs compared to common or comet goldfish.'],
        ['❌ Assuming room temperature stays constant', 'Use tank readings to spot overnight and seasonal shifts. Choose equipment based on the fish and actual conditions.'],
    ];
}

function pz_faq_goldfish_care_guide() {
    return [
        ['Do goldfish need a heater?', 'It depends on the variety, the room and how steady the water temperature stays. Check actual tank readings and ask a knowledgeable aquatic veterinarian or specialist if you are unsure.'],
        ['Why do goldfish need such a big tank?', 'Goldfish produce a lot more waste relative to their size than many other aquarium fish, so tank size and filtration need to account for that bioload, not just the fish\'s length.'],
        ['How long do goldfish live?', 'Well-cared-for goldfish are commonly cited as living 10-15+ years or more, though that lifespan is often cut short by small-bowl keeping.'],
        ['Are fancy goldfish harder to care for than common goldfish?', 'In some ways yes — fancy body shapes often swim less efficiently than sleeker common or comet types, which can affect feeding and the physical issues worth watching for.'],
        ['Can goldfish live with tropical fish?', 'Generally not recommended, since goldfish are coldwater while tropical fish need warmer heated water, and the two categories\' comfortable ranges don\'t overlap well.'],
        ['Is a small bowl ever appropriate for a goldfish?', 'No — bowl-style keeping is a frequently cited reason goldfish don\'t reach their potential long lifespan, due to insufficient space and filtration for their bioload.'],
    ];
}
