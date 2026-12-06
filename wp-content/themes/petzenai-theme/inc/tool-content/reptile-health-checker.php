<?php
/**
 * Tool-specific content for: Reptile Health Symptoms Checker (registry key: reptile_health_checker).
 * Registry type is 'checker' and uses the existing reptile-specific question set already in
 * pz_get_checker_questions() in inc/tool-renderer.php (keyed off animal === 'reptile') — no custom
 * widget needed here, since that generic checker flow already asks reptile-appropriate questions
 * (appetite, basking/activity behavior, shedding, stool, and visible physical changes).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_reptile_health_checker() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Reduced or absent appetite, unusual lethargy or reduced basking activity, shedding that's incomplete or stuck in patches, and changes in stool are among the most frequently recognized signs that something may be off with a reptile. Because reptile health issues are so closely tied to temperature and humidity setup, checking those enclosure conditions alongside watching for these signs is a useful first step.</div>
<?php }

function pz_what_is_reptile_health_checker() {
    ob_start(); ?>
    <p>This checker walks through common recognizable signs across reptile species — appetite, activity and basking behavior, shedding, and stool changes — to help you notice when something looks different from normal. It's built around recognition, not diagnosis: the goal is helping a pattern stand out, not replacing a vet visit or telling you what treatment to use.</p>
    <p>A recurring theme across reptile health signs, including reduced appetite, low activity, and shedding problems, is how closely they connect back to enclosure temperature and humidity. Because of that, checking your basking and ambient temperatures and humidity levels is a useful companion step whenever a reptile is showing signs of illness, not just routine maintenance.</p>
    <?php return ob_get_clean();
}

function pz_why_important_reptile_health_checker() {
    ob_start(); ?>
    <p>Recognizing early signs and checking enclosure conditions as a likely contributing factor gives a reptile the best chance at a good outcome.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🍽️</span>
        <div><strong>Reduced appetite is often one of the earliest signs</strong><p>A reptile eating less than usual, or refusing food it normally takes, is commonly one of the first noticeable changes worth tracking.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">☀️</span>
        <div><strong>Reduced basking or activity can point to a temperature problem</strong><p>Since reptiles rely on their environment to regulate body temperature, unusual lethargy or avoiding the basking spot can reflect an enclosure issue as much as an illness.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🔄</span>
        <div><strong>Incomplete or patchy shedding is a visible, trackable sign</strong><p>Shedding that gets stuck in patches rather than coming off cleanly is often linked to humidity being out of range for the species.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🌡️</span>
        <div><strong>Enclosure conditions are a useful root-cause check</strong><p>Many recognizable reptile health issues connect back to temperature or humidity being outside a species' needed range, so checking those alongside symptoms addresses causes, not just signs.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_reptile_health_checker() {
    return [
        ['title' => 'Note appetite changes first', 'desc' => 'A reptile eating less than normal, or skipping feedings it usually takes without hesitation, is often one of the earliest noticeable changes.'],
        ['title' => 'Watch activity and basking behavior', 'desc' => 'Unusual lethargy, hiding more than normal, or avoiding the basking spot can point to a temperature or humidity issue as much as an underlying illness.'],
        ['title' => 'Check how shedding is going', 'desc' => 'Shedding that comes off in clean, complete pieces is typical; patchy or stuck shed is a visible sign worth tracking and often connects to humidity.'],
        ['title' => 'Look at stool for changes', 'desc' => 'Unusual color, consistency, or frequency in stool can be an additional clue worth noting alongside other signs.'],
        ['title' => 'Check basking and ambient temperatures, plus humidity', 'desc' => 'Since many reptile health issues trace back to enclosure setup, confirming these are in the right range for the species helps identify a likely contributing factor.'],
        ['title' => 'Separate a reptile showing signs when keeping multiple animals', 'desc' => 'If you keep more than one reptile, isolating one showing signs can help limit any contagious issue from spreading while you investigate further.'],
    ];
}

function pz_tips_reptile_health_checker() {
    return [
        ['Check enclosure temperature and humidity whenever you notice a symptom', 'Because so many reptile health issues connect back to enclosure conditions, this is a useful habit rather than an afterthought.'],
        ['Keep a simple log of appetite, activity, and shedding over time', 'Tracking changes across several days makes it easier to see whether something is improving, staying the same, or getting worse.'],
['Research your specific species\' needs rather than assuming one setup fits all reptiles', 'Temperature, humidity, and basking requirements vary meaningfully between species, so a sign in one reptile may trace back to a setup detail that\'s fine for a different species.'],
        ['Don\'t assume one visible sign means one specific cause', 'Several different issues can produce similar-looking symptoms, so watching the fuller pattern matters more than reacting to a single sign alone.'],
        ['Act promptly rather than waiting to see if signs resolve on their own', 'Early attention to enclosure conditions and visible signs generally gives a better chance of a good outcome than delaying.'],
    ];
}

function pz_mistakes_reptile_health_checker() {
    return [
        ['❌ Only watching the reptile and ignoring the enclosure setup', 'Many recognizable reptile health issues trace back to temperature or humidity, so skipping an enclosure check misses a likely root cause.'],
        ['❌ Waiting for multiple severe signs before taking any action', 'Acting on early signs like reduced appetite or avoiding the basking spot is generally more useful than waiting for things to visibly worsen.'],
        ['❌ Assuming patchy shedding will resolve without any setup changes', 'Addressing humidity alongside watching the visible shedding issue gives a better chance of improvement.'],
        ['❌ Applying one species\' temperature or humidity needs to a different species', 'Reptile care requirements vary enough between species that assuming a one-size-fits-all setup can itself cause the symptoms being investigated.'],
        ['❌ Confusing normal behavior with a disease sign', 'Reduced activity during a normal shed cycle or after a big meal isn\'t automatically a problem — watching for a sustained pattern matters more than a single moment.'],
    ];
}

function pz_faq_reptile_health_checker() {
    return [
        ['What are the most common early signs of reptile illness?', 'Reduced appetite, unusual lethargy or reduced basking activity, patchy or incomplete shedding, and changes in stool are among the most frequently recognized early signs.'],
        ['Why does enclosure temperature matter for reptile health signs?', 'Reptiles rely on their environment to regulate body temperature, so many recognizable health issues, including reduced activity and shedding problems, trace back to temperature or humidity being outside the right range.'],
        ['What does patchy or incomplete shedding usually point to?', 'It\'s often linked to humidity being too low for the species, though it\'s a visible sign worth tracking alongside other changes rather than a standalone diagnosis.'],
        ['Should I check the enclosure or the reptile first?', 'Both together — checking temperature and humidity alongside watching appetite, activity, shedding, and stool gives a fuller picture than looking at either alone.'],
        ['When should a reptile showing symptoms see a vet?', 'If signs persist beyond a few days, worsen, or appear alongside multiple symptoms at once, a vet visit is the appropriate next step rather than continuing to just observe.'],
    ];
}
