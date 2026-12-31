<?php
/**
 * Template Name: 🍽️ Hero Tool — Food Portion Calculator
 */
if(!defined('ABSPATH')) exit;
get_header();
?>
<style>
<?php include get_template_directory().'/templates/pages/hero-tool-shared.css.php'; ?>
</style>
<main class="ht-page">
  <?php include get_template_directory().'/templates/pages/hero-tool-breadcrumb.php'; ?>

  <section class="ht-hero" style="background:linear-gradient(135deg,#0D0D1A,#1a2a0a)">
    <span class="ht-hero-icon">🍽️</span>
    <h1>Pet Food Portion <span>Calculator</span></h1>
    <p>Estimate maintenance calories and daily food portions for a healthy adult dog or cat.</p>
    <div class="ht-badges"><span class="ht-badge green">✅ No Sign-Up</span><span class="ht-badge blue">🔬 Science-Based</span><span class="ht-badge orange">⚡ Instant</span></div>
  </section>

  <div class="ht-main">
    <div class="ht-tool-wrap">
      <div class="ht-tool-header">
        <h2>Daily Food Portion Estimate</h2>
        <p>For healthy, moderately active adult dogs and cats at their ideal weight.</p>
      </div>
      <form id="ht-food-form">
        <div class="ht-grid">
          <div class="ht-field">
            <label for="ht_species">Pet type</label>
            <select id="ht_species" class="ht-select">
              <option value="dog">Dog</option>
              <option value="cat">Cat</option>
            </select>
          </div>
          <div class="ht-field">
            <label for="ht_status">Spay or neuter status</label>
            <select id="ht_status" class="ht-select" required>
              <option value="">Select status</option>
              <option value="neutered">Spayed or neutered</option>
              <option value="intact">Intact</option>
            </select>
          </div>
          <div class="ht-field">
            <label for="ht_weight">Current weight</label>
            <input type="number" id="ht_weight" class="ht-input" placeholder="e.g. 25" min="0.1" max="300" step="any" required>
          </div>
          <div class="ht-field">
            <label for="ht_weight_unit">Weight unit</label>
            <select id="ht_weight_unit" class="ht-select">
              <option value="lbs">Pounds (lb)</option>
              <option value="kg">Kilograms (kg)</option>
            </select>
          </div>
          <div class="ht-field">
            <label for="ht_food_calories">Calories from the food label (optional)</label>
            <input type="number" id="ht_food_calories" class="ht-input" placeholder="e.g. 360" min="1" step="any" aria-describedby="ht_food_calories_help">
            <small id="ht_food_calories_help">Enter the kcal number and select the same unit printed next to it.</small>
          </div>
          <div class="ht-field">
            <label for="ht_food_unit">Food label unit</label>
            <select id="ht_food_unit" class="ht-select">
              <option value="cups">Per cup</option>
              <option value="cans">Per can</option>
              <option value="per100g">Per 100 g</option>
              <option value="perkg">Per kg</option>
            </select>
          </div>
        </div>
        <button class="ht-btn" type="submit">Calculate daily portions</button>
      </form>
      <div id="ht-result" aria-live="polite"></div>
    </div>

    <div class="ht-info-wrap">
      <div class="ht-info-card">
        <h3>How the estimate works</h3>
        <p>The calculator converts weight to kilograms and estimates resting energy requirement (RER) as 70 × weight in kg<sup>0.75</sup>. It then uses the published maintenance factor for your pet's species and spay or neuter status.</p>
        <p>For example, a 30 lb neutered adult dog weighs about 13.6 kg. Its estimated RER is 496 kcal/day. The maintenance estimate is 496 × 1.6, or about 794 kcal/day. At 360 kcal per cup, that equals roughly 2.20 cups per day if all calories come from that food.</p>
        <p><a href="https://www.merckvetmanual.com/multimedia/table/daily-maintenance-energy-requirements-for-dogs-and-cats">Merck Veterinary Manual maintenance factors</a></p>
      </div>
      <div class="ht-info-card">
        <h3>Using the food label</h3>
        <ol>
          <li>Find the food’s energy in kcal per cup, per can, per 100 g, or per kg. Match the unit beside the kcal number. A figure for the bag’s total weight is a different measurement.</li>
          <li>If your pet also eats treats or another food, account for that energy before using the full daily estimate for one food.</li>
          <li>Use the estimate as a starting point. Track weight and body condition with your veterinary team.</li>
        </ol>
        <p>Ask your veterinarian for a feeding plan if your pet is growing, pregnant, nursing, changing weight, on a therapeutic diet, or has a medical condition. Other species need species-specific feeding guidance.</p>
        <p><a href="https://wsava.org/global-guidelines/global-nutrition-guidelines/">WSAVA nutrition and body condition resources</a></p>
      </div>
      <div class="ht-info-card">
        <h3>Worked example with a metric food label</h3>
        <p>Suppose a food label says <strong>380 kcal per 100 g</strong>. That is 3.8 kcal per gram. For the example dog above, 794 ÷ 3.8 is about 209 g per day if all energy comes from that food. If a label gives 3,800 kcal per kg instead, the calculator returns the same portion. This is an example conversion, not a universal serving size.</p>
        <figure>
          <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/tools/pet-food-metric-label-example.webp' ); ?>" width="1200" height="700" loading="lazy" decoding="async" alt="Example food labels showing 380 kilocalories per 100 grams and 3,800 kilocalories per kilogram. Both equal 3.8 kilocalories per gram." style="height:auto;width:100%">
          <figcaption>Match the unit on the label before calculating the portion.</figcaption>
        </figure>
        <h4>When to measure grams instead of cups</h4>
        <p>If the label gives energy by weight, use a kitchen scale. Put the empty bowl on the scale, zero it, and then add the food. If the label only gives kcal per cup or can, use that option, or look for a manufacturer-supplied weight per serving to make a weight-based conversion.</p>
      </div>
      <div class="ht-related"><h3>🔗 Related Tools</h3>
        <a href="<?php echo home_url('/tools/pet-age-calculator/'); ?>" class="ht-rel-link">🎂 Pet Age Calculator →</a>
        <a href="<?php echo home_url('/tools/pet-exercise-calculator/'); ?>" class="ht-rel-link">🏃 Exercise Calculator →</a>
        <a href="<?php echo home_url('/tools/dog-calorie-calculator/'); ?>" class="ht-rel-link">🐕 Dog Calorie Calculator →</a>
        <a href="<?php echo home_url('/tools/cat-calorie-calculator/'); ?>" class="ht-rel-link">🐱 Cat Calorie Calculator →</a>
      </div>
    </div>
  </div>
