<?php
/**
 * Tool-specific content for: Guinea Pig Vitamin C: Sources & Requirements (registry key:
 * guinea_pig_vitamin_c_guide). Registry type is 'guide' and uses a dedicated static widget,
 * pz_render_guide_guinea_pig_vitamin_c_guide(), in inc/tool-renderer.php. guinea-pig-care-guide.php
 * already states guinea pigs need a dietary vitamin C source as one of several general care points, and
 * guinea-pig-food-calculator.php covers the overall food-portion breakdown. This page is the deeper,
 * dedicated vitamin C page: deficiency signs and why pellets/drops alone fall short, which the other two
 * pages don't go into.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_guinea_pig_vitamin_c_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Guinea pigs can't synthesize their own vitamin C the way most mammals can, so it has to come from their diet every day. A shortfall can lead to a scurvy-like illness with symptoms like lethargy, joint pain or swelling, a poor coat, slow wound healing, and reduced appetite. Fresh vegetables such as bell peppers, kale, and parsley, with orange as an occasional fruit on top, are the preferred source — vitamin drops added to water degrade quickly and guinea pigs may not drink enough to get a meaningful dose, and pellet-based vitamin C also breaks down over time in storage.</div>
<?php }

function pz_what_is_guinea_pig_vitamin_c_guide() {
    ob_start(); ?>
    <p>Most mammals make their own vitamin C internally and don't need it in their diet at all. Guinea pigs are an exception — like humans, they lack the ability to synthesize it, which means a dietary source isn't optional the way it might be for a <a href="/tools/hamster-care-guide/">hamster</a> or other small pet.</p>
    <p>This page focuses specifically on the vitamin C requirement itself: what happens when a guinea pig doesn't get enough, which foods actually deliver it reliably, and why relying on a single source like water drops or pellets alone tends to fall short over time.</p>
    <?php return ob_get_clean();
}

function pz_why_important_guinea_pig_vitamin_c_guide() {
    ob_start(); ?>
    <p>Because guinea pigs can't make their own vitamin C, consistent dietary intake is a genuine daily need rather than an occasional nice-to-have.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">⚠️</span>
        <div><strong>Deficiency shows up as a scurvy-like illness</strong><p>Lethargy, joint pain or swelling, a rough or poor coat, slow-healing wounds, and reduced appetite are the signs commonly associated with not getting enough vitamin C.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🫑</span>
        <div><strong>Fresh vegetables are the most reliable source</strong><p>Bell peppers, kale, and parsley are commonly reached for specifically because they deliver vitamin C in a form that doesn't degrade before the guinea pig eats it.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">💧</span>
        <div><strong>Vitamin drops in water break down fast</strong><p>Vitamin C added to a water bottle degrades quickly once mixed, and there's no guarantee a guinea pig drinks enough water in a day to get a meaningful amount even before it degrades.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🥣</span>
        <div><strong>Pellets alone aren't a dependable long-term source</strong><p>Commercial guinea pig pellets are fortified with added vitamin C, but that fortification degrades over time in storage, so pellets work better as backup than as the sole source.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_guinea_pig_vitamin_c_guide() {
    return [
        ['title' => 'Rotate a few vitamin-C vegetables into every day\'s diet', 'desc' => 'Bell peppers, kale, and parsley are reliable sources — rotating through a few of these daily is more dependable than any single food alone. Save orange for an occasional extra, not a daily staple.'],
        ['title' => 'Treat pellets as a backup, not the main source', 'desc' => 'Guinea pig pellets are fortified with vitamin C, but that fortification breaks down with storage time, so fresh produce should carry most of the daily requirement.'],
        ['title' => 'Skip vitamin drops added to the water bottle', 'desc' => 'The vitamin degrades quickly once dissolved, and there\'s no way to confirm the guinea pig drank enough water to get a useful amount — fresh food is the more reliable route.'],
        ['title' => 'Buy pellets in amounts that get used up quickly', 'desc' => 'Since fortified vitamin C degrades over time, a smaller bag used within a reasonable window keeps the pellet portion more nutritionally intact than a large bag that sits for months.'],
        ['title' => 'Watch for early deficiency signs', 'desc' => 'Reduced appetite, lethargy, a rough coat, or stiffness around the joints are worth taking seriously and addressing with a vet promptly, since they can indicate a vitamin C shortfall.'],
    ];
}

function pz_tips_guinea_pig_vitamin_c_guide() {
    return [
        ['Rotate vegetables rather than feeding the same one daily', 'A varied rotation of bell pepper, kale, and parsley spreads out vitamin C intake and keeps the diet more interesting.'],
        ['Store fresh produce properly and feed it while still fresh', 'Vitamin C content in vegetables drops the longer they sit, so feeding produce soon after buying it matters more than it might for other diet components.'],
        ['Don\'t treat orange or other fruit as a daily staple', 'Fruit can be a good occasional vitamin C source, but its sugar content makes vegetables the better everyday choice.'],
        ['Check pellet bags for a guinea-pig-specific label', 'A rabbit or hamster pellet bag generally isn\'t fortified with vitamin C the way a guinea pig formula is, so the label matters.'],
        ['Take coat and appetite changes seriously', 'A guinea pig\'s coat and appetite are both sensitive early indicators — noticing a change early makes it easier to correct before it becomes a bigger problem.'],
    ];
}

function pz_mistakes_guinea_pig_vitamin_c_guide() {
    return [
        ['❌ Relying on vitamin drops in the water bottle', 'The vitamin degrades quickly once mixed into water, and guinea pigs may not drink enough to get a meaningful dose anyway.'],
        ['❌ Assuming pellets alone cover the full requirement', 'Fortified vitamin C in pellets breaks down over time in storage, so pellets work better as a backup than the sole source.'],
        ['❌ Letting a bag of pellets sit open for months', 'The longer fortified pellets sit, the more their vitamin C content degrades, even if the bag still looks fine.'],
        ['❌ Feeding the same single vegetable every day', 'A rotation across a few different vitamin C-rich vegetables is more dependable than leaning on just one.'],
        ['❌ Dismissing early signs like reduced appetite or a rough coat', 'These are commonly cited early indicators of a vitamin C shortfall and are worth acting on rather than waiting to see if they resolve.'],
    ];
}

function pz_faq_guinea_pig_vitamin_c_guide() {
    return [
        ['Why can\'t guinea pigs make their own vitamin C?', 'They lack the liver enzyme most mammals use to synthesize vitamin C internally, so it has to come from food every day instead of being produced on its own.'],
        ['What happens if a guinea pig doesn\'t get enough vitamin C?', 'A deficiency can lead to a scurvy-like illness, with signs like lethargy, joint pain or swelling, a poor coat, slow wound healing, and reduced appetite.'],
        ['What are the best vitamin C sources for guinea pigs?', 'Fresh vegetables like bell peppers, kale, and parsley are the most reliable daily sources; orange is fine as an occasional extra but shouldn\'t replace them as a daily staple.'],
        ['Are vitamin C drops in water bottles a good option?', 'Not reliably — the vitamin degrades quickly once mixed into water, and there\'s no guarantee the guinea pig drinks enough to get a useful amount.'],
        ['Do guinea pig pellets provide enough vitamin C on their own?', 'They contain added vitamin C, but it degrades over time in storage, so pellets work better as a backup alongside fresh vegetables rather than as the sole source.'],
    ];
}
