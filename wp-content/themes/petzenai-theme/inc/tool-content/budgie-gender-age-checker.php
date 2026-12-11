<?php
/** Budgie Gender and Age Checker — content functions (calc key: budgie_gender_age_check). */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_budgie_gender_age_check() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> The cere — the fleshy patch above a budgie's beak — is the most reliable visual clue to its sex once the bird is mature: a smooth blue or purple-blue cere usually means male, while a tan, brown, or crusty cere usually means female. Young budgies under about 3 to 4 months often have a pale pink or pink-purple cere that hasn't changed to its adult color yet, so they can't be reliably sexed by cere color alone. Select the cere color and forehead barring you see above to get an estimate of both sex and age.</div>
<?php }

function pz_what_is_budgie_gender_age_check() {
    ob_start(); ?>
    <p>The Budgie Gender and Age Checker is a selector tool that turns two things you can actually see on your budgie — the color of its cere and whether dark barring still reaches down to the cere on its forehead — into a likely sex and age estimate. It isn't a date calculator; it's a simple lookup based on the visual traits budgie owners can check in a few seconds.</p>
    <p>Cere color is the standard way to sex a mature budgie: adult males typically develop a smooth, uniform blue or purple-blue cere, while adult females typically develop a tan, brown, or crusty cere that can darken further when they're hormonal or in breeding condition. Young budgies of both sexes usually show a pale pink or pink-purple cere before this adult coloring comes in, which is why cere color alone isn't reliable until a bird is roughly 3 to 4 months old.</p>
    <p>Forehead barring works the other way: it's actually a more consistent age marker than cere color is a sex marker. Juvenile budgies have dark, wavy stripes that run all the way down the forehead to the cere; once a budgie molts into adult plumage, that forehead area clears and the barring stops short of the cere. Select both traits above to combine them into one estimate.</p>
    <?php return ob_get_clean();
}

