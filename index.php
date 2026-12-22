<?php
require_once __DIR__ . '/config/app.php';
$db = getDB();
$featured     = $db->query("SELECT id,title,image,cuisine,difficulty,prep_minutes,cook_minutes,base_servings,is_vegetarian FROM recipes ORDER BY RAND() LIMIT 6")->fetchAll();
$worldPicks   = $db->query("SELECT id,title,image,cuisine,COALESCE(NULLIF(TRIM(country), ''), 'International') AS country,meal_type,difficulty,prep_minutes,cook_minutes,is_vegetarian FROM recipes WHERE is_world = 1 ORDER BY RAND() LIMIT 8")->fetchAll();
$worldCount   = (int)$db->query("SELECT COUNT(*) FROM recipes WHERE is_world = 1")->fetchColumn();
$stats        = $db->query("SELECT COUNT(*) AS recipes, COUNT(DISTINCT state) AS states, COUNT(DISTINCT cuisine) AS cuisines FROM recipes")->fetch();
$pageTitle    = 'CookMate – Your Smart Kitchen Companion';
$pageDescription = 'Discover authentic Indian recipes and world-famous dishes, pantry matching, smart budget cooking, step-by-step cooking mode, and grocery planning with CookMate.';

$features = [
  ['icon'=>'bi-globe-europe-africa','title'=>'World Kitchen',       'desc'=>'49 world-famous dishes from 25 countries.',       'url'=>BASE_URL.'/pages/world-kitchen.php', 'accent'=>'fc-sky'],
  ['icon'=>'bi-recycle',         'title'=>'Leftover Remix',        'desc'=>'3 fresh ideas for whatever is left over.',        'url'=>BASE_URL.'/pages/leftover-remix.php', 'accent'=>'fc-mint'],
  ['icon'=>'bi-box-seam',        'title'=>'Tiffin Planner',        'desc'=>'Plan packed lunches, get a reminder at night.',   'url'=>BASE_URL.'/pages/tiffin-planner.php', 'accent'=>'fc-butter'],
  ['icon'=>'bi-moon-stars',      'title'=>'Festival & Fasting',    'desc'=>'Navratri, Ekadashi, Jain and festival dishes.',   'url'=>BASE_URL.'/pages/festival.php', 'accent'=>'fc-peach'],
  ['icon'=>'bi-people',          'title'=>'Family Profiles',       'desc'=>'Allergy and dislike warnings for everyone.',      'url'=>BASE_URL.'/pages/family.php', 'accent'=>'fc-lavender'],
  ['icon'=>'bi-basket',          'title'=>"What's in My Kitchen?", 'desc'=>'Match ingredients you have to recipes.',       'url'=>BASE_URL.'/pages/pantry.php',            'accent'=>'fc-mint'],
  ['icon'=>'bi-play-circle',     'title'=>'Cooking Mode',          'desc'=>'Step-by-step guided cooking with timers.',     'url'=>BASE_URL.'/pages/cooking-mode.php',      'accent'=>'fc-sky'],
  ['icon'=>'bi-calendar-x',      'title'=>'Food Expiry Alert',     'desc'=>'Track dates, use items before they expire.',  'url'=>BASE_URL.'/pages/expiry-alert.php',      'accent'=>'fc-butter'],
  ['icon'=>'bi-people',          'title'=>'Portion Calculator',    'desc'=>'Scale any recipe instantly for your family.',  'url'=>BASE_URL.'/pages/portion-calculator.php','accent'=>'fc-peach'],
  ['icon'=>'bi-cart-check',      'title'=>'Grocery List',          'desc'=>'Auto-generate and share your shopping list.', 'url'=>BASE_URL.'/pages/grocery-list.php',      'accent'=>'fc-lavender'],
  ['icon'=>'bi-calendar-week',   'title'=>'Weekly Meal Planner',   'desc'=>'Plan 7 days of meals and export groceries.',  'url'=>BASE_URL.'/pages/meal-planner.php',      'accent'=>'fc-mint'],
  ['icon'=>'bi-sliders',         'title'=>'Customize Taste',       'desc'=>'Adjust spice, oil, sweetness to your liking.','url'=>BASE_URL.'/pages/customize-taste.php',   'accent'=>'fc-mint'],
  ['icon'=>'bi-exclamation-triangle','title'=>'Cooking SOS',       'desc'=>'Fix kitchen disasters in seconds.',           'url'=>BASE_URL.'/pages/cooking-sos.php',       'accent'=>'fc-blush'],
  ['icon'=>'bi-book-half',       'title'=>'Regional Stories',      'desc'=>'History & culture behind every dish.',        'url'=>BASE_URL.'/pages/regional-stories.php',  'accent'=>'fc-butter'],
  ['icon'=>'bi-bar-chart-steps', 'title'=>'Difficulty Levels',     'desc'=>'Find recipes matched to your skill level.',   'url'=>BASE_URL.'/pages/difficulty.php',        'accent'=>'fc-sky'],
  ['icon'=>'bi-piggy-bank',      'title'=>'Budget Cooking',        'desc'=>'Delicious meals within your budget.',         'url'=>BASE_URL.'/pages/budget-cooking.php',    'accent'=>'fc-peach'],
];
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/includes/head.php'; ?>
<body>
<?php include __DIR__ . '/includes/navbar.php'; ?>
<main>

  <!-- ===== Hero ===== -->
  <section class="hero-section">
    <div class="container py-5">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 hero-content animate-fade-up">
          <p class="hero-eyebrow">A fresh take on everyday cooking</p>
          <h1 class="hero-title mb-3">Make everyday cooking<br><span class="accent-word">feel inspiring.</span></h1>
          <p class="hero-subtitle mb-4">Find a new favorite, use what you already have, and make meal planning feel simple.</p>
          <form class="hero-search d-flex mb-4" action="<?= BASE_URL ?>/pages/search.php" method="GET">
            <input type="text" class="form-control" name="q" placeholder="Search recipes, ingredients, cuisines…" aria-label="Search recipes">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
          </form>
          <div class="d-flex gap-3 flex-wrap mb-4">
            <a href="<?= BASE_URL ?>/pages/pantry.php"       class="btn btn-outline-primary btn-sm"><i class="bi bi-basket me-1"></i>Match My Pantry</a>
            <a href="<?= BASE_URL ?>/pages/budget-cooking.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-piggy-bank me-1"></i>Budget Cooking</a>
            <a href="<?= BASE_URL ?>/pages/recipes.php"      class="btn btn-outline-primary btn-sm"><i class="bi bi-journal-richtext me-1"></i>All Recipes</a>
          </div>
          <div class="d-flex flex-wrap gap-4 pt-2 border-top" style="border-color:var(--border)!important">
            <div><div class="fw-bold fs-5 text-forest"><?= (int)($stats['recipes'] ?? 68) ?></div><small class="text-muted">Authentic Recipes</small></div>
            <div><div class="fw-bold fs-5 text-forest"><?= (int)($stats['states'] ?? 10) ?>+</div><small class="text-muted">Indian States</small></div>
            <div><div class="fw-bold fs-5 text-forest">10</div><small class="text-muted">Kitchen Tools</small></div>
            <div><div class="fw-bold fs-5 text-success" id="heroFoodSaved">₹<?= number_format((float)($_SESSION['food_saved_inr'] ?? 0), 0) ?></div><small class="text-muted">Food Saved</small></div>
          </div>
        </div>
        <div class="col-lg-6 d-none d-lg-block">
          <div class="hero-image-wrapper">
            <img src="<?= e(homepage_hero_image_url()) ?>"
                 onerror="this.src='<?= BASE_URL ?>/assets/images/hero/hero-placeholder.svg'"
                 alt="Delicious spread of Indian food" loading="eager">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Daily helpers: nudge + What's for dinner ===== -->
  <section class="py-4" style="background:var(--bg)">
    <div class="container">
      <div id="nudgeCard" class="d-none mb-3"></div>
      <div class="cm-dinner-hero">
        <div>
          <h2 class="mb-1">Can't decide what to cook?</h2>
          <p class="mb-0">One tap. We check your pantry, expiring food and family needs, then pick tonight's dinner.</p>
        </div>
        <button type="button" class="btn btn-accent btn-lg cm-dinner-btn" id="dinnerBtn"><i class="bi bi-stars me-2"></i>What's for dinner?</button>
      </div>
      <div class="row g-3 mt-1">
        <div class="col-6 col-md-3"><a class="cm-quick-link" href="<?= BASE_URL ?>/pages/leftover-remix.php"><span>♻️</span>Leftover Remix</a></div>
        <div class="col-6 col-md-3"><a class="cm-quick-link" href="<?= BASE_URL ?>/pages/tiffin-planner.php"><span>🍱</span>Tiffin Planner</a></div>
        <div class="col-6 col-md-3"><a class="cm-quick-link" href="<?= BASE_URL ?>/pages/festival.php"><span>🪔</span>Festival &amp; Fasting</a></div>
        <div class="col-6 col-md-3"><a class="cm-quick-link" href="<?= BASE_URL ?>/pages/family.php"><span>👨‍👩‍👧</span>Family Profiles</a></div>
      </div>
    </div>
  </section>

  <!-- Dinner modal -->
  <div class="modal fade" id="dinnerModal" tabindex="-1" aria-labelledby="dinnerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:var(--radius-xl);overflow:hidden">
      <div id="dinnerBody" class="p-4 text-center"><div class="spinner-border text-success"></div></div>
    </div></div>
  </div>

  <!-- ===== Kitchen Rescue: Cook This Tonight ===== -->
  <section class="py-4" style="background:var(--bg)">
    <div class="container">
      <div class="card p-4 border-0 shadow-sm" id="rescueCard" style="background:linear-gradient(120deg, var(--mint) 0%, var(--surface) 70%);border:1px solid var(--border)!important">
        <div class="row align-items-center g-3">
          <div class="col-lg-8">
            <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
              <span class="badge bg-forest text-white"><i class="bi bi-stars me-1"></i>Cook This Tonight</span>
              <span class="badge bg-butter text-dark" id="rescueScoreBadge">Kitchen Rescue Score</span>
              <span class="badge bg-white text-success border"><i class="bi bi-piggy-bank me-1"></i>Food saved: <strong id="foodSavedCounter">₹<?= number_format((float)($_SESSION['food_saved_inr'] ?? 0), 0) ?></strong></span>
            </div>
            <h4 class="fw-bold mb-1" id="rescueTitle">Finding your best dish for tonight…</h4>
            <p class="text-muted mb-2" id="rescueSummary">Combining your pantry, expiring items, missing cost, and taste preferences.</p>
            <div class="d-flex flex-wrap gap-2" id="rescueActions"></div>
          </div>
          <div class="col-lg-4 d-none d-lg-block text-end" id="rescueThumbWrap"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 10 Features ===== -->
  <section class="py-5" style="background:var(--surface)">
    <div class="container py-3">
      <div class="text-center mb-5">
        <div class="section-divider mx-auto"></div>
        <h2 class="section-heading">10 Smart Cooking Features</h2>
        <p class="section-subtitle">Everything you need to cook smarter, eat better and waste less.</p>
      </div>
      <div class="row g-3">
        <?php foreach ($features as $f): ?>
        <div class="col-6 col-md-4 col-lg-3 col-xl-2-custom">
          <a href="<?= $f['url'] ?>" class="feature-card h-100 text-decoration-none">
            <div class="feature-icon <?= $f['accent'] ?>"><i class="bi <?= $f['icon'] ?>" style="color:var(--sage-dark)"></i></div>
            <h5><?= e($f['title']) ?></h5>
            <p><?= e($f['desc']) ?></p>
            <span class="feature-arrow d-block mt-2" style="color:var(--coral)"><i class="bi bi-arrow-right"></i></span>
          </a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ===== Featured Recipes ===== -->
  <section class="py-5" style="background:var(--bg)">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
          <div class="section-divider"></div>
          <h2 class="section-heading mb-0">Featured Recipes</h2>
        </div>
        <a href="<?= BASE_URL ?>/pages/recipes.php" class="btn btn-outline-primary btn-sm">View All <i class="bi bi-arrow-right ms-1"></i></a>
      </div>
      <div class="row g-4">
        <?php foreach ($featured as $r): ?>
        <div class="col-sm-6 col-md-4">
          <a href="<?= BASE_URL ?>/pages/recipe-details.php?id=<?= $r['id'] ?>" class="text-decoration-none">
            <div class="card recipe-card h-100">
              <?= recipe_img_tag($r, 'card-img-top') ?>
              <div class="card-body">
                <div class="d-flex gap-2 mb-2 flex-wrap">
                  <span class="badge badge-difficulty-<?= strtolower($r['difficulty']) ?>"><?= e($r['difficulty']) ?></span>
                  <span class="badge <?= $r['is_vegetarian'] ? 'badge-veg' : 'badge-nonveg' ?>"><?= $r['is_vegetarian'] ? '🟢 Veg' : '🔴 Non-Veg' ?></span>
                </div>
                <h6 class="recipe-title"><?= e($r['title']) ?></h6>
                <div class="recipe-meta">
                  <span><i class="bi bi-clock"></i> <?= ($r['prep_minutes']+$r['cook_minutes']) ?> min</span>
                  <span><i class="bi bi-geo-alt"></i> <?= e($r['cuisine']) ?></span>
                  <span><i class="bi bi-people"></i> <?= $r['base_servings'] ?></span>
                </div>
              </div>
            </div>
          </a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ===== World Kitchen ===== -->
  <section class="py-5" style="background:var(--surface)">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
          <h2 class="section-heading mb-1">🌍 World Kitchen</h2>
          <p class="text-muted mb-0"><?= $worldCount ?> world-famous dishes: pizza, sushi, tacos, croissants and more.</p>
        </div>
        <a href="<?= BASE_URL ?>/pages/world-kitchen.php" class="btn btn-forest">Explore all <i class="bi bi-arrow-right ms-1"></i></a>
      </div>
      <div class="row g-4">
        <?php foreach ($worldPicks as $r): ?>
        <div class="col-6 col-md-3">
          <a href="<?= BASE_URL ?>/pages/recipe-details.php?id=<?= (int)$r['id'] ?>" class="text-decoration-none">
            <div class="card recipe-card h-100">
              <?= recipe_img_tag($r, 'card-img-top') ?>
              <div class="card-body">
                <h6 class="recipe-title mb-1"><?= e($r['title']) ?></h6>
                <div class="recipe-meta"><span><?= cmCountryInfo($r['country'])[1] ?> <?= e($r['country']) ?></span></div>
              </div>
            </div>
          </a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ===== Browse by Cuisine ===== -->
  <section class="py-5" style="background:var(--mint)">
    <div class="container">
      <div class="text-center mb-4">
        <div class="section-divider mx-auto"></div>
        <h2 class="section-heading">Browse by Cuisine</h2>
        <p class="section-subtitle">Explore the diverse flavours of India</p>
      </div>
      <div class="d-flex flex-wrap gap-2 justify-content-center">
        <?php
        $cuisines = ['North Indian','South Indian','Gujarati','Rajasthani','Maharashtrian','Bengali','Kerala','Goan','Bihari','Street food'];
        foreach ($cuisines as $c): ?>
        <a href="<?= BASE_URL ?>/pages/search.php?cuisine=<?= urlencode($c) ?>" class="btn btn-sm rounded-pill px-3" style="background:var(--surface);border:2px solid var(--border);color:var(--sage-dark);font-weight:700">
          <?= e($c) ?>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
  const BASE = '<?= BASE_URL ?>';
  const CSRF = '<?= e(csrfToken()) ?>';
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const syncSaved = total => {
    const label = '₹' + Math.round(Number(total) || 0);
    const c1 = document.getElementById('foodSavedCounter');
    const c2 = document.getElementById('heroFoodSaved');
    if (c1) c1.textContent = label;
    if (c2) c2.textContent = label;
  };
  fetch(`${BASE}/api/rescue.php`)
    .then(r => r.json())
    .then(data => {
      syncSaved(data.food_saved_total || 0);
      const pick = data.top_pick;
      if (!pick) return;
      document.getElementById('rescueScoreBadge').textContent = `Rescue Score: ${pick.rescue_score}`;
      document.getElementById('rescueTitle').innerHTML = `<a href="${BASE}/pages/recipe-details.php?id=${pick.id}" class="text-decoration-none">${esc(pick.title)}</a>`;
      document.getElementById('rescueSummary').textContent = pick.summary;
      document.getElementById('rescueThumbWrap').innerHTML = `<a href="${BASE}/pages/recipe-details.php?id=${pick.id}"><img src="${esc(pick.image_url)}" alt="${esc(pick.title)}" style="width:180px;height:120px;object-fit:cover;border-radius:var(--radius-lg);box-shadow:var(--shadow-sm)"></a>`;
      const saveAmt = pick.food_saved_inr > 0 ? pick.food_saved_inr : 0;
      const expiredNote = (data.expired_items && data.expired_items.length)
        ? `<div class="small text-danger w-100 mt-1"><i class="bi bi-exclamation-triangle me-1"></i>${esc(data.expired_items.join(', '))} expired. Please discard.</div>` : '';
      document.getElementById('rescueActions').innerHTML = `
        <a href="${BASE}/pages/cooking-mode.php?id=${pick.id}" class="btn btn-forest btn-sm"><i class="bi bi-play-circle me-1"></i>Cook This Tonight</a>
        <button type="button" class="btn btn-outline-forest btn-sm" id="markRescuedBtn"><i class="bi bi-check2-circle me-1"></i>Mark Cooked${saveAmt ? ` (+₹${saveAmt} saved)` : ''}</button>
        <a href="${BASE}/pages/pantry.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-basket me-1"></i>Update Pantry</a>${expiredNote}
      `;
      document.getElementById('markRescuedBtn')?.addEventListener('click', async function() {
        this.disabled = true;
        const res = await fetch(`${BASE}/api/rescue.php?action=mark_cooked`, {
          method: 'POST',
          headers: {'Content-Type': 'application/json', 'X-CSRF-Token': CSRF},
          body: JSON.stringify({recipe_id: pick.id})
        });
        const out = await res.json();
        if (out.success) {
          syncSaved(out.food_saved_total);
          this.innerHTML = out.duplicate ? '<i class="bi bi-check2-all me-1"></i>Already saved' : '<i class="bi bi-check2-all me-1"></i>Saved!';
        } else { this.disabled = false; }
      });
    })
    .catch(() => {});
})();
</script>
<script>
/* ---------- What's for dinner? + daily nudge ---------- */
(function() {
  const BASE = '<?= BASE_URL ?>';
  const esc = t => String(t ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  let picks = [], idx = 0, modal;
  function renderPick() {
    const p = picks[idx];
    const body = document.getElementById('dinnerBody');
    if (!p) { body.innerHTML = '<p class="mb-3">No dinner ideas right now.</p>'; return; }
    const warn = (p.conflicts || []).length
      ? `<div class="alert alert-warning text-start small py-2"><i class="bi bi-exclamation-triangle me-1"></i>${p.conflicts.map(c => `<div><strong>${esc(c.member)}</strong>: ${esc(c.item)} (${esc(c.type)})</div>`).join('')}</div>` : '';
    const exp = (p.expiring_items || []).length ? `<div class="mb-2">${p.expiring_items.map(i => `<span class="cm-pill urgent">⏰ ${esc(i)} expiring</span>`).join('')}</div>` : '';
    body.innerHTML = `
      <div class="small text-muted mb-2">${picks.length ? 'Idea ' + (idx + 1) + ' of ' + picks.length : ''}</div>
      <img src="${esc(p.image_url)}" alt="${esc(p.title)}" style="width:100%;height:200px;object-fit:cover;border-radius:16px" class="mb-3">
      <h3 class="fw-bold text-forest mb-1">${esc(p.title)}</h3>
      <div class="text-muted small mb-2">${p.minutes ? p.minutes + ' min · ' : ''}${p.is_vegetarian ? '🟢 Veg' : '🔴 Non-veg'}</div>
      ${exp}<p class="mb-3">${esc(p.summary)}</p>${warn}
      <div class="d-flex gap-2 justify-content-center flex-wrap">
        <a class="btn btn-forest" href="${BASE}/pages/cooking-mode.php?id=${p.id}"><i class="bi bi-play-circle me-1"></i>Cook this</a>
        <a class="btn btn-outline-forest" href="${BASE}/pages/recipe-details.php?id=${p.id}">See recipe</a>
        <button class="btn btn-outline-secondary" id="dinnerNext"><i class="bi bi-shuffle me-1"></i>Another idea</button>
      </div>`;
    document.getElementById('dinnerNext').addEventListener('click', () => { idx = (idx + 1) % picks.length; renderPick(); });
  }
  document.getElementById('dinnerBtn')?.addEventListener('click', async () => {
    modal = modal || new bootstrap.Modal(document.getElementById('dinnerModal'));
    document.getElementById('dinnerBody').innerHTML = '<div class="spinner-border text-success"></div>';
    modal.show();
    try { const d = await (await fetch(BASE + '/api/dinner.php')).json(); picks = d.picks || []; idx = 0; renderPick(); }
    catch (e) { document.getElementById('dinnerBody').innerHTML = '<p>Could not load a suggestion. Please try again.</p>'; }
  });

  // Daily nudge (once per day per message set)
  fetch(BASE + '/api/nudge.php').then(r => r.json()).then(d => {
    if (!d.messages || !d.messages.length) return;
    const key = 'cm-nudge-' + new Date().toISOString().slice(0, 10);
    if (localStorage.getItem(key) === 'closed') return;
    const card = document.getElementById('nudgeCard');
    card.innerHTML = `<div class="cm-nudge"><div class="flex-grow-1">${d.messages.map(m => `<div class="mb-1">${m.icon} ${esc(m.text)} <a href="${esc(m.url)}" class="fw-bold ms-1">${esc(m.cta)}</a></div>`).join('')}</div>
      <div class="d-flex flex-column gap-1"><button class="btn btn-sm btn-outline-secondary" id="nudgeClose" aria-label="Dismiss">✕</button></div></div>`;
    card.classList.remove('d-none');
    document.getElementById('nudgeClose').addEventListener('click', () => { localStorage.setItem(key, 'closed'); card.classList.add('d-none'); });
    // Optional browser notification (only if the user turned reminders on in Tiffin Planner)
    if ('Notification' in window && Notification.permission === 'granted' && localStorage.getItem('cm-tiffin-notify') === '1' && !localStorage.getItem(key + '-n')) {
      new Notification('CookMate', { body: d.messages[0].text });
      localStorage.setItem(key + '-n', '1');
    }
  }).catch(() => {});
})();
</script>
</body>
</html>
