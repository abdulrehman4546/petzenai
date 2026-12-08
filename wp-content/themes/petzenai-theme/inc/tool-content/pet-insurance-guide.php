<?php
/**
 * Tool-specific content for: Pet Insurance Guide: Is It Worth It? (registry key: pet_insurance_guide).
 * Registry type is 'guide' and uses a dedicated static widget in inc/tool-renderer.php.
 * Educational, generic explanation of how pet insurance works, not a comparison of named providers,
 * prices, or claims-accuracy figures.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_pet_insurance_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Pet insurance typically works on a reimbursement model — you pay the vet bill upfront, submit a claim, and get a percentage reimbursed afterward, though some newer plans pay the vet directly. Plans generally come in tiers: accident-only, accident-and-illness, and sometimes a wellness add-on for routine care. The three numbers that matter most when comparing any plan are the deductible, the reimbursement percentage, and the annual payout limit. Enrolling while a pet is young and healthy matters because pre-existing conditions are excluded from coverage, and most plans have a waiting period after enrollment before coverage actually starts.</div>
<?php }

function pz_what_is_pet_insurance_guide() {
    ob_start(); ?>
    <p>This guide explains how pet insurance works as a product — the plan tiers available, the reimbursement process, and the numbers worth comparing — rather than recommending or pricing any specific company's policy.</p>
    <p>It covers why enrolling early matters, what a waiting period means in practice, and how factors like species, breed, age, and location tend to affect what a policy costs.</p>
    <?php return ob_get_clean();
}

function pz_why_important_pet_insurance_guide() {
    ob_start(); ?>
    <p>Understanding how the insurance model works before you buy a policy makes it much easier to compare plans on the numbers that actually matter rather than on marketing.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🏷️</span>
        <div><strong>Coverage comes in tiers</strong><p>Accident-only plans are the most limited and least expensive, accident-and-illness plans cover a broader range of vet visits, and a wellness add-on can help with routine care on top of either.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">💳</span>
        <div><strong>Reimbursement, not instant payment, is the common model</strong><p>Most plans require you to pay the vet upfront and submit a claim afterward, though a smaller number of newer plans offer direct payment to the clinic.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🔢</span>
        <div><strong>Three numbers drive the real comparison</strong><p>The deductible, the reimbursement percentage, and the annual payout limit together determine what a plan actually pays out and what you'd still owe.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">⏳</span>
        <div><strong>Timing affects what's covered</strong><p>Pre-existing conditions are excluded once diagnosed, and a waiting period after enrollment delays when coverage begins, which is why enrolling a young, healthy pet tends to get more value from a policy.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_pet_insurance_guide() {
    return [
        ['title' => 'Decide which tier fits your situation', 'desc' => 'Consider whether accident-only coverage, broader accident-and-illness coverage, or an added wellness option matches the level of protection you want.'],
        ['title' => 'Compare the deductible across plans', 'desc' => 'Check whether the deductible is a flat annual amount or applies per condition, since this changes how much you pay out of pocket before reimbursement kicks in.'],
        ['title' => 'Compare the reimbursement percentage', 'desc' => 'This is the share of an approved vet bill the plan pays back to you after the deductible, and it varies between policies.'],
        ['title' => 'Check the annual payout limit', 'desc' => 'Some plans cap how much they will reimburse in a policy year, which matters most if your pet ever needs extensive or ongoing treatment.'],
        ['title' => 'Ask about the waiting period', 'desc' => 'Find out how long after enrollment coverage actually begins, since conditions that arise during this window are typically not covered.'],
        ['title' => 'Consider breed-specific conditions', 'desc' => "Some breeds are more prone to certain conditions, so it is worth checking how a plan handles conditions associated with your pet's breed."],
        ['title' => 'Factor in cost drivers', 'desc' => 'Species, breed, age, and location all tend to influence what a policy costs, so get a quote based on your actual pet rather than assuming a flat price.'],
    ];
}

function pz_tips_pet_insurance_guide() {
    return [
        ['Enroll while your pet is young and healthy', 'Pre-existing conditions are excluded from coverage, so insuring earlier in life generally means fewer exclusions down the line.'],
        ['Read how the deductible is applied', 'A per-condition deductible behaves very differently from an annual deductible, and that difference affects real-world cost more than the headline premium does.'],
        ['Do not assume every plan pays the vet directly', 'The reimbursement model — pay first, get reimbursed later — is still the more common setup, so budget for the upfront cost.'],
        ['Check the waiting period before you need it', 'Coverage that has not kicked in yet will not help with a vet visit that happens during the waiting period.'],
        ['Compare the three key numbers together', 'Deductible, reimbursement percentage, and annual limit interact, so looking at just one of them can be misleading.'],
    ];
}

function pz_mistakes_pet_insurance_guide() {
    return [
        ['❌ Waiting until a pet is older or already sick to enroll', 'Any condition diagnosed before enrollment typically becomes a pre-existing exclusion, reducing what a plan will actually cover.'],
        ['❌ Assuming the premium alone reflects plan quality', 'A lower premium paired with a high deductible or low reimbursement percentage can cost more at claim time than a slightly higher premium with better terms.'],
        ['❌ Expecting coverage to start immediately', 'Most plans have a waiting period after enrollment, so a condition that appears right after signing up may not be covered.'],
        ['❌ Overlooking the annual payout limit', 'A plan with a low annual limit can leave you covering a large share of costs for extensive treatment, even with a good reimbursement percentage.'],
        ['❌ Ignoring breed-related risk factors', "Skipping research into conditions common to your pet's breed can lead to surprises about what a plan does or does not handle well."],
    ];
}

function pz_faq_pet_insurance_guide() {
    return [
        ['How does pet insurance reimbursement work?', 'In most plans, you pay the vet bill upfront, submit a claim with the paperwork, and the insurer reimburses an agreed percentage of the approved amount after the deductible.'],
        ['What are the main types of pet insurance plans?', 'Accident-only plans cover injuries, accident-and-illness plans cover a broader range of medical issues, and a wellness add-on can help with routine preventive care on top of either.'],
        ['What numbers should I compare between plans?', 'The deductible, the reimbursement percentage, and the annual payout limit together determine what a plan will actually pay and what you would still owe.'],
        ['Why does enrolling early matter?', 'Pre-existing conditions are excluded from coverage, so a pet enrolled while young and healthy generally has fewer exclusions than one insured later in life.'],
        ['Is there a waiting period before coverage starts?', 'Yes, most policies include a waiting period after enrollment during which a new condition is typically not covered.'],
    ];
}