</main>

<script>
const foodForm = document.getElementById('ht-food-form');
const foodResult = document.getElementById('ht-result');

foodForm.addEventListener('input', function () {
  foodResult.replaceChildren();
});

foodForm.addEventListener('submit', function (event) {
  event.preventDefault();
  const species = document.getElementById('ht_species').value;
  const status = document.getElementById('ht_status').value;
  const weight = document.getElementById('ht_weight').valueAsNumber;
  const unit = document.getElementById('ht_weight_unit').value;
  const foodCalories = document.getElementById('ht_food_calories').valueAsNumber;
  const foodUnit = document.getElementById('ht_food_unit').value;
  const factors = {
    dog: { neutered: 1.6, intact: 1.8 },
    cat: { neutered: 1.2, intact: 1.4 }
  };
  const kilograms = unit === 'kg' ? weight : weight * 0.45359237;
  const restingCalories = 70 * Math.pow(kilograms, 0.75);
  const maintenanceCalories = restingCalories * factors[species][status];
  const foodUnits = {
    cups: { amountPerLabel: 1, unit: 'cups', decimals: 2 },
    cans: { amountPerLabel: 1, unit: 'cans', decimals: 2 },
    per100g: { amountPerLabel: 100, unit: 'g', decimals: 1 },
    perkg: { amountPerLabel: 1000, unit: 'g', decimals: 1 }
  };
  const label = foodUnits[foodUnit];
  const amount = foodCalories > 0 && label
    ? '<p>' + (maintenanceCalories * label.amountPerLabel / foodCalories).toFixed(label.decimals)
      + ' ' + label.unit + ' per day if all calories come from this food.</p>'
    : '';

  foodResult.innerHTML = '<div class="ht-result-box">'
    + '<div class="ht-result-top"><div class="ht-result-num">' + Math.round(maintenanceCalories)
    + '<span class="ht-result-unit"> kcal/day</span></div><div class="ht-result-label">Estimated maintenance calories</div></div>'
    + amount
    + '<p>Base resting energy estimate: ' + Math.round(restingCalories) + ' kcal/day.</p>'
    + '<button type="button" class="ht-print-btn" onclick="window.print()">Print or save as PDF</button>'
    + '</div>';
});
</script>
<?php get_footer(); ?>
