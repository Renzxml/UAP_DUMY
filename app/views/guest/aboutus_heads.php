
<section id="landing">
  <div class="ratio ratio-21x9">
    <!-- Background -->
    <img src="<?= BASE_URL ?>/images/b&wucc.jpg"
         class="w-100 h-100 object-fit-cover" 
         alt="UCC Campus">

    <!-- PRESIDENT SECTION -->
    <div class="overlay-content mb-5">
      <?php if ($president): ?>
        <div class="container">
          <div class="row align-items-center text-center text-lg-start">
            
            <!-- Left: President Image -->
            <div class="col-12 col-lg-4 mb-4 mb-lg-0 d-flex justify-content-center">
              <?php
              // ✅ Detect the correct key name dynamically
              $imageKey = isset($president['image_path']) ? 'image_path' : (isset($president['image']) ? 'image' : null);
              $imagePath = $imageKey ? trim($president[$imageKey]) : '';

              // ✅ Remove any accidental full URL
              $imagePath = preg_replace('#^(https?:)?//[^/]+/#', '', $imagePath);

              // ✅ Construct the full image URL
              $finalImageURL = rtrim(BASE_URL, '/') . '/' . ltrim($imagePath, '/');
              ?>
              <img src="<?= htmlspecialchars($finalImageURL) ?>"
                   alt="<?= htmlspecialchars($president['first_name'] ?? 'President') ?>"
                   class="img-fluid rounded shadow-lg"
                   style="max-width: 300px; height: 300px; object-fit: cover;">
            </div>

            <!-- Right: President Info -->
            <div class="col-12 col-lg-8">
              <h2 class="fw-bold mb-3 display-6 text-white text-wrap" 
                  style="-webkit-text-stroke: 1px black; word-break: break-word;">
                <?= htmlspecialchars($president['last_name']) ?>, 
                <?= htmlspecialchars($president['first_name'] . ' ' . ($president['middle_name'] ?? '')) ?>
                <?= htmlspecialchars($president['suffix'] ? ' '.$president['suffix'] : '') ?>
                — <?= htmlspecialchars($president['positions']) ?>
              </h2>
              <p class="fs-5 text-white text-wrap" style="word-break: break-word;">
                <?= nl2br(htmlspecialchars($president['description'])) ?>
              </p>
            </div>
          </div>
        </div>
      <?php else: ?>
        <p class="text-center text-muted">No president data available.</p>
      <?php endif; ?>
    </div>
  </div>
</section>
------------------
<section id="executives" class="py-5">
  <div class="container">
    <h2 class="text-center fw-bold mb-5" 
        style="color:#d35400; -webkit-text-stroke: 0.5px black;">
      The University Executive Officials
    </h2>

    <div class="row g-4">
      <?php if (!empty($officials)): ?>
        <?php foreach ($officials as $official): ?>
          <?php
            // ✅ Ensure we’re using the correct id
            $officialId = isset($official['id']) ? (int)$official['id'] : 0;

            // ✅ Detect correct image key
            $imageKey = isset($official['image_path']) ? 'image_path' : (isset($official['image']) ? 'image' : null);
            $imagePath = $imageKey ? trim($official[$imageKey]) : '';

            // ✅ Prevent duplicate domain (just path)
            $imagePath = preg_replace('#^(https?:)?//[^/]+/#', '', $imagePath);

            // ✅ Build full image URL
            $finalImageURL = rtrim(BASE_URL, '/') . '/' . ltrim($imagePath, '/');
          ?>
          <div class="col-6 col-md-4 col-lg-3 text-center" data-id="<?= htmlspecialchars($officialId) ?>">
            <img src="<?= htmlspecialchars($finalImageURL) ?>" 
                 alt="<?= htmlspecialchars($official['first_name'] . ' ' . $official['last_name']) ?>" 
                 class="img-fluid rounded-circle mb-3 shadow-sm border border-3 border-warning"
                 style="width: 150px; height: 150px; object-fit: cover;">
            <h5 class="fw-bold mb-1">
              <?= htmlspecialchars(trim($official['first_name'] . ' ' . ($official['middle_name'] ?? '') . ' ' . $official['last_name'])) ?>
              <?= htmlspecialchars($official['suffix'] ? ' ' . $official['suffix'] : '') ?>
            </h5>
            <p class="mb-0 text-primary fw-semibold"><?= htmlspecialchars($official['positions']) ?></p>
            <p class="text-muted small"><?= nl2br(htmlspecialchars($official['description'])) ?></p>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center text-muted">
          No officials found.
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>


