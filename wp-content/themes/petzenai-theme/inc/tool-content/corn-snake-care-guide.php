<?php
/**
 * Tool-specific content for: Corn Snake Care Guide for Beginners (registry key: corn_snake_care_guide).
 * Registry type is 'guide' and uses a dedicated static widget in inc/tool-renderer.php.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_corn_snake_care_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Help a corn snake get used to handling by letting it settle in first, lifting it gently with both hands, and keeping sessions short. Give it space if it pulls its head back into a tight S-shape. Wait at least 48 hours after feeding before handling.</div>
<?php }

function pz_what_is_heading_corn_snake_care_guide() {
    return 'How to Help a Corn Snake Get Used to Handling';
}

function pz_what_is_corn_snake_care_guide() {
    ob_start(); ?>
    <p>Many corn snakes learn to tolerate calm handling. Start with short, low-stress sessions and let your snake's response guide how often you try.</p>
    <ol>
      <li><strong>Let a new snake settle.</strong> Give it about a week in its enclosure before you start routine handling. Set up a secure hiding place so it can retreat.</li>
      <li><strong>Lift gently with both hands.</strong> Wash your hands, keep other pets out of the room, and scoop from underneath. Support the snake in two places as it moves through your hands.</li>
      <li><strong>Keep the first sessions short.</strong> Start with a few minutes in a warm room. Put your snake back if it starts struggling or pulls its head back into a tight S-shape.</li>
      <li><strong>Choose the right time.</strong> The RSPCA advises waiting at least 48 hours after a meal and avoiding handling while your snake is shedding.</li>
    </ol>
    <p>For more on handling and enclosure setup, see the <a href="https://www.rspca.org.uk/adviceandwelfare/pets/other/cornsnake">RSPCA's corn snake care guide</a>.</p>
    <h3>Keep a three-session handling log</h3>
    <p>For each attempt, note the date, last meal, whether your snake is shedding, and what it did as you approached. Record the sessions you postponed too. That helps distinguish a response to handling from a day when the snake needed quiet.</p>
    <ul>
      <li><strong>First attempt:</strong> The snake drew its neck back into an S-shape. Close the enclosure and record that you skipped handling.</li>
      <li><strong>Next suitable day:</strong> The snake moved steadily across both hands with its body supported. Note the short session and how it settled after returning to the enclosure.</li>
      <li><strong>Third check:</strong> Compare the notes before trying again. If the response is different, leave the session short or postpone it.</li>
    </ul>
    <h3>What to feed a corn snake</h3>
    <p>Corn snakes eat whole rodent prey — there's no separate "snake food" to shop for. Getting the size and schedule right matters more than the species of rodent.</p>
    <ul>
      <li><strong>Prey size:</strong> match the prey's width to the widest part of your snake's body, not its length. A snake with a 1-inch-wide midsection should get prey around 1 inch wide — going noticeably bigger doesn't speed up growth, it just raises the risk of regurgitation.</li>
      <li><strong>Prey type by age:</strong> hatchlings typically start on pinky mice; as the snake grows, you move up to fuzzies, then adult mice, and large adults can often take small rats instead of oversized mice.</li>
      <li><strong>Frequency:</strong> hatchlings are often fed every 5–7 days, juveniles roughly weekly, and adults every 7–14 days. Adults are kept at a steady weight rather than pushed to keep growing, so if your snake looks like it's carrying extra weight, stretching the interval is normal.</li>
      <li><strong>Frozen-thawed vs. live:</strong> frozen-thawed is the standard recommendation — it removes the small but real risk of a live rodent biting or scratching the snake, and it's easier to store and portion. Thaw in the fridge or in room-temperature water, never a microwave, and feed it within an hour or two of thawing.</li>
    </ul>
    <?php return ob_get_clean();
}

function pz_why_important_corn_snake_care_guide() {
    ob_start(); ?>
    <p>Corn snake care has a few specific traits worth understanding, including some genuine contrasts with the ball python already covered in another guide.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🐭</span>
        <div><strong>Whole prey, but generally a more consistent feeder</strong><p>Like a ball python, a corn snake eats whole rodent prey, but it's generally more food-motivated and less prone to the periodic food refusal that can show up in ball pythons.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🌱</span>
        <div><strong>Often recommended for beginners</strong><p>A more reliable feeding pattern is one reason corn snakes are commonly suggested as a beginner-friendly snake compared with a ball python.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🏃</span>
        <div><strong>Active, curious temperament</strong><p>Corn snakes tend to be more active and exploratory, which shapes both handling expectations and enclosure enrichment.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🎨</span>
        <div><strong>Wide variety of color and pattern morphs</strong><p>Decades of breeding have produced many distinct color and pattern morphs, giving owners a wide range of appearances to choose from within the species.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_corn_snake_care_guide() {
    return [
        ['title' => 'Build a regular feeding routine around appropriately sized whole prey', 'desc' => 'Corn snakes generally feed consistently on whole prey, which supports a more predictable feeding routine than a more food-strike-prone species.'],
        ['title' => 'Expect fewer feeding refusals than with a ball python', 'desc' => 'Corn snakes are generally more food-motivated, though occasional refusal can still happen and isn\'t automatically alarming.'],
        ['title' => 'Provide enrichment that suits an active, curious temperament', 'desc' => 'Since corn snakes tend to be more active and exploratory, an enclosure with some variety to explore suits their temperament well.'],
        ['title' => 'Choose a morph based on appearance preferences, not care differences', 'desc' => 'Color and pattern morphs reflect breeding variety within the species rather than different care requirements.'],
        ['title' => 'Provide a secure hide despite the more active temperament', 'desc' => 'Even an active, curious snake benefits from having a secure spot to retreat into when it wants to.'],
    ];
}

function pz_tips_corn_snake_care_guide() {
    return [
        ['Don\'t assume feeding will be identical to a ball python\'s', 'Corn snakes are generally more consistent feeders, so expect a different feeding pattern than the more food-strike-prone ball python.'],
        ['Take advantage of their generally beginner-friendly reputation, but still learn the basics', 'Being easier to care for doesn\'t remove the need to understand feeding, housing, and handling fundamentals.'],
        ['Give an active corn snake some enclosure variety', 'A more exploratory temperament can benefit from a bit more enrichment than a less active species might need.'],
        ['Pick a morph you like without worrying it changes care needs', 'The many corn snake morphs are a result of breeding for appearance, not a sign of different care requirements.'],
        ['Still provide a secure hide even for an active snake', 'An active, curious temperament doesn\'t remove the need for a retreat spot in the enclosure.'],
    ];
}

function pz_mistakes_corn_snake_care_guide() {
    return [
        ['❌ Expecting the same periodic food refusals seen in ball pythons', 'Corn snakes are generally more consistent feeders, so assuming the same food-strike pattern isn\'t accurate for this species.'],
        ['❌ Skipping a secure hide because the snake seems active', 'Even an active, curious corn snake benefits from having a tight retreat spot available.'],
        ['❌ Assuming a different morph needs different care', 'Color and pattern morphs come from breeding for appearance and don\'t change the species\' underlying care needs.'],
        ['❌ Treating beginner-friendly as needing no research', 'A more forgiving feeding pattern and temperament still don\'t replace learning proper feeding, housing, and handling basics.'],
        ['❌ Under-stimulating an active snake with a bare enclosure', 'A more active, curious temperament can benefit from some enclosure variety rather than a minimal setup.'],
    ];
}

function pz_faq_corn_snake_care_guide() {
    return [
        ['Can you train a corn snake to tolerate handling?', 'Many corn snakes get used to short, calm handling sessions once they have settled in. Support the body with both hands and put the snake back if it struggles or pulls into a defensive S-shape.'],
        ['Are corn snakes good for beginners?', 'Yes, they\'re commonly recommended as a more beginner-friendly snake, partly because they\'re generally more consistent feeders than a species like the ball python.'],
        ['Do corn snakes refuse food like ball pythons?', 'Less often — corn snakes are generally more food-motivated and consistent feeders, though occasional refusal can still happen.'],
        ['What temperament do corn snakes have?', 'They tend to be active and curious, which is a genuine contrast with calmer or more secretive species.'],
        ['Why are there so many corn snake colors?', 'Decades of breeding have produced a wide variety of color and pattern morphs within the species, reflecting selection for appearance rather than different care needs.'],
        ['Do corn snakes still need a hide if they\'re active?', 'Yes, even an active, curious corn snake benefits from having a secure hide to retreat into.'],
        ['What do you feed a corn snake?', 'Whole frozen-thawed rodents sized to match your snake\'s midsection — pinky mice for hatchlings, moving up to fuzzies, adult mice, and eventually small rats as the snake grows.'],
        ['How often should you feed a corn snake?', 'Roughly every 5–7 days for hatchlings, weekly for juveniles, and every 7–14 days for adults. Adults are fed to maintain weight, not to keep growing, so spacing feedings out further is normal once they\'re full-grown.'],
        ['Does corn snake prey have to be frozen-thawed, or can you feed live?', 'Frozen-thawed is the standard recommendation since it avoids the small risk of a live rodent injuring the snake. Thaw it in the fridge or room-temperature water and feed within an hour or two — never thaw in a microwave.'],
    ];
}
