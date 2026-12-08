<?php

namespace App\Support;

class CountryProfile
{
    public static function code(?string $country = null): string
    {
        $code = strtoupper((string) ($country ?: config('country.default', 'IN')));
        $presets = config('country.presets', []);

        return isset($presets[$code]) ? $code : 'IN';
    }

    public static function seedCode(): string
    {
        $code = strtoupper((string) config('country.seed_country', config('country.default', 'IN')));
        $presets = config('country.presets', []);

        return isset($presets[$code]) ? $code : 'IN';
    }

    public static function get(?string $country = null): array
    {
        $code = self::code($country);

        return config("country.presets.{$code}", config('country.presets.IN', []));
    }

    public static function forSeeder(): array
    {
        return self::get(self::seedCode());
    }

    public static function currencyCode(?string $country = null): string
    {
        $override = config('country.overrides.currency_code');
        if (is_string($override) && trim($override) !== '' && $country === null) {
            return strtoupper(trim($override));
        }

        return (string) (self::get($country)['currency_code'] ?? 'INR');
    }

    public static function currencySymbol(?string $country = null): string
    {
        $override = config('country.overrides.currency_symbol');
        if (is_string($override) && trim($override) !== '' && $country === null) {
            return $override;
        }

        return (string) (self::get($country)['currency_symbol'] ?? '₹');
    }

    public static function currencyLocale(?string $country = null): string
    {
        $override = config('country.overrides.currency_locale');
        if (is_string($override) && trim($override) !== '' && $country === null) {
            return trim($override);
        }

        return (string) (self::get($country)['currency_locale'] ?? 'en_IN');
    }

    public static function timezone(?string $country = null): string
    {
        $override = config('country.overrides.timezone');
        if (is_string($override) && trim($override) !== '' && $country === null) {
            return trim($override);
        }

        return (string) (self::get($country)['timezone'] ?? 'Asia/Kolkata');
    }

    public static function phoneCode(?string $country = null): string
    {
        $override = config('country.overrides.phone_code');
        if (is_string($override) && trim($override) !== '' && $country === null) {
            return trim($override);
        }

        return (string) (self::get($country)['phone_code'] ?? '+91');
    }

    public static function taxLabel(?string $country = null): string
    {
        $override = config('country.overrides.tax_label');
        if (is_string($override) && trim($override) !== '' && $country === null) {
            return trim($override);
        }

        return (string) (self::get($country)['tax_label'] ?? 'GST');
    }

    public static function taxIdLabel(?string $country = null): string
    {
        return (string) (self::get($country)['tax_id_label'] ?? 'Tax ID');
    }

    public static function taxRate(?string $country = null): float
    {
        $override = config('country.overrides.tax_rate');
        if ($override !== null && $override !== '' && $country === null) {
            return (float) $override;
        }

        return (float) (self::get($country)['tax_rate'] ?? 18.0);
    }

    public static function formatMoney($amount, int $decimals = 2, ?string $country = null): string
    {
        $value = is_numeric($amount) ? (float) $amount : 0.0;
        $negative = $value < 0;
        $formatted = number_format(abs($value), $decimals);

        return ($negative ? '-' : '').self::currencySymbol($country).$formatted;
    }

    public static function scaledAmount(float $inrAmount, ?string $country = null): float
    {
        $multiplier = (float) (self::get($country)['price_multiplier'] ?? 1.0);

        return round($inrAmount * $multiplier, 2);
    }

    public static function street(?string $country = null): string
    {
        $override = config('country.overrides.company_address');
        if (is_string($override) && trim($override) !== '' && $country === null) {
            return trim($override);
        }

        return (string) (self::get($country)['default_address']['street'] ?? '402 Business Bay');
    }

    public static function city(?string $country = null): string
    {
        $override = config('country.overrides.company_city');
        if (is_string($override) && trim($override) !== '' && $country === null) {
            return trim($override);
        }

        return (string) (self::get($country)['default_address']['city'] ?? 'Bengaluru');
    }