function pz_why_important_budgie_gender_age_check() {
    ob_start(); ?>
    <p>Knowing roughly how old a budgie is and which sex it likely is affects housing, pairing, and what behavior to expect — getting it wrong leads to confusion or, with breeding pairs, real mistakes.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🐣</span>
        <div>
          <strong>Avoiding Mis-Paired Breeding Setups</strong>
          <p>Pairing budgies based on a guess rather than a confirmed cere reading is a common way owners end up with two of the same sex, or a bird that's too young to breed safely.</p>
        </div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🗣️</span>
        <div>
          <strong>Setting Realistic Behavior Expectations</strong>
          <p>Males tend to sing and chatter more, while females tend to focus more on chewing and nesting activity — knowing the likely sex helps explain behavior you're already seeing rather than guessing at it.</p>
        </div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">📅</span>
        <div>
          <strong>Understanding Why a New Bird Looks "Young"</strong>
          <p>If a budgie you just brought home still has barring down to the cere, that explains the pale or ambiguous cere color you're seeing — it simply hasn't molted into adult coloring yet.</p>
        </div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🎨</span>
        <div>
          <strong>Catching the Color-Mutation Exception</strong>
          <p>Pied, lutino, albino, and some other color mutations don't follow the normal blue-male / brown-female cere pattern, so owners of these birds need a different approach to avoid being misled.</p>
        </div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_budgie_gender_age_check() {
    return [
        ['title'=>'Look Closely at the Cere in Good Light', 'desc'=>"Check the fleshy area right above the beak in natural or bright light, since cere color can look different under dim or yellow-tinted lighting."],
        ['title'=>'Select the Closest Cere Color Above', 'desc'=>"Choose blue/purple-blue, tan/brown/crusty, pale pink-purple, or the mutation option if your budgie is pied, lutino, albino, or another non-standard color."],
        ['title'=>'Check the Forehead for Barring Down to the Cere', 'desc'=>"Look for dark wavy stripes running from the crown all the way down to the cere. If they stop short and the area just above the cere is clear, that points to an adult."],
        ['title'=>'Select the Barring Option That Matches', 'desc'=>"Choose yes, no, or not sure based on what you actually observed, rather than guessing — \"not sure\" is a valid, honest answer."],
        ['title'=>'Review the Combined Result', 'desc'=>"Read both the sex estimate and the age estimate together, and treat them as likely assessments to confirm over time or with an experienced breeder or avian vet, not a certain diagnosis."],
    ];
}

function pz_tips_budgie_gender_age_check() {
    return [
        ['Recheck Cere Color Every Few Weeks on Young Birds', "A pink or pale cere on a young budgie will typically shift toward blue or brown as it matures, so re-checking periodically is more reliable than a single look."],
        ["Don't Rely on Head Stripes or Eye-Ring Markings to Sex a Budgie", "Head and eye-ring stripe patterns are a common myth but aren't a genuine sexing method — cere color at maturity is the reliable visual trait."],
        ['Watch Behavior as a Secondary Clue, Not the Main One', "Males tend to sing and chatter more, and females tend to focus more on chewing and nesting activity, but these tendencies are less certain than cere color and shouldn't be used alone."],
        ["Treat Mutation-Colored Birds Differently", "Pied, lutino, albino, and some other color mutations can show cere colors that don't follow the usual male-blue / female-brown pattern, so lean on behavior and an experienced breeder's or avian vet's opinion instead."],
        ['Use the Iris Ring as a Rough Secondary Age Clue Only', "A visible white ring around the iris tends to develop as a budgie matures, but the timing varies bird to bird, so treat it as a loose supporting clue rather than a precise age marker."],
    ];
}

function pz_mistakes_budgie_gender_age_check() {
    return [
        ['❌ Sexing a Young Budgie by Cere Color Too Early', "Before about 3 to 4 months old, cere color often hasn't settled into its adult shade yet, so a pink or pale cere on a young bird doesn't reliably tell you its sex."],
        ["❌ Trusting Head Stripe or Eye-Ring Patterns as a Sexing Method", "These are a persistent myth. The cere is the reliable visual trait once a budgie is mature — head markings are not a genuine indicator of sex."],
        ['❌ Assuming Every Mutation-Colored Budgie Follows the Standard Pattern', "Pied, lutino, albino, and some other mutations can show cere colors outside the normal blue-male / brown-female pattern, which can lead to a wrong guess if treated the same as a normal-colored bird."],
        ["❌ Ignoring Forehead Barring When Judging Age", "Barring that reaches the cere is a strong juvenile indicator that's easy to miss if you only look at the cere itself rather than checking the whole forehead."],
        ['❌ Treating a "Likely" Result as a Certain Diagnosis', "Cere-based sexing gives a strong likelihood, not a lab-confirmed result — confirm with an experienced breeder or avian vet before making decisions like setting up a breeding pair."],
    ];
}

function pz_faq_budgie_gender_age_check() {
    return [
        ["How can I tell if my budgie is male or female?", "Check the cere, the fleshy area above the beak. A smooth blue or purple-blue cere usually means male, and a tan, brown, or crusty cere usually means female. This is reliable mainly once the budgie is mature, since young birds of both sexes often show a pale pink or pink-purple cere first."],
        ["At what age can you reliably sex a budgie by its cere?", "Most budgies don't show a clear adult cere color until around 3 to 4 months old. Before that, a pink or pale cere is normal for both sexes and doesn't tell you much about sex yet."],
        ["Do head stripes or eye-ring patterns tell you a budgie's sex?", "No, this is a common myth. Head and eye-ring stripe patterns aren't a genuine sexing method. Cere color at maturity is the reliable visual trait, with behavior as a secondary, less certain clue."],
        ["How can I tell if a budgie is a baby or an adult?", "Look at the forehead. Juvenile budgies have dark, wavy barring that runs all the way down to the cere, while adults have a clear forehead above the cere with no barring. This barring pattern is a fairly reliable age indicator even when cere color is ambiguous."],
        ["What if my budgie is pied, lutino, or albino — does cere color still work?", "Not reliably. Pied, lutino, albino, and some other color mutations can show cere colors that don't follow the usual blue-male / brown-female pattern. For these birds, lean on behavior differences and ask an experienced breeder or avian vet rather than judging by cere color alone."],
        ["Can a female budgie's cere change color over time?", "Yes. A mature female's cere can turn darker, browner, or more crusty, especially when she's hormonal or in breeding condition, which is a normal variation rather than a sign of illness by itself."],
    ];
}
