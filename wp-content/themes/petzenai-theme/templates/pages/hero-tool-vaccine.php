<?php
/** Template Name: 💉 Hero Tool — Vaccination Schedule */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<style><?php include get_template_directory() . '/templates/pages/hero-tool-shared.css.php'; ?></style>
<main class="ht-page">
<?php include get_template_directory() . '/templates/pages/hero-tool-breadcrumb.php'; ?>
<section class="ht-hero" style="background:linear-gradient(135deg,#0D0D1A,#0a1a2a)">
  <span class="ht-hero-icon" aria-hidden="true">💉</span>
  <h1>Pet Vaccination <span>Record Planner</span></h1>
  <p>Turn a date from your veterinary clinic into a reminder for your dog or cat.</p>
</section>
<div class="ht-main">
  <div class="ht-tool-wrap">
    <div class="ht-tool-header">
      <h2>Create a vaccine follow-up reminder</h2>
      <p id="pz-vaccine-help">Use the date your clinic gave you. If you are unsure when to follow up, ask the clinic for a date first.</p>
    </div>
    <form id="pz-vaccine-reminder">
      <div class="ht-grid">
        <div class="ht-field">
          <label for="pz-vaccine-species">Pet type</label>
          <select id="pz-vaccine-species" class="ht-select">
            <option value="Dog">Dog</option>
            <option value="Cat">Cat</option>
          </select>
        </div>
        <div class="ht-field">
          <label for="pz-vaccine-date">Clinic’s follow-up date</label>
          <input type="date" id="pz-vaccine-date" class="ht-input" min="0001-01-01" max="9999-12-31" aria-describedby="pz-vaccine-help" required>
        </div>
      </div>
      <button class="ht-btn" type="submit">Create reminder</button>
    </form>
    <section id="pz-vaccine-result" class="ht-result-box" hidden aria-live="polite">
      <div class="ht-result-tips">
        <h3>Vaccine follow-up reminder</h3>
        <p id="pz-vaccine-summary"></p>
        <button type="button" id="pz-vaccine-export" class="ht-print-btn">Download calendar reminder</button>
        <p>Open the downloaded calendar file to add it to your calendar. Entries are processed in your browser.</p>
      </div>
    </section>
  </div>
  <div class="ht-info-wrap">
    <div class="ht-info-card">
      <h2>What to keep in your vaccine records</h2>
      <ul>
        <li>Keep your clinic’s vaccine certificate and its recommended follow-up dates.</li>
        <li>Ask what your clinic recommends if records are missing or you adopted your pet recently.</li>
        <li>Tell your veterinarian about prior reactions, travel, boarding and contact with other animals.</li>
      </ul>
    </div>
    <div class="ht-info-card">
      <h2>Guidance for your next visit</h2>
      <ul>
        <li><a href="https://avma.org/resources-tools/pet-owners/petcare/vaccinations">AVMA pet vaccination guidance</a></li>
        <li><a href="https://www.aaha.org/resources/2022-aaha-canine-vaccination-guidelines/recommendations-for-core-and-noncore-canine-vaccines/">AAHA canine vaccination guidelines</a></li>
        <li><a href="https://www.aaha.org/resources/2020-aahaaafp-feline-vaccination-guidelines/types-of-vaccines/">AAHA/AAFP feline vaccination guidelines</a></li>
        <li><a href="<?php echo esc_url( home_url( '/tools/pet-vaccination-guide/' ) ); ?>">Questions to ask about core vaccines</a></li>
      </ul>
    </div>
  </div>
</div>
<script>
(function () {
  var form = document.getElementById('pz-vaccine-reminder');
  var date = document.getElementById('pz-vaccine-date');
  var species = document.getElementById('pz-vaccine-species');
  var result = document.getElementById('pz-vaccine-result');
  var summary = document.getElementById('pz-vaccine-summary');
  var exportButton = document.getElementById('pz-vaccine-export');

  form.addEventListener('input', function () {
    result.hidden = true;
  });

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    if (!date.validity.valid) return;

    var formatted = new Date(date.value + 'T12:00:00').toLocaleDateString(undefined, {
      year: 'numeric', month: 'long', day: 'numeric'
    });
    summary.textContent = species.value + ' vaccine follow-up: ' + formatted;
    result.hidden = false;
  });

  exportButton.addEventListener('click', function () {
    if (result.hidden || !date.validity.valid) return;
    var stamp = new Date().toISOString().replace(/[-:]/g, '').replace(/\.\d{3}Z$/, 'Z');
    var calendar = [
      'BEGIN:VCALENDAR',
      'VERSION:2.0',
      'PRODID:-//PetZenAI//Vaccination Record Planner//EN',
      'BEGIN:VEVENT',
      'UID:' + crypto.randomUUID() + '@petzenai.com',
      'DTSTAMP:' + stamp,
      'DTSTART;VALUE=DATE:' + date.value.replace(/-/g, ''),
      'SUMMARY:' + species.value + ' vaccine follow-up',
      'END:VEVENT',
      'END:VCALENDAR',
      ''
    ].join('\r\n');
    var objectURL = URL.createObjectURL(new Blob([calendar], {type: 'text/calendar;charset=utf-8'}));
    var download = document.createElement('a');
    download.href = objectURL;
    download.download = 'pet-vaccine-follow-up.ics';
    download.click();
    setTimeout(function () { URL.revokeObjectURL(objectURL); }, 1000);
  });
})();
</script>
<?php get_footer(); ?>
