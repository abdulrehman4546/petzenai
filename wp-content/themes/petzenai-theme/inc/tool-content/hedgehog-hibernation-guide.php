<?php
/**
 * Tool-specific content for: Hedgehog Hibernation Dangers & Prevention (registry key:
 * hedgehog_hibernation_guide). Registry type is 'guide' and uses a dedicated static widget,
 * pz_render_guide_hedgehog_hibernation_guide(), in inc/tool-renderer.php. hedgehog-care-guide.php
 * already mentions hibernation risk as one point among several general care topics (diet, housing,
 * temperament). This page is the dedicated deep-dive on hibernation specifically: recognizing a
 * hibernation attempt, the temperature range that prevents it, and what to do if it happens — kept
 * consistent with that guide's existing temperature-sensitivity framing, not duplicating its sentences.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_hedgehog_hibernation_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Pet African pygmy hedgehogs should never hibernate — unlike wild hedgehog species, they descend from a tropical climate and attempting to hibernate in captivity is dangerous and often fatal rather than a normal seasonal behavior. Keeping the ambient temperature in the 72-80°F (22-27°C) range is how owners prevent it. A hedgehog that feels cool to the touch, is curled tight and unresponsive, and breathing slowly or shallowly needs immediate warming and a vet's attention, not time to "wake up on its own."</div>
<?php }

function pz_what_is_hedgehog_hibernation_guide() {
    ob_start(); ?>
    <p>The hedgehogs most people keep as pets are African pygmy hedgehogs, a species descended from a warm, tropical climate — not the wild hedgehog species in cooler regions that genuinely hibernate as a normal part of their yearly cycle. That distinction matters because when a pet African pygmy hedgehog gets too cold, it doesn't enter a safe seasonal hibernation. It enters what's usually called a hibernation attempt, or torpor, which is a sign something is wrong with its environment or health, not a natural rest state to let play out.</p>
    <p>This page focuses specifically on that hibernation attempt: why it happens, the temperature range that prevents it, how to recognize one in progress, and what to do if a hedgehog shows the warning signs.</p>
    <?php return ob_get_clean();
}

function pz_why_important_hedgehog_hibernation_guide() {
    ob_start(); ?>
    <p>A hibernation attempt in a captive hedgehog is a genuine emergency, not a quiet seasonal nap, so recognizing it quickly matters.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🌴</span>
        <div><strong>Pet hedgehogs come from a tropical background</strong><p>African pygmy hedgehogs aren't built for a true hibernation cycle the way some wild, cooler-climate hedgehog species are, so there's no safe version of it for them in a cage.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🌡️</span>
        <div><strong>Ambient temperature is the main thing to control</strong><p>Keeping the room or enclosure in the 72-80°F range is the primary way owners prevent a hibernation attempt from starting in the first place.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🚨</span>
        <div><strong>A hibernation attempt is a warning sign, not a rest period</strong><p>It's generally a signal of improper temperature or an underlying illness, which is why it calls for immediate action rather than being left alone to pass.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🧊</span>
        <div><strong>The physical signs are distinct and recognizable</strong><p>A hedgehog that's cool to the touch, curled tightly, unresponsive, and breathing slowly or shallowly is showing the classic warning pattern, not just sleeping deeply.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_hedgehog_hibernation_guide() {
    return [
        ['title' => 'Keep ambient temperature between 72-80°F at all times', 'desc' => 'Monitor the room temperature, not just a cage thermometer, since a cold room overnight can bring the hedgehog\'s space below the safe range even if daytime readings look fine.'],
        ['title' => 'Check the hedgehog regularly for how it feels and moves', 'desc' => 'A healthy hedgehog should feel warm to the touch and respond normally to handling; any noticeable change is worth investigating promptly.'],
        ['title' => 'Recognize a hibernation attempt by its specific signs', 'desc' => 'Cool skin, a tightly curled posture that doesn\'t relax, unresponsiveness, and slow or shallow breathing together point to a hibernation attempt in progress.'],
        ['title' => 'Warm the hedgehog gradually if you see those signs', 'desc' => 'Gentle, gradual warming against a warm body or with a safe, indirect heat source is the immediate response — never sudden extreme heat.'],
        ['title' => 'Get veterinary attention right away', 'desc' => 'Because a hibernation attempt is often tied to an underlying temperature or health problem, a vet visit is needed even after the hedgehog seems to recover.'],
        ['title' => 'Address the root cause afterward', 'desc' => 'Check and fix whatever let the temperature drop too low, whether that\'s a heating setup issue or a drafty room, so it doesn\'t happen again.'],
    ];
}

function pz_tips_hedgehog_hibernation_guide() {
    return [
        ['Use a reliable thermometer in the room, not just a guess', 'Room temperature can swing more than people expect, especially overnight or during seasonal changes, so monitoring with an actual thermometer catches drops a guess would miss.'],
        ['Have a backup heat source plan', 'Knowing in advance how to keep the space warm during a heater failure or power outage avoids scrambling after a hedgehog has already gotten too cold.'],
        ['Don\'t assume a still hedgehog is just sleeping deeply', 'Checking that it feels warm and responds normally is worth the extra few seconds, since a hibernation attempt can look like heavy sleep at a glance.'],
        ['Keep the enclosure away from drafts and windows', 'Even with a warm room overall, a cold draft near the cage can lower the hedgehog\'s immediate environment below the safe range.'],
        ['Treat any hibernation attempt as a reason for a vet visit', 'Even a hedgehog that seems to recover after warming up should still be checked by a vet, since the attempt may point to an underlying issue.'],
    ];
}

function pz_mistakes_hedgehog_hibernation_guide() {
    return [
        ['❌ Letting the habitat or room run cooler than 72°F', 'This is the main condition that can trigger a dangerous hibernation attempt in a pet hedgehog.'],
        ['❌ Assuming a cold, curled, unresponsive hedgehog is just napping', 'These are the classic warning signs of a hibernation attempt, not deep sleep, and waiting to see if it "wakes up" on its own wastes critical time.'],
        ['❌ Warming a cold hedgehog too fast with intense direct heat', 'Sudden extreme heat isn\'t the right response — gradual, gentle warming is safer than a quick fix with a hot source pressed directly against the hedgehog.'],
        ['❌ Skipping the vet visit once the hedgehog seems to perk up', 'A hibernation attempt is often a sign of an underlying problem, so recovery after warming doesn\'t rule out something that still needs veterinary attention.'],
        ['❌ Only checking the cage thermometer and not the room overall', 'A room that gets cold overnight can bring a hedgehog\'s space out of the safe range even if a cage-level reading looked fine earlier in the day.'],
    ];
}

function pz_faq_hedgehog_hibernation_guide() {
    return [
        ['Do pet hedgehogs hibernate?', 'No — unlike some wild hedgehog species, pet African pygmy hedgehogs come from a tropical background and shouldn\'t hibernate; if one attempts to, it\'s a dangerous sign, not a normal behavior.'],
        ['What temperature prevents a hedgehog from attempting hibernation?', 'Keeping the ambient temperature in the 72-80°F range is the main way owners prevent a hibernation attempt from starting.'],
        ['What does a hibernation attempt look like?', 'A hedgehog that feels cool to the touch, is curled tightly, unresponsive, and breathing slowly or shallowly is showing the typical warning signs.'],
        ['What should I do if my hedgehog is attempting to hibernate?', 'Warm it gradually and get veterinary attention right away — this is treated as an emergency, not something to wait out.'],
        ['Is a hibernation attempt the same as normal sleep?', 'No. It\'s generally linked to improper temperature or an underlying health issue, which is why it needs immediate attention rather than being left alone.'],
    ];
}
