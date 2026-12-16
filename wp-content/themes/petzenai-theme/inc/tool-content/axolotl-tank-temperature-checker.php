<?php
/** Axolotl Tank Temperature & Heat-Stress Checker — content functions (calc key: axolotl_tank_temp_checker). */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_axolotl_tank_temp_checker() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Axolotls are cold-water amphibians and do best with water in roughly the 60–64°F range. Most sources agree that water at 70°F or warmer is genuinely dangerous and can trigger heat stress, so if your tank is running warm, don't wait — start cooling it down now. Enter your water temperature and any signs you're seeing above to check the risk level.</div>
<?php }

function pz_what_is_axolotl_tank_temp_checker() {
    ob_start(); ?>
    <p>The Axolotl Tank Temperature &amp; Heat-Stress Checker gives you a quick read on whether your axolotl's water temperature is in a safe range, borderline, or dangerous, based on the temperature you enter plus any stress signs you've noticed. Because axolotls are cold-water amphibians native to high-altitude lakes, they handle warm water far worse than many beginners expect — much worse than most tropical fish kept in a similarly sized tank.</p>
    <p>Different care sources give slightly different exact numbers for "ideal," "caution," and "dangerous" water temperatures. That's normal and expected — these are ranges based on general guidance, not a single hard scientific cutoff, and no two sources agree down to the exact degree. Treat the result below as a guide for action, not a lab-grade diagnosis.</p>
    <p>Enter your water temperature (and room temperature if you know it) and check off any signs you've observed, then scroll down for the cooling steps to take right away if your tank is running warm, common mistakes that let a tank overheat in the first place, and an FAQ covering the questions owners ask most.</p>
    <?php return ob_get_clean();
}

