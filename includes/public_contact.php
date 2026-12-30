<?php
declare(strict_types=1);

require_once __DIR__ . '/phone_utils.php';

function site_contact_public_config(): array
{
    static $pub = null;
    if ($pub === null) {
        $config = require __DIR__ . '/config.php';
        $pub = $config['public_contact'] ?? [];
    }

    return $pub;
}

function site_contact_use_canonical_only(): bool
{
    return !empty(site_contact_public_config()['use_canonical_only']);
}

/**
 * Public wa.me / tel digits only (no Meta Graph API).
 */
function public_whatsapp_chat_digits(): string
{
    static $resolved = null;
    if (is_string($resolved)) {
        return $resolved;
    }

    if (site_contact_use_canonical_only()) {
        require_once __DIR__ . '/site_contact_canonical.php';
        $resolved = phone_normalize_digits((string) dc_site_contact_canonical()['whatsapp']);

        return $resolved;
    }

    $pub = site_contact_public_config();
    $override = trim((string) ($pub['whatsapp_number'] ?? ''));
    if ($override !== '') {
        $resolved = phone_normalize_digits($override);

        return $resolved;
    }

    if (!function_exists('setting')) {
        require_once __DIR__ . '/content.php';
    }
    $fromSetting = phone_normalize_digits(setting('whatsapp', ''));
    if ($fromSetting !== '') {
        $resolved = $fromSetting;

        return $resolved;
    }

    if (!function_exists('business_whatsapp_digits_default')) {
        require_once __DIR__ . '/content.php';
    }
    $resolved = business_whatsapp_digits_default();

    return $resolved;
}
