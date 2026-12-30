<?php
declare(strict_types=1);

/**
 * Live SaaS products hosted by Digital Creatorss (URLs editable in Admin → Settings).
 *
 * @return list<array<string, mixed>>
 */
function dc_product_platforms(): array
{
    static $cache = null;
    if (is_array($cache)) {
        return $cache;
    }

    if (!function_exists('setting')) {
        require_once __DIR__ . '/content.php';
    }
    $config = require __DIR__ . '/config.php';
    $fromConfig = $config['platforms'] ?? [];

    $platforms = [
        [
            'id' => 'smartbiz',
            'eyebrow' => 'Food & retail',
            'title' => 'DC SmartBiz AI',
            'subtitle' => 'WhatsApp ordering & AI shop assistant',
            'description' => 'Give your restaurant, cloud kitchen, café or shop its own order link, one-tap accept/reject on WhatsApp, automatic customer updates, and an AI assistant for menu, stock and daily sales.',
            'url' => 'https://smartbiz.digitalcreatorss.com/',
            'cta' => 'Open SmartBiz',
            'secondary_cta' => 'See demo on WhatsApp',
            'icon' => 'utensils-crossed',
            'theme' => 'orange',
            'features' => [
                'Menu page + delivery or pickup orders',
                'Accept / reject orders inside WhatsApp',
                'Menu from photo or PDF with AI',
                'Appointments for salons, clinics & services',
            ],
        ],
        [
            'id' => 'whatsapp',
            'eyebrow' => 'Marketing & support',
            'title' => 'WhatsApp Business Portal',
            'subtitle' => 'Templates, campaigns, inbox & bots',
            'description' => 'Official WhatsApp Business API on your number: approved templates, bulk campaigns, shared team inbox, bot flows, AI replies, APIs and webhooks — the same stack we use for website enquiry automation.',
            'url' => 'https://whatsapp.digitalcreatorss.com/',
            'cta' => 'Open WhatsApp portal',
            'secondary_cta' => 'Integration service',
            'secondary_href' => 'whatsapp-business-api.php',
            'icon' => 'message-circle',
            'theme' => 'emerald',
            'features' => [
                'Campaigns, contacts & template manager',
                'Chat inbox + bot / Flowise AI',
                'Embedded signup & multi-agent teams',
                'API + webhooks for your website forms',
            ],
        ],
    ];

    foreach ($platforms as $i => $row) {
        $id = (string) $row['id'];
        $cfgRow = is_array($fromConfig[$id] ?? null) ? $fromConfig[$id] : [];
        $settingKey = 'platform_' . $id . '_url';
        $urlOverride = trim((string) ($cfgRow['url'] ?? setting($settingKey, '')));
        if ($urlOverride !== '') {
            $platforms[$i]['url'] = $urlOverride;
        }
        if (!empty($cfgRow['title'])) {
            $platforms[$i]['title'] = (string) $cfgRow['title'];
        }
    }

    $cache = $platforms;

    return $cache;
}

function dc_platform_by_id(string $id): ?array
{
    foreach (dc_product_platforms() as $platform) {
        if (($platform['id'] ?? '') === $id) {
            return $platform;
        }
    }

    return null;
}