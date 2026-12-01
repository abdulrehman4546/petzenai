<?php
/**
 * Tool-specific content for: Small Pet Health Symptoms Checker (registry key: small_pet_health_checker).
 * General cross-species checker (hamster/gerbil/guinea pig/ferret/chinchilla/hedgehog/rat/sugar glider, etc).
 * Checker question wording is handled via the 'small' key added to pz_get_checker_questions().
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_small_pet_health_checker() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Across most small pets — hamsters, gerbils, guinea pigs, rats, chinchillas, hedgehogs, and similar species — the broadest warning signs of illness or injury are reduced activity, appetite changes, abnormal droppings, labored breathing, and hiding or withdrawn behavior. Answer the questions below for a general sense of how concerning the signs are, then use it alongside the care guide for your specific species.</div>
<?php }

function pz_what_is_small_pet_health_checker() {
    ob_start(); ?>
    <p>This checker covers warning signs that tend to apply broadly across small pets rather than symptoms unique to one species, since the animals kept as small pets — hamsters, gerbils, guinea pigs, rats, chinchillas, hedgehogs, sugar gliders, and others — share some common ways of showing that something is wrong.</p>
    <p>Because these species differ a lot from one another, this general checker is a starting point, not a substitute for species-specific knowledge. A species-specific care guide can fill in details this general tool doesn't cover.</p>
    <p>Answer each question honestly based on what you're currently observing, and treat more severe or sudden combinations of signs as more urgent than a single mild change.</p>
    <?php return ob_get_clean();
}

function pz_why_important_small_pet_health_checker() {
    ob_start(); ?>
    <p>Small pets are often quiet about illness until a problem has progressed, which makes recognizing early, general warning signs especially valuable.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🍽️</span>
        <div><strong>Appetite changes are an early signal</strong><p>Eating less, or stopping eating entirely, is one of the most common and most urgent signs across small pet species, since many small animals can decline quickly once they stop eating.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">💤</span>
        <div><strong>Reduced activity often shows up before other signs</strong><p>A small pet that's suddenly less active, less interested in exploring, or sleeping more than usual is often showing one of the earliest general signs that something has changed.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">💧</span>
        <div><strong>Droppings can reflect digestive health</strong><p>A change in the size, shape, frequency, or consistency of droppings is a broadly useful indicator across small pet species, even though what's "normal" varies by animal.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🫁</span>
        <div><strong>Labored breathing is a more urgent sign</strong><p>Visible effort to breathe, wheezing, or breathing with an open mouth is generally treated as more urgent than appetite or activity changes alone, across most small pet species.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_small_pet_health_checker() {
    return [
        ['title' => 'Observe before handling', 'desc' => 'Watch your small pet in its normal environment first — activity level, posture, and breathing are easiest to judge before picking the animal up.'],
        ['title' => 'Check appetite and water intake', 'desc' => 'Note whether food and water levels are changing from the normal baseline, and whether your pet is actually eating or just moving food around.'],
        ['title' => 'Look at droppings', 'desc' => 'Compare size, shape, frequency, and consistency against what\'s normal for your individual pet, since normal varies between species.'],
        ['title' => 'Watch the breathing', 'desc' => 'Normal breathing should be quiet and not visibly effortful; wheezing, clicking, or open-mouth breathing are signs to take seriously.'],
        ['title' => 'Note any hiding or withdrawn behavior', 'desc' => 'A small pet that suddenly hides more than usual, avoids interaction, or seems withdrawn can be showing an early sign of pain or illness.'],
        ['title' => 'Answer the checker questions and review the result', 'desc' => 'Use the general assessment as a starting point, then follow up with your species-specific care guide or a vet experienced with exotic or small pets.'],
    ];
}

function pz_tips_small_pet_health_checker() {
    return [
        ['Know your pet\'s normal baseline', 'Learning what\'s normal for your individual small pet — typical activity level, dropping appearance, eating habits — makes it much easier to spot a real change.'],
        ['Line up a vet who sees exotic or small pets before an emergency hits', 'A clinic that does not regularly handle hamsters, guinea pigs, chinchillas, or other small species can mean lost time if you have to search mid-crisis.'],
        ['Add a quick weigh-in to your routine handling', 'A scale reading that drifts up or down over a few weeks can flag a developing problem well before it shows up as an obvious symptom.'],
        ['Check the environment alongside the animal', 'Temperature, humidity, cage cleanliness, and diet can all contribute to symptoms, so ruling out environmental causes is part of assessing a change.'],
        ['Don\'t wait out multiple combined symptoms', 'A single mild change may be worth monitoring, but several signs appearing together — like reduced appetite plus labored breathing — warrants prompter attention.'],
        ['Use species-specific guides for details this checker doesn\'t cover', 'A general checker can\'t capture every species-specific symptom, so pair it with care information for your particular small pet.'],
    ];
}

function pz_mistakes_small_pet_health_checker() {
    return [
        ['❌ Assuming a quiet small pet is "just tired"', 'Reduced activity can be normal rest, but when paired with appetite loss or hiding, it\'s more often an early sign of illness than simple tiredness.'],
        ['❌ Waiting for dramatic symptoms before acting', 'Many small pets decline quickly once a problem progresses, so early, subtle changes deserve attention rather than waiting for something more obvious.'],
        ['❌ Treating all small pets as having identical normal baselines', 'What\'s normal for droppings, activity, and appetite varies between species, so comparing your pet only to itself over time is more reliable than comparing across species.'],
        ['❌ Assuming any general vet can treat any small pet', 'Not all general veterinary clinics regularly see exotic or small pet species, so confirming experience with your specific animal matters.'],
        ['❌ Ignoring breathing changes because appetite still looks normal', 'Labored breathing can be a more urgent sign even when a small pet is still eating, and shouldn\'t be dismissed just because other signs look fine.'],
        ['❌ Relying on this general checker instead of species-specific information', 'This tool covers broad warning signs; it isn\'t a replacement for the specific knowledge your species\' own care guide provides.'],
    ];
}

function pz_faq_small_pet_health_checker() {
    return [
        ['What are the most common warning signs across small pets?', 'Reduced activity, appetite changes, abnormal droppings, labored breathing, and hiding or withdrawn behavior are broad warning signs that tend to apply across hamsters, gerbils, guinea pigs, rats, chinchillas, hedgehogs, and similar species.'],
        ['Does this checker work for any small pet?', 'It\'s designed as a general starting point for common small pet species. Species-specific symptoms this general tool doesn\'t cover are better addressed with a care guide for that particular animal.'],
        ['Can any vet treat my small pet?', 'Not necessarily. Not every general veterinary clinic regularly treats exotic or small pet species, so it\'s worth confirming a vet has experience with your specific animal.'],
        ['Is labored breathing always an emergency in small pets?', 'It\'s generally treated as one of the more urgent signs across small pet species and is worth prompt veterinary attention rather than a wait-and-see approach.'],
        ['Why do droppings matter so much for small pet health?', 'Changes in dropping size, shape, frequency, or consistency are a broadly useful early indicator of digestive health across small pet species, even though what counts as normal varies by animal.'],
        ['Should I wait to see if symptoms go away on their own?', 'A single mild sign may be worth monitoring over a short period, but multiple signs together, or any sign that\'s severe or worsening, are better addressed sooner with a vet experienced with your type of small pet.'],
    ];
}
