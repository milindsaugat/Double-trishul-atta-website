/**
 * 🔱 DOUBLE TRISHUL FOODS — RECIPES MODULE & DYNAMIC RECIPE DETAIL SYSTEM
 * Clean, Elegant & Minimalist Master Kitchen Layout
 */

const DTRecipesData = {
  'phulka': {
    id: 'phulka',
    title: 'Mastering the Double Trishul Soft Roti',
    hindiTitle: 'A softer, healthier traditional wheat flatbread that stays soft for hours.',
    categoryBadge: 'TRADITIONAL INDIAN',
    pureBadge: '100% PURE MILL',
    prepTime: '10 mins',
    cookTime: '10 mins',
    servings: '4 (makes 8-10 rotis)',
    difficulty: 'Easy Level',
    icon: 'ti ti-bread',
    image: 'https://images.unsplash.com/photo-1626074353765-517a681e40be?q=80&w=1200&auto=format&fit=crop',
    macros: { fiber: '4g', protein: '6g', calories: '120 kcal' },
    ingredientBrand: 'Double Trishul Whole Wheat Atta',
    ingredientBoxName: 'Whole Wheat Chakki Atta',
    productSubtitle: 'Pure stone-ground wheat retains the nutrient-rich wheat germ and bran, producing high hydration dough that naturally puffs without additives.',
    productLink: 'product-detail.php?product=atta',
    description: 'Learn the secret to hydration and hand-kneading that make every roti puff with ease using freshly stone-ground wheat flour. Perfect for family meals.',
    ingredients: [
      '2 cups Double Trishul Whole Wheat Atta',
      '3/4 cup lukewarm water (plus more if needed)',
      '1/2 tsp salt (optional)',
      '1 tsp pure desi ghee (or oil for resting)',
      'Extra dry flour for dusting'
    ],
    steps: [
      'Combine the Double Trishul wheat flour and salt in a wide mixing bowl.',
      'Gradually pour lukewarm water, mixing with your fingers until a rough dough forms.',
      'Knead the dough vigorously for 6–7 minutes until it becomes smooth, soft, and elastic.',
      'Coat the dough with a few drops of desi ghee or oil, cover with a damp cloth, and let it rest for 15 minutes to develop natural gluten.',
      'Divide the rested dough into 8 equal golf-ball sized portions and roll them smoothly between your palms.',
      'Dust a ball lightly with flour and roll it out with a rolling pin into an even 6-inch circle.',
      'Heat a heavy cast-iron tawa (griddle) on medium-high heat. Place the rolled roti on the hot tawa.',
      'Cook for 25 seconds until tiny bubbles appear on the surface, then flip and cook the other side for 35 seconds.',
      'Place the roti directly over an open flame using tongs to let it puff up fully like a balloon. Transfer to a container lined with a cloth and brush with pure ghee.'
    ]
  },
  'chilla': {
    id: 'chilla',
    title: 'Crispy Desi Besan Chilla',
    hindiTitle: 'Savory, protein-dense Bengal gram pancakes with fresh herbs and spices.',
    categoryBadge: 'BREAKFAST & SNACKS',
    pureBadge: '100% CHANA BESAN',
    prepTime: '10 mins',
    cookTime: '15 mins',
    servings: '4 Chillas',
    difficulty: 'Easy Level',
    icon: 'ti ti-cookie',
    image: 'https://images.unsplash.com/photo-1668236543090-82eba5ee5976?q=80&w=1200&auto=format&fit=crop',
    macros: { fiber: '6g', protein: '12g', calories: '185 kcal' },
    ingredientBrand: 'Double Trishul Pure Desi Chana Besan',
    ingredientBoxName: 'Pure Desi Chana Besan',
    productSubtitle: 'Double-sieved and milled strictly from 100% de-husked Bengal gram pulses for unmatched golden aroma and crispness.',
    productLink: 'product-detail.php?product=besan',
    description: 'A wholesome, fiber-rich traditional pancake made with micro-sieved chana dal flour, crushed ajwain, and finely diced fresh onions and tomatoes.',
    ingredients: [
      '1.5 cups Double Trishul Pure Chana Besan',
      '1 finely chopped onion & 1 green chili',
      '1 finely chopped ripe tomato & fresh coriander leaves',
      '1/2 tsp crushed ajwain (carom seeds)',
      '1/2 tsp turmeric powder & Kashmiri red chili powder',
      'Salt to taste & water for smooth flowing batter',
      'Cold-pressed mustard oil or Desi Ghee for tawa cooking'
    ],
    steps: [
      'In a mixing bowl, combine Double Trishul Besan, ajwain, turmeric, red chili powder, and salt.',
      'Gradually whisk in water until a smooth, lump-free pouring consistency is achieved.',
      'Fold in the finely chopped onions, green chilies, tomatoes, and coriander leaves. Whisk well for 2 minutes to incorporate air.',
      'Heat a cast-iron tawa on medium heat and grease lightly with a few drops of mustard oil or ghee.',
      'Pour a ladleful of batter in the center and spread gently in concentric circles to form a medium-thick disc.',
      'Drizzle a few drops of oil around the edges and cook for 2–3 minutes until the base turns golden and crisp.',
      'Flip carefully with a flat spatula and cook the reverse side for 1–2 minutes. Serve steaming hot with mint-coriander chutney.'
    ]
  },
  'dal-tadka': {
    id: 'dal-tadka',
    title: 'Dhaba Style Chana Dal Tadka',
    hindiTitle: 'Nutty, creamy unpolished Bengal gram dal tempered with aromatic spices in pure desi ghee.',
    categoryBadge: 'DALS & CURRIES',
    pureBadge: 'UNPOLISHED DAL',
    prepTime: '15 mins',
    cookTime: '25 mins',
    servings: '4 Persons',
    difficulty: 'Medium Level',
    icon: 'ti ti-soup',
    image: 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?q=80&w=1200&auto=format&fit=crop',
    macros: { fiber: '8g', protein: '14g', calories: '240 kcal' },
    ingredientBrand: 'Double Trishul Unpolished Chana Dal',
    ingredientBoxName: 'Unpolished Chana Dal',
    productSubtitle: 'Unpolished, Sortex-cleaned premium pulses free from marble powder, mineral oils, or artificial water glazing.',
    productLink: 'product-detail.php?product=chana-dal',
    description: 'Sortex-cleaned unpolished pulses retain their firm kernel texture and high bioavailable protein without chemical waxes or polishing oils.',
    ingredients: [
      '1 cup Double Trishul Unpolished Chana Dal (soaked 30 mins)',
      '1/4 cup Double Trishul Yellow Moong Dal (for rich body)',
      '3.5 cups water, 1/2 tsp turmeric powder & salt',
      '2 tbsp pure Desi Ghee & 1 tsp cumin seeds (jeera)',
      '1 finely chopped onion & 1 tbsp ginger-garlic paste',
      '2 chopped ripe tomatoes & 2 whole dried red chilies',
      '1 tsp Kashmiri red chili powder & 1/2 tsp garam masala',
      'Fresh coriander leaves & crushed kasuri methi'
    ],
    steps: [
      'Rinse the soaked Chana Dal and Moong Dal, then pressure cook with 3.5 cups water, turmeric, and salt for 4–5 whistles.',
      'Heat 2 tbsp pure desi ghee in a heavy pan. Add cumin seeds, hing, and whole dried red chilies until they crackle.',
      'Add chopped onions and saute on medium flame until golden brown. Add ginger-garlic paste and green chilies.',
      'Add chopped tomatoes, red chili powder, and garam masala. Cook until ghee separates from the masala.',
      'Pour the boiled dal into the masala pan. Mix well and simmer on low heat for 8 minutes to absorb all flavors.',
      'Garnish with crushed kasuri methi and fresh coriander. Serve hot with soft phulkas or steamed jeera rice.'
    ]
  },
  'besan-ladoo': {
    id: 'besan-ladoo',
    title: 'Authentic Danedar Besan Ladoo',
    hindiTitle: 'Traditional melt-in-mouth festival sweets slow-roasted in pure cow ghee with cardamom.',
    categoryBadge: 'SWEETS & DESSERTS',
    pureBadge: '100% MOTA BESAN',
    prepTime: '10 mins',
    cookTime: '35 mins',
    servings: '12-14 Ladoos',
    difficulty: 'Medium Level',
    icon: 'ti ti-cake',
    image: 'https://images.unsplash.com/photo-1599488615731-7e5c2823ff28?q=80&w=1200&auto=format&fit=crop',
    macros: { fiber: '3g', protein: '5g', calories: '190 kcal' },
    ingredientBrand: 'Double Trishul Coarse Mota Besan',
    ingredientBoxName: 'Danedar Mota Besan',
    productSubtitle: 'Coarsely stone-ground Bengal gram for halwai-grade crunch and aroma without sticking to the palate.',
    productLink: 'product-detail.php?product=besan',
    description: 'Festive, melt-in-mouth golden ladoos slow-roasted in pure desi ghee with fragrant green cardamom and crunchy slivered pistachios.',
    ingredients: [
      '2 cups Double Trishul Coarse Mota Besan',
      '1/2 cup + 2 tbsp pure Desi Ghee',
      '1 cup Boora / Tagar (fine sweet sugar powder)',
      '1/2 tsp freshly ground cardamom powder (elaichi)',
      '2 tbsp slivered almonds & pistachios',
      '1 tbsp milk or water sprinkle (for extra grains)'
    ],
    steps: [
      'Melt pure desi ghee in a heavy-bottomed kadai on low flame. Add Double Trishul Besan and stir continuously.',
      'Roast with patience on low heat for 25–30 minutes until the besan turns deep golden amber and releases nutty ghee.',
      'Sprinkle 1 tbsp of water over the hot besan; it will froth vigorously, creating beautiful crunchy granules.',
      'Transfer to a wide parat and let it cool until it is comfortably warm to the touch (never add sugar to hot besan).',
      'Add cardamom powder, nuts, and tagar/boora. Rub and blend thoroughly with both hands.',
      'Take lemon-sized portions and shape into smooth round ladoos. Garnish with a pistachio on top.'
    ]
  },
  'aloo-paratha': {
    id: 'aloo-paratha',
    title: 'Punjabi Masaledar Aloo Paratha',
    hindiTitle: 'Flaky, crisp whole wheat flatbreads generously stuffed with zesty spiced potatoes.',
    categoryBadge: 'ROTIS & BREADS',
    pureBadge: '100% CHAKKI ATTA',
    prepTime: '15 mins',
    cookTime: '15 mins',
    servings: '4 Parathas',
    difficulty: 'Easy Level',
    icon: 'ti ti-bread',
    image: 'https://images.unsplash.com/photo-1645177628172-a94c1f96e6db?q=80&w=1200&auto=format&fit=crop',
    macros: { fiber: '5g', protein: '7g', calories: '260 kcal' },
    ingredientBrand: 'Double Trishul Whole Wheat Atta',
    ingredientBoxName: 'Whole Wheat Chakki Atta',
    productSubtitle: 'High gluten strength stone-ground wheat flour that stretches smoothly without tearing during stuffed paratha rolling.',
    productLink: 'product-detail.php?product=atta',
    description: 'Golden, flaky parathas bursting with spiced potato filling, roasted crisp in pure desi ghee and served with fresh homemade white butter.',
    ingredients: [
      '2 cups Double Trishul Whole Wheat Atta (kneaded soft & rested)',
      '3 large boiled potatoes (cooled completely & mashed)',
      '1 green chili & 1 inch ginger finely minced',
      '1/2 tsp roasted cumin powder & 1/2 tsp amchur powder',
      '1/2 tsp red chili flakes & fresh chopped coriander',
      'Salt to taste and Desi Ghee for golden crisp frying'
    ],
    steps: [
      'In a bowl, mix cold mashed potatoes with green chili, ginger, cumin, amchur, chili flakes, and salt.',
      'Roll a medium dough ball of Double Trishul Atta into a 4-inch circle. Place a generous ball of aloo filling in the center.',
      'Pleat the edges together and seal tightly. Dust with dry flour and roll gently into a 7-inch thick paratha.',
      'Place on a medium-hot tawa. Flip when half cooked, apply desi ghee generously, and press edges with a spatula.',
      'Roast until both sides are blistered golden brown and crunchy. Serve steaming hot with homemade makhan and pickle.'
    ]
  },
  'moong-halwa': {
    id: 'moong-halwa',
    title: 'Royal Shahi Moong Dal Halwa',
    hindiTitle: 'Rich Rajasthani dessert slow-roasted in desi ghee and simmered with saffron milk.',
    categoryBadge: 'SWEETS & DESSERTS',
    pureBadge: 'UNPOLISHED MOONG',
    prepTime: '20 mins',
    cookTime: '30 mins',
    servings: '5 Servings',
    difficulty: 'Advanced Level',
    icon: 'ti ti-soup',
    image: 'https://images.unsplash.com/photo-1599488615731-7e5c2823ff28?q=80&w=1200&auto=format&fit=crop',
    macros: { fiber: '4g', protein: '8g', calories: '310 kcal' },
    ingredientBrand: 'Double Trishul Yellow Moong Dal',
    ingredientBoxName: 'Unpolished Yellow Moong Dal',
    productSubtitle: 'Cleaned through optical color sorters to ensure zero stones, dirt or chemical polish for pure royal aroma.',
    productLink: 'product-detail.php?product=moong-dal',
    description: 'A winter celebration delicacy slow-roasted in desi ghee and infused with aromatic saffron milk.',
    ingredients: [
      '1 cup Double Trishul Yellow Moong Dal (soaked 3 hrs & coarsely ground)',
      '3/4 cup pure Desi Ghee',
      '1 cup warm whole milk + 1 cup warm water',
      '3/4 cup sugar & 1/4 tsp saffron strands soaked in warm milk',
      '1/2 tsp cardamom powder & fried cashews and almonds'
    ],
    steps: [
      'Melt desi ghee in a heavy pan. Add coarsely ground Moong Dal paste and roast continuously on low heat for 25 minutes.',
      'When the dal paste turns aromatic golden and ghee starts releasing from the edges, it is properly roasted.',
      'Carefully pour warm milk and warm water while stirring briskly to ensure no lumps form.',
      'Cook until the liquid is absorbed. Add sugar and saffron milk. The halwa will loosen; keep cooking until glossy ghee separates.',
      'Stir in cardamom powder and fried nuts. Serve warm for royal festival celebrations!'
    ]
  }
};

