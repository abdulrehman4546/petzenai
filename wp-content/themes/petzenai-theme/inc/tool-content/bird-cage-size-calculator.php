<?php
/**
 * Tool-specific content for: Bird Cage Size Calculator by Species (registry key: bird_cage_size_calculator).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function pz_hero_quickanswer_bird_cage_size_calculator() { ?>
    <div class="pz-hero-quickanswer"><strong>Quick answer:</strong> The Merck Veterinary Manual lists 20 × 20 × 30 inches for a budgie, cockatiel or lovebird, and 40 × 30 × 60 inches for an African grey or Amazon parrot. Use the calculator to compare your cage's inside dimensions with the reference for one bird.</div>
<?php }

function pz_what_is_bird_cage_size_calculator() {
    ob_start(); ?>
    <p>This guide helps you work out whether your bird's cage is actually big enough, and what to look for if you're shopping for a new one. "Big enough for the pet store" and "big enough for a bird to live a healthy life" are often two very different things, and cage size is one of the most common welfare issues in pet birds.</p>
    <p>Rather than giving a single number, it walks through how cage dimensions, bar spacing, and perch placement interact for different species, from budgies and cockatiels up to larger parrots, so you can judge a cage against what your specific bird needs rather than a generic chart.</p>
    <p>The calculator uses the <a href="https://www.merckvetmanual.com/multimedia/table/minimum-and-bar-spacing-recommendations">Merck Veterinary Manual cage size and bar spacing table</a>. Choose the largest suitable cage you can, with room for your bird to spread its wings around perches and toys.</p>
    <p>If you already have a cage and are wondering whether it's a problem, the checklist below will help you spot the signs before they turn into feather damage or behavioral issues.</p>
    <?php return ob_get_clean();
}

function pz_why_important_bird_cage_size_calculator() {
    ob_start(); ?>
    <p>Birds are built to fly, climb, and move constantly. A cage that's too small restricts all three, and the effects show up in both body and behavior.</p>
    <div class="pz-why-grid">
      <div class="pz-why-item">
        <span class="pz-why-icon">🦴</span>
        <div><strong>Muscle and bone health depend on movement</strong><p>Birds confined to small cages get less exercise for their wings and legs, which can weaken muscle tone and contribute to obesity over time.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🧠</span>
        <div><strong>Cramped space drives stress behaviors</strong><p>Feather plucking, excessive screaming, and cage aggression are frequently linked to insufficient space and lack of stimulation, according to avian behavior specialists.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">📏</span>
        <div><strong>Wingspan is the real baseline</strong><p>A bird should be able to fully extend and flap both wings without touching the bars on either side. For most species that means the cage needs to be wider than the bird's wingspan, not just its body length.</p></div>
      </div>
      <div class="pz-why-item">
        <span class="pz-why-icon">🛠️</span>
        <div><strong>Bar spacing matters</strong><p>Your bird should not be able to fit its head between the bars. Check the cage's construction as well as the gap between bars.</p></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

function pz_steps_bird_cage_size_calculator() {
    return [
        ['title' => 'Identify your bird\'s species and size', 'desc' => 'A budgie, a cockatiel, and an African grey all have very different space and bar-spacing needs, so start with an accurate ID.'],
        ['title' => 'Measure wingspan, not just body length', 'desc' => 'Have your bird fully extend its wings (or check a species reference) and make sure the cage width comfortably clears that measurement.'],
        ['title' => 'Check bar spacing for the species', 'desc' => 'Use a species-specific reference for the gap between bars. For example, Merck lists 1/2 inch for budgies and cockatiels. Check that your bird cannot fit its head through the opening.'],
        ['title' => 'Prioritize width over height', 'desc' => 'Most pet birds fly horizontally, so a wide, shallow cage is usually more useful to them than a tall, narrow one.'],
        ['title' => 'Plan perch and toy placement', 'desc' => 'Leave enough open floor and flight space between perches so your bird can move and flap without constantly bumping into accessories.'],
        ['title' => 'Budget for daily out-of-cage time regardless of size', 'desc' => 'Even the best cage is a resting place, not a substitute for supervised time out in a bird-safe room every day.'],
    ];
}

function pz_tips_bird_cage_size_calculator() {
    return [
        ['Go bigger than the minimum when you can', 'Minimum dimensions are a floor, not a target. A cage one size up gives your bird more room to climb, play, and avoid territorial tension with cage mates.'],
        ['Orient the cage for horizontal flight', 'A rectangular cage that\'s wider than it is tall lets most parrot species fly short distances, which a tall, narrow "tower" cage does not allow.'],
        ['Rotate toys and perches of different textures', 'Varying perch diameter helps foot health, and rotating toys keeps a bird using the space actively instead of sitting in one spot.'],
        ['Place the cage against a wall, not in the middle of a room', 'Birds feel safer with at least one solid side, which reduces stress-related behaviors that are often mistaken for a space problem.'],
        ['Reassess when you add a second bird', 'Two birds need meaningfully more space than one, not just a second perch in the same cage, to avoid resource guarding and injury.'],
    ];
}

function pz_mistakes_bird_cage_size_calculator() {
    return [
        ['❌ Buying by price or looks instead of species needs', 'A decorative cage that looks right for your home may be badly undersized or have bar spacing unsafe for your specific bird.'],
        ['❌ Measuring only cage footprint, not usable flight space', 'Perches, dishes, and toys all eat into the open area a bird actually has to move in, so usable space is always less than the listed dimensions.'],
        ['❌ Choosing height over width', 'A tall cage looks impressive but often gives a flying bird less usable horizontal space than a shorter, wider one.'],
        ['❌ Ignoring bar spacing for small birds', 'Bar spacing sized for a parrot can let a budgie or finch squeeze its head through and get stuck or escape.'],
        ['❌ Treating cage size as the only enrichment need', 'Even a large cage without toys, foraging opportunities, and daily interaction can still leave a bird understimulated.'],
    ];
}

function pz_faq_bird_cage_size_calculator() {
    return [
        ['What size cage does a budgie need?', 'Merck lists a minimum of 20 × 20 × 30 inches with 1/2-inch bar spacing for a budgie. A larger cage gives a budgie more room to fly.'],
        ['What size cage does a cockatiel need?', 'Merck lists a minimum of 20 × 20 × 30 inches with 1/2-inch bar spacing for a cockatiel. Allow clear room for the tail and fully extended wings.'],
        ['What size cage do African greys or Amazon parrots need?', 'Merck lists a minimum of 40 × 30 × 60 inches for an African grey or Amazon parrot. Confirm suitable bar spacing for your individual bird.'],
        ['Is a taller cage or a wider cage better?', 'Wider is generally better, because most parrot species fly horizontally rather than vertically. A wide, shorter cage usually gives more usable flight space than a tall, narrow one of the same volume.'],
        ['Can two birds share one cage?', 'Only same-species or compatible pairs should share a cage, and it should be noticeably larger than what a single bird of that size would need, with two of each feeding station to avoid competition.'],
        ['How do I know if my bird\'s current cage is too small?', 'Watch for your bird\'s wings or tail brushing the bars when it moves, difficulty turning around on perches, feather damage, or increased screaming and aggression, all of which can point to insufficient space.'],
        ['Does cage size matter more than toys and enrichment?', 'Both matter. A large cage without stimulation can still leave a bird bored and stressed, while a cage that\'s genuinely too small limits even well-designed enrichment. Birds need adequate space and engagement together.'],
    ];
}

function pz_render_calc_bird_cage_size_calculator( $tool ) {
    ?>
    <div id="pz-bird-cage-calc">
        <div class="pz-int-header">
            <div class="pz-int-header-left">
                <div class="pz-int-label">Bird Cage Size Calculator</div>
                <div class="pz-int-sublabel">Compare your cage to minimum reference dimensions for one bird of the selected species group.</div>
            </div>
        </div>
        <form class="pz-int-body" id="pz-bird-cage-form">
            <div class="pz-int-grid">
                <div class="pz-int-field">
                    <label class="pz-int-label-txt" for="pz-bird-cage-species">Species group</label>
                    <select class="pz-int-select" id="pz-bird-cage-species">
                        <option value="small" data-l="20" data-w="20" data-h="30" data-spacing="0.5">Budgerigar / cockatiel / lovebird / parrotlet</option>
                        <option value="medium" data-l="36" data-w="24" data-h="48" data-spacing="0.75">Conure / poicephalus / caique / miniature macaw</option>
                        <option value="large" data-l="40" data-w="30" data-h="60" data-spacing="">African grey / Amazon / small cockatoo</option>
                        <option value="xlarge" data-l="48" data-w="36" data-h="66" data-spacing="1.5">Macaw / large cockatoo</option>
                    </select>
                </div>
                <div class="pz-int-field">
                    <label class="pz-int-label-txt" for="pz-bird-cage-unit">Units</label>
                    <select class="pz-int-select" id="pz-bird-cage-unit">
                        <option value="in">Inches</option>
                        <option value="cm">Centimeters</option>
                    </select>
                </div>
                <div class="pz-int-field">
                    <label class="pz-int-label-txt" for="pz-bird-cage-length">Cage length (longer horizontal side)</label>
                    <input class="pz-int-input" type="number" id="pz-bird-cage-length" min="0.01" step="any" inputmode="decimal" required>
                </div>
                <div class="pz-int-field">
                    <label class="pz-int-label-txt" for="pz-bird-cage-width">Cage width (shorter horizontal side)</label>
                    <input class="pz-int-input" type="number" id="pz-bird-cage-width" min="0.01" step="any" inputmode="decimal" required>
                </div>
                <div class="pz-int-field">
                    <label class="pz-int-label-txt" for="pz-bird-cage-height">Cage height</label>
                    <input class="pz-int-input" type="number" id="pz-bird-cage-height" min="0.01" step="any" inputmode="decimal" required>
                </div>
            </div>
            <button type="submit" class="pz-int-btn">Check cage dimensions</button>
            <div id="pz-bird-cage-result" role="status" aria-atomic="true"></div>
        </form>
    </div>
    <script>
    (function () {
        const form = document.getElementById('pz-bird-cage-form');
        const species = document.getElementById('pz-bird-cage-species');
        const units = document.getElementById('pz-bird-cage-unit');
        const length = document.getElementById('pz-bird-cage-length');
        const width = document.getElementById('pz-bird-cage-width');
        const height = document.getElementById('pz-bird-cage-height');
        const result = document.getElementById('pz-bird-cage-result');
        const format = new Intl.NumberFormat(undefined, { maximumFractionDigits: 2 });

        form.addEventListener('input', function () {
            result.replaceChildren();
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            const option = species.selectedOptions[0];
            const unit = units.value;
            const perInch = unit === 'cm' ? 2.54 : 1;
            const dimensions = [Math.max(length.valueAsNumber, width.valueAsNumber), Math.min(length.valueAsNumber, width.valueAsNumber), height.valueAsNumber];
            const reference = [option.dataset.l, option.dataset.w, option.dataset.h].map(value => Number(value) * perInch);
            const floorArea = dimensions[0] * dimensions[1];
            if (!dimensions.every(value => Number.isFinite(value) && value > 0) || !Number.isFinite(floorArea)) {
                result.textContent = 'Enter valid positive cage dimensions.';
                return;
            }

            const labels = ['longer horizontal side', 'shorter horizontal side', 'height'];
            const below = labels.filter((label, index) => dimensions[index] < reference[index] - 1e-6);
            const comparison = below.length ? 'Below the reference for: ' + below.join(', ') + '.' : 'All three dimensions meet the reference minimum for one bird in this group.';
            const spacing = option.dataset.spacing
                ? 'Reference bar spacing: ' + format.format(Number(option.dataset.spacing) * perInch) + ' ' + unit + '. Your bird should not be able to fit its head between the bars.'
                : 'Ask an avian veterinarian to confirm suitable bar spacing for your bird.';
            const lines = [
                'Minimum reference: ' + reference.map(value => format.format(value)).join(' × ') + ' ' + unit + '.',
                'Your cage floor area: ' + format.format(floorArea) + ' ' + unit + '².',
                comparison,
                spacing
            ];
            result.replaceChildren(...lines.map(line => {
                const paragraph = document.createElement('p');
                paragraph.textContent = line;
                return paragraph;
            }));
        });
    })();
    </script>
    <?php
}
