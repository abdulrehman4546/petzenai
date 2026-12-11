<?php
/** Dog Heat Cycle Calculator — content functions (calc key: dog_heat_cycle_calc). */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_dog_heat_cycle_calc() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Unspayed female dogs typically cycle into heat (estrus) roughly every 6 months on average, but the real interval varies a lot by breed size — small breeds often cycle every 4 to 6 months, while large and giant breeds can go as infrequently as once every 12 months. Enter your dog's last heat start date and breed size above to see her estimated next heat window.</div>
<?php }

function pz_what_is_dog_heat_cycle_calc() {
    ob_start(); ?>
    <p>The Dog Heat Cycle Calculator estimates when your unspayed female dog's next heat cycle is likely to begin, based on the start date of her most recent heat and her breed size. Because the interval between heat cycles genuinely varies by dog and by breed size, the calculator gives you a window of likely dates rather than one falsely precise day.</p>
    <p>A dog's heat cycle (estrus cycle) has four distinct phases, and breed size influences both how often she cycles and how old she was at her first heat. Tracking the pattern over a cycle or two makes your own dog's timing much more predictable than relying on a breed average alone.</p>
    <p>Enter the start date of her most recent heat and her breed size above to see the estimated window for her next cycle, then scroll down for the phase-by-phase breakdown, safety tips during estrus, and the FAQ covering the questions owners ask most.</p>
    <?php return ob_get_clean();
}

function pz_why_important_dog_heat_cycle_calc() {
    ob_start(); ?>
    <p>Knowing roughly when the next heat is coming lets you plan ahead instead of being caught off guard.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🔒</span>
        <div>
          <strong>Preventing Unplanned Litters</strong>
          <p>If you're not planning to breed, knowing the estimated window means you can tighten containment and supervision before she's actually fertile, not after you notice the first signs.</p>
        </div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🗓️</span>
        <div>
          <strong>Planning Around Travel or Boarding</strong>
          <p>A predicted window helps you avoid scheduling boarding, grooming appointments, or dog-park meetups right when she'll be in heat and less comfortable around other dogs.</p>
        </div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🩺</span>
        <div>
          <strong>Informed Spay-Timing Conversations</strong>
          <p>Understanding her actual cycle pattern gives you concrete information to bring to a vet visit when discussing spay timing, rather than guessing from memory.</p>
        </div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">👀</span>
        <div>
          <strong>Recognizing Normal vs. Irregular Cycles</strong>
          <p>Comparing her actual interval against the breed-size estimate helps you notice if her cycles are unusually irregular, which is worth mentioning to your vet.</p>
        </div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_dog_heat_cycle_calc() {
    return [
        ['title'=>'Record the Start Date of Her Last Heat', 'desc'=>"Note the day you first noticed swelling or bloody discharge — this is the start date the calculator needs, not the day signs ended."],
        ['title'=>'Select Her Breed Size', 'desc'=>"Choose the breed-size category closest to her adult weight. This sets the average interval used to estimate her next cycle."],
        ['title'=>'Review the Estimated Next-Heat Window', 'desc'=>"Read the date range given, not a single exact day — real cycle timing varies even within the same dog from one cycle to the next."],
        ['title'=>'Watch for Early Signs as the Window Approaches', 'desc'=>"Start checking for swelling, discharge, or behavior changes a week or so before the window opens so you're not caught by surprise."],
        ['title'=>'Track Her Actual Start Date Each Cycle', 'desc'=>"Logging the real start date every cycle lets you refine your sense of her personal interval over time, which is more accurate than any breed average."],
    ];
}

function pz_tips_dog_heat_cycle_calc() {
    return [
        ['Keep a Simple Written Log', "A note on a calendar or in your phone with the start date of each heat is the single most useful tool for predicting her next one accurately."],
        ["Start Extra Supervision Before the Window Opens", "Begin keeping her leashed on walks and supervised in the yard a little before the estimated window starts, not after you've already spotted signs."],
        ['Separate Her From Unneutered Males During Estrus', "She can be fertile during the estrus phase even without obvious bleeding, so keep her away from intact males throughout the full window, not just while discharge is visible."],
        ["Ask Your Vet About Spay Timing Early", "Spay-timing guidance varies by breed size and is genuinely debated among vets, so bring it up well before you expect her next cycle rather than deciding under time pressure."],
        ['Expect Some Cycle-to-Cycle Variation', "Even the same dog can vary by a few weeks from one cycle to the next, so treat the calculator's window as a planning range, not a guarantee."],
    ];
}

function pz_mistakes_dog_heat_cycle_calc() {
    return [
        ['❌ Assuming Every Dog Cycles Every 6 Months', "6 months is only an average. Small breeds often cycle closer to every 4 to 6 months, while large and giant breeds can go as long as 12 months between cycles — use your dog's own history once you have it."],
        ["❌ Relaxing Supervision Once Bleeding Stops", "She can still be in the fertile estrus phase after visible discharge tapers off. Rely on the full estimated window, not just the presence of bleeding, to judge when extra caution is needed."],
        ['❌ Forgetting the Exact Start Date', "Guessing the start date from memory weeks later throws off the whole prediction. Write the date down the day you first notice signs."],
        ["❌ Picking One Universal Spay Age Off the Internet", "Spay-timing recommendations differ by breed size and are actively debated among vets — ask your own vet rather than assuming one age applies to every dog."],
        ['❌ Treating the Predicted Window as an Exact Date', "Because real intervals vary, planning around a single day instead of the full window range is a common way owners get caught off guard."],
    ];
}

function pz_faq_dog_heat_cycle_calc() {
    return [
        ["How often do dogs go into heat?", "Unspayed female dogs typically cycle roughly every 6 months on average, but breed size matters a lot — small breeds often cycle every 4 to 6 months, while large and giant breeds can go as infrequently as once every 12 months."],
        ["What are the four phases of a dog's heat cycle?", "Proestrus (roughly 9 days, with swelling and bloody discharge but she won't yet accept mating), estrus (roughly 9 days, when she is fertile and will accept mating), diestrus (the longer non-fertile luteal phase after estrus), and anestrus (the resting phase between cycles until the next proestrus begins)."],
        ["At what age do dogs have their first heat?", "First-heat timing varies by breed size. Small breeds can start as early as 5 to 6 months old, while giant breeds sometimes don't have their first heat until 18 to 24 months old."],
        ["What are the signs my dog is starting a heat cycle?", "Common early signs include vulvar swelling, bloody discharge, increased urination, behavior changes such as restlessness or clinginess, and attracting more attention from male dogs."],
        ["How do I keep my dog from getting pregnant during heat if I'm not breeding her?", "Keep her securely contained, walk her on a leash rather than off-leash, and avoid any contact with unneutered male dogs for the full estimated window, since she can be fertile even without obvious bleeding."],
        ["When should my dog be spayed?", "Many vets now recommend spay timing based on breed size rather than one universal age, and the right timing for your dog is genuinely debated among vets. Ask your own vet, since it depends on her size, breed, and health."],
    ];
}
