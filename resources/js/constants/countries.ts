export const COUNTRIES = [
    // ── Asia ──────────────────────────────────────────────
    { code: 'PH', name: 'Philippines', region: 'Asia' },
    { code: 'ID', name: 'Indonesia', region: 'Asia' },
    { code: 'MY', name: 'Malaysia', region: 'Asia' },
    { code: 'SG', name: 'Singapore', region: 'Asia' },
    { code: 'TH', name: 'Thailand', region: 'Asia' },
    { code: 'VN', name: 'Vietnam', region: 'Asia' },
    { code: 'JP', name: 'Japan', region: 'Asia' },
    { code: 'KR', name: 'South Korea', region: 'Asia' },
    { code: 'CN', name: 'China', region: 'Asia' },
    { code: 'IN', name: 'India', region: 'Asia' },
    { code: 'PK', name: 'Pakistan', region: 'Asia' },
    { code: 'BD', name: 'Bangladesh', region: 'Asia' },
    { code: 'TW', name: 'Taiwan', region: 'Asia' },
    { code: 'HK', name: 'Hong Kong', region: 'Asia' },
    { code: 'MM', name: 'Myanmar', region: 'Asia' },
    { code: 'KH', name: 'Cambodia', region: 'Asia' },
    { code: 'LA', name: 'Laos', region: 'Asia' },
    { code: 'BN', name: 'Brunei', region: 'Asia' },
    { code: 'TL', name: 'Timor-Leste', region: 'Asia' },

    // ── Oceania ───────────────────────────────────────────
    { code: 'AU', name: 'Australia', region: 'Oceania' },
    { code: 'NZ', name: 'New Zealand', region: 'Oceania' },
    { code: 'FJ', name: 'Fiji', region: 'Oceania' },
    { code: 'PG', name: 'Papua New Guinea', region: 'Oceania' },

    // ── Europe ────────────────────────────────────────────
    { code: 'GB', name: 'United Kingdom', region: 'Europe' },
    { code: 'DE', name: 'Germany', region: 'Europe' },
    { code: 'FR', name: 'France', region: 'Europe' },
    { code: 'NL', name: 'Netherlands', region: 'Europe' },
    { code: 'ES', name: 'Spain', region: 'Europe' },
    { code: 'IT', name: 'Italy', region: 'Europe' },
    { code: 'PL', name: 'Poland', region: 'Europe' },
    { code: 'SE', name: 'Sweden', region: 'Europe' },
    { code: 'NO', name: 'Norway', region: 'Europe' },
    { code: 'DK', name: 'Denmark', region: 'Europe' },
    { code: 'FI', name: 'Finland', region: 'Europe' },
    { code: 'PT', name: 'Portugal', region: 'Europe' },
    { code: 'BE', name: 'Belgium', region: 'Europe' },
    { code: 'CH', name: 'Switzerland', region: 'Europe' },
    { code: 'AT', name: 'Austria', region: 'Europe' },
    { code: 'CZ', name: 'Czech Republic', region: 'Europe' },
    { code: 'RO', name: 'Romania', region: 'Europe' },
    { code: 'HU', name: 'Hungary', region: 'Europe' },
    { code: 'GR', name: 'Greece', region: 'Europe' },
    { code: 'UA', name: 'Ukraine', region: 'Europe' },
    { code: 'RU', name: 'Russia', region: 'Europe' },
    { code: 'TR', name: 'Turkey', region: 'Europe' },

    // ── North America ─────────────────────────────────────
    { code: 'US', name: 'United States', region: 'North America' },
    { code: 'CA', name: 'Canada', region: 'North America' },
    { code: 'MX', name: 'Mexico', region: 'North America' },

    // ── South America ─────────────────────────────────────
    { code: 'BR', name: 'Brazil', region: 'South America' },
    { code: 'AR', name: 'Argentina', region: 'South America' },
    { code: 'CL', name: 'Chile', region: 'South America' },
    { code: 'CO', name: 'Colombia', region: 'South America' },
    { code: 'PE', name: 'Peru', region: 'South America' },
    { code: 'VE', name: 'Venezuela', region: 'South America' },
    { code: 'EC', name: 'Ecuador', region: 'South America' },
    { code: 'BO', name: 'Bolivia', region: 'South America' },
    { code: 'PY', name: 'Paraguay', region: 'South America' },
    { code: 'UY', name: 'Uruguay', region: 'South America' },

    // ── Middle East ───────────────────────────────────────
    { code: 'SA', name: 'Saudi Arabia', region: 'Middle East' },
    { code: 'AE', name: 'United Arab Emirates', region: 'Middle East' },
    { code: 'IL', name: 'Israel', region: 'Middle East' },
    { code: 'IQ', name: 'Iraq', region: 'Middle East' },
    { code: 'IR', name: 'Iran', region: 'Middle East' },
    { code: 'JO', name: 'Jordan', region: 'Middle East' },
    { code: 'KW', name: 'Kuwait', region: 'Middle East' },
    { code: 'QA', name: 'Qatar', region: 'Middle East' },
    { code: 'OM', name: 'Oman', region: 'Middle East' },
    { code: 'LB', name: 'Lebanon', region: 'Middle East' },

    // ── Africa ────────────────────────────────────────────
    { code: 'ZA', name: 'South Africa', region: 'Africa' },
    { code: 'NG', name: 'Nigeria', region: 'Africa' },
    { code: 'EG', name: 'Egypt', region: 'Africa' },
    { code: 'KE', name: 'Kenya', region: 'Africa' },
    { code: 'GH', name: 'Ghana', region: 'Africa' },
    { code: 'ET', name: 'Ethiopia', region: 'Africa' },
    { code: 'TZ', name: 'Tanzania', region: 'Africa' },
    { code: 'MA', name: 'Morocco', region: 'Africa' },
] as const

export type CountryCode = typeof COUNTRIES[number]['code']

// Grouped by region for the dropdown
export const COUNTRIES_BY_REGION = COUNTRIES.reduce((acc, country) => {
    if (!acc[country.region]) acc[country.region] = []
    acc[country.region].push(country)
    return acc
}, {} as Record<string, typeof COUNTRIES[number][]>)

// For quick lookup by code
export const COUNTRY_MAP = Object.fromEntries(
    COUNTRIES.map(c => [c.code, c.name])
) as Record<CountryCode, string>