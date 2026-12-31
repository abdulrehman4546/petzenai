<?php
/**
 * Tool-specific content for: Reptile UVB Lighting Guide: Types & Schedule (registry key: reptile_uvb_lighting_guide).
 * Registry type is 'guide' and uses a dedicated static widget in inc/tool-renderer.php.
 * Cross-species guide to UVB exposure, equipment and setup checks.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_reptile_uvb_lighting_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Choose UVB exposure for the reptile species and the actual enclosure. The lamp model, reflector, mesh and distance affect how much UV reaches the animal. Provide a shaded retreat. Some lamps supply both heat and UVB.</div>
<?php }

function pz_what_is_reptile_uvb_lighting_guide() {
    ob_start(); ?>
    <p>UVB lighting is a type of lighting distinct from basking heat, aimed at supporting vitamin D3 synthesis rather than simply providing warmth. This guide covers what UVB actually does, how its importance varies by species, and the bulb replacement schedule that keeps it working.</p>
    <h3>Record the installation before changing a lamp</h3>
    <p>Write down the lamp model, reflector, installation date and the distance from the lamp to the animal’s position at the basking site. Note any mesh between them and the distance in inches and centimeters. Measure UV Index at that position when you have a suitable meter, then check that the animal can also retreat into shade.</p>
    <p>For example, moving a branch changes the lamp-to-animal distance even when the bulb has not moved. Recheck the relevant distances and exposure before and after a change. The <a href="https://jzar.org/jzar/article/view/150">UV-Tool species and lighting reference</a> explains how to match exposure to natural basking behavior.</p>
    <?php return ob_get_clean();
}

function pz_why_important_reptile_uvb_lighting_guide() {
    ob_start(); ?>
    <p>UVB lighting is easy to confuse with basking heat, but it plays a different role and its importance varies enough by species that a one-size-fits-all approach doesn't work.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">☀️</span>
        <div><strong>UVB supports vitamin D3 and calcium metabolism</strong><p>This is a distinct function from basking warmth, which operates on a different wavelength and purpose entirely.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🦎</span>
        <div><strong>Match exposure to the species</strong><p>A bearded dragon and a leopard gecko use light and retreats differently. Research the species and plan an appropriate gradient rather than applying one lamp or exposure to both.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">💡</span>
        <div><strong>UVB output degrades even when the bulb still lights up</strong><p>A bulb can look like it's working normally while its actual UVB output has dropped well below what's needed, which is why a replacement schedule matters.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">📅</span>
        <div><strong>Replacement should follow a schedule, not just visible failure</strong><p>Waiting until a bulb visibly stops lighting up means it may have already been providing little to no effective UVB for a while.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_reptile_uvb_lighting_guide() {
    return [
        ['title' => 'Check species-specific UVB recommendations', 'desc' => 'Choose a suitable exposure range and a shaded retreat. Check the species guidance before selecting a lamp.'],
        ['title' => 'Set up UVB lighting separately from a basking heat source', 'desc' => 'UVB and basking heat serve different purposes, so one doesn\'t substitute for the other.'],
        ['title' => 'Follow the manufacturer\'s replacement schedule for the UVB bulb', 'desc' => 'This matters because UVB output can decline well before the bulb visibly stops lighting up.'],
        ['title' => 'Don\'t judge bulb effectiveness by whether it still produces visible light', 'desc' => 'A bulb that still looks lit can nonetheless be producing far less usable UVB than it once did.'],
        ['title' => 'Position UVB lighting at the distance the manufacturer recommends', 'desc' => 'UVB intensity drops off with distance, so placement affects how much actually reaches the reptile.'],
        ['title' => 'Revisit your setup if you change reptile species', 'desc' => 'Since UVB needs vary by species, a setup that suited one reptile may not suit another.'],
    ];
}

function pz_tips_reptile_uvb_lighting_guide() {
    return [
        ['Keep a replacement date noted somewhere visible', 'A simple reminder helps avoid relying on whether the bulb still visibly lights up.'],
        ['Don\'t treat basking heat and UVB as interchangeable', 'They serve different purposes, so a heat lamp alone doesn\'t cover a UVB requirement.'],
        ['Plan both exposed and shaded areas', 'Use a setup that lets the animal move between exposure levels. Check your species guide before changing lamps or repositioning perches.'],
        ['Mind the recommended distance from the UVB source', 'Placing the light too far away can reduce the effective UVB reaching the reptile even with a fresh bulb.'],
        ['Reassess lighting needs after any species change in the household', 'A UVB setup built for one species may not match what a newly added species needs.'],
    ];
}

function pz_mistakes_reptile_uvb_lighting_guide() {
    return [
        ['❌ Assuming a basking heat lamp also provides UVB', 'Basking heat and UVB serve different purposes on different wavelengths, so one doesn\'t cover the other.'],
        ['❌ Only replacing a UVB bulb once it visibly stops lighting up', 'UVB output can drop well before that point, leaving a reptile without enough effective UVB for a while.'],
        ['❌ Giving every species the same UVB setup', 'A setup for an open basker may expose a shade-dwelling species differently. Base your setup on species guidance and the measured exposure.'],
        ['❌ Placing the UVB bulb farther away than recommended', 'UVB intensity drops with distance, so incorrect placement can reduce how much actually reaches the reptile.'],
        ['❌ Skipping UVB entirely for a species that needs it', 'Treating UVB as optional for a species like the bearded dragon, which needs it as a core requirement, can leave a real gap in care.'],
    ];
}

function pz_faq_reptile_uvb_lighting_guide() {
    return [
        ['What does UVB lighting actually do?', 'It supports vitamin D3 synthesis, which plays a role in calcium metabolism — a different function from the warmth a basking light provides.'],
        ['Is UVB the same as basking heat?', 'They serve different purposes. Some lamps supply both. Check whether the specific lamp emits UVB and whether it supplies the heat and light your animal needs.'],
        ['Do all reptiles need the same amount of UVB?', 'Exposure needs vary by species. A shaded retreat and an appropriate gradient let a reptile choose between exposure levels.'],
        ['How often should a UVB bulb be replaced?', 'On the schedule the manufacturer recommends, since UVB output can decline over time even while the bulb still visibly lights up.'],
        ['Can I tell a UVB bulb needs replacing just by looking at it?', 'Not reliably — a bulb can still look lit while producing far less effective UVB than it should, which is why a replacement schedule matters.'],
    ];
}
