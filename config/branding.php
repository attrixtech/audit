<?php

$brandName = env('APP_BRAND_NAME', env('APP_NAME', 'Audit & Practice Suite'));
$brandDomain = env('APP_BRAND_DOMAIN', 'example.com');

return [
    'name' => $brandName,
    'prefix' => env('APP_BRAND_PREFIX', ''),
    'suffix' => env('APP_BRAND_SUFFIX', ''),
    'tagline' => env('APP_BRAND_TAGLINE', 'Accounting & Practice Management'),
    'domain' => $brandDomain,
    'email' => env('APP_BRAND_EMAIL', 'info@'.$brandDomain),
    'support_email' => env('APP_BRAND_SUPPORT_EMAIL', 'support@'.$brandDomain),
    'billing_email' => env('APP_BRAND_BILLING_EMAIL', 'billing@'.$brandDomain),
    'phone' => env('APP_BRAND_PHONE', ''),
    'logo' => env('APP_BRAND_LOGO', ''),
    'powered_by' => env('APP_POWERED_BY_TEXT', ''),

    'footer' => [
        'show_credits' => filter_var(env('APP_SHOW_FOOTER_CREDITS', true), FILTER_VALIDATE_BOOLEAN),
        'copyright' => env('APP_FOOTER_COPYRIGHT', ''),
        'credit_text' => env('APP_FOOTER_CREDIT_TEXT', ''),
        'credit_url' => env('APP_FOOTER_CREDIT_URL', ''),
        'secondary_credit_text' => env('APP_FOOTER_SECONDARY_CREDIT_TEXT', ''),
        'secondary_credit_url' => env('APP_FOOTER_SECONDARY_CREDIT_URL', ''),
    ],
];
