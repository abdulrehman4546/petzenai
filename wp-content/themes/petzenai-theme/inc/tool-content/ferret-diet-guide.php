<?php
/**
 * Tool-specific content for: Ferret Diet Guide: What Can Ferrets Eat? (registry key: ferret_diet_guide).
 * ferret-care-guide.php already establishes "obligate carnivore, meat-based diet" — this page goes
 * deeper into what quality criteria to look for in commercial ferret food (high animal protein, low
 * carb/grain, short digestive tract), without specific brand recommendations or dosage amounts.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_ferret_diet_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Ferrets are obligate carnivores with a short digestive tract that isn't well-suited to processing plant matter, so look for a commercial ferret food high in animal-based protein and fat, with low carbohydrate and grain content. This guide covers what to look for in a food's ingredients and composition, not specific brands or dosage amounts.</div>
<?php }

function pz_what_is_ferret_diet_guide() {
    ob_start(); ?>
    <p>Our <a href="/tools/ferret-care-guide/">ferret care guide</a> already covers the headline point that ferrets need meat as the foundation of their diet, a fundamentally different need than a hamster or guinea pig has. This guide goes a level deeper into what that actually means when choosing a commercial ferret food.</p>
    <p>A ferret's short digestive tract moves food through quickly and isn't well-suited to breaking down and extracting nutrients from plant matter the way a longer digestive system can, which is the underlying reason ingredient quality matters so much more for ferrets than for many other small pets.</p>
    <p>This page focuses on ingredient and composition criteria to look for on a label, rather than recommending specific products or giving exact dosage amounts.</p>
    <?php return ob_get_clean();
}

function pz_why_important_ferret_diet_guide() {
    ob_start(); ?>
    <p>Choosing food based on the right quality criteria matters because a ferret's digestive system has little tolerance for the wrong kind of ingredients.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🥩</span>
        <div><strong>High animal-based protein is the priority</strong><p>Look for named animal protein sources near the top of the ingredient list, since a ferret's body is built to run primarily on animal protein and fat rather than plant protein.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🌾</span>
        <div><strong>Low carbohydrate and grain content matters</strong><p>A ferret's short digestive tract isn't well-suited to processing plant matter, so foods heavy in grains or other carbohydrate fillers are a poorer fit than foods built around animal ingredients.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">⏱️</span>
        <div><strong>Fast digestive transit time shapes the whole diet</strong><p>Because food moves through a ferret quickly, nutrients need to be readily available from animal sources rather than requiring longer digestion to extract value, as plant matter often does.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🏷️</span>
        <div><strong>Reading the ingredient list matters more than the packaging</strong><p>Marketing language doesn't guarantee a food meets a ferret's needs — checking the actual ingredient and composition breakdown is the reliable way to judge fit.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_ferret_diet_guide() {
    return [
        ['title' => 'Check that a named animal protein leads the ingredient list', 'desc' => 'Look for a specific animal protein source listed first or near the top, rather than a vague or plant-based protein source leading the label.'],
        ['title' => 'Scan for carbohydrate and grain content', 'desc' => 'A ferret-appropriate food should be low in carbohydrates and grains, since these aren\'t well matched to a ferret\'s short digestive tract.'],
        ['title' => 'Confirm the food is formulated specifically for ferrets', 'desc' => 'Cat or dog food is not an equivalent substitute, since ferret-specific formulas are built around a ferret\'s particular protein and fat needs.'],
        ['title' => 'Avoid foods built around fruit, vegetable, or grain fillers', 'desc' => 'These ingredients add bulk without matching what a ferret\'s digestive system is designed to process efficiently.'],
        ['title' => 'Transition between foods gradually', 'desc' => 'Switching diets slowly, mixing old and new food over time, helps avoid digestive upset in a system that processes food quickly.'],
        ['title' => 'Reassess the food periodically', 'desc' => 'Checking the ingredient list again when repurchasing helps catch formula changes a manufacturer may have made since your last purchase.'],
    ];
}

function pz_tips_ferret_diet_guide() {
    return [
        ['Compare protein sources, not just protein percentage', 'A high protein percentage from a poor-quality or plant-based source isn\'t equivalent to the same percentage from quality animal protein.'],
        ['Don\'t assume "natural" or "premium" labeling guarantees quality', 'These marketing terms aren\'t regulated consistently, so checking the actual ingredient list matters more than label language.'],
        ['Watch out for foods marketed for ferrets but built on a dog or cat formula base', 'Some products borrow general small-carnivore formulas without the specific balance a ferret needs — check the ingredient composition itself.'],
        ['Keep fresh water available alongside dry food', 'Water access matters for any diet, and especially for a food with lower moisture content.'],
        ['Avoid sugary treats', 'A ferret\'s digestive system handles sugar poorly, and sweet treats don\'t align with the high-protein, low-carbohydrate profile a ferret\'s diet needs.'],
        ['Ask a vet experienced with ferrets if you\'re unsure about a specific product', 'A vet familiar with ferret nutrition can help evaluate whether a particular food\'s composition genuinely fits a ferret\'s needs.'],
    ];
}

function pz_mistakes_ferret_diet_guide() {
    return [
        ['❌ Feeding a diet built around plant-based ingredients', 'A ferret\'s short digestive tract isn\'t well-suited to processing plant matter, so a diet heavy in grains or vegetables is a poor match regardless of other nutrient content.'],
        ['❌ Choosing food based on packaging language alone', 'Terms like "natural" or "premium" aren\'t a substitute for actually checking the ingredient list and composition.'],
        ['❌ Substituting cat or dog food for a ferret-specific formula', 'These aren\'t built around a ferret\'s particular high-protein, low-carbohydrate needs, even when marketed as suitable for small carnivores generally.'],
        ['❌ Feeding sugary treats regularly', 'A ferret\'s digestive system handles sugar poorly, and frequent sweet treats work against the high-protein, low-carbohydrate profile the diet needs.'],
        ['❌ Switching foods abruptly', 'A sudden diet change can cause digestive upset in a system that processes food quickly; gradual transitions are a better approach.'],
        ['❌ Not rechecking ingredient lists on repurchase', 'Manufacturers sometimes change formulas, so assuming a familiar product is unchanged can mean missing a shift toward lower-quality ingredients.'],
    ];
}

function pz_faq_ferret_diet_guide() {
    return [
        ['What should I look for in a commercial ferret food?', 'High animal-based protein near the top of the ingredient list, and low carbohydrate and grain content, since a ferret\'s short digestive tract isn\'t well-suited to processing plant matter.'],
        ['Can I feed my ferret cat or dog food?', 'It\'s not an equivalent substitute — ferret-specific formulas are built around the particular high-protein, low-carbohydrate balance a ferret needs, which general cat or dog formulas don\'t match.'],
        ['Why can\'t ferrets process plant-based ingredients well?', 'Ferrets have a short digestive tract and fast transit time, which isn\'t well-suited to breaking down and extracting nutrients from plant matter the way longer digestive systems can.'],
        ['Does "premium" or "natural" on packaging mean a food is good for ferrets?', 'Not reliably — these are marketing terms, not regulated quality guarantees, so checking the actual ingredient list is the more dependable approach.'],
        ['Should I switch ferret foods gradually?', 'Yes, mixing old and new food over a transition period helps avoid digestive upset in a system that processes food quickly.'],
        ['Are treats okay for ferrets?', 'Sugary treats don\'t fit a ferret\'s high-protein, low-carbohydrate needs and are generally best avoided or kept minimal rather than offered regularly.'],
    ];
}