function pz_why_important_axolotl_tank_temp_checker() {
    ob_start(); ?>
    <p>Water temperature is the single most common cause of a sick or stressed axolotl, and it's also one of the most preventable once you know what to watch for.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🧬</span>
        <div>
          <strong>Axolotls Are Cold-Water, Not Tropical</strong>
          <p>Axolotls evolved in cold, high-altitude lakes in Mexico, not warm tropical waters. Their bodies simply aren't built to tolerate the water temperatures that are perfectly fine for a tropical fish tank.</p>
        </div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🫁</span>
        <div>
          <strong>Warm Water Holds Less Oxygen</strong>
          <p>As water warms, it holds less dissolved oxygen, right as an overheated axolotl's metabolism is demanding more of it. That combination is a big part of why warm water hits them so hard.</p>
        </div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🦠</span>
        <div>
          <strong>Warm Water Stresses the Immune System</strong>
          <p>Heat-stressed axolotls become more prone to bacterial and fungal infections, since prolonged warm water weakens their immune response at the same time it's making the water itself more hospitable to pathogens.</p>
        </div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">⏱️</span>
        <div>
          <strong>Heat Stress Can Escalate Fast in Summer</strong>
          <p>A tank near a sunny window or in a warm room can climb several degrees in an afternoon, especially in summer, so catching the warning signs early — before symptoms are severe — matters a lot.</p>
        </div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_axolotl_tank_temp_checker() {
    return [
        ['title'=>'Measure Water Temperature Directly', 'desc'=>"Use a submersible aquarium thermometer placed in the water itself, not a guess based on room temperature — the water is often warmer or cooler than the air around the tank."],
        ['title'=>'Note the Room Temperature Too', 'desc'=>"A warm room makes a tank more likely to keep climbing, even if it reads okay right now, so knowing room temperature helps you judge the trend, not just the current reading."],
        ['title'=>'Check for Physical Stress Signs', 'desc'=>"Look closely at the gills (curled or clamped down flat rather than full and feathery), tail posture, whether the axolotl is floating at the surface, refusing food, or showing pale or white patches on the gills."],
        ['title'=>'Review the Risk Level Given', 'desc'=>"Ideal, caution, or danger — read which bracket you're in and follow the matching cooling steps immediately if it's caution or danger, rather than waiting to see if it gets worse."],
        ['title'=>'Recheck After Cooling Steps', 'desc'=>"Once you've applied cooling measures, remeasure the water temperature again in an hour or so to confirm it's actually trending down, not just assumed to be."],
    ];
}

function pz_tips_axolotl_tank_temp_checker() {
    return [
        ['Keep the Tank Out of Direct Sun', "Even a tank in a room that feels cool to you can climb into dangerous territory if a sunny window hits the glass for part of the day — move the tank or block the light before it becomes a recurring problem."],
        ["Point a Fan Across the Water Surface, Not Into the Tank", "Aiming a fan so moving air skims the top of the water increases evaporative cooling without blasting the axolotl directly or disturbing the tank too much."],
        ['Float a Frozen Water Bottle, Never Loose Ice Cubes', "A sealed, frozen plastic water bottle floated in the tank cools the water gradually and safely. Loose ice cubes dilute the water and risk the chlorine, chemical residue, or salinity of whatever that ice was made from — don't use them."],
        ["Consider a Dedicated Aquarium Chiller for Warm Climates", "If your room consistently runs warm for weeks at a time, a chiller built for aquariums is the most reliable long-term fix rather than repeatedly scrambling with fans and frozen bottles."],
        ['Check Water Temperature at Least Twice a Day in Warm Weather', "A quick morning and evening check catches a slow upward drift before it becomes an emergency, especially during summer heat waves."],
    ];
}

function pz_mistakes_axolotl_tank_temp_checker() {
    return [
        ['❌ Treating Axolotls Like Tropical Fish', "A heater that's appropriate for a tropical community tank will actively harm an axolotl. Axolotls need cool water, not warmed water, and most setups need no heater at all."],
        ["❌ Placing the Tank Near a Window or Heat Vent", "Direct sun through glass or warm air from a heating vent can push water temperature up several degrees without the room itself feeling especially warm."],
        ['❌ Using Loose Ice Cubes to Cool the Water Fast', "Dumping ice directly into the tank risks introducing chlorine, dissolved minerals, or temperature shock from an overly fast drop. A sealed frozen bottle is the safer way to cool water gradually."],
        ["❌ Waiting for Multiple Severe Signs Before Acting", "Curled gills or reduced appetite alone are worth acting on immediately — waiting until the axolotl is floating uncontrollably or refusing all food means the stress has already been building for a while."],
        ['❌ Assuming One Exact Number Is the Only Safe Temperature', "Because sources vary somewhat on the exact ideal and danger thresholds, fixating on one single number and ignoring the broader caution range can mean missing early warning signs."],
    ];
}

function pz_faq_axolotl_tank_temp_checker() {
    return [
        ["What is the ideal water temperature for an axolotl tank?", "Most care sources put the ideal range around 60 to 64°F, with many axolotls tolerating up to the mid-60s without issue. These are general guidance ranges — sources vary slightly on the exact numbers, so treat it as a target range rather than one precise figure."],
        ["At what temperature does an axolotl tank become dangerous?", "Many sources flag 70°F and above as genuinely dangerous, with risk building in the mid-to-upper 60s as a caution zone beforehand. Exact thresholds differ somewhat by source, so don't wait for a single magic number before taking cooling steps."],
        ["How do I cool down an axolotl tank without a chiller?", "Move the tank out of direct sun and away from heat sources, point a fan across the water's surface rather than into the tank, and float a sealed, frozen water bottle in the tank to cool it gradually. Never add loose ice cubes directly to the water."],
        ["What are the signs of heat stress in an axolotl?", "Common signs include curled or clamped-down gills instead of full feathery gills, the tail curling forward, floating at the surface, refusing food, and pale or white patches on the gills. Any one of these on its own is worth checking the water temperature right away; two or more together point to a more serious situation."],
        ["Do axolotls need a heater in their tank?", "Almost never. Axolotls are cold-water amphibians, and most homes kept at normal room temperature are already warmer than an axolotl actually wants. A heater is far more likely to cause a problem than solve one for this species."],
        ["Can warm water kill an axolotl?", "Yes, prolonged exposure to water that's too warm can be fatal, partly because warm water holds less dissolved oxygen right when a stressed axolotl's body needs more of it, and partly because sustained heat stress weakens their immune defenses against infection."],
    ];
}
