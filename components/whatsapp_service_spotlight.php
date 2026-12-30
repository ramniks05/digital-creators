<?php
require_once __DIR__ . '/../includes/product_platforms.php';
$waPlatform = dc_platform_by_id('whatsapp');
$waPortalUrl = $waPlatform['url'] ?? 'https://whatsapp.digitalcreatorss.com/';
?>
<!-- Featured: WhatsApp Business Portal (hosted) -->
<aside class="wa-service-spotlight opacity-0 mt-4 sm:mt-5 lg:mt-6" aria-labelledby="wa-spotlight-title">
  <div class="wa-service-spotlight-inner">
    <div class="wa-service-spotlight-grid">
      <div class="wa-service-spotlight-copy">
        <div class="flex flex-wrap items-center gap-2 mb-3">
          <span class="wa-spotlight-badge">
            <i data-lucide="sparkles" class="w-3.5 h-3.5" aria-hidden="true"></i>
            Hosted product
          </span>
          <span class="services-highlight-pill">
            <span class="wa-spotlight-dot" aria-hidden="true"></span>
            whatsapp.digitalcreatorss.com
          </span>
        </div>

        <h3 id="wa-spotlight-title" class="font-headings text-lg sm:text-xl font-bold text-text-primary leading-snug mb-2">
          WhatsApp Business Portal — <span class="text-[#128C7E]">templates, inbox &amp; bots</span>
        </h3>
        <p class="text-sm text-text-secondary font-light leading-relaxed mb-4 max-w-xl">
          Run campaigns, approved templates, team inbox and chatbots on our dedicated portal. Website forms on digitalcreatorss.com can connect via API — same stack we use for enquiry thank-you messages.
        </p>

        <ul class="wa-spotlight-features" role="list">
          <li>
            <i data-lucide="layout-template" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
            <span>Template manager &amp; bulk campaigns</span>
          </li>
          <li>
            <i data-lucide="inbox" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
            <span>Shared inbox, agents &amp; bot flow builder</span>
          </li>
          <li>
            <i data-lucide="webhook" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
            <span>API / webhooks for your website &amp; CRM</span>
          </li>
        </ul>

        <div class="flex flex-col sm:flex-row flex-wrap gap-2.5 mt-5">
          <a href="<?php echo htmlspecialchars($waPortalUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="btn-primary text-sm py-2.5 px-5">
            Open WhatsApp portal
            <i data-lucide="external-link" class="w-4 h-4" aria-hidden="true"></i>
          </a>
          <a href="whatsapp-business-api.php" class="btn-secondary text-sm py-2.5 px-5">
            Integration service
          </a>
        </div>
      </div>

      <div class="wa-service-spotlight-visual" aria-hidden="true">
        <div class="wa-chat-preview">
          <div class="wa-chat-preview-header">
            <span class="wa-chat-avatar">
              <i data-lucide="message-circle" class="w-5 h-5"></i>
            </span>
            <div class="min-w-0">
              <p class="text-xs font-semibold text-text-primary truncate">Your business line</p>
              <p class="text-[10px] text-emerald-700 font-medium">Portal · Templates &amp; inbox</p>
            </div>
          </div>
          <div class="wa-chat-preview-body">
            <div class="wa-bubble wa-bubble-in">Hi — I submitted the contact form.</div>
            <div class="wa-bubble wa-bubble-out">Thanks! We received your enquiry. Our team will reply shortly.</div>
            <div class="wa-bubble wa-bubble-in wa-bubble-muted">Template · enquiry_thank_you</div>
          </div>
          <p class="wa-chat-footnote">Example — configure on the WhatsApp portal</p>
        </div>
      </div>
    </div>
  </div>
</aside>