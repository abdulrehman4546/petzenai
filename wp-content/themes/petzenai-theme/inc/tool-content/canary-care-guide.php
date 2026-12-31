<?php
/**
 * Tool-specific content for: Canary Care Guide: Diet, Singing & Health (registry key: canary_care_guide).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_canary_care_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> A pet canary needs a cage with horizontal flight space, a stable daily routine and a formulated canary food. Song varies by individual and can change during a molt. Watch changes in appetite, posture and activity alongside changes in song.</div>
<?php }

function pz_what_is_canary_care_guide() {
    ob_start(); ?>
    <p>This guide covers what makes canary care different from the parrot-family birds most pet bird advice is written for. Canaries aren't parrots at all; they're finches bred for centuries primarily for their singing voice, and that history shapes almost everything about how they're kept.</p>
    <p>The biggest difference is temperament and social structure. Parrots and parrot-family birds like lovebirds or budgies are flock animals that generally need company, whether from another bird or from frequent interaction with their owner. Canaries don't share that need. A canary kept alone in a suitably sized cage typically does fine, and in many cases prefers solitude, since canaries can be territorial and two canaries sharing a cage sometimes fight rather than keep each other company.</p>
    <p>Canaries vary in how often and how loudly they sing. Males are usually the more frequent singers. Song can slow or stop during a molt, so it helps to know the usual behavior of your own bird.</p>
    <h3>Learn your canary’s normal song pattern</h3>
    <p>While your bird is well, note when it usually sings, how much it eats, and where it likes to perch. Add a quick note about activity and droppings. If its song changes, those observations give you something specific to describe to the clinic. Contact an avian vet promptly if the bird is quieter and also eating less, sitting fluffed, or showing other changes.</p>
    <p>For daily food choices and a gradual transition from seed, see <a href="https://vcacanada.com/know-your-pet/canaries-feeding">VCA Canada's canary feeding guide</a>.</p>
    <?php return ob_get_clean();
}

function pz_why_important_canary_care_guide() {
    ob_start(); ?>
    <p>Getting canary care right starts with recognizing it's a fundamentally different care profile from parrot-family birds, not a smaller or simpler version of the same thing.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🎵</span>
        <div><strong>Listen for changes in song</strong><p>Frequency and volume vary. Record changes alongside appetite and activity so you can explain what is different.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🧍</span>
        <div><strong>Plan housing around the individual bird</strong><p>A single canary can have a suitable enclosure on its own. Adding another canary calls for space, supervision, and a plan to separate them if they fight.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">↔️</span>
        <div><strong>Cage shape matters more than cage interaction time</strong><p>Canaries are active flyers that need horizontal flying room more than they need hands-on attention, so cage dimensions matter more for this species than daily handling does.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🥗</span>
        <div><strong>Choose a formulated canary food</strong><p>Use a nutritionally complete canary food as the base. Fresh greens and a small amount of seed can complement it.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_canary_care_guide() {
    return [
        ['title' => 'Set expectations for song', 'desc' => 'Ask the rescue or breeder about the individual bird. Males generally sing more often, but song changes with season and molt.'],
        ['title' => 'Choose a cage that\'s wide rather than tall', 'desc' => 'Canaries fly horizontally more than they climb, so a long, wide cage suits them better than a tall narrow one built for climbing parrots.'],
        ['title' => 'Plan separate housing if needed', 'desc' => 'Ask an avian vet or experienced rescue before pairing canaries. Prepare enough space and an alternate enclosure in case the birds cannot share safely.'],
        ['title' => 'Offer a formulated canary diet', 'desc' => 'Use a complete canary food with fresh greens and a small amount of seed. Discuss gradual food changes with an avian vet.'],
        ['title' => 'Place the cage somewhere with a stable routine and light cycle', 'desc' => 'Canaries do best with a predictable daily schedule, consistent light and darkness hours, and a location away from drafts or constant disruption.'],
        ['title' => 'Watch for stopped singing or appetite changes', 'desc' => 'A male that suddenly stops singing, or any canary that stops eating normally, is a signal worth checking into rather than waiting out.'],
    ];
}

function pz_tips_canary_care_guide() {
    return [
        ['Don\'t expect talking or mimicry from a canary', 'This species communicates through song and simple calls, not speech or mimicked sounds, so that expectation belongs with parrots instead.'],
        ['Give a molting canary time and a little extra rest', 'Singing often decreases during a molt, which is a normal temporary change in behavior rather than a sign something is wrong.'],
        ['Position the cage near natural light but out of direct sun and drafts', 'Canaries respond well to a natural day-night rhythm, which also supports consistent singing in males.'],
        ['Keep bathing water available regularly', 'Canaries generally enjoy shallow bathing water a few times a week and it supports feather condition.'],
        ['Don\'t assume a quiet canary is simply shy', 'A previously vocal male that goes quiet for more than a day or two is worth a closer look rather than assumed personality.'],
    ];
}

function pz_mistakes_canary_care_guide() {
    return [
        ['❌ Housing two canaries together expecting companionship', 'This species doesn\'t pair up the way flock birds do, and putting two canaries in one cage can lead to fighting rather than bonding.'],
        ['❌ Buying a female expecting a singing bird', 'Song is primarily a male trait in canaries; a female bought for singing will likely disappoint that specific expectation.'],
        ['❌ Using a tall, narrow cage built for climbing birds', 'Canaries need horizontal flying space, and a cage shaped for a climbing parrot doesn\'t suit their flight pattern well.'],
        ['❌ Expecting hands-on bonding like a parrot', 'Canaries are generally not a handling-focused pet; trying to force frequent physical interaction goes against the species\' nature.'],
        ['❌ Ignoring a sudden stop in singing', 'A male canary that quits singing abruptly is showing a behavior change that\'s worth checking rather than dismissing.'],
    ];
}

function pz_faq_canary_care_guide() {
    return [
        ['Do canaries need a companion bird?', 'A canary can live in an appropriate enclosure on its own. Consult an avian vet or experienced rescue if you are considering a pair.'],
        ['Why is my canary singing less?', 'Song can change during a molt or when a bird is stressed or unwell. Contact an avian vet promptly if the change comes with reduced appetite, persistent fluffed stillness, or other changes.'],
        ['Can canaries learn to talk like parrots?', 'No, canaries don\'t mimic speech or sounds the way some parrots do; their vocal repertoire is song and simple calls.'],
        ['How long do canaries typically live?', 'A canary can be a long-term commitment. Lifespan varies with the bird and its health, so ask about its history when adopting.'],
        ['What should a canary cage look like?', 'Wider and longer rather than tall, since canaries fly horizontally rather than climbing, with enough room for short flights between perches.'],
        ['What do canaries eat day to day?', 'Offer a complete canary food as the base, with fresh greens and a small amount of seed. Ask an avian vet about the needs of your bird.'],
    ];
}
