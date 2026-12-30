<?php
// What each shared photo actually shows, for alt text and schema ImageObject captions (Google Images / Lens).
// Route pages reuse one photo per state, so the alt says what is in the photo AND which trip the page is for.
// Keep descriptions to what is really visible; do not name a place the photo may not show.

function dtt_img_desc($path) {
    static $map = [
        'agra-hero-bg' => 'Taj Mahal, Agra at sunset',
        'agra-hero' => 'Taj Mahal, Agra reflected in the river at sunset',
        'amritsar-hero-bg' => 'Golden Temple, Amritsar lit up at dusk',
        'chandigarh-hero-bg' => 'Lake with a garden walkway at sunset',
        'chardham-hero-bg' => 'Himalayan temple below snowy peaks on the Char Dham route',
        'dehradun-hero-bg' => 'Green hills and valley at sunset',
        'dharamshala-hero-bg' => 'Hill town with prayer flags and snowy peaks',
        'golden-triangle-hero-bg' => 'Rajasthan hill fort above a lake at sunset',
        'haridwar-hero-bg' => 'Temples and ghats on the Ganga at sunset',
        'himachal-hero-bg' => 'Snowy Himalayan peaks above a green river valley',
        'jaipur-hero-bg' => 'Hawa Mahal, Jaipur at sunset',
        'jodhpur-hero-bg' => 'Mehrangarh Fort above the blue houses of Jodhpur',
        'mehrangarh-jodhpur-bg' => 'Mehrangarh Fort above the blue houses of Jodhpur',
        'kashmir-hero-bg' => 'Shikara boats on a lake below snowy mountains, Kashmir',
        'leh-ladakh-hero-bg' => 'Blue mountain lake between bare brown hills, Ladakh',
        'lucknow-hero-bg' => 'Nawabi-style monument reflected in water at sunset',
        'manali-hero-bg' => 'Snowy peaks above a pine valley and river',
        'shimla-hero-bg' => 'Snowy peaks above a pine valley and river',
        'mussoorie-hero-bg' => 'Green Himalayan foothills at sunrise',
        'nainital-hero-bg' => 'Hill lake surrounded by a town at sunset',
        'pilgrimage-hero-bg' => 'Temple towers lit with lamps and a crowd of devotees',
        'rajasthan-hero-bg' => 'Camels on sand dunes with a desert fort at sunset',
        'rishikesh-hero-bg' => 'Suspension bridge over the Ganga between green hills',
        'udaipur-hero-bg' => 'Palace on a lake at sunset',
        'uttarakhand-hero-bg' => 'Misty Himalayan lake below snowy peaks',
        'varanasi-hero-bg' => 'Varanasi ghats and temples on the Ganga at sunset',
        'wildlife-hero-bg' => 'Tiger resting in a green jungle near a safari jeep',
        'maintempotraveller' => 'White tempo travellers with famous tourist places behind them',
        'abouttempotraveller' => 'White tempo traveller with happy travellers on a beach trip',
        'tempo12' => 'White 12 seater tempo traveller, side view',
        'tempo10str' => 'White tempo traveller parked outdoors',
    ];
    $key = preg_replace('/\.(webp|png|jpe?g)$/i', '', basename((string) $path));
    return isset($map[$key]) ? $map[$key] : '';
}

// "Hawa Mahal, Jaipur at sunset – Delhi to Jaipur tempo traveller on rent"
function dtt_img_alt($path, $context) {
    $desc = dtt_img_desc($path);
    if ($desc === '') return $context;
    return $context === '' ? $desc : $desc . ' – ' . $context;
}

// schema.org ImageObject for a site photo
function dtt_image_object($path, $caption) {
    $url = 'https://www.delhitempotravelleronrent.com/' . ltrim((string) $path, '/');
    $o = ['@type' => 'ImageObject', 'contentUrl' => $url, 'url' => $url, 'caption' => $caption, 'name' => $caption];
    $file = __DIR__ . '/' . ltrim(parse_url((string) $path, PHP_URL_PATH), '/');
    $size = is_file($file) ? @getimagesize($file) : false;
    if ($size) { $o['width'] = $size[0]; $o['height'] = $size[1]; }
    return $o;
}
