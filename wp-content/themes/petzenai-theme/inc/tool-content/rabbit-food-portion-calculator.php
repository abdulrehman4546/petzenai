<?php
/** Content for the rabbit portions guide. */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_rabbit_food_portion_calculator() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Keep grass hay and fresh water available. Give an adult rabbit leafy greens and a small, measured portion of plain rabbit pellets. Ask your vet to adjust the plan for age, weight or health needs.</div>
<?php }

function pz_what_is_rabbit_food_portion_calculator() {
    ob_start(); ?>
    <p>For a healthy adult rabbit, the daily portion to measure is mainly the pellets. Fresh grass hay should be available throughout the day. Leafy greens add variety, and the right amount depends on what your rabbit already tolerates.</p>
    <p>The <a href="https://www.rspca.org.uk/adviceandwelfare/pets/rabbits/diet">RSPCA rabbit diet guide</a> gives a starting point of 25 grams of nuggets per kilogram of body weight for a healthy adult. For example, that comes to 50 grams for a 2-kilogram rabbit before individual adjustments. Your vet may recommend a different amount.</p>
    <?php return ob_get_clean();
}

function pz_why_important_rabbit_food_portion_calculator() {
    return '<p>Hay provides fibre and encourages chewing. Measuring pellets makes it easier to notice when concentrates are replacing hay in the daily diet.</p>';
}

function pz_steps_rabbit_food_portion_calculator() {
    return [
        ['title' => 'Check hay and water every day', 'desc' => 'Keep clean, dry grass hay and fresh water available. Replace wet or soiled hay and replenish it before the supply runs out.'],
        ['title' => 'Measure the pellet ration', 'desc' => 'Use a kitchen scale and the amount agreed with your vet. Record the daily quantity so everyone feeding the rabbit follows the same routine.'],
        ['title' => 'Introduce greens gradually', 'desc' => 'Start with a small portion of one suitable green. Observe appetite and droppings as you introduce it.'],
        ['title' => 'Watch for appetite or stool changes', 'desc' => 'If your rabbit stops eating or produces substantially fewer droppings, contact a rabbit-savvy veterinarian promptly.'],
    ];
}

function pz_tips_rabbit_food_portion_calculator() {
    return [
        ['Measure by weight', 'Different pellets have different sizes. Weighing the daily ration in grams gives a more consistent amount than estimating by eye.'],
        ['Record leftovers', 'Note which foods your rabbit leaves and whether it is still eating its usual amount of hay.'],
    ];
}

function pz_mistakes_rabbit_food_portion_calculator() {
    return [
        ['Topping up pellets whenever the bowl is empty', 'Set a measured daily ration and keep hay available for grazing.'],
        ['Using an adult ration for every rabbit', 'Young, ill or underweight rabbits need individualized advice. Ask your vet before changing their diet.'],
    ];
}

function pz_faq_rabbit_food_portion_calculator() {
    return [
        ['How much hay should I give my rabbit?', 'Keep good-quality grass hay available at all times. Replenish it as needed so your rabbit can graze throughout the day.'],
        ['What if my rabbit stops eating?', 'Contact a rabbit-savvy veterinarian promptly. Loss of appetite can signal a medical problem that needs attention.'],
    ];
}
