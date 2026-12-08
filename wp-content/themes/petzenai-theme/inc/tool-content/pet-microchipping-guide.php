<?php
/**
 * Tool-specific content for: Pet Microchipping Guide: Cost, Process & Benefits (registry key: pet_microchipping_guide).
 * Registry type is 'guide' and uses a dedicated static widget in inc/tool-renderer.php.
 * General pet topic covering how microchipping works, applicable across dogs, cats and other common pets.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_pet_microchipping_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> A microchip is a rice-grain-sized RFID chip inserted under the skin, usually between the shoulder blades, through a quick injection-like procedure. It has no battery and no GPS — it is passive and only readable by a scanner held close to the pet, not a live tracker. The chip itself does nothing without being registered: you need to register it with current contact details in a registry database and update that information after a move or a change of ownership. It is a one-time implant that is often done during a spay or neuter visit, though it can also be a standalone vet visit, and works best alongside a collar ID tag rather than instead of one.</div>
<?php }

function pz_what_is_pet_microchipping_guide() {
    ob_start(); ?>
    <p>This guide explains how pet microchipping actually works — what the chip is, how it is implanted, and why registration is the step that makes it useful.</p>
    <p>It also compares microchips to a basic collar ID tag, since the two serve similar purposes in different ways, and the strongest setup usually uses both together.</p>
    <?php return ob_get_clean();
}

function pz_why_important_pet_microchipping_guide() {
    ob_start(); ?>
    <p>A lot of confusion about microchips comes from mixing them up with tracking devices, which they are not, or forgetting that registration is a separate step from implantation.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">💊</span>
        <div><strong>It is passive, not a tracker</strong><p>A microchip has no battery and no GPS, so it cannot show your pet's location — it only transmits an ID number when a scanner is held close to it.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">📋</span>
        <div><strong>Registration is what makes it work</strong><p>An unregistered or outdated chip can be scanned but will not lead anyone back to you, so entering and updating your contact details in the registry database is essential.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🏷️</span>
        <div><strong>It complements a collar tag, not replaces it</strong><p>A tag is instantly readable by anyone who finds your pet but can fall off, while a chip cannot be lost but requires a scanner and a registry lookup — together they cover each other's weak point.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🗓️</span>
        <div><strong>It is typically a one-time procedure</strong><p>Microchipping is often bundled into a spay or neuter visit, though it can also be done as its own quick vet appointment at any age.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_pet_microchipping_guide() {
    return [
        ['title' => 'Schedule the implant', 'desc' => "Microchipping is commonly done during a spay or neuter visit, but it can also be scheduled as a quick standalone vet appointment."],
        ['title' => 'Understand the procedure', 'desc' => 'A vet or technician inserts a rice-grain-sized chip under the skin, usually between the shoulder blades, using a quick injection-like process that most pets tolerate well.'],
        ['title' => 'Register the chip right away', 'desc' => 'As soon as possible after implantation, register the chip number with your current contact information in the manufacturer or registry database.'],
        ['title' => 'Keep registration details current', 'desc' => 'Update your contact information in the registry whenever you move, change your phone number, or rehome the pet, since an outdated record defeats the purpose of the chip.'],
        ['title' => 'Pair the chip with a visible ID tag', 'desc' => 'Add a collar tag with your phone number so a chip is not the only line of defense if your pet goes missing.'],
        ['title' => 'Confirm the chip is active periodically', 'desc' => 'Ask your vet to scan the chip at a routine visit to confirm it is still working and registered correctly.'],
    ];
}

function pz_tips_pet_microchipping_guide() {
    return [
        ['Do not confuse a microchip with a GPS tracker', 'A chip is passive and has no battery, so it cannot show real-time location — it only identifies your pet once scanned.'],
        ['Register the chip immediately', 'An implanted but unregistered chip cannot be traced back to you, so registration is the step that actually makes it useful.'],
        ['Update your information after any move', "A chip registered to an old address or phone number will not help reunite you with a lost pet."],
        ['Keep a collar tag on even with a chip', 'A tag is readable at a glance by anyone who finds your pet, while a chip needs a scanner and a registry lookup, so using both covers more scenarios.'],
        ['Ask about timing if pairing with another procedure', 'Microchipping during a spay or neuter visit can save a separate trip, but it is just as effective done on its own.'],
    ];
}

function pz_mistakes_pet_microchipping_guide() {
    return [
        ['❌ Assuming the chip tracks location', 'A microchip is passive with no GPS or battery, so it will not show you where a lost pet currently is — it only identifies them once someone scans it.'],
        ['❌ Skipping registration after implantation', 'An unregistered chip can be scanned but offers no way to contact the owner, which defeats much of its purpose.'],
        ['❌ Forgetting to update contact information', "Moving or changing your phone number without updating the registry leaves the chip pointing to outdated information."],
        ['❌ Relying on a chip alone with no tag', 'Skipping a collar ID tag removes the option for a finder to identify your pet instantly without needing a scanner.'],
        ['❌ Treating microchipping as a recurring expense', 'It is typically a one-time implant fee, not an ongoing cost, though keeping registry details updated may occasionally require your attention.'],
    ];
}

function pz_faq_pet_microchipping_guide() {
    return [
        ["Does a microchip track my pet's location?", 'No. A microchip is passive, with no battery or GPS, so it only transmits an ID number when a scanner is held close to it — it cannot show real-time location.'],
        ['Does microchipping hurt?', 'Only briefly. Most pets react about the way they would to a routine injection, and the moment passes once the rice-grain-sized chip is placed under the skin, usually between the shoulder blades.'],
        ['Is registering the chip necessary?', 'Yes. An implanted chip only helps reunite you with a lost pet if it is registered with your current contact information in a registry database.'],
        ['How is a microchip different from a collar tag?', 'A tag is instantly readable by anyone who finds your pet but can fall off or be removed, while a chip cannot be lost but requires a scanner and registry lookup to identify your pet.'],
        ['When is microchipping usually done?', 'It is often done during a spay or neuter visit, though it can also be scheduled as its own standalone vet appointment at any age.'],
    ];
}
