<?php
/**
 * Tool-specific content for: Pet Adoption Guide: First-Time Owner Checklist (registry key: pet_adoption_guide).
 * Registry type is 'guide' and uses a dedicated static widget in inc/tool-renderer.php.
 * General pet topic covering adoption from a shelter or rescue, applicable across dogs, cats and other
 * commonly adopted pets.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_pet_adoption_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Adopting a pet goes more smoothly when you ask the shelter or rescue about medical history, behavior notes, and the reason for surrender before you commit, and prepare your home before bringing the animal in. Expect an adjustment period — many newly adopted pets feel overwhelmed in the first few days, start settling in over the following weeks, and are not fully comfortable for a few months, so early shyness or odd behavior usually is not the animal's permanent personality. Introduce existing pets and family members gradually, budget for ongoing costs beyond the adoption fee itself, and take advantage of a trial or foster period if the organization offers one.</div>
<?php }

function pz_what_is_pet_adoption_guide() {
    ob_start(); ?>
    <p>This guide walks through what to ask a shelter or rescue before adopting, how to get your home ready, and what a realistic settling-in timeline looks like once the pet arrives.</p>
    <p>It covers introducing a newly adopted pet to existing animals and family members, planning for costs that continue after the adoption fee, and why patience during the first weeks matters more than judging the pet by its first few days.</p>
    <?php return ob_get_clean();
}

function pz_why_important_pet_adoption_guide() {
    ob_start(); ?>
    <p>Many adoptions that do not work out trace back to mismatched expectations rather than a bad pet, which is why preparation and patience matter as much as the decision to adopt itself.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">❓</span>
        <div><strong>Ask before you commit</strong><p>Medical history, known behavior quirks, and the reason the pet was surrendered all affect what kind of adjustment to expect, so getting these answers up front avoids surprises.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🏡</span>
        <div><strong>A ready home reduces stress on day one</strong><p>Having supplies, a safe space, and household rules sorted out before arrival gives a newly adopted pet one less thing to adjust to.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">📅</span>
        <div><strong>The adjustment period is real and predictable</strong><p>A pet that seems withdrawn or anxious in its first days is often still decompressing, not showing its true personality — that tends to emerge gradually over the following weeks and months.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">💵</span>
        <div><strong>The adoption fee is not the whole cost</strong><p>Ongoing expenses like food, routine vet care, and supplies continue well past adoption day, so budgeting ahead prevents financial strain from becoming a reason the placement does not last.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_pet_adoption_guide() {
    return [
        ['title' => 'Ask the shelter or rescue key questions', 'desc' => 'Request the medical history, any known behavior notes, and the reason for surrender so you know what you are working with before the pet comes home.'],
        ['title' => 'Prepare your home in advance', 'desc' => "Set up food and water stations, a bed or crate, and pet-proof any obvious hazards before the pet's first day rather than scrambling afterward."],
        ['title' => 'Ask about a trial or foster period', 'desc' => 'Some shelters and rescues allow a short trial window, which can help confirm fit before the adoption is final.'],
        ['title' => 'Bring the pet home and keep the first days low-key', 'desc' => 'Limit visitors and new experiences early on so the pet can settle in without being overwhelmed.'],
        ['title' => 'Introduce existing pets and family gradually', 'desc' => 'Slow, supervised introductions over days or weeks generally go better than letting everyone meet all at once.'],
        ['title' => 'Give the adjustment period time', 'desc' => 'Expect the pet to feel overwhelmed at first, settle in over the following weeks, and reach full comfort over a few months rather than days.'],
        ['title' => 'Budget for ongoing costs', 'desc' => 'Plan for food, routine vet visits, and supplies that continue long after the one-time adoption fee is paid.'],
    ];
}

function pz_tips_pet_adoption_guide() {
    return [
        ["Do not judge the pet by its first week", 'A quiet or withdrawn newly adopted pet is often still decompressing, and its real personality tends to show more fully after it settles in.'],
        ['Use a trial period if one is offered', 'A short foster-to-adopt window can reveal fit issues — with other pets, a living space, or a routine — before the adoption is final.'],
        ['Introduce pets slowly, not all at once', 'Gradual, supervised introductions between a newly adopted pet and existing animals usually go smoother than a single unsupervised meeting.'],
        ['Ask about the reason for surrender', "Knowing why a pet ended up at a shelter or rescue can flag things worth preparing for, even if the reason was unrelated to the pet's own behavior."],
        ['Plan the budget past the adoption fee', 'Food, supplies, and routine vet care are ongoing costs that start the moment the pet comes home.'],
    ];
}

function pz_mistakes_pet_adoption_guide() {
    return [
        ['❌ Skipping questions about history and behavior', 'Adopting without asking about medical history or known behavior quirks can lead to avoidable surprises later.'],
        ['❌ Expecting the pet to be fully settled immediately', "Treating early shyness or anxiety as the pet's permanent personality ignores a normal, temporary adjustment period."],
        ['❌ Introducing everyone and everything at once', 'A chaotic first day with multiple new people, pets, and environments at the same time can overwhelm a newly adopted animal.'],
        ['❌ Forgetting ongoing costs', 'Budgeting only for the adoption fee and not for food, supplies, and vet care that follow can create financial strain down the line.'],
        ['❌ Skipping an available trial period', 'Passing up a foster-to-adopt option when offered removes a low-risk way to confirm the match is a good one.'],
    ];
}

function pz_faq_pet_adoption_guide() {
    return [
        ['How long does it take a newly adopted pet to adjust?', 'It varies, but a common pattern is feeling overwhelmed in the first few days, settling in noticeably over the following weeks, and reaching full comfort over a few months.'],
        ['What should I ask a shelter or rescue before adopting?', "Ask for the pet's medical history, any behavior notes staff have observed, and the reason it was surrendered, so you know what to expect at home."],
        ['Should I introduce a new pet to my other pets right away?', 'A gradual, supervised introduction over days or weeks generally works better than a single unsupervised meeting on day one.'],
        ['Does adopting cost more than just the adoption fee?', 'Yes. The fee is a one-time cost, while food, supplies, and routine vet care continue for as long as you have the pet.'],
        ['Should I use a trial or foster period if offered?', "It is generally worth it — a short trial can surface fit issues with your home, routine, or other pets before the adoption becomes permanent."],
    ];
}
