<?php
if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
require_once __DIR__ . '/../includes/product_platforms.php';
$platforms = dc_product_platforms();
if ($platforms === []) {
    return;
}
$compact = !empty($platforms_compact);
?>
<section id="platforms" class="dc-platforms-section relative site-section site-section-band w-full overflow-hidden border-t border-slate-200/80 <?php echo $compact ? 'site-section-tight-top py-10' : 'home-section-tint-warm'; ?>" aria-labelledby="dc-platforms-heading">
  <div class="site-container relative z-10">
    <div class="section-header-center flex flex-col items-center text-center max-w-3xl mx-auto mb-8 lg:mb-10">
      <span class="section-eyebrow inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 border border-primary/15">
        <i data-lucide="rocket" class="w-3.5 h-3.5" aria-hidden="true"></i>
        Live platforms
      </span>
      <h2 id="dc-platforms-heading" class="section-title mt-5 mb-3">
        Run your business on our <span class="text-primary">hosted products</span>
      </h2>
      <p class="section-desc mx-auto">
        Two dedicated portals by Digital Creatorss — sign in, try demos, or connect your own WhatsApp number. No need to install Meta tooling on your marketing site.
      </p>
    </div>

    <div class="dc-platforms-grid grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6 max-w-6xl mx-auto">
      <?php foreach ($platforms as $p):
        $theme = (string) ($p['theme'] ?? 'orange');
        $isEmerald = $theme === 'emerald';
        $cardClass = $isEmerald ? 'dc-platform-card--emerald' : 'dc-platform-card--orange';
        $secondaryHref = (string) ($p['secondary_href'] ?? $p['url']);
        $secondaryExternal = !str_starts_with($secondaryHref, 'http');
        ?>
      <article class="dc-platform-card <?php echo e($cardClass); ?> group flex flex-col h-full">
        <div class="dc-platform-card-accent" aria-hidden="true"></div>
        <div class="dc-platform-card-body flex flex-col flex-1 p-6 sm:p-8">
          <div class="flex items-start justify-between gap-4 mb-4">
            <div class="dc-platform-icon-wrap" aria-hidden="true">
              <i data-lucide="<?php echo e((string) ($p['icon'] ?? 'layers')); ?>" class="w-6 h-6"></i>
            </div>
            <span class="dc-platform-eyebrow"><?php echo e((string) ($p['eyebrow'] ?? '')); ?></span>
          </div>
          <h3 class="font-headings text-xl sm:text-2xl font-bold text-text-primary leading-tight mb-1">
            <?php echo e((string) $p['title']); ?>
          </h3>
          <p class="text-sm font-semibold <?php echo $isEmerald ? 'text-emerald-800' : 'text-primary'; ?> mb-3">
            <?php echo e((string) ($p['subtitle'] ?? '')); ?>
          </p>
          <p class="text-sm text-text-secondary font-light leading-relaxed mb-5 flex-1">
            <?php echo e((string) ($p['description'] ?? '')); ?>
          </p>
          <?php if (!empty($p['features']) && is_array($p['features'])): ?>
          <ul class="dc-platform-features mb-6" role="list">
            <?php foreach ($p['features'] as $feature): ?>
            <li>
              <i data-lucide="check" class="w-3.5 h-3.5 shrink-0" aria-hidden="true"></i>
              <span><?php echo e((string) $feature); ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
          <div class="flex flex-col sm:flex-row flex-wrap gap-2.5 mt-auto">
            <a href="<?php echo e((string) $p['url']); ?>" target="_blank" rel="noopener noreferrer" class="btn-primary text-sm py-2.5 px-5 justify-center">
              <?php echo e((string) ($p['cta'] ?? 'Open platform')); ?>
              <i data-lucide="external-link" class="w-4 h-4" aria-hidden="true"></i>
            </a>
            <a href="<?php echo e($secondaryHref); ?>" <?php echo $secondaryExternal ? '' : 'target="_blank" rel="noopener noreferrer"'; ?>
              class="btn-secondary text-sm py-2.5 px-5 justify-center">
              <?php echo e((string) ($p['secondary_cta'] ?? 'Learn more')); ?>
            </a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>