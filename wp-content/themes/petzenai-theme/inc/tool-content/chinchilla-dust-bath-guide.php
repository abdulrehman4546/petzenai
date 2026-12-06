<?php
/**
 * Tool-specific content for: Chinchilla Dust Bath Guide: How Often & Which Dust (registry key:
 * chinchilla_dust_bath_guide). Registry type is 'guide' and uses a dedicated static widget,
 * pz_render_guide_chinchilla_dust_bath_guide(), in inc/tool-renderer.php. chinchilla-care-guide.php
 * already covers dust bathing at a general-overview level alongside diet, housing, and lifespan; this
 * page goes deeper specifically on dust-bath mechanics (why dust instead of water, frequency, duration,
 * and overuse signs) rather than repeating that general-care summary.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_chinchilla_dust_bath_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> A chinchilla's fur is extremely dense, with dozens of hairs growing from each follicle, which traps natural oils and moisture so tightly that water can't work its way out properly. That's why they bathe in a special volcanic pumice dust instead of water. A few sessions a week, lasting only a few minutes each, is the usual pattern — daily bathing or leaving the dust in too long can dry out the skin rather than help it.</div>
<?php }

function pz_what_is_chinchilla_dust_bath_guide() {
    ob_start(); ?>
    <p>Dust bathing is how a chinchilla cleans and conditions its coat, replacing the water baths most small mammals use. Their fur grows so densely, commonly cited as roughly 50-80 hairs per follicle, that water soaks in and traps against the skin instead of evaporating, which can lead to fungal issues or matting if it happens regularly. Fine volcanic pumice dust, made specifically for chinchilla bathing, works through the fur the way water can't, pulling out trapped oil and moisture without leaving the coat damp.</p>
    <p>This page focuses specifically on getting the dust bath routine right: which dust to use, how to set up the bath container, how often to offer it, how long a session should last, and the signs that tell you whether the routine is working or overdoing it.</p>
    <?php return ob_get_clean();
}

function pz_why_important_chinchilla_dust_bath_guide() {
    ob_start(); ?>
    <p>Getting the dust, frequency, and duration right keeps a chinchilla's coat clean without tipping into the dry, irritated skin that overuse can cause.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">💨</span>
        <div><strong>Use chinchilla-specific pumice dust, not sand or household dust</strong><p>Regular sand is too coarse and abrasive for the coat, and generic dust products aren't formulated for a chinchilla's fur — look specifically for a labeled chinchilla bath dust made from volcanic pumice.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🏠</span>
        <div><strong>A dedicated bath house keeps the mess contained</strong><p>A small enclosed container or bath house gives the chinchilla room to roll and flip without scattering dust across the whole cage.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">📅</span>
        <div><strong>A few sessions a week is the usual target, not daily</strong><p>Bathing too often strips natural oils from the coat and skin, which can leave it dry and flaky instead of clean.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">⏱️</span>
        <div><strong>Short sessions work better than leaving the dust in all day</strong><p>A few minutes is typically enough for the dust to do its job; removing the bath promptly afterward avoids unnecessary extra exposure.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_chinchilla_dust_bath_guide() {
    return [
        ['title' => 'Choose a labeled chinchilla bath dust', 'desc' => 'Look specifically for volcanic pumice dust made for chinchilla bathing — not play sand, not generic dust, and not a product made for another small pet.'],
        ['title' => 'Set up a dedicated bath house or container', 'desc' => 'Use an enclosed container sized so the chinchilla can comfortably roll and flip, which keeps the dust mostly contained rather than scattered through the cage.'],
        ['title' => 'Offer the bath a few times a week', 'desc' => 'This is the commonly recommended frequency — daily access tends to dry the skin out more than it helps.'],
        ['title' => 'Let the session run just a few minutes', 'desc' => 'Most chinchillas get what they need from a short session; there\'s no benefit to extending it much longer.'],
        ['title' => 'Remove the bath house promptly after bathing', 'desc' => 'Taking the dust out rather than leaving it in the cage full-time limits how much extra exposure the skin gets between scheduled sessions.'],
        ['title' => 'Watch the coat and skin for how it responds', 'desc' => 'A healthy coat after bathing should look clean and full; dry or flaky skin is a cue to cut back on frequency.'],
    ];
}

function pz_tips_chinchilla_dust_bath_guide() {
    return [
        ['Reuse the same dust for a few sessions before replacing it', 'Dust doesn\'t need to be swapped out after every single bath, but it should be refreshed once it looks visibly soiled or clumped.'],
        ['Keep the bath house away from food and water areas', 'This limits dust getting kicked into food dishes or water bottles during an energetic bathing session.'],
        ['Adjust frequency based on humidity', 'A more humid environment may call for a slightly more frequent bathing schedule than a dry one, within the general few-times-a-week range.'],
        ['Watch for over-enthusiastic bathing as a cue to pull the bath sooner', 'A chinchilla that keeps rolling well past the usual few minutes isn\'t necessarily getting more benefit — removing the bath house keeps the session in a reasonable range.'],
        ['Don\'t substitute a sand bath thinking it\'s close enough', 'Sand is coarser than pumice dust and doesn\'t work through the dense coat the same way, so it isn\'t an equivalent substitute.'],
    ];
}

function pz_mistakes_chinchilla_dust_bath_guide() {
    return [
        ['❌ Offering dust baths daily', 'Daily bathing is more likely to dry out the skin than keep it healthy — a few times a week is the better target.'],
        ['❌ Leaving the bath house in the cage around the clock', 'Constant access invites more bathing than the coat needs; removing it after each session helps keep frequency in check.'],
        ['❌ Using sand or a non-chinchilla dust product', 'Sand is too coarse for the coat, and dust made for other animals isn\'t formulated the same way as chinchilla-specific pumice dust.'],
        ['❌ Ignoring dry, flaky skin as a sign of overuse', 'Flaky or dry-looking skin after bathing points to bathing too often or too long, not a reason to add more dust sessions.'],
        ['❌ Trying to clean a chinchilla with water instead', 'Their dense fur traps water rather than letting it evaporate, which is exactly the problem dust bathing is designed to avoid.'],
    ];
}

function pz_faq_chinchilla_dust_bath_guide() {
    return [
        ['How often should a chinchilla get a dust bath?', 'A few times a week is the commonly recommended frequency — daily bathing tends to dry out the skin rather than help it.'],
        ['How long should a dust bath session last?', 'Just a few minutes is usually enough; there\'s little benefit to leaving a chinchilla in the dust much longer than that.'],
        ['What kind of dust should I use?', 'A product specifically labeled as chinchilla bath dust, made from volcanic pumice — not play sand and not dust made for another animal.'],
        ['Why can\'t chinchillas just take a water bath?', 'Their fur is extremely dense, trapping water against the skin instead of letting it dry out, which can lead to fungal or matting issues — dust works through the coat without that problem.'],
        ['What does overdoing dust baths look like?', 'Dry, flaky-looking skin is the main sign of too-frequent or too-long bathing, and it\'s a cue to cut back toward the usual few-times-a-week pattern.'],
    ];
}
