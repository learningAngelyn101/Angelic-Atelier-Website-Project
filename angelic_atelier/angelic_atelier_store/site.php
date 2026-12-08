<?php
declare(strict_types=1);

/*
 * Angelic Atelier site settings (no database credentials live here).
 */

const SITE_NAME = 'Angelic Atelier';
const SITE_TAGLINE = 'handmade with love, made especially for you';

/* ---- Official social accounts ---------------------------------------- */
const SOCIAL_INSTAGRAM_URL = 'https://www.instagram.com/angelicatelier2026/';
const SOCIAL_INSTAGRAM_HANDLE = '@angelicatelier2026';
const SOCIAL_TIKTOK_URL = 'https://www.tiktok.com/@angelicatelier2026';
const SOCIAL_TIKTOK_HANDLE = '@angelicatelier2026';

/*
 * Facebook: the page name is "Angelic Atelier", but its official page URL has
 * not been supplied yet, and a URL must not be guessed. Paste the real page
 * address below (e.g. 'https://www.facebook.com/yourpage') and every Facebook
 * button on the site will point to it. Until then the buttons open a Facebook
 * search for "Angelic Atelier" so the link still works.
 */
const SOCIAL_FACEBOOK_URL = '';
const SOCIAL_FACEBOOK_NAME = 'Angelic Atelier';
const SOCIAL_FACEBOOK_FALLBACK_URL = 'https://www.facebook.com/search/pages/?q=Angelic%20Atelier';

/* ---- Homepage content (names are looked up in the database) ------------ */
const FEATURED_PRODUCT_NAMES = ['Flora', 'Ynez', 'Eloise', 'Vivian'];
const HERO_SLIDES = [
    ['Flora', 'Ynez'],
    ['Vivian', 'Eloise'],
    ['Daphne', 'Ysabelle'],
];

/*
 * Where to centre each product's main photo when it is cropped to a square
 * ("x% y%"). Purely presentational; products not listed use the default.
 */
const IMAGE_FOCUS_DEFAULT = '50% 45%';
const IMAGE_FOCUS = [
    'Ynez'     => '50% 96%',
    'Vivian'   => '50% 62%',
    'Eloise'   => '50% 30%',
    'Fleurelle'=> '50% 60%',
    'Levvy'    => '50% 85%',
];
