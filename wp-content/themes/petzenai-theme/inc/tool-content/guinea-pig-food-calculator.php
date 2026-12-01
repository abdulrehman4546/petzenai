<?php
/**
 * Tool-specific content for: Guinea Pig Food Portion Guide (registry key: guinea_pig_food_calculator).
 * Type is 'guide' with a static reference widget, not a precise calculator — portions are proportion-based.
 * guinea-pig-care-guide.php already explains WHY vitamin C matters and that guinea pigs can't make their
 * own; this page's distinct job is the FOOD/PORTION angle: where vitamin C comes from in the daily mix,
 * why guinea-pig-specific pellets differ from rabbit pellets, and how to structure the hay/pellet/veggie split.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_guinea_pig_food_calculator() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> There's no single gram figure that fits every guinea pig, but the proportions stay consistent: hay fills most of the bowl, a small measured scoop of guinea-pig-specific pellets comes next, and a daily rotation of vegetables carries most of the dietary vitamin C. Swapping in rabbit or hamster pellets breaks that last piece, since those formulas aren't fortified with vitamin C the way guinea pig pellets are.</div>
<?php }

function pz_what_is_guinea_pig_food_calculator() {
    ob_start(); ?>
    <p>Instead of a single weight-based formula, this page breaks a guinea pig's daily food into three jobs: hay for constant fiber, a small portion of guinea-pig-specific pellets for a nutritional backstop, and a rotating vegetable mix that supplies most of the day's vitamin C.</p>
    <p>Each of those three pieces plays a different role, so getting the proportions roughly right matters more than hitting an exact gram count — a guinea pig's size, age, and appetite will naturally shift the numbers anyway.</p>
    <p>The vitamin C requirement itself, and why it matters for a guinea pig's health, is covered in the care guide; this page is specifically about which foods actually deliver it and how much room each food group should take up in a typical day.</p>
    <?php return ob_get_clean();
}

function pz_why_important_guinea_pig_food_calculator() {
    ob_start(); ?>
    <p>A guinea pig's gut is built to process a near-constant trickle of fiber, so the shape of the diet — not just the total calories — determines whether digestion stays on track.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🌾</span>
        <div><strong>Hay is the default, not an extra</strong><p>A bowl of hay that's always available, rather than topped up once a day, keeps fiber moving through the gut and gives teeth something to wear against continuously.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🫑</span>
        <div><strong>Vegetables are where most vitamin C comes from</strong><p>Bell peppers and dark leafy greens are commonly reached for specifically because they're strong, practical vitamin C sources that fit easily into a daily rotation.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🔄</span>
        <div><strong>Pellet choice is not interchangeable between species</strong><p>Guinea pig pellets are fortified with vitamin C specifically because guinea pigs can't synthesize it themselves; a rabbit or hamster bag sitting in the same aisle simply isn't built the same way.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">📏</span>
        <div><strong>A measured scoop beats a full bowl</strong><p>Pellets are dense enough that free-feeding them can quietly crowd out hay, so keeping the pellet portion small and consistent protects the rest of the diet's balance.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_guinea_pig_food_calculator() {
    return [
        ['title' => 'Fill the hay bowl first and keep it topped up', 'desc' => 'Hay should take up the biggest physical share of what\'s available to eat at any given moment, refreshed before it runs dry rather than after.'],
        ['title' => 'Add a small, consistent scoop of guinea-pig-specific pellets', 'desc' => 'Check the bag is actually labeled and formulated for guinea pigs — this is the main place fortified vitamin C enters a dry-food routine.'],
        ['title' => 'Build a daily vegetable rotation around vitamin C sources', 'desc' => 'Bell peppers, leafy greens, and other guinea-pig-safe vegetables rotated through the week give both variety and a reliable vitamin C supply.'],
        ['title' => 'Treat fruit and sweet extras as occasional, not routine', 'desc' => 'These can sit on top of the regular mix now and then but shouldn\'t take the place of a vegetable\'s spot in the daily rotation.'],
        ['title' => 'Re-check portions as circumstances change', 'desc' => 'A growing, pregnant, or notably less active guinea pig may need the pellet or vegetable share nudged up or down from whatever has been working.'],
        ['title' => 'Keep water topped up next to the food', 'desc' => 'A full water source alongside hay, pellets, and vegetables rounds out the daily setup.'],
    ];
}

function pz_tips_guinea_pig_food_calculator() {
    return [
        ['Double-check the pellet bag before buying', 'A bag marketed broadly as "small animal" food may not actually be formulated for guinea pigs — look specifically for a guinea pig label and vitamin C fortification on the ingredient panel.'],
        ['Mix up the vegetable rotation across the week', 'Cycling through a few different vitamin-C-rich options rather than repeating one vegetable daily spreads out nutrients and keeps mealtime more interesting.'],
        ['Offer a variety of hay styles side by side', 'Guinea pigs can be surprisingly picky, and setting out a couple of grass hay varieties together makes it more likely a fussy eater still gets enough fiber in total.'],
        ['Skip pre-mixed bowls with seeds or dried bits sorted in', 'A guinea pig will often pick out the parts it likes and leave the rest, which can quietly skew the diet away from what a plain pellet-and-hay base provides.'],
        ['Keep an eye on body shape between weigh-ins', 'Running a hand gently along the sides is a quick way to notice a guinea pig trending thinner or heavier before it shows up as a big jump on the scale.'],
        ['Settle into a predictable feeding rhythm', 'Offering hay, pellets, and vegetables around the same times each day makes a drop in appetite much easier to catch early.'],
    ];
}

function pz_mistakes_guinea_pig_food_calculator() {
    return [
        ['❌ Letting pellets take over as the main food', 'A bowl piled high with pellets looks generous, but hay still needs to be what the guinea pig reaches for most of the day.'],
        ['❌ Grabbing whatever small-pet pellet bag is on the shelf', 'A rabbit or hamster pellet sitting next to the guinea pig bag usually isn\'t fortified with vitamin C, which leaves a real gap in the diet.'],
        ['❌ Skipping the daily vegetable rotation', 'Without a regular vegetable mix, a guinea pig can fall short on vitamin C even if hay and pellets look otherwise sufficient.'],
        ['❌ Leaning on fruit as a vitamin C shortcut', 'Fruit brings sugar along with its nutrients, so it works better as an occasional extra than a stand-in for daily vegetables.'],
        ['❌ Letting the hay supply run empty between refills', 'A guinea pig left without hay for part of the day is missing the one food its digestion counts on constantly, not occasionally.'],
        ['❌ Locking in one portion size permanently', 'Age, activity, and life stage shift what a guinea pig actually needs, so a setup that worked a year ago may need a second look.'],
    ];
}

function pz_faq_guinea_pig_food_calculator() {
    return [
        ['How much of the daily food mix should be hay?', 'Hay should be the largest and most constantly available piece of the diet, topped up as needed rather than measured out once like pellets or vegetables.'],
        ['Which vegetables are good vitamin C sources for guinea pigs?', 'Bell peppers and various leafy greens are commonly used as strong, practical vitamin C sources and work well rotated through a daily vegetable mix.'],
        ['Can I use rabbit or hamster pellets for my guinea pig?', 'It\'s not a good substitute — guinea pig pellets are specifically fortified with vitamin C, something rabbit and hamster formulas generally don\'t include.'],
        ['How much pellet food should a guinea pig get each day?', 'A small, consistent, measured scoop works better than free-feeding, since pellets are dense enough to crowd out hay if left unlimited.'],
        ['Does every guinea pig need the exact same portions?', 'No — size, age, and activity level shift the right amount, so the proportions matter more than copying one fixed number from another guinea pig.'],
        ['Is fruit a good way to add vitamin C?', 'It can contribute some, but fruit\'s sugar content makes it better suited as an occasional extra than a regular replacement for vegetables in the vitamin C rotation.'],
    ];
}
