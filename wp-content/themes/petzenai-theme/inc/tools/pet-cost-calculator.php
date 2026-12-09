<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="pz-int-header">
  <div class="pz-int-header-left">
    <span class="pz-int-big-icon" aria-hidden="true">🐾</span>
    <div class="pz-int-label">Estimate your first-year pet budget</div>
  </div>
</div>
<form class="pz-int-body" id="pz-pet-cost">
  <div class="pz-int-grid">
    <div class="pz-int-field">
      <label class="pz-int-label-txt" for="pz-cost-monthly">Monthly expenses</label>
      <input class="pz-int-input" id="pz-cost-monthly" name="monthly" type="number" min="0" max="1000000" step="0.01" placeholder="Food, litter, premiums">
    </div>
    <div class="pz-int-field">
      <label class="pz-int-label-txt" for="pz-cost-annual">Other yearly expenses</label>
      <input class="pz-int-input" id="pz-cost-annual" name="annual" type="number" min="0" max="1000000" step="0.01" placeholder="Routine visits, boarding">
    </div>
    <div class="pz-int-field">
      <label class="pz-int-label-txt" for="pz-cost-setup">One-time setup</label>
      <input class="pz-int-input" id="pz-cost-setup" name="setup" type="number" min="0" max="1000000" step="0.01" placeholder="Adoption, carrier, equipment">
    </div>
    <div class="pz-int-field">
      <label class="pz-int-label-txt" for="pz-cost-reserve">Emergency savings goal</label>
      <input class="pz-int-input" id="pz-cost-reserve" name="reserve" type="number" min="0" max="1000000" step="0.01" placeholder="Optional">
    </div>
  </div>
  <p>Use the same currency for each amount. Blank fields count as zero.</p>
  <button class="pz-int-btn" type="submit">Calculate budget</button>
  <dl id="pz-cost-results" aria-live="polite"></dl>
</form>
<script>
document.getElementById('pz-pet-cost').addEventListener('submit', function (event) {
  event.preventDefault();
  const amount = (name) => this.elements.namedItem(name).valueAsNumber || 0;
  const recurring = amount('monthly') * 12 + amount('annual');
  const firstYear = recurring + amount('setup');
  const format = new Intl.NumberFormat(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const output = document.getElementById('pz-cost-results');
  output.replaceChildren();
  for (const [label, value] of [
    ['Recurring cost per year', recurring],
    ['First-year spending', firstYear],
    ['First-year spending plus reserve', firstYear + amount('reserve')]
  ]) {
    const term = document.createElement('dt');
    const detail = document.createElement('dd');
    term.textContent = label;
    detail.textContent = format.format(value);
    output.append(term, detail);
  }
});
</script>
