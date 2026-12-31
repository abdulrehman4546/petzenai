<?php /** Template Name: 🎂 Hero Tool — Age Calculator */ if(!defined('ABSPATH')) exit; get_header(); ?>
<style><?php include get_template_directory().'/templates/pages/hero-tool-shared.css.php'; ?></style>
<main class="ht-page">
<?php include get_template_directory().'/templates/pages/hero-tool-breadcrumb.php'; ?>
<section class="ht-hero" style="background:linear-gradient(135deg,#0D0D1A,#1a0a2a)">
  <span class="ht-hero-icon" aria-hidden="true">🎂</span>
  <h1>Pet Age Calculator <span>in Human Years</span></h1>
  <p>Compare a cat or medium-sized dog’s age with the American Veterinary Medical Association’s reference chart.</p>
</section>
<div class="ht-main">
  <div class="ht-tool-wrap">
    <div class="ht-tool-header">
      <h2>Look Up an Approximate Human Age</h2>
      <p>For cats and medium-sized dogs aged 1 to 16 years.</p>
    </div>
    <form id="ht-age-form" novalidate>
      <div class="ht-grid">
        <div class="ht-field">
          <label for="ht_species">Pet type</label>
          <select id="ht_species" class="ht-select">
            <option value="dog">Medium-sized dog (21–50 lb / about 9.5–22.7 kg as an adult)</option>
            <option value="cat">Cat</option>
          </select>
        </div>
        <div class="ht-field">
          <label for="ht_age">Age in completed years</label>
          <input type="number" id="ht_age" class="ht-input" min="1" max="16" step="1" inputmode="numeric" aria-describedby="ht-age-range" required>
          <p id="ht-age-range">Use the last birthday. For a pet aged 7 years and 8 months, enter 7.</p>
        </div>
      </div>
      <button type="submit" class="ht-btn">Look Up Age</button>
    </form>
    <div id="ht-result" role="status" aria-atomic="true" style="margin-top:16px"></div>
    <noscript><p>Use the linked AVMA chart below to look up an age without JavaScript.</p></noscript>
  </div>
  <div class="ht-info-wrap">
    <div class="ht-info-card">
      <h2>How the Comparison Works</h2>
      <p>Each result comes from the <a href="https://ebusiness.avma.org/files/productdownloads/petsagefaster.pdf">AVMA pet-age chart</a>. For example, at age 8 the chart shows about 48 human years for a cat and 51 for a medium-sized dog.</p>
      <p>The chart does not cover pets younger than 1, pets older than 16, dogs outside the stated weight range or other species. The comparison is approximate and does not assess health, biological age or life expectancy.</p>
    </div>
    <div class="ht-info-card">
      <h2>Use Life Stage to Plan Care</h2>
      <p>AAHA describes a cat as senior after age 10. A dog’s senior stage varies by breed and size. Use your pet’s actual age and medical history when discussing preventive care with your veterinarian.</p>
      <h3>What to bring to a senior-pet visit</h3>
      <p>Write down your pet’s actual age or an estimated birth year, recent weight changes, and anything new you’ve noticed about eating, drinking or movement. If you adopted an adult pet and only know an age range, share that range with the clinic.</p>
      <ul>
        <li><a href="https://www.aaha.org/resources/2021-aaha-aafp-feline-life-stage-guidelines/feline-life-stage-definitions/">AAHA feline life stages</a></li>
        <li><a href="https://www.aaha.org/resources/life-stage-canine-2019/canine-life-stage-definitions/">AAHA canine life stages</a></li>
      </ul>
    </div>
    <div class="ht-related"><h3>Related Tools</h3>
      <a href="<?php echo esc_url( home_url('/tools/pet-food-portion-calculator/') ); ?>" class="ht-rel-link">Food Portion Calculator →</a>
      <a href="<?php echo esc_url( home_url('/tools/pet-vaccination-schedule/') ); ?>" class="ht-rel-link">Vaccination Schedule →</a>
      <a href="<?php echo esc_url( home_url('/tools/pet-exercise-calculator/') ); ?>" class="ht-rel-link">Exercise Calculator →</a>
    </div>
  </div>
</div>
</main>
<script>
(function () {
  const form = document.getElementById('ht-age-form');
  const species = document.getElementById('ht_species');
  const age = document.getElementById('ht_age');
  const result = document.getElementById('ht-result');

  // The AVMA table starts at age 1 and ends at age 16.
  const humanYears = {
    cat: [15, 24, 28, 32, 36, 40, 44, 48, 52, 56, 60, 64, 68, 72, 76, 80],
    dog: [15, 24, 28, 32, 36, 42, 47, 51, 56, 60, 65, 69, 74, 78, 83, 87]
  };

  form.addEventListener('input', function () {
    age.removeAttribute('aria-invalid');
    result.textContent = '';
    result.className = '';
  });

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    const year = age.valueAsNumber;
    const chart = humanYears[species.value];
    if (!Number.isInteger(year) || year < 1 || year > 16 || !Array.isArray(chart)) {
      age.setAttribute('aria-invalid', 'true');
      result.className = 'ht-warn';
      result.textContent = 'Enter a whole age from 1 to 16 years.';
      age.focus();
      return;
    }

    age.removeAttribute('aria-invalid');
    result.className = '';
    const summary = document.createElement('strong');
    summary.textContent = 'About ' + chart[year - 1] + ' human years';
    result.replaceChildren(summary, '. This is a chart comparison, not a health assessment.');
  });
}());
</script>
<?php get_footer(); ?>
