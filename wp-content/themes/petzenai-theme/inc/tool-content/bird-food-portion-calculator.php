<?php
/** Content for the pet bird portions guide. */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_bird_food_portion_calculator() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Start with a feeding plan for your bird's species. Measure what you offer, check what it actually eats, and track its weight in grams. Ask an avian vet to help set portions before changing the diet.</div>
<?php }

function pz_what_is_bird_food_portion_calculator() {
    ob_start(); ?>
    <p>A small parrot, a macaw and a nectar-feeding bird have different diets. A portion plan is a daily record of the food you offer, the food your bird actually eats and how its weight changes. It gives your avian vet a clearer picture than a full-looking bowl.</p>
    <p>For example, a dish of seed can look nearly full after a bird eats because the empty hulls remain. Check for hulls and spilled food when you record what was left.</p>
    <p>See <a href="https://vcahospitals.com/green/know-your-pet/lovebirds-feeding">VCA's lovebird feeding guide</a> for a species-specific example of measuring portions and introducing new foods.</p>
    <?php return ob_get_clean();
}

function pz_why_important_bird_food_portion_calculator() {
    return '<p>A bird can pick out familiar foods and leave the rest. Tracking intake and weight helps your vet spot that pattern, especially when you are changing foods.</p>';
}

function pz_steps_bird_food_portion_calculator() {
    return [
        ['title' => 'Identify your bird’s species and current diet', 'desc' => 'Write down its usual foods, including treats, pellets, seed and fresh food. Bring the food packaging or a photo to your next avian vet visit.'],
        ['title' => 'Measure what goes into the bowl', 'desc' => 'Use the same measuring spoon or scale each time. Keep foods in separate dishes if that makes it easier to tell what your bird eats.'],
        ['title' => 'Check leftovers and keep a weight log', 'desc' => 'Look for hulls and discarded food. Weigh your bird in grams at a consistent time and record changes in appetite alongside its weight.'],
        ['title' => 'Review changes with your avian vet', 'desc' => 'If your bird eats less or loses weight while changing foods, call your vet. Ask how to introduce new foods without reducing intake.'],
    ];
}

function pz_tips_bird_food_portion_calculator() {
    return [
        ['Record treats separately', 'List seeds or other foods used for training so the vet can see how much of the daily diet they make up.'],
        ['Use a simple log', 'For example: date, morning weight, food offered, leftovers, and any change in appetite.'],
    ];
}

function pz_mistakes_bird_food_portion_calculator() {
    return [
        ['Copying a portion for another species', 'Use a diet plan matched to your own bird’s species, age and health.'],
        ['Changing foods abruptly', 'Discuss a gradual transition with your vet and make sure the bird is eating throughout the change.'],
    ];
}

function pz_faq_bird_food_portion_calculator() {
    return [
        ['How much should I feed my pet bird?', 'Ask an avian vet for a starting portion for your bird’s species and health. Bring a feeding log and recent gram-scale weights so the plan can be adjusted to the individual bird.'],
        ['How can I tell if my bird is eating its new food?', 'Check the bowl for leftovers, look for spilled food and empty hulls, and keep a weight log. Call your avian vet if the bird is eating less or losing weight.'],
    ];
}
