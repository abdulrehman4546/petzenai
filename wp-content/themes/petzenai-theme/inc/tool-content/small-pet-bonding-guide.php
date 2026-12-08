<?php
/**
 * Tool-specific content for: How to Bond with Your Small Pet Guide (registry key: small_pet_bonding_guide).
 * Registry type is 'guide' and uses a dedicated static widget in inc/tool-renderer.php.
 * General small-pets bonding topic covering rabbits, guinea pigs, hamsters, rats and similar animals —
 * not a single-species care sheet.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_small_pet_bonding_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Bonding with a small pet is built on patience, not pushing. Let the animal approach you rather than reaching in to grab it, keep sessions short and frequent rather than long and rare, and use hand-feeding to turn your presence into something good. Watch body language for comfort versus stress — freezing, chewing on cage bars, or hiding usually means back off, while an animal that approaches on its own or relaxes its posture near you is making progress. How fast this happens varies by species: rabbits and guinea pigs tend to be social and bond relatively quickly, while a hamster, being more solitary and skittish by nature, often needs more time and a lighter touch.</div>
<?php }

function pz_what_is_small_pet_bonding_guide() {
    ob_start(); ?>
    <p>This guide covers how to build trust with a small pet such as a rabbit, guinea pig, hamster, or rat, using gradual, low-pressure handling rather than forced contact.</p>
    <p>It walks through reading body language, using floor time and hand-feeding to speed up familiarity, and why sociability differs between species — a point worth knowing before comparing your hamster's progress to a friend's guinea pig.</p>
    <?php return ob_get_clean();
}

function pz_why_important_small_pet_bonding_guide() {
    ob_start(); ?>
    <p>Rushing a small pet through handling tends to backfire, making the animal more fearful rather than more comfortable. A slower, animal-led approach gets better results and reduces stress for both of you.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🐾</span>
        <div><strong>Let them come to you</strong><p>An animal that chooses to approach is far less stressed than one that's picked up or cornered, and that choice builds trust faster than any amount of handling it didn't ask for.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">⏱️</span>
        <div><strong>Short, frequent sessions beat long, rare ones</strong><p>Several brief low-pressure visits a day teach a small pet that your presence is routine and safe, while one long session can simply overwhelm it.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">👁️</span>
        <div><strong>Reading body language prevents setbacks</strong><p>Pushing past signs of stress — freezing, bar-chewing, hiding — can undo weeks of progress, so learning to spot those cues protects the bond you're building.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🐹</span>
        <div><strong>Species temperament sets the pace</strong><p>A rabbit or guinea pig is generally more social and may warm up within weeks, while a hamster's more solitary, skittish nature often calls for a longer timeline and gentler expectations.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_small_pet_bonding_guide() {
    return [
        ['title' => 'Start with presence, not handling', 'desc' => 'Sit near the enclosure and talk quietly or read aloud so the animal gets used to your voice and shape before you ever try to touch it.'],
        ['title' => 'Introduce hand-feeding', 'desc' => 'Offer a favorite small treat from your open palm through or near the enclosure, letting the animal decide when to come close enough to take it.'],
        ['title' => 'Add short floor-time sessions', 'desc' => 'In a safe, enclosed space, sit still and let the animal explore and approach you on its own terms rather than chasing or scooping it up.'],
        ['title' => 'Keep sessions brief and frequent', 'desc' => 'Several five-to-ten-minute visits spread through the day build familiarity faster than one long session that risks tipping into stress.'],
        ['title' => 'Progress to gentle touch only when invited', 'desc' => 'Once the animal is reliably approaching and relaxed, try a light stroke before attempting to pick it up, and stop if it pulls away.'],
        ['title' => 'Stay consistent', 'desc' => 'Visiting around the same times, and ideally being the same person, each day helps a small pet recognize you faster than irregular, unpredictable contact.'],
    ];
}

function pz_tips_small_pet_bonding_guide() {
    return [
        ['Match your pace to the species', 'Rabbits and guinea pigs are typically more social and bond sooner, while a hamster is more solitary and skittish and usually needs a slower approach.'],
        ['Watch for voluntary approach as a milestone', 'An animal that comes to the front of the enclosure or toward your hand on its own is telling you the bond is working, more reliably than how it behaves once it is already in your hands.'],
        ['Keep your movements slow and predictable', 'Sudden motions or loud noises near a small, prey-driven animal can set bonding progress back, even if your intentions were friendly.'],
        ['Let hand-feeding do some of the work', 'Associating your hand with food rather than with being grabbed changes how the animal perceives you over time.'],
        ['Be the same person at the same times when you can', 'Consistency in who shows up and when speeds up recognition, especially for more cautious small pets.'],
    ];
}

function pz_mistakes_small_pet_bonding_guide() {
    return [
        ['❌ Reaching in to grab the animal first', 'Forcing contact before trust exists usually increases fear rather than building the bond you are after.'],
        ['❌ One long session instead of several short ones', 'Marathon handling sessions tend to overwhelm a small pet, while brief frequent visits build comfort more reliably.'],
        ['❌ Ignoring stress signals like freezing or hiding', 'Pushing past these cues to continue handling can erase progress that took days or weeks to build.'],
        ['❌ Expecting every species to bond at the same speed', "Comparing a hamster's slower, more solitary temperament to a rabbit's or guinea pig's social nature sets unrealistic expectations and can lead to rushing the hamster."],
        ['❌ Switching up who handles the pet or when', 'Inconsistent handlers or irregular timing make it harder for a small pet to build the familiarity that routine visits create.'],
    ];
}

function pz_faq_small_pet_bonding_guide() {
    return [
        ['How long does it take to bond with a small pet?', 'It varies widely by species and individual temperament — a social rabbit or guinea pig may warm up within a couple of weeks of consistent, gentle contact, while a more solitary hamster can take longer.'],
        ['Should I pick up my small pet to bond with it?', 'Not at first. Letting the animal approach you voluntarily, through hand-feeding and floor time, builds trust faster than reaching in to pick it up before it is ready.'],
        ['What does stressed body language look like?', 'Freezing in place, chewing on cage bars, or retreating to hide are common signs of stress, and handling should pause when you see them.'],
        ['Are all small pets equally social?', 'No. Rabbits and guinea pigs tend to be more social and bond with people relatively easily, while hamsters are more solitary and skittish by nature and often prefer a lighter touch.'],
        ['Does it matter who handles the pet?', 'Yes, to a degree. Many small pets build familiarity faster with the same person visiting at consistent times rather than frequent changes in handler or schedule.'],
    ];
}
