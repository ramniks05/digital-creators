<?php
declare(strict_types=1);

/**
 * Single source of truth for public site contact details (git).
 * Used by content helpers, SQL seed, and production patch scripts.
 */
function dc_site_contact_canonical(): array
{
    return [
        'phone_1' => '+91-8368142191',
        'phone_2' => '',
        'whatsapp' => '918368142191',
        'email' => 'info@digitalcreatorss.com',
        'address' => 'C-84, C Block, Sec-2, Noida, Uttar Pradesh',
    ];
}