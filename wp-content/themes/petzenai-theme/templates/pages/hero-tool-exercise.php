<?php /** Template Name: 🏃 Hero Tool — Exercise Planner */ if ( ! defined( 'ABSPATH' ) ) exit; get_header(); ?>
<style>
<?php include get_template_directory() . '/templates/pages/hero-tool-shared.css.php'; ?>
.ht-exercise-note{margin:0 28px 20px;color:#505050;line-height:1.5}
.ht-exercise-result{margin-top:16px}
.ht-exercise-info{font-size:13px;color:#555;line-height:1.6}
@media(max-width:600px){.ht-exercise-note{margin:0 16px 16px}}
@media print{.ht-exercise-form{display:none!important}}
</style>
<main class="ht-page">
<?php include get_template_directory() . '/templates/pages/hero-tool-breadcrumb.php'; ?>
<section class="ht-hero" style="background:linear-gradient(135deg,#0D0D1A,#0a2a1a)">
  <span class="ht-hero-icon" aria-hidden="true">🏃</span>
  <h1>Pet Exercise <span>Planner</span></h1>
  <p>Build a weekly walk or play schedule using the amount of activity your healthy dog or cat already handles comfortably.</p>
</section>
<div class="ht-main">
  <div class="ht-tool-wrap">
    <div class="ht-tool-header">
      <h2>Plan weekly walks or play</h2>
      <p>The planner totals your schedule. It does not estimate how much exercise your pet needs.</p>
    </div>
    <form class="ht-exercise-form" id="ht-exercise-form" aria-describedby="ht-exercise-note">
      <div class="ht-grid">
        <div class="ht-field">
          <label for="ht-species">Pet</label>
          <select id="ht-species" class="ht-select">
            <option value="dog">Dog</option>
            <option value="cat">Cat</option>
          </select>
        </div>
        <div class="ht-field">
          <label for="ht-activity-status">Activity restrictions</label>
          <select id="ht-activity-status" class="ht-select">
            <option value="healthy">Healthy, with no known exercise restrictions</option>
            <option value="recovering">Recovering from illness, injury or surgery</option>
            <option value="concern">Health concern, weight concern or unsure</option>
          </select>
        </div>
        <div class="ht-field">
          <label for="ht-session-minutes">Minutes per session</label>
          <input id="ht-session-minutes" class="ht-input" type="number" min="1" max="180" step="1" inputmode="numeric" required>
        </div>
        <div class="ht-field">
          <label for="ht-daily-sessions">Sessions per active day</label>
          <input id="ht-daily-sessions" class="ht-input" type="number" min="1" max="12" step="1" inputmode="numeric" required>
        </div>
        <div class="ht-field">
          <label for="ht-active-days">How many days to plan</label>
          <input id="ht-active-days" class="ht-input" type="number" min="1" max="7" step="1" inputmode="numeric" required>
        </div>
      </div>
      <p class="ht-exercise-note" id="ht-exercise-note">Enter a routine you already use or one agreed with your veterinarian. For puppies, kittens and senior pets, ask whether changes are appropriate for their age and health.</p>
      <noscript><p class="ht-exercise-note">Enable JavaScript to total the schedule. The activity guidance on this page is available without JavaScript.</p></noscript>
      <button type="submit" class="ht-btn" id="ht-exercise-submit">Build my schedule</button>
    </form>
    <div class="ht-exercise-result" id="ht-exercise-result" aria-live="polite" aria-atomic="true">
      <div id="ht-exercise-vet" class="ht-result-box" hidden>
        <div class="ht-result-tips">
          <h3>Ask your veterinarian before planning exercise</h3>
          <p>Follow any activity restrictions your veterinarian has already given. Ask them what type of movement is suitable and when your pet can return to its usual routine.</p>
        </div>
      </div>
      <div id="ht-exercise-plan" class="ht-result-box" hidden>
        <div class="ht-result-top">
          <div class="ht-result-num"><span id="ht-total-minutes"></span><span class="ht-result-unit"> min</span></div>
          <div class="ht-result-label">Total time you planned for the week</div>
        </div>
        <div class="ht-result-cells">
          <div class="ht-cell"><div class="ht-cell-n" id="ht-display-days"></div><div class="ht-cell-l">Days planned</div></div>
          <div class="ht-cell"><div class="ht-cell-n" id="ht-display-sessions"></div><div class="ht-cell-l">Sessions per active day</div></div>
          <div class="ht-cell"><div class="ht-cell-n" id="ht-display-length"></div><div class="ht-cell-l">Minutes per session</div></div>
          <div class="ht-cell"><div class="ht-cell-n" id="ht-display-total-sessions"></div><div class="ht-cell-l">Total sessions</div></div>
        </div>
        <div class="ht-result-tips">
          <div id="ht-dog-checklist" hidden>
            <h3>Dog walk checklist</h3>
            <ul>
              <li>Choose a familiar route at a time of day with comfortable weather.</li>
              <li>Bring water and leave time for breaks and sniffing.</li>
              <li>Keep a note of the route, time, and how your dog responded.</li>
            </ul>
          </div>
          <div id="ht-cat-checklist" hidden>
            <h3>Cat play checklist</h3>
            <ul>
              <li>Use a toy your cat can stalk, chase and catch.</li>
              <li>Supervise play with wand toys or string and put them away afterward.</li>
              <li>Let your cat take breaks or end the session when it loses interest.</li>
            </ul>
          </div>
          <button type="button" class="ht-print-btn" id="ht-print-exercise-plan">Print this schedule</button>
        </div>
      </div>
    </div>
  </div>
  <aside class="ht-info-wrap" aria-label="Activity guidance and related resources">
    <div class="ht-info-card ht-exercise-info">
      <h3>What to track</h3>
      <p>Write down the date, the activity, the time spent, and how your pet responded. Use that record to discuss changes with your veterinarian.</p>
    </div>
    <div class="ht-info-card">
      <h3>Sources and further reading</h3>
      <ul>
        <li><a href="https://www.pdsa.org.uk/pet-help-and-advice/looking-after-your-pet/puppies-dogs/how-much-exercise-does-your-dog-need">PDSA guide to dog exercise</a></li>
        <li><a href="https://avma.org/resources/pet-owners/petcare/run-spot-run">AVMA guidance on walking and running with a dog</a></li>
        <li><a href="https://www.cats.org.uk/help-and-advice/cat-behaviour/cats-and-play">Cats Protection guide to playing with a cat</a></li>
      </ul>
    </div>
    <div class="ht-related">
      <h3>Related Tools</h3>
      <a href="<?php echo esc_url( home_url( '/tools/pet-food-portion-calculator/' ) ); ?>" class="ht-rel-link">Food Portion Calculator →</a>
      <a href="<?php echo esc_url( home_url( '/tools/pet-age-calculator/' ) ); ?>" class="ht-rel-link">Pet Age Calculator →</a>
    </div>
  </aside>
</div>
<script>
(function () {
  var form = document.getElementById('ht-exercise-form');
  var species = document.getElementById('ht-species');
  var activityStatus = document.getElementById('ht-activity-status');
  var minutes = document.getElementById('ht-session-minutes');
  var sessions = document.getElementById('ht-daily-sessions');
  var days = document.getElementById('ht-active-days');
  var submit = document.getElementById('ht-exercise-submit');
  var plan = document.getElementById('ht-exercise-plan');
  var vetNote = document.getElementById('ht-exercise-vet');

  function updateAvailability() {
    var hasRestriction = activityStatus.value !== 'healthy';
    [minutes, sessions, days, submit].forEach(function (field) {
      field.disabled = hasRestriction;
    });
    plan.hidden = true;
    vetNote.hidden = !hasRestriction;
  }

  form.addEventListener('input', function () {
    plan.hidden = true;
  });
  activityStatus.addEventListener('change', updateAvailability);
  updateAvailability();

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    if (activityStatus.value !== 'healthy' || !form.reportValidity()) {
      updateAvailability();
      return;
    }

    var totalSessions = sessions.valueAsNumber * days.valueAsNumber;
    document.getElementById('ht-total-minutes').textContent = minutes.valueAsNumber * totalSessions;
    document.getElementById('ht-display-days').textContent = days.valueAsNumber;
    document.getElementById('ht-display-sessions').textContent = sessions.valueAsNumber;
    document.getElementById('ht-display-length').textContent = minutes.valueAsNumber;
    document.getElementById('ht-display-total-sessions').textContent = totalSessions;
    document.getElementById('ht-dog-checklist').hidden = species.value !== 'dog';
    document.getElementById('ht-cat-checklist').hidden = species.value !== 'cat';
    plan.hidden = false;
  });

  document.getElementById('ht-print-exercise-plan').addEventListener('click', function () {
    window.print();
  });
})();
</script>
<?php get_footer(); ?>
