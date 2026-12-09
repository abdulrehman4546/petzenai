<?php
/** Practical pet ownership guides, keyed by their existing public URL slugs. */
$avmaCat = ['AVMA: Selecting a pet cat', 'https://avma.org/resources/pet-owners/petcare/selecting-pet-cat'];
$avmaOwner = ['AVMA: Responsible pet ownership', 'https://ebusiness.avma.org/files/productdownloads/Responsible-Pet-Ownership-EnglishColor.pdf'];
$aspcaPlan = ['ASPCA: Making a plan for your pet', 'https://www.aspca.org/pet-care/pet-planning/making-plan-your-pet'];
$aspcaDisaster = ['ASPCA: Disaster preparedness', 'https://www.aspca.org/pet-care/general-pet-care/disaster-preparedness'];
$catGarden = ['Cats Protection: Garden and outdoor safety', 'https://www.cats.org.uk/help-and-advice/caring-for-your-cat/home-and-environment/garden-and-outdoors'];
$catPlay = ['Cats Protection: Cats and play', 'https://www.cats.org.uk/help-and-advice/cat-behaviour/cats-and-play'];
return [
    'pet-cost-calculator' => [
        'intro' => 'Build an annual budget from your own prices. See the recurring total separately from setup costs and the money you want to keep in reserve.',
        'sections' => [
            ['Separate spending from savings', 'Food, litter, grooming and routine care are spending. An emergency reserve is a savings target. Keep these totals separate so you can see how much a normal year costs and how much cash you want available if something changes.'],
            ['Convert irregular costs to one year', 'Add the expected yearly cost of exams, training, registration, and planned boarding. If a groom costs 55 and you expect four visits, enter 220 in annual expenses. If you pay a policy monthly, put the premium in monthly costs and track its deductible in your reserve plan.'],
            ['Work through a first-year example', 'With 75 in monthly costs, 300 in annual expenses, and 200 for setup, recurring expenses are 1,200 and first-year spending is 1,400. Add a 500 reserve goal and the amount you would plan to have available in year one is 1,900. These are sample inputs, not price estimates.'],
        ],
        'sources' => [$avmaOwner, $avmaCat],
    ],
    'pet-proof-home-guide' => [
        'intro' => 'Inspect the home from your pet’s height and reach. A kitten can climb onto a counter, and a rabbit can reach cords under furniture.',
        'sections' => [
            ['Kitchen and utility room', 'Close cleaning products, medications and trash behind a door your pet cannot open. Put away food wrappers and packaging ties after unpacking groceries. Check that washer and dryer drums are empty before closing them.'],
            ['Living areas and bedrooms', 'Route cords out of reach and pick up hair ties, needles, thread, batteries and loose craft pieces. Anchor tall climbing furniture and close gaps behind appliances. Watch which furniture your pet uses as a route to higher surfaces.'],
            ['Doors, windows and guests', 'Check screens for loose edges and agree on a place for pets to wait while exterior doors are open. Tell visitors who is responsible for the pet when deliveries arrive. After rearranging a room, repeat the walk-through before leaving the pet alone there.'],
        ],
        'sources' => [
            ['ASPCA: General cat care', 'https://www.aspca.org/pet-care/cat-care/general-cat-care'],
            ['ASPCA: General dog care', 'https://www.aspca.org/pet-care/dog-care/general-dog-care'],
        ],
    ],
    'indoor-vs-outdoor-pet-guide' => [
        'intro' => 'Choose outdoor access based on the animal and its surroundings. For cats, an enclosed outdoor space can add stimulation while limiting road and escape exposure.',
        'sections' => [
            ['Compare the risks you can see', 'Walk the perimeter at the time your pet would be outside. Check for traffic, roaming animals, damaged fencing, garden chemicals, and sheltered places where the pet could hide. Recheck after storms or yard work.'],
            ['Make indoor space usable', 'Give cats places to climb, scratch, hide and watch the room. Spread food, water and litter resources so another cat cannot block them all from a single hallway. Give dogs a predictable walking and sniffing routine even when they have yard access.'],
            ['Trial supervised access', 'Try a secure enclosure or short supervised outings for a pet comfortable with them. Let the pet return inside, and stop if it freezes, hides, or repeatedly tries to escape. Discuss identification and local parasite risks with your veterinary team.'],
        ],
        'sources' => [$avmaCat, $catGarden],
    ],
    'pet-emergency-kit-guide' => [
        'intro' => 'Pack a portable pet kit and make a written plan for where to go. An emergency kit works best when another person can find and use it.',
        'sections' => [
            ['Put transport near your exit route', 'Label a secure carrier for each pet. Keep leashes, harnesses, towels and a flashlight where you can reach them without searching. Practise getting each pet into its carrier during a calm day.'],
            ['Store supplies and records together', 'Include food, water, bowls, waste supplies, a photo with your pet, identification details and a waterproof copy of care instructions. Ask your vet how to store and rotate medication you need to take with you. Set a periodic reminder to check expirations.'],
            ['Choose two destinations and a backup person', 'Confirm which friends, boarding facilities or shelters can take your species. Give a trusted person written feeding instructions and a way to reach you and your veterinary clinic. Update the plan any time you move or add a pet.'],
        ],
        'sources' => [$aspcaDisaster, $aspcaPlan],
    ],
    'children-and-pets-guide' => [
        'intro' => 'Give children clear jobs and pets a reliable way to leave. An adult manages the interaction and steps in before either becomes overwhelmed.',
        'sections' => [
            ['Set up a protected retreat', 'Pick a bed, room or elevated resting spot the child cannot enter. Show children where they can watch from a distance while the pet eats, sleeps, or uses the litter tray. Use a gate or closed door when an adult cannot actively supervise.'],
            ['Practice inviting, pausing and stopping', 'Have a child quietly wait for the pet to approach. Start with a brief touch on an area the animal usually accepts, then pause. If the animal turns away, freezes, growls or moves off, end the interaction and give it room.'],
            ['Choose activities that avoid grabbing', 'An adult can help a child set out a puzzle feeder or use a wand toy at a distance under supervision. Keep faces away from animals’ faces and assign adults all handling that involves pain, restraint or medication.'],
        ],
        'sources' => [
            ['Cats Protection: Cats and children', 'https://www.cats.org.uk/help-and-advice/caring-for-your-cat/cats-and-your-family/cats-and-children'],
            $avmaCat,
        ],
    ],
    'pet-water-safety-guide' => [
        'intro' => 'Plan how your pet will get out of the water before going near a pool, river, or shoreline. Even strong swimmers can struggle with currents or steep banks.',
        'sections' => [
            ['Inspect entry and exit points', 'Check the ramp or stairs from water level and show your dog an easy exit from shallow water. Avoid steep banks, strong currents, water-quality warnings, and places where you cannot safely supervise.'],
            ['Pack for short sessions', 'Carry fresh drinking water, a leash, and a properly fitted canine flotation vest for boating. Let the dog choose whether to enter and stop for a break before it tires. Keep cats and small pets away from open or unfenced water.'],
            ['Block access when no one is watching', 'Use a physical barrier at home and keep its gate latched. After outings, check paws and coat for debris. Seek urgent veterinary advice if your pet is coughing, struggling to breathe, or acting unusually after a water incident.'],
        ],
        'sources' => [
            ['ASPCA: Hot weather safety tips', 'https://www.aspca.org/pet-care/general-pet-care/hot-weather-safety-tips'],
            ['ASPCA: Travel safety tips', 'https://www.aspca.org/pet-care/general-pet-care/travel-safety-tips'],
        ],
    ],
    'apartment-pets-guide' => [
        'intro' => 'Compare pets against your actual lease, daily schedule and space. Adult temperament, care needs and building access matter more than size alone.',
        'sections' => [
            ['Check the building before choosing', 'Ask for written pet rules, expected fees and any limits on species or number. Walk the route to a toilet area at night and note stairs, elevators and shared hallways. Confirm where an enclosure can fit without blocking an exit.'],
            ['Test a weekday schedule', 'Write down when someone can feed, clean, exercise and check on the pet. Include long work shifts, vacations and noisy periods. Ask a shelter or foster carer how a specific adult animal copes with neighbors, elevators and being alone.'],
            ['Budget space for equipment and retreat', 'Draw the layout with a rest area, litter or toileting space, enrichment and room to clean. For birds and small animals, price an appropriate enclosure first. Ask a nearby vet whether they care for the species before committing.'],
        ],
        'sources' => [
            ['ASPCA: Tips for renters with pets', 'https://www.aspca.org/improving-laws-animals/public-policy/housing/tips-renters'],
            $avmaCat,
        ],
    ],
    'pet-enrichment-guide' => [
        'intro' => 'Pick one activity that gives your pet a natural behavior to practise, then keep it if the animal chooses to return to it.',
        'sections' => [
            ['Start with one easy activity', 'Give a food-motivated dog a simple scent search using part of its regular meal. For a cat that likes motion, try a short supervised wand-toy game using pauses and a chance to catch the toy. Put strings away after play.'],
            ['Adjust for the individual', 'Lower the height or reduce the distance if the pet moves stiffly or tires quickly. Provide a predictable retreat and several resting spots for animals that share rooms. Match toys to species and size, and discard loose pieces.'],
            ['Use a repeat-or-replace rule', 'Watch whether the pet starts to engage voluntarily and returns after a break. If it immediately gives up, make the activity easier. Rotate one item at a time so you can tell which changes actually helped.'],
        ],
        'sources' => [
            ['ASPCA: At-home enrichment ideas', 'https://www.aspca.org/news/home-tips-keeping-your-pets-busy-and-engaged'],
            $catPlay,
        ],
    ],
    'pet-birthday-ideas-guide' => [
        'intro' => 'Plan around what your pet already enjoys. A quiet walk, a new hiding box or a short game can be a better celebration than a crowded party.',
        'sections' => [
            ['Pick a favorite routine and build on it', 'Give a sniff-loving dog time to explore a familiar route. Give a playful cat a new cardboard hideout and a short wand game. For a pet that dislikes changes, keep visitors and decorations to a minimum.'],
            ['Make treats part of the existing diet', 'Use a small amount of a familiar, appropriate treat or part of the regular meal. Keep shared desserts, wrappers and decorations out of reach. A pet on a special diet can celebrate with an activity instead of a new food.'],
            ['Set a finish cue and a quiet retreat', 'Choose a room where the animal can leave the activity. Ask guests to pause after each interaction and let the pet approach again. Remove ribbons, balloons, and damaged toy pieces once the activity ends.'],
        ],
        'sources' => [
            ['ASPCA: At-home enrichment ideas', 'https://www.aspca.org/news/home-tips-keeping-your-pets-busy-and-engaged'],
            $catPlay,
        ],
    ],
    'pet-boarding-guide' => [
        'intro' => 'Compare boarding and a sitter by the care your pet needs on the hardest day of the trip, including nights and emergencies.',
        'sections' => [
            ['Compare the environments', 'A sitter can preserve routines at home if the visit frequency meets the pet’s needs. A boarding facility may suit a pet that needs a more frequent staff presence. Ask who is on site overnight and how a facility handles separation between unfamiliar animals.'],
            ['Do a trial and ask scenario questions', 'Have the sitter complete a practice visit, or arrange a short boarding trial when possible. Ask what happens if the pet refuses food, escapes, or needs a clinic after hours. If a pet takes medication, confirm who will administer it and how it will be recorded.'],
            ['Write a handover with backups', 'List usual food, toilet or litter routine, ID and carrier location, and primary and after-hours vet details. Agree on who can act on your behalf if you cannot be reached, and leave a backup phone number and pickup plan.'],
        ],
        'sources' => [
            ['ASPCA: Pet sitter safety', 'https://www.aspca.org/news/pet-sitter-safety-what-know-you-go'],
            ['AVMA: Arranging care while you are away', 'https://avma.org/resources/pet-owners/emergencycare/whos-charge-your-animals-care-while-youre-away'],
        ],
    ],
    'how-to-find-good-vet' => [
        'intro' => 'Compare two local clinics using the kinds of appointments your pet will actually need. Decide who handles routine visits and what you will do after hours.',
        'sections' => [
            ['Make a shortlist for your species', 'Confirm that the practice routinely sees your pet’s species and is taking new patients. Ask how far ahead wellness visits book, which services are referred, and where the clinic sends after-hours cases.'],
            ['Ask about a sample first visit', 'Describe a routine exam and ask what the visit includes, whether an estimate is provided before tests, and how results are communicated. A clinic should be able to explain who follows up and how you can request the medical record.'],
            ['Evaluate the first appointment', 'Bring your notes and observe how the team handles your pet and answers questions. Keep the emergency contact and referral address in your phone. Use communication, access, and fit for your animal to decide whether to return.'],
        ],
        'sources' => [
            ['AVMA: Choosing a veterinarian', 'https://ebusiness.avma.org/files/productdownloads/choosing_vet_brochure.pdf'],
            $avmaOwner,
        ],
    ],
    'pet-dna-test-guide' => [
        'intro' => 'Decide what question you want a test to answer. Breed ancestry, a report of inherited variants and a veterinary diagnosis answer different questions.',
        'sections' => [
            ['Compare claims before buying', 'Read the test’s sample report. Note which species and markers it covers, how the laboratory explains uncertain results, and whether you can download the report to share with your veterinarian. Smaller ancestry percentages are especially dependent on the provider’s reference set.'],
            ['Separate an inherited risk from an illness', 'A reported variant may affect risk, but the meaning depends on the variant, the animal and the test. If your pet already has symptoms or a strong family history, take those details to your vet and ask whether a clinical test is appropriate.'],
            ['Have a plan for the result', 'Save the report with the test date and laboratory name. Ask which finding, if any, changes care today and which calls for confirmation first. Before sending a sample, check the laboratory’s policies for storing the sample and sharing results.'],
        ],
        'sources' => [
            ['UC Davis Veterinary Genetics Laboratory: Canine genetic testing', 'https://vgl.ucdavis.edu/dna-tests/dog'],
            ['UC Davis Veterinary Genetics Laboratory: Feline genetic testing', 'https://vgl.ucdavis.edu/dna-tests/cat'],
        ],
    ],
];
