<?php
/**
 * PRO upsell content, generated from the plogins.com registry by
 * scripts/gen-pro-upsell.mjs. The admin upsell renders this; curate the
 * feature list to fit this plugin's settings screen (do not invent features).
 *
 * @package krompago-pro
 */

defined('ABSPATH') || exit;

return [
    'name'       => 'Krompago Pro',
    'url'        => 'https://plogins.com/krompago-pro/pricing/',
    'sellable'   => true,
    'price_from' => 29,
    'currency'   => 'EUR',
    'lead'       => [
        'en' => 'Role exemptions, tiered fees, per-product rules, schedule windows and per-fee reporting ship in the 0.5.0 release.',
        'pl' => 'Zwolnienia ról, opłaty progowe, reguły per produkt, harmonogramy i raporty per opłata są wdrożone w wydaniu 0.5.0.',
    ],
    'features'   => [
        [
            'en' => ['title' => 'Fee-exempt roles', 'desc' => 'Waive fees for wholesale, B2B and other user roles. Guests are never exempt.'],
            'pl' => ['title' => 'Zwolnienia ról z opłat', 'desc' => 'Zwolnij z opłat role hurtowe, B2B i inne role użytkowników. Goście nigdy nie są zwolnieni.'],
        ],
        [
            'en' => ['title' => 'Tiered fees', 'desc' => 'Different fee amounts for different cart-total bands, instead of one amount for every cart.'],
            'pl' => ['title' => 'Opłaty progowe', 'desc' => 'Różne kwoty opłat dla różnych przedziałów wartości koszyka, zamiast jednej kwoty dla każdego koszyka.'],
        ],
        [
            'en' => ['title' => 'Per-product and per-category fees', 'desc' => 'Apply a fee only when specific products or categories are in the cart, or skip the fee when they are present.'],
            'pl' => ['title' => 'Opłaty zależne od produktu i kategorii', 'desc' => 'Nalicz opłatę tylko wtedy, gdy w koszyku są wybrane produkty lub kategorie, albo pomiń ją w takim przypadku.'],
        ],
        [
            'en' => ['title' => 'Schedule windows', 'desc' => 'Run a fee only during a date range or on chosen weekdays.'],
            'pl' => ['title' => 'Okna czasowe', 'desc' => 'Opłata aktywna tylko w wybranym zakresie dat lub w wybrane dni tygodnia.'],
        ],
        [
            'en' => ['title' => 'Per-fee reporting', 'desc' => 'See how much each fee has collected, with CSV export.'],
            'pl' => ['title' => 'Raport dla każdej opłaty', 'desc' => 'Podgląd, ile zebrała każda opłata, z eksportem CSV.'],
        ],
    ],
];
