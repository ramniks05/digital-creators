<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/new_year.php';
if (!dc_new_year_show_widget()) {
    return;
}
$ny = dc_new_year_state();
$isCelebrate = ($ny['phase'] ?? '') === 'celebrate';
?>
<div id="dc-ny-root" class="dc-ny-root" hidden
  data-target="<?php echo htmlspecialchars($ny['target_iso'], ENT_QUOTES, 'UTF-8'); ?>"
  data-year="<?php echo htmlspecialchars($ny['year'], ENT_QUOTES, 'UTF-8'); ?>"
  data-phase="<?php echo htmlspecialchars($ny['phase'], ENT_QUOTES, 'UTF-8'); ?>">
  <canvas id="dc-ny-confetti" class="dc-ny-confetti-canvas" aria-hidden="true"></canvas>

  <button type="button" id="dc-ny-fab" class="dc-ny-fab" aria-label="Open New Year countdown" hidden>
    <span class="dc-ny-fab-icon" aria-hidden="true">✨</span>
    <span id="dc-ny-fab-label" class="dc-ny-fab-label"><?php echo $isCelebrate ? '2027!' : 'NY'; ?></span>
  </button>

  <aside id="dc-ny-panel" class="dc-ny-panel<?php echo $isCelebrate ? ' is-celebrate' : ''; ?>" role="complementary" aria-label="New Year countdown">
    <div class="dc-ny-panel-inner">
      <div class="dc-ny-panel-shine" aria-hidden="true"></div>
      <button type="button" id="dc-ny-minimize" class="dc-ny-icon-btn" aria-label="Minimize">−</button>
      <button type="button" id="dc-ny-close" class="dc-ny-icon-btn dc-ny-icon-btn-close" aria-label="Dismiss until tomorrow">×</button>

      <p class="dc-ny-eyebrow">
        <span class="dc-ny-spark" aria-hidden="true"></span>
        Digital Creatorss
      </p>
      <h2 class="dc-ny-title" id="dc-ny-title">
        <?php echo $isCelebrate ? 'Happy New Year ' . htmlspecialchars($ny['year'], ENT_QUOTES, 'UTF-8') . '!' : 'Countdown to ' . htmlspecialchars($ny['year'], ENT_QUOTES, 'UTF-8'); ?>
      </h2>
      <p class="dc-ny-sub" id="dc-ny-sub">
        <?php echo $isCelebrate
            ? 'Wishing you growth, bold projects, and meaningful connections.'
            : 'Midnight IST — celebrate with us as the year turns.'; ?>
      </p>

      <div id="dc-ny-countdown" class="dc-ny-countdown" <?php echo $isCelebrate ? 'hidden' : ''; ?>>
        <div class="dc-ny-unit">
          <span class="dc-ny-digit" id="dc-ny-days">00</span>
          <span class="dc-ny-unit-label">Days</span>
        </div>
        <span class="dc-ny-sep" aria-hidden="true">:</span>
        <div class="dc-ny-unit">
          <span class="dc-ny-digit" id="dc-ny-hours">00</span>
          <span class="dc-ny-unit-label">Hrs</span>
        </div>
        <span class="dc-ny-sep" aria-hidden="true">:</span>
        <div class="dc-ny-unit">
          <span class="dc-ny-digit" id="dc-ny-mins">00</span>
          <span class="dc-ny-unit-label">Min</span>
        </div>
        <span class="dc-ny-sep" aria-hidden="true">:</span>
        <div class="dc-ny-unit">
          <span class="dc-ny-digit" id="dc-ny-secs">00</span>
          <span class="dc-ny-unit-label">Sec</span>
        </div>
      </div>

      <div class="dc-ny-actions">
        <button type="button" id="dc-ny-celebrate" class="dc-ny-celebrate-btn">
          <?php echo $isCelebrate ? 'Celebrate again' : 'Launch confetti'; ?>
        </button>
        <a href="contact.php" class="dc-ny-link-btn">Start a project in <?php echo htmlspecialchars($ny['year'], ENT_QUOTES, 'UTF-8'); ?></a>
      </div>
    </div>
  </aside>
</div>
<script src="assets/js/new-year-celebration.js" defer></script>