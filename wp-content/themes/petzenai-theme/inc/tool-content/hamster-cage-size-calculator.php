<?php
/**
 * Tool-specific content for: Hamster Cage Size Calculator (registry key: hamster_cage_size_calculator).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_hamster_cage_size_calculator() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> Blue Cross guidance for pet hamsters recommends at least 100×50 cm (about 5,000 cm² / 775 in²) of uninterrupted floor space on a single level, plus roughly 50 cm of height. A 24×12 inch cage has 288 in² of floor space, well below that guidance.</div>
<?php }

function pz_what_is_hamster_cage_size_calculator() {
    ob_start(); ?>
    <p>This guide explains how to judge whether a hamster cage is actually big enough, since most cages marketed for hamsters in pet stores are sized for convenience and shelf display rather than for a hamster's real-world needs. Animal welfare charities such as <a href="https://www.bluecross.org.uk/advice/hamster/hamster-care" target="_blank" rel="noopener noreferrer">Blue Cross</a> recommend floor space well beyond what store packaging suggests.</p>
    <p>Floor space matters more than height for hamsters, since they are ground-dwelling burrowers rather than climbers, and a few inches of depth for substrate is just as important as the footprint on top.</p>
    <p>Whether you already own a hamster or are shopping for a first setup, use this as a reference for what "enough space" really looks like, using a published welfare recommendation for a pet hamster.</p>
    <?php return ob_get_clean();
}

function pz_why_important_hamster_cage_size_calculator() {
    ob_start(); ?>
    <p>Hamsters are solitary, highly active animals that in the wild travel considerable distances each night foraging. A cramped cage concentrates that natural drive into frustration rather than activity.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🏃</span>
        <div><strong>Hamsters are built for covering ground</strong><p>In the wild, hamsters travel long distances overnight searching for food, which is why a running wheel and open floor space are both essential, not optional extras.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🕳️</span>
        <div><strong>Burrowing is a core natural behavior</strong><p>Hamsters dig extensive tunnel systems in the wild, so a cage needs enough substrate depth, generally several inches, for them to express this instinct rather than just scratching at a thin layer of bedding.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">😣</span>
        <div><strong>Small cages are linked to stress behaviors</strong><p>Bar biting, repetitive pacing, and over-grooming are frequently observed in hamsters kept in undersized enclosures and tend to improve with more space and enrichment.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🏷️</span>
        <div><strong>Store packaging is not a reliable size guide</strong><p>Many cages sold specifically as "hamster cages" are significantly smaller than what welfare organizations recommend as a minimum, so the label alone should not be trusted.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_hamster_cage_size_calculator() {
    return [
        ['title' => 'Measure a single, uninterrupted floor level', 'desc' => 'Measure the length and width of one flat, open level a hamster can run across in one go. Do not add together the areas of separate small platforms or ramps to reach a bigger total, since a hamster cannot use a shelf and the floor below it as one continuous space.'],
        ['title' => 'Compare that level against the Blue Cross guidance', 'desc' => 'Blue Cross recommends at least 100×50 cm (about 5,000 cm² / 775 in²) of uninterrupted floor space for a pet hamster.'],
        ['title' => 'Plan for several inches of substrate depth', 'desc' => 'Hamsters need enough bedding depth, generally at least 6 inches, to dig and burrow, which is a core natural behavior, not just a comfort feature.'],
        ['title' => 'Choose a solid-floor cage over wire-bottom designs', 'desc' => 'Wire flooring can injure small feet and does not hold the substrate depth hamsters need, so a bin-style or solid-floor cage is usually a better fit.'],
        ['title' => 'Add a wheel sized for your hamster\'s species', 'desc' => 'Syrian hamsters need a wheel at least 11 inches (28 cm) in diameter, and dwarf species need at least 8 inches (20 cm), since a too-small wheel can curve their spine over time.'],
        ['title' => 'House hamsters alone unless you have verified dwarf species that tolerate company', 'desc' => 'Syrian hamsters are strictly solitary and will fight if housed together; some dwarf species can sometimes cohabit but this needs careful, informed management.'],
    ];
}

function pz_tips_hamster_cage_size_calculator() {
    return [
        ['Prioritize floor area over vertical levels', 'A single large open level is generally more useful to a hamster than several small, disconnected platforms stacked on top of each other.'],
        ['Use bin-style or glass tank setups for easy size upgrades', 'These styles make it simple to scale up floor space and substrate depth as your hamster\'s needs become clearer, compared to fixed pet-store cages.'],
        ['Check the wheel diameter whenever you check cage size', 'A too-small wheel is one of the most overlooked space issues, since it is easy to miss even in an otherwise generously sized cage.'],
        ['Rearrange furniture and tunnels periodically', 'Hamsters benefit from occasional novelty in their environment, which encourages the exploratory behavior that adequate floor space is meant to support.'],
        ['Avoid cages with easily escapable gaps', 'Hamsters are expert escape artists, so any upgrade in size should also be checked carefully for gaps around doors, vents, and level connections.'],
    ];
}

function pz_mistakes_hamster_cage_size_calculator() {
    return [
        ['❌ Trusting a cage labeled "hamster cage" at the pet store', 'Many commercially sold hamster cages fall well short of the floor space Blue Cross recommends, despite the labeling.'],
        ['❌ Housing two Syrian hamsters together', 'Syrian hamsters are solitary by nature and will often fight, sometimes fatally, if housed with another hamster past weaning age.'],
        ['❌ Using a wire-bottom cage', 'Wire flooring can injure feet and does not allow for the substrate depth hamsters need to burrow, one of their most important natural behaviors.'],
        ['❌ Choosing a wheel that is too small', 'A wheel smaller than the hamster\'s body length forces an unnatural arched running posture that can affect spinal health over time.'],
        ['❌ Counting decorative platforms as usable floor space', 'Small shelves and ramps add visual interest but rarely add meaningful running or digging room compared to open floor area.'],
    ];
}

function pz_faq_hamster_cage_size_calculator() {
    return [
        ['What is the minimum cage size for a Syrian hamster?', 'Blue Cross recommends at least 100×50 cm (about 5,000 cm² / 775 in²) of uninterrupted floor space for a pet hamster.'],
        ['Do dwarf hamsters need a smaller cage than Syrian hamsters?', 'Blue Cross recommends the same minimum footprint for pet hamsters, including dwarf hamsters.'],
        ['Why do pet store cages often seem too small?', 'Many cages are designed and marketed primarily for retail convenience and shelf space rather than to meet the floor space and substrate depth hamsters actually need.'],
        ['How deep should hamster bedding be?', 'A common recommendation is at least 6 inches of substrate depth, since hamsters are natural burrowers and need enough material to dig proper tunnels.'],
        ['Can two hamsters live in the same cage?', 'Syrian hamsters should always be housed alone past weaning age, since they are solitary and will often fight. Some dwarf species can occasionally cohabit, but this requires careful monitoring and is not guaranteed to work.'],
        ['What size wheel does a hamster need?', 'The wheel should be at least as long as the hamster\'s body when stretched out, generally at least 11 inches (28 cm) for Syrian hamsters and at least 8 inches (20 cm) for dwarf species, to avoid forcing an arched, unnatural running posture.'],
        ['Is a bigger cage always better for a hamster?', 'Generally yes, as long as the hamster can still easily find food, water, and a nest area without excessive searching. More floor space supports natural running, digging, and foraging behaviors, but floor dimensions alone do not determine a cage\'s overall suitability.'],
    ];
}

function pz_render_calc_hamster_cage_size_calculator( $tool ) {
    ?>
    <div class="pz-int-header">
        <div class="pz-int-header-left">
            <div class="pz-int-label">Hamster Cage Size Calculator</div>
            <div class="pz-int-sublabel">Check the usable floor space on a single cage level</div>
        </div>
    </div>
    <div class="pz-int-body">
        <form id="pz-hamster-cage-form" autocomplete="off">
            <div class="pz-int-grid">
                <div class="pz-int-field">
                    <label class="pz-int-label-txt" for="pz-hamster-cage-length">Internal length</label>
                    <input type="number" id="pz-hamster-cage-length" class="pz-int-input" inputmode="decimal" min="0.01" step="any" required>
                </div>
                <div class="pz-int-field">
                    <label class="pz-int-label-txt" for="pz-hamster-cage-width">Internal width</label>
                    <input type="number" id="pz-hamster-cage-width" class="pz-int-input" inputmode="decimal" min="0.01" step="any" required>
                </div>
                <div class="pz-int-field">
                    <label class="pz-int-label-txt" for="pz-hamster-cage-unit">Units</label>
                    <select id="pz-hamster-cage-unit" class="pz-int-select">
                        <option value="cm">Centimeters (cm)</option>
                        <option value="in">Inches (in)</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="pz-int-btn">Check floor space</button>
            <div role="status" aria-atomic="true">
                <p id="pz-hamster-cage-area" hidden></p>
                <p id="pz-hamster-cage-result" hidden></p>
            </div>
        </form>
        <p>Blue Cross also recommends a cage height of at least 50 cm. This tool checks the floor dimensions.</p>
    </div>
    <script>
    (function () {
        const form = document.getElementById('pz-hamster-cage-form');
        const lengthInput = document.getElementById('pz-hamster-cage-length');
        const widthInput = document.getElementById('pz-hamster-cage-width');
        const unitSelect = document.getElementById('pz-hamster-cage-unit');
        const areaOutput = document.getElementById('pz-hamster-cage-area');
        const resultOutput = document.getElementById('pz-hamster-cage-result');
        const format = new Intl.NumberFormat(undefined, { maximumFractionDigits: 2 });

        form.addEventListener('input', function () {
            areaOutput.hidden = true;
            resultOutput.hidden = true;
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            const length = lengthInput.valueAsNumber;
            const width = widthInput.valueAsNumber;
            const unit = unitSelect.value;
            const cmPerUnit = unit === 'in' ? 2.54 : 1;
            const area = length * width;
            const longCm = Math.max(length, width) * cmPerUnit;
            const shortCm = Math.min(length, width) * cmPerUnit;
            const precision = 1e-6;

            if (!Number.isFinite(area) || area <= 0 || !Number.isFinite(longCm)) {
                areaOutput.hidden = true;
                resultOutput.textContent = 'Enter valid positive cage dimensions.';
                resultOutput.hidden = false;
                return;
            }

            areaOutput.textContent = 'Floor area: ' + format.format(area) + ' ' + unit + '²';
            areaOutput.hidden = false;
            if (longCm >= 100 - precision && shortCm >= 50 - precision) {
                resultOutput.textContent = 'Both sides meet the Blue Cross floor-space guidance of 100 × 50 cm.';
            } else if (longCm * shortCm >= 5000 - precision && shortCm < 50 - precision) {
                resultOutput.textContent = 'The total area meets 5,000 cm², but the shorter side is below 50 cm.';
            } else if (longCm * shortCm >= 5000 - precision) {
                resultOutput.textContent = 'The total area meets 5,000 cm², but the longer side is below 100 cm.';
            } else {
                resultOutput.textContent = 'These dimensions fall below the Blue Cross floor-space guidance of 100 × 50 cm.';
            }
            resultOutput.hidden = false;
        });
    })();
    </script>
    <?php
}
