<?php
/**
 * Tool-specific content for: Small Pet Cage Setup Guide (registry key: small_pet_cage_guide).
 * General cross-species housing framework (hamster/gerbil/guinea pig/chinchilla/etc all have different
 * minimums). hamster-cage-size-calculator.php establishes a Syrian hamster minimum of about 450 sq in
 * (24x12 in) and floor space mattering more than height for hamsters — this page does not restate or
 * contradict that figure, it covers the general "how to think about sizing" framework instead, organized
 * around movement style (burrowers, climbers/jumpers, floor-dwellers) rather than any one species' numbers.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_small_pet_cage_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> How much space a small pet needs depends less on its size and more on how it moves. Burrowers like hamsters and gerbils need bedding depth to dig into, floor-dwellers like guinea pigs need a large open surface rather than height, and climbers benefit from vertical features a ground-dweller wouldn't use. Check a species-specific guide for exact numbers; this page covers the framework for sizing any small pet's home.</div>
<?php }

function pz_what_is_small_pet_cage_guide() {
    ob_start(); ?>
    <p>Rather than giving one minimum size that supposedly fits every small pet, this guide groups animals by how they actually move and use space — burrowing, climbing or jumping, and staying mostly on one flat level — since that movement style drives what "enough room" really means more than body size alone does.</p>
    <p>A tank or cage that looks generously sized on a store shelf can still miss the mark for a particular animal's natural behavior, regardless of species, which is why this page focuses on a way of evaluating any enclosure rather than a single number.</p>
    <p>Once you know which movement category your pet falls into, pair this framework with that species' own housing guide for the specific minimum figures.</p>
    <?php return ob_get_clean();
}

function pz_why_important_small_pet_cage_guide() {
    ob_start(); ?>
    <p>Sorting small pets by movement style, rather than treating "small pet" as one category, makes it much easier to judge whether a given setup actually suits the animal in it.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🕳️</span>
        <div><strong>Burrowers need depth, not just width</strong><p>Hamsters and gerbils dig as a core behavior, so a shallow layer of bedding over a wide floor still falls short of what they need, no matter how roomy the footprint looks.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🧗</span>
        <div><strong>Climbers and jumpers benefit from vertical features</strong><p>Some species actively use height — branches, levels, and climbing surfaces — in ways a strictly ground-based animal never would, so vertical space is a real asset rather than wasted room for them.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🧱</span>
        <div><strong>Floor-dwellers need open area more than height</strong><p>Guinea pigs and similar ground-based species spend most of their time crossing a flat surface, so a tall cage with a small footprint serves them worse than a low, wide one.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🛍️</span>
        <div><strong>A store label doesn't tell you the movement style</strong><p>Packaging rarely explains whether a species digs, climbs, or stays on one level, so the shopper is left to research that separately before judging if a cage fits.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_small_pet_cage_guide() {
    return [
        ['title' => 'Work out which movement category your pet falls into', 'desc' => 'Decide whether your species is primarily a burrower, a climber or jumper, or a floor-dweller, since each category points toward a different housing priority.'],
        ['title' => 'For burrowers, prioritize bedding depth', 'desc' => 'A digging species needs enough loose substrate to tunnel into, which matters as much as the overall square footage of the enclosure.'],
        ['title' => 'For climbers and jumpers, build upward as well as outward', 'desc' => 'Branches, platforms, and multiple usable levels give a climbing species somewhere to express that behavior, something a flat setup would not offer.'],
        ['title' => 'For floor-dwellers, maximize the open footprint', 'desc' => 'A single wide, flat surface serves a ground-based species better than a tall cage split into several small levels.'],
        ['title' => 'Separate decorative features from functional space', 'desc' => 'A small ledge or ramp might look like added room on a listing photo without actually giving your pet more usable area for its movement style.'],
        ['title' => 'Confirm the exact minimum with a species-specific guide', 'desc' => 'This framework shows what to prioritize; a dedicated guide for your exact pet will have the actual recommended numbers.'],
    ];
}

function pz_tips_small_pet_cage_guide() {
    return [
        ['Do not size a cage by its marketed name alone', 'A product labeled for a given species can still fall short once you check it against that species\' actual movement needs.'],
        ['Pick an enclosure style that is easy to modify later', 'Bin-style or tank-style setups tend to be simpler to adjust for depth or footprint than a fixed, pre-built cage frame.'],
        ['Think about flooring material, not just dimensions', 'Wire floors can be uncomfortable or risky for small feet and do not hold loose bedding the way a solid floor does, which matters most for burrowing species.'],
        ['Mix up the layout now and then', 'Moving hideouts, tunnels, or climbing pieces around periodically gives many small pets a reason to explore rather than settle into one static routine.'],
        ['Match enrichment to the right category', 'A digging box helps a burrower, a climbing structure helps a climber, and open floor toys help a floor-dweller — enrichment works best when it fits the movement style.'],
        ['Look up your specific animal before assuming a category fits perfectly', 'Movement style is a useful starting point, but individual species still have their own quirks worth checking before finalizing a setup.'],
    ];
}

function pz_mistakes_small_pet_cage_guide() {
    return [
        ['❌ Judging every small pet by the same size standard', 'A burrower, a climber, and a floor-dweller have different space priorities, so one blanket minimum does not serve all of them equally.'],
        ['❌ Counting a decorative shelf as real usable space', 'A small platform added for visual interest often adds little actual room to move, especially for a species that would not use it anyway.'],
        ['❌ Giving a burrower width without depth', 'A wide but shallow bedding layer does not let a digging species express one of its most important natural behaviors.'],
        ['❌ Giving a floor-dweller height instead of footprint', 'Vertical levels do not make up for a cramped open floor if your pet spends nearly all its time on the ground.'],
        ['❌ Assuming a hand-me-down cage automatically works for a new pet', 'A setup built for one movement style can be a poor match if the next animal moves through space completely differently.'],
        ['❌ Trusting a package\'s size claims over an actual measurement', 'Checking the real interior dimensions against your pet\'s movement-style needs is more reliable than taking labeling at face value.'],
    ];
}

function pz_faq_small_pet_cage_guide() {
    return [
        ['How do I know how much space my small pet actually needs?', 'Start by identifying whether it is a burrower, a climber or jumper, or a floor-dweller, then check that movement category\'s housing priorities alongside your species\' own specific guide.'],
        ['Is height or floor space more important?', 'It depends on the animal — floor-dwellers benefit most from a wide open surface, while climbers genuinely use vertical space in a way a ground-based species does not.'],
        ['Why do burrowing species need deep bedding instead of just a bigger cage?', 'Digging is a core behavior for burrowers, so substrate depth matters as much as overall footprint; a wide but shallow setup still leaves that need unmet.'],
        ['Do decorative platforms count toward usable space?', 'Generally not much — they often add visual interest more than functional room to move, particularly for a species whose movement style does not involve climbing.'],
        ['Can I reuse a cage built for one small pet when I get a different species?', 'Only if the new species has a similar movement style — a cage built for a climber may be a poor fit for a floor-dweller, and vice versa.'],
        ['What should I check beyond the category framework?', 'Always confirm the specific minimum numbers and flooring needs in a guide dedicated to your exact species, since individual animals vary even within the same movement category.'],
    ];
}
