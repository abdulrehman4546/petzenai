<?php
/** At-home grooming guide for dogs and cats. */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_pet_grooming_at_home_guide() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> At-home grooming for a dog or cat comes down to four habits: brush on a schedule that matches the coat, check skin and paws while you brush, bathe a dog only when actually dirty (most cats rarely need it), and leave tight mats, dark nails, or anything that upsets your pet to a groomer or vet rather than forcing it through.</div>
    <?php
}

function pz_what_is_pet_grooming_at_home_guide() {
    ob_start(); ?>
    <p>Start with a short brush and an inspection of the coat, skin and paws. For a pet that is new to grooming, one comfortable step is enough for the first session. Set out a brush or comb that suits the coat, a towel, a nonslip mat and a small reward before you begin.</p>
    <p>This guide covers routine care for dogs and cats. Use a species-specific guide for rabbits, birds and other pets.</p>
    <?php return ob_get_clean();
}

function pz_why_important_pet_grooming_at_home_guide() {
    return '<p>Checking the same areas regularly helps you spot changes. Look behind the ears and under the collar or harness, where rubbing can hide tangles. Check each paw for debris and compare the left and right sides. A new sore spot or sudden resistance to a familiar touch can be a reason to stop and look closer.</p>'
        . '<p>See the <a href="https://www.aspca.org/pet-care/dog-care/dog-grooming-tips">ASPCA dog grooming guide</a> and <a href="https://www.aspca.org/pet-care/cat-care/cat-grooming-tips">ASPCA cat grooming guide</a> for coat, paw and bathing guidance.</p>';
}

function pz_steps_pet_grooming_at_home_guide() {
    return [
        ['title' => 'Choose a quiet spot with good footing', 'desc' => 'Put a nonslip mat on the floor and let your dog or cat approach the brush. Start with a few strokes along the back and pause if your pet moves away.'],
        ['title' => 'Match the brush to the coat', 'desc' => 'Start with a soft brush or grooming mitt on a short, smooth coat. On a longer coat, gently check small sections with a comb, especially behind the ears and under the legs. Stop if the comb catches on a tight mat.'],
        ['title' => 'Check whether a bath is needed', 'desc' => 'Brush out loose hair first. For a dog that needs a bath, use lukewarm water and dog shampoo, keep water away from the eyes and ears, then rinse thoroughly. Most cats rarely need baths. Ask your vet for guidance if your cat gets coated in an unknown substance.'],
        ['title' => 'Look at the paws before trimming', 'desc' => 'Check the pads and between the toes in good light. If you have been shown how to trim nails and your pet is calm, take a small amount from the clear tip. Ask a vet or groomer to demonstrate if the nails are dark or the quick is hard to see.'],
    ];
}

function pz_tips_pet_grooming_at_home_guide() {
    return [
        ['Split the routine across the week', 'For a pet that dislikes having its paws handled, do a short brushing session today and practice one gentle paw touch on a different day.'],
        ['Pick one area to recheck', 'If tangles keep appearing under a dog’s harness or on a long-haired cat’s chest, check that spot during each brush. Track where the coat is tangling before changing products.'],
    ];
}

function pz_mistakes_pet_grooming_at_home_guide() {
    return [
        ['Cutting a mat close to the skin', 'Skin can fold into the mat and be difficult to see. Leave tight mats and mats over irritated skin to a groomer or veterinarian.'],
        ['Continuing when the pet is distressed', 'End the session if your pet repeatedly pulls away, growls or hisses. Break the next session into smaller steps or ask a professional for help.'],
    ];
}

function pz_faq_pet_grooming_at_home_guide() {
    return [
        ['How do I know whether brushing is often enough?', 'Check the areas that tangle between sessions. If you regularly find knots behind the ears, under a harness or under the legs, brush those areas more frequently while they are still easy to comb.'],
        ['When should I call a vet instead of booking a groom?', 'Contact your vet if you find sores, bleeding, swelling, discharge, a painful lump or a sudden change in how your pet tolerates touch. A groomer can help with coat maintenance once any health issue is addressed.'],
        ['Does every cat need a bath?', 'Most healthy cats keep their coats clean through self-grooming. Regular brushing is usually a better starting point, especially for long-haired cats or cats that struggle to reach parts of their coat.'],
    ];
}