/**
 * RECIPES CATALOG PAGE HANDLERS (RECIPES.PHP)
 */
function initRecipesPage() {
  const filterBtns = document.querySelectorAll('.dt-recipe-filter');
  const recipeCards = document.querySelectorAll('.dt-recipe-item');

  if (!filterBtns.length || !recipeCards.length) return;

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active', 'dt-badge-red'));
      btn.classList.add('active', 'dt-badge-red');

      const targetCategory = btn.getAttribute('data-category');

      recipeCards.forEach(card => {
        const cardCategory = card.getAttribute('data-category');
        if (targetCategory === 'all' || cardCategory === targetCategory) {
          card.style.display = 'block';
        } else {
          card.style.display = 'none';
        }
      });
    });
  });
}

/**
 * DYNAMIC RECIPE DETAIL PAGE PARSER (RECIPE-DETAIL.PHP)
 * Matches the exact minimal, clean reference structure
 */
function initRecipeDetailPage() {
  const urlParams = new URLSearchParams(window.location.search);
  const recipeId = urlParams.get('recipe') || 'phulka';
  const recipe = DTRecipesData[recipeId] || DTRecipesData['phulka'];

  // DOM Elements
  const catBadge = document.getElementById('recipe-cat-badge');
  const pureBadge = document.getElementById('recipe-pure-badge');
  const mainTitle = document.getElementById('recipe-title');
  const tagline = document.getElementById('recipe-tagline');
  const desc = document.getElementById('recipe-desc');
  const heroImg = document.getElementById('recipe-hero-img');
  
  const macroFiber = document.getElementById('macro-fiber');
  const macroProtein = document.getElementById('macro-protein');
  const macroCalories = document.getElementById('macro-calories');

  const metaPrep = document.getElementById('meta-prep-time');
  const metaCook = document.getElementById('meta-cook-time');
  const metaServings = document.getElementById('meta-servings');
  const metaDifficulty = document.getElementById('meta-difficulty');

  const ingredientsList = document.getElementById('recipe-ingredients-list');
  const stepsContainer = document.getElementById('recipe-steps-container');

  // Populate Hero Information
  if (catBadge) catBadge.textContent = recipe.categoryBadge || 'TRADITIONAL RECIPE';
  if (pureBadge) pureBadge.textContent = recipe.pureBadge || '100% PURE MILL';
  if (mainTitle) mainTitle.textContent = recipe.title;
  if (tagline) tagline.textContent = recipe.hindiTitle;
  if (desc) desc.textContent = recipe.description;

  if (heroImg && recipe.image) {
    heroImg.src = recipe.image;
    heroImg.alt = `${recipe.title} — Double Trishul Foods`;
  }

  // Populate Macros
  if (macroFiber) macroFiber.textContent = recipe.macros?.fiber || '4g';
  if (macroProtein) macroProtein.textContent = recipe.macros?.protein || '6g';
  if (macroCalories) macroCalories.textContent = recipe.macros?.calories || '120 kcal';

  // Populate Cooking Meta Strip
  if (metaPrep) metaPrep.textContent = recipe.prepTime || '10 mins';
  if (metaCook) metaCook.textContent = recipe.cookTime || '10 mins';
  if (metaServings) metaServings.textContent = recipe.servings || '4 Servings';
  if (metaDifficulty) metaDifficulty.textContent = recipe.difficulty || 'Easy Level';

  // Populate Ingredients (Clean minimal list items)
  if (ingredientsList && recipe.ingredients) {
    ingredientsList.innerHTML = '';
    recipe.ingredients.forEach((ing) => {
      const li = document.createElement('li');
      li.className = 'd-flex align-items-center gap-3 p-3 rounded-3 bg-light border';
      li.style.borderColor = '#ECE4D8';
      li.innerHTML = `
        <span class="dt-ing-dot"></span>
        <span class="text-dark small fw-medium" style="font-size: 0.95rem; line-height: 1.5;">${ing}</span>
      `;
      ingredientsList.appendChild(li);
    });
  }

  // Populate Cooking Steps (Clean numbered circles + instructions)
  if (stepsContainer && recipe.steps) {
    stepsContainer.innerHTML = '';
    recipe.steps.forEach((stepText, index) => {
      const stepRow = document.createElement('div');
      stepRow.className = 'd-flex align-items-start gap-3 pb-3 border-bottom';
      stepRow.style.borderColor = '#F0EAE1';
      stepRow.innerHTML = `
        <div class="dt-step-num-circle">${index + 1}</div>
        <div class="text-dark small pt-1" style="font-size: 0.95rem; line-height: 1.75;">
          ${stepText}
        </div>
      `;
      stepsContainer.appendChild(stepRow);
    });
  }
}

document.addEventListener('DOMContentLoaded', () => {
  if (document.getElementById('recipe-catalog') && window.DTIsStaticHtmlPrototype) {
    initRecipesPage();
  }
  if (document.getElementById('recipe-title') && window.DTIsStaticHtmlPrototype) {
    initRecipeDetailPage();
  }
});
