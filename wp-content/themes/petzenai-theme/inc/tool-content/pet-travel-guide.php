<?php
/**
 * Tool-specific content for: Traveling with Pets: Complete Safety Guide (registry key: pet_travel_guide).
 * Registry type is 'guide' and uses a dedicated static widget in inc/tool-renderer.php.
 * General pet topic covering car and air travel basics, applicable across dogs, cats and other common pets.
 * General airline guidance only — policies vary significantly by airline and destination.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_pet_travel_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Safe pet travel starts with acclimating your pet to its carrier or crate weeks before the trip, not on travel day itself. In a car, a pet should always be secured in a crate or wearing a pet seatbelt harness, never loose, and never left alone in a parked car. For air travel, check with both the airline and your vet well in advance, since health certificate requirements and timing vary by airline and destination. Pack a travel kit with food, water, any medications, a familiar bedding item or toy, and waste bags, and make sure your pet has both a collar ID tag and a microchip as backup forms of identification while away from home.</div>
<?php }

function pz_what_is_pet_travel_guide() {
    ob_start(); ?>
    <p>This guide covers the basics of traveling safely with a pet by car or by air, including carrier acclimation, what to pack, and identification while away from home.</p>
    <p>Airline pet policies vary significantly by carrier and destination, so treat the air travel section as general guidance and always confirm specific requirements directly with the airline and your vet before booking.</p>
    <?php return ob_get_clean();
}

function pz_why_important_pet_travel_guide() {
    ob_start(); ?>
    <p>Most pet travel problems come from under-preparing — a pet that has never spent time in its carrier, a missed paperwork deadline, or an unsecured ride in the car — all of which are avoidable with enough lead time.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">📦</span>
        <div><strong>Carrier comfort should not start on travel day</strong><p>A pet that has had weeks to get used to its carrier or crate as a familiar, calm space handles a trip far better than one experiencing it for the first time while traveling.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🚗</span>
        <div><strong>Car safety protects more than just your pet</strong><p>A secured crate or pet seatbelt harness keeps a pet from becoming a projectile or distraction, and a pet should never be left alone in a car, especially in the heat.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">📄</span>
        <div><strong>Air travel paperwork has real deadlines</strong><p>Health certificate requirements and timing windows differ by airline and destination, so confirming details with the airline and your vet early avoids a trip-ending surprise at check-in.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🏷️</span>
        <div><strong>Double ID coverage matters more away from home</strong><p>A collar tag and a microchip cover each other's weaknesses, which is especially valuable in an unfamiliar place where a pet is more likely to get spooked and separated from you.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_pet_travel_guide() {
    return [
        ['title' => 'Start carrier or crate acclimation early', 'desc' => 'In the weeks before travel, let your pet spend relaxed time in the carrier at home with treats and familiar bedding, rather than introducing it for the first time on travel day.'],
        ['title' => 'Confirm air travel requirements well in advance', 'desc' => "Contact the airline about pet policies and ask your vet about health certificate timing, since both vary by airline and destination."],
        ['title' => 'Pack a travel kit', 'desc' => 'Bring food, water, any medications, a familiar bedding item or toy, and waste bags so your pet has what it needs on the road or in the air.'],
        ['title' => 'Secure your pet properly in the car', 'desc' => 'Use a secured crate or a pet seatbelt harness for every car trip, and never let a pet ride loose in the vehicle.'],
        ['title' => 'Never leave a pet alone in a parked car', 'desc' => 'Temperatures inside a car can become dangerous quickly, so always bring your pet with you or arrange supervision instead of leaving it waiting in the vehicle.'],
        ['title' => 'Carry both forms of identification', 'desc' => 'Make sure your pet is wearing a collar ID tag and has a registered microchip, so you still have a working way to be identified if one of those checks fails.'],
    ];
}

function pz_tips_pet_travel_guide() {
    return [
        ['Practice short trips before a long one', 'A few short car rides in the secured carrier before a long trip can reveal and resolve carsickness or anxiety issues ahead of time.'],
        ['Call the airline directly, not just the general website', "Policies on carrier size, in-cabin versus cargo travel, and required paperwork vary enough between airlines that a direct call is worth the time."],
        ['Pack familiar items, not just new supplies', "A pet's own bedding or toy can be more calming in an unfamiliar environment than anything new you buy for the trip."],
        ['Double-check both ID methods before leaving', 'Confirm the collar tag information is current and that the microchip registry has your correct contact details before you travel.'],
        ['Build in buffer time for paperwork', 'Health certificates and other documents often need to be completed within a specific window before travel, so do not leave this until the last few days.'],
    ];
}

function pz_mistakes_pet_travel_guide() {
    return [
        ['❌ Introducing the carrier for the first time on travel day', 'A pet unfamiliar with its carrier is far more likely to be stressed during the actual trip than one that has had weeks to adjust to it at home.'],
        ['❌ Letting a pet ride loose in the car', 'An unsecured pet can be injured in a sudden stop or become a dangerous distraction while driving, which a crate or seatbelt harness prevents.'],
        ['❌ Leaving a pet alone in a parked car', "Temperatures inside a car can turn dangerous quickly, making this one of the more avoidable risks of pet travel."],
        ['❌ Assuming airline pet policies are all the same', "Carrier size limits, fees, and paperwork requirements can differ significantly between airlines, so assuming one airline's rules apply to another can derail a trip."],
        ['❌ Relying on only one form of identification', 'A collar tag alone can fall off, and a microchip alone requires a scanner to read, so skipping either one reduces your chances of a quick reunion if your pet gets loose.'],
    ];
}

function pz_faq_pet_travel_guide() {
    return [
        ['How early should I start getting my pet used to a travel carrier?', 'Several weeks before the trip is ideal, giving your pet time to see the carrier as a familiar, low-stress space rather than something new on travel day.'],
        ['What paperwork do I need for air travel with a pet?', "Requirements vary by airline and destination, so confirm health certificate timing and any other required documents directly with the airline and your vet well before the trip."],
        ['Is it safe to let my pet ride loose in the car?', 'No. A secured crate or a pet seatbelt harness is safer for everyone in the vehicle than letting a pet ride unrestrained.'],
        ['Can I leave my pet in the car during a quick stop?', 'It is best to avoid this entirely, since temperatures inside a parked car can become dangerous quickly, even on a brief stop.'],
        ['Do I need both a collar tag and a microchip while traveling?', "Yes, ideally. Each one is a safety net for the other's weak point, so between them you have better odds of a quick reunion in an unfamiliar place if your pet gets loose."],
    ];
}
