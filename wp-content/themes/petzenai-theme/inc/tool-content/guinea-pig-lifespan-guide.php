<?php
/**
 * Tool-specific content for: Guinea Pig Lifespan & Health Guide (registry key: guinea_pig_lifespan_guide).
 * guinea-pig-care-guide.php already establishes that guinea pigs "tend to live longer than hamsters" and
 * are "commonly cited as living noticeably longer than hamsters" — this page goes deeper into the factors
 * behind lifespan (diet quality, genetics, indoor vs outdoor, vet care access) without restating or
 * contradicting that framing, and without inventing a false-precision number.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_guinea_pig_lifespan_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Pet guinea pigs commonly live somewhere in the range of 5 to 8 years, noticeably longer than a hamster's typical lifespan. Where an individual guinea pig falls in that range depends on diet quality, genetics, whether it's kept indoors or outdoors, and access to veterinary care experienced with guinea pigs.</div>
<?php }

function pz_what_is_guinea_pig_lifespan_guide() {
    ob_start(); ?>
    <p>This guide looks at what actually shapes how long a pet guinea pig lives, beyond a single number. Diet quality, genetics and breed background, whether the guinea pig lives indoors or outdoors, and how much access it has to veterinary care experienced with guinea pigs all play into the outcome.</p>
    <p>Our <a href="/tools/guinea-pig-care-guide/">guinea pig care guide</a> already notes that guinea pigs tend to outlast hamsters; understanding the factors below helps turn that general fact into realistic planning and decisions that support a longer, healthier life for your own guinea pig.</p>
    <p>No single factor guarantees a particular lifespan, since individual variation exists even among guinea pigs raised in similar conditions, but each factor below shifts the odds in a consistent direction.</p>
    <?php return ob_get_clean();
}

function pz_why_important_guinea_pig_lifespan_guide() {
    ob_start(); ?>
    <p>Knowing what actually influences a guinea pig's lifespan turns a vague number into decisions you can act on.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🥬</span>
        <div><strong>Diet quality has a real, ongoing effect</strong><p>A diet built around unlimited hay, a measured amount of guinea-pig-specific pellets, daily fresh vegetables, and a consistent source of vitamin C supports long-term health in a way an unbalanced diet doesn't.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🧬</span>
        <div><strong>Genetics and breed background set a baseline</strong><p>Some individual guinea pigs and breed lines are simply predisposed to live longer or shorter than others, independent of how well they're cared for.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🏠</span>
        <div><strong>Indoor guinea pigs generally face fewer risks than outdoor ones</strong><p>Indoor housing protects against temperature extremes, predators, and parasites that outdoor hutches expose a guinea pig to, which tends to work in favor of a longer life.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🩺</span>
        <div><strong>Access to experienced veterinary care matters</strong><p>Guinea pigs hide illness well, so having a vet comfortable treating them, and catching problems early, meaningfully affects how long health issues go unaddressed.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_guinea_pig_lifespan_guide() {
    return [
        ['title' => 'Set expectations around a multi-year commitment', 'desc' => 'Pet guinea pigs commonly live in the range of 5 to 8 years, so plan for a household care routine that realistically stretches across most of that time.'],
        ['title' => 'Build the diet around hay, vitamin C, and balance', 'desc' => 'A diet with unlimited hay, a measured daily pellet portion formulated for guinea pigs, fresh vegetables, and a reliable vitamin C source supports long-term health.'],
        ['title' => 'Keep housing indoors where possible', 'desc' => 'Indoor housing reduces exposure to temperature extremes, predators, and outdoor parasites compared to an outdoor hutch.'],
        ['title' => 'Find a vet experienced with guinea pigs', 'desc' => 'Having a vet comfortable treating guinea pigs lined up in advance means health issues can be caught and addressed earlier.'],
        ['title' => 'Watch for subtle changes in behavior', 'desc' => 'Because guinea pigs hide illness well, small changes in appetite, droppings, or activity are worth checking rather than dismissing as normal fluctuation.'],
        ['title' => 'Keep the social and housing setup appropriate', 'desc' => 'A roomy, flat-floored cage and appropriate social company support overall wellbeing, which contributes to a guinea pig living out its full potential lifespan.'],
    ];
}

function pz_tips_guinea_pig_lifespan_guide() {
    return [
        ['Weigh your guinea pig periodically', 'A gradual drop or climb on the scale can show up well before a guinea pig looks or acts noticeably different day to day.'],
        ['Don\'t assume genetics alone decide the outcome', 'Genetics set a baseline, but diet, housing, and veterinary care access all shift the odds meaningfully within that baseline.'],
        ['Keep the environment temperature-stable', 'Guinea pigs are sensitive to heat in particular, so a consistent, moderate indoor temperature supports long-term health.'],
        ['Schedule routine check-ups, not just emergency visits', 'Catching early signs of dental or other issues before they become serious is easier with periodic check-ups rather than waiting for obvious symptoms.'],
        ['Maintain an appropriate social setup', 'Keeping a suitable companion or small group rather than isolating a guinea pig supports overall wellbeing alongside diet and housing.'],
        ['Track changes over time, not just a single visit', 'Keeping a rough record of weight, appetite, and activity makes it easier to notice a gradual change that a single observation might miss.'],
    ];
}

function pz_mistakes_guinea_pig_lifespan_guide() {
    return [
        ['❌ Assuming every guinea pig will live the same number of years', 'Genetics, diet, housing, and veterinary care access all affect where an individual guinea pig falls within the typical range.'],
        ['❌ Housing a guinea pig outdoors without extra precautions', 'Outdoor housing exposes a guinea pig to temperature extremes, predators, and parasites that indoor housing largely avoids.'],
        ['❌ Feeding a diet too heavy on pellets or treats', 'A diet lacking enough hay and vitamin C can affect long-term health in ways that shorten an otherwise achievable lifespan.'],
        ['❌ Waiting for obvious symptoms before seeing a vet', 'Guinea pigs tend to hide illness well, so waiting for dramatic signs often means a problem has already progressed.'],
        ['❌ Using a vet with no guinea pig experience', 'Not every vet clinic sees guinea pigs regularly, and experience with the species can affect how quickly problems are caught and treated.'],
        ['❌ Underestimating how many years of care are ahead', 'Guinea pigs often outlast initial assumptions by a few years, so going in expecting only a brief stretch of care can leave a household unprepared.'],
    ];
}

function pz_faq_guinea_pig_lifespan_guide() {
    return [
        ['How long do pet guinea pigs typically live?', 'Pet guinea pigs commonly live somewhere in the range of 5 to 8 years, noticeably longer than a hamster\'s typical lifespan, though individual guinea pigs vary.'],
        ['What factors most affect a guinea pig\'s lifespan?', 'Diet quality, genetics and breed background, whether housing is indoor or outdoor, and access to veterinary care experienced with guinea pigs all play a meaningful role.'],
        ['Do indoor guinea pigs live longer than outdoor ones?', 'Indoor housing generally reduces exposure to temperature extremes, predators, and outdoor parasites, which tends to work in favor of a longer life compared to an outdoor hutch.'],
        ['Can diet really extend a guinea pig\'s life?', 'A diet built around unlimited hay, a measured pellet portion, fresh vegetables, and a consistent vitamin C source supports long-term health, though diet alone can\'t override genetics.'],
        ['How can I tell if my guinea pig is aging normally versus getting sick?', 'Gradual slowing down and less activity can be normal aging, while sudden appetite loss, weight loss, or labored breathing are more likely signs of illness worth a vet visit.'],
        ['Why do guinea pigs tend to hide illness?', 'As a prey species, guinea pigs have instincts that favor masking weakness, which is part of why subtle changes in appetite, droppings, or behavior deserve attention rather than being dismissed.'],
    ];
}