    public static function state(?string $country = null): string
    {
        $override = config('country.overrides.company_state');
        if (is_string($override) && trim($override) !== '' && $country === null) {
            return trim($override);
        }

        return (string) (self::get($country)['default_address']['state'] ?? 'Karnataka');
    }

    public static function postalCode(?string $country = null): string
    {
        $override = config('country.overrides.company_postal_code');
        if (is_string($override) && trim($override) !== '' && $country === null) {
            return trim($override);
        }

        return (string) (self::get($country)['default_address']['postal_code'] ?? '560001');
    }

    public static function countryName(?string $country = null): string
    {
        $override = config('country.overrides.company_country_name');
        if (is_string($override) && trim($override) !== '' && $country === null) {
            return trim($override);
        }

        return (string) (self::get($country)['name'] ?? 'India');
    }

    public static function fullAddress(?string $country = null): string
    {
        $parts = array_filter([
            self::street($country),
            self::city($country),
            trim(self::state($country).' '.self::postalCode($country)),
            self::countryName($country),
        ], static fn ($part) => is_string($part) && trim($part) !== '');

        return implode(', ', $parts);
    }

    public static function phone(?string $country = null): string
    {
        $brandPhone = config('branding.phone');
        if (is_string($brandPhone) && trim($brandPhone) !== '' && $country === null) {
            return trim($brandPhone);
        }

        return (string) (self::get($country)['default_address']['phone'] ?? '+91 80 4123 8900');
    }

    public static function taxId(?string $country = null): string
    {
        $override = config('country.overrides.company_tax_id');
        if (is_string($override) && trim($override) !== '' && $country === null) {
            return trim($override);
        }

        return (string) (self::get($country)['default_address']['tax_id'] ?? '');
    }

    public static function brandName(): string
    {
        return (string) config('branding.name', config('app.name', 'Business Suite'));
    }

    public static function brandDomain(): string
    {
        return (string) config('branding.domain', 'example.com');
    }

    public static function brandEmail(string $localPart = 'info'): string
    {
        if ($localPart === 'info') {
            return (string) config('branding.email', 'info@'.self::brandDomain());
        }
        if ($localPart === 'support') {
            return (string) config('branding.support_email', 'support@'.self::brandDomain());
        }
        if ($localPart === 'billing') {
            return (string) config('branding.billing_email', 'billing@'.self::brandDomain());
        }

        return strtolower(trim($localPart)).'@'.self::brandDomain();
    }

    public static function demoEmail(string $role): string
    {
        return strtolower(trim($role)).'@'.self::brandDomain();
    }

    public static function samplePerson(int $index = 0, ?string $country = null): string
    {
        $list = self::get($country ?? self::seedCode())['sample_people'] ?? ['Alex Morgan'];

        return $list[abs($index) % count($list)];
    }

    public static function sampleCompany(int $index = 0, ?string $country = null): string
    {
        $list = self::get($country ?? self::seedCode())['sample_companies'] ?? ['Apex Operations'];

        return $list[abs($index) % count($list)];
    }

    public static function sampleLocation(int $index = 0, ?string $country = null): array
    {
        $profile = self::get($country ?? self::seedCode());
        $list = $profile['sample_locations'] ?? [$profile['default_address']];
        $loc = $list[abs($index) % count($list)];
        $loc['country'] = $profile['name'] ?? 'India';
        $loc['full'] = implode(', ', array_filter([
            $loc['street'] ?? '',
            $loc['city'] ?? '',
            trim(($loc['state'] ?? '').' '.($loc['postal_code'] ?? '')),
            $loc['country'] ?? '',
        ]));

        return $loc;
    }

    public static function samplePhone(int $index = 0, ?string $country = null): string
    {
        $list = self::get($country ?? self::seedCode())['sample_phones'] ?? ['+91 98450 11223'];

        return $list[abs($index) % count($list)];
    }

    public static function sampleTaxId(int $index = 0, ?string $country = null): string
    {
        $list = self::get($country ?? self::seedCode())['sample_tax_ids'] ?? ['29AABCA1234B1Z5'];

        return $list[abs($index) % count($list)];
    }
}
