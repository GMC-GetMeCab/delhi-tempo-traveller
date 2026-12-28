<?php
// Builds a "{City} to X" route page for the NCR starting cities (Noida, Gurgaon, Ghaziabad, Faridabad), then renders it with trip-page.php.
// Each page file only sets $route_origin and $route_slug and includes this file.
// Distances come from ncr-routes-data.php (worked out per city, not copied from Delhi). Rates follow the fleet.php rate card.
// Only the popular destinations in $ncr_indexed are open to Google; the rest are noindex,follow and stay out of the sitemap.
if (!isset($route_slug, $route_origin)) { header('Location: destinations.php', true, 301); exit; }
require_once 'routes-data.php';
require_once 'route-about.php';
require_once 'ncr-origins.php';
require_once 'ncr-routes-data.php';
if (!isset($ncr_origins[$route_origin], $routes_data[$route_slug], $ncr_routes[$route_origin][$route_slug])) {
    header('Location: destinations.php', true, 301);
    exit;
}

$o = $ncr_origins[$route_origin];
$from = $o['name'];
list($place, $state, $delhi_km, $is_hill, $attractions) = $routes_data[$route_slug];
$km = (int) $ncr_routes[$route_origin][$route_slug];
$site_url = 'https://www.delhitempotravelleronrent.com';
$page_file = $route_origin . '-to-' . $route_slug . '-tempo-on-rent.php';
$delhi_file = 'delhi-to-' . $route_slug . '-tempo-on-rent.php';
$canonical_url = $site_url . '/' . $page_file;
$is_indexed = in_array($route_slug, $ncr_indexed, true);
if (!$is_indexed) $robots_meta = 'noindex, follow';

$inr = function ($n) {
    $n = (string) (int) round($n);
    if (strlen($n) <= 3) return '₹' . $n;
    $last3 = substr($n, -3);
    $rest = substr($n, 0, -3);
    $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
    return '₹' . $rest . ',' . $last3;
};
$route_rates = [
    ['12 Seater', 'Tempo Traveller', 30],
    ['16 Seater', 'Tempo Traveller', 35],
    ['20 Seater', 'Tempo Traveller', 40],
];
$round_km = 2 * $km;
$one_day_km = max($round_km, 250);
$two_day_km = max($round_km, 500);
$suggested_days = max(1, (int) ceil(($round_km - 100) / 400));
$suggested_km = max($round_km, $suggested_days * 250);
$days_word = $suggested_days === 1 ? '1 day' : $suggested_days . ' days';
$travel_time = route_travel_time($km, $is_hill);
$hours = route_drive_hours($km, $is_hill);
$short_place = trim(preg_replace('/\s*\(.*?\)/', '', $place));

// ---------------------------------------------------------------------------
// Route out of this city
// ---------------------------------------------------------------------------
$kumaon = ['almora', 'bhimtal', 'bhowali-range', 'binsar', 'bageshwar', 'champawat', 'chaubatia', 'chaukhutiya', 'chaukori', 'dharchula', 'dwarahat', 'haldwani', 'jeolikote', 'kathgodam', 'kausani', 'kapkot', 'lalkuan', 'mukteshwar', 'munsiyari', 'munsyari', 'naukuchiatal', 'pithoragarh', 'ranikhet', 'reetha-sahib', 'sattal', 'someshwar', 'tanakpur', 'khatima', 'sitarganj', 'kichha', 'rudrapur', 'pantnagar', 'gadarpur', 'bazpur', 'kashipur-uttarakhand', 'jaspur', 'ramnagar', 'jim-corbett'];
$char_dham = ['badrinath', 'kedarnath', 'gangotri', 'yamunotri', 'hemkunt-sahib', 'gaurikund'];
$high_altitude = ['kaza', 'spiti-valley', 'keylong', 'rohtang-la-pass', 'kalpa', 'kinnaur', 'pahalgam', 'auli', 'munsiyari', 'munsyari', 'dharchula', 'chopta', 'sankri'];
switch ($state) {
    case 'Uttarakhand': $dir = in_array($route_slug, $kumaon, true) ? 'kumaon' : 'garhwal'; break;
    case 'Himachal Pradesh': $dir = 'himachal'; break;
    case 'Punjab': case 'Chandigarh': $dir = 'north'; break;
    case 'Jammu and Kashmir': $dir = 'jammu'; break;
    case 'Haryana': $dir = 'haryana'; break;
    case 'Rajasthan': case 'Gujarat': $dir = 'west'; break;
    case 'Madhya Pradesh': $dir = 'south'; break;
    default: $dir = in_array($route_slug, $ncr_braj, true) ? 'braj' : 'east';
}
if ($km >= 1000) {
    $route_text = 'A long-distance drive of about ' . $km . ' km from ' . $from . ' on the national highway and expressway network. It is usually covered over two days with a night halt on the way.';
} else {
    $last = $dir === 'kumaon' ? ($is_hill ? 'Kumaon hill roads' : 'local roads') : ($is_hill ? 'Garhwal hill roads' : 'local roads');
    $route_text = strtr($o['roads'][$dir], [
        '{P}' => $place,
        '{LAST}' => $last,
        '{THEN}' => $route_slug === 'jammu' ? '.' : ', then on to ' . $place . '.',
    ]);
}

// How it compares with starting from Delhi
$diff = $km - $delhi_km;
if ($diff <= -10) $vs_delhi = 'That is about ' . abs($diff) . ' km less than starting from central Delhi (about ' . $delhi_km . ' km), because ' . $from . ' is already on the ' . $place . ' side of the city.';
elseif ($diff >= 10) $vs_delhi = 'That is about ' . $diff . ' km more than starting from central Delhi (about ' . $delhi_km . ' km), as ' . $from . ' is on the far side of the city for this route.';
else $vs_delhi = 'That is about the same as starting from central Delhi (about ' . $delhi_km . ' km).';

if (in_array($route_slug, $char_dham, true)) {
    $best_time = 'May–June and September–October. The shrine is open roughly from May to November and closes in winter; avoid the July–August monsoon.';
    $best_short = 'May-Oct';
} elseif (in_array($route_slug, $high_altitude, true)) {
    $best_time = 'May/June to October, when the high roads are open. Heavy snow can close the route in winter.';
    $best_short = 'May-Oct';
} elseif ($is_hill) {
    $best_time = 'March to June and September to November are the most pleasant. Winter brings snow at higher places; the July–August monsoon can cause landslides.';
    $best_short = 'Mar-Jun';
} else {
    $best_time = 'October to March is the most comfortable. Summer afternoons (April–June) get very hot, so start early.';
    $best_short = 'Oct-Mar';
}

$tip = $o['tip'];
if ($hours >= 12) $tip .= ' This is a long drive, so plan a night halt on the way; a driver night charge applies if the driver drives between 10 PM and 6 AM.';
elseif ($is_hill) $tip .= ' The AC is switched off on hill roads, so keep a light jacket and motion-sickness tablets handy.';
elseif ($km <= 150) $tip .= ' It is an easy same-day trip and you can be back in ' . $from . ' the same evening. Billing is a minimum of 250 km per day.';
else $tip .= ' Tell us your stops in advance and we will plan the halts and timings for your group.';

$attr_text = $attractions ? implode(', ', $attractions) : '';
$region = in_array($state, ['Himachal Pradesh', 'Punjab', 'Haryana', 'Chandigarh', 'Jammu and Kashmir'], true) ? 'hp'
    : ($state === 'Uttarakhand' ? 'uk' : (in_array($state, ['Rajasthan', 'Gujarat'], true) ? 'raj' : 'up'));
$hero_by_state = [
    'Rajasthan' => 'images/rajasthan-hero-bg.webp',
    'Gujarat' => 'images/rajasthan-hero-bg.webp',
    'Uttarakhand' => 'images/uttarakhand-hero-bg.webp',
    'Himachal Pradesh' => 'images/himachal-hero-bg.webp',
    'Jammu and Kashmir' => 'images/kashmir-hero-bg.webp',
    'Punjab' => 'images/amritsar-hero-bg.webp',
    'Haryana' => 'images/chandigarh-hero-bg.webp',
    'Chandigarh' => 'images/chandigarh-hero-bg.webp',
];
$hero_image = isset($hero_by_state[$state]) ? $hero_by_state[$state] : 'images/maintempotraveller.jpg';

// ---------------------------------------------------------------------------
// Fares from this city's distance
// ---------------------------------------------------------------------------
$price_rows = [];
foreach ($route_rates as $r) {
    $price_rows[] = [
        'vehicle' => $r[1],
        'seats' => $r[0],
        'rate' => '₹' . $r[2] . '/km',
        'prices' => [
            ['One Way', $inr($one_day_km * ($r[2] - 2))],
            ['1-Day Round Trip', $inr($one_day_km * $r[2])],
            ['2-Day Round Trip', $inr($two_day_km * $r[2])],
        ],
    ];
}
$price_rows[] = [
    'vehicle' => 'Maharaja Tempo',
    'seats' => '9-16 Seater',
    'rate' => '₹35-40/km',
    'prices' => [['One Way', ''], ['1-Day Round Trip', ''], ['2-Day Round Trip', '']],
];
$cost12 = $inr($suggested_km * 30);
$cost16 = $inr($suggested_km * 35);
$cost20 = $inr($suggested_km * 40);

// ---------------------------------------------------------------------------
// Route guide, about, FAQs
// ---------------------------------------------------------------------------
$guide = [
    ['Distance & time', 'About ' . $km . ' km by road from ' . $from . ', usually ' . $travel_time . ' in a tempo traveller depending on traffic and breaks. ' . $vs_delhi],
    ['Best route', $route_text],
    $attr_text !== ''
        ? ['Places to visit', $attr_text . '.']
        : ['Places to visit', 'Tell us your plans and we will cover local temples, markets and sights in and around ' . $place . ' in the same trip.'],
    ['Best time to go', $best_time],
    ['Travel tip', $tip],
];

$about_intro = isset($route_about[$route_slug]) ? $route_about[$route_slug] : '';
$haystack = strtolower($about_intro . ' ' . $attr_text . ' ' . $route_slug);
$has = function (array $words) use ($haystack) {
    foreach ($words as $w) if (strpos($haystack, $w) !== false) return true;
    return false;
};
if ($has(['national park', 'tiger', 'safari', 'wildlife sanctuary', 'corbett'])) $trip_type = 'wildlife';
// A hill station with one temple on its list (e.g. Manali, Hadimba Temple) is still a hill trip; strong pilgrimage words win
elseif (in_array($route_slug, $char_dham, true) || $has(['gurdwara', 'dargah', 'shrine', 'jyotirlinga', 'dham', 'sahib', 'balaji', 'shakti', 'pilgrim', 'holy', 'sacred', 'krishna', 'ganga'])) $trip_type = 'pilgrimage';
elseif ($is_hill) $trip_type = 'hill';
elseif ($has(['temple', 'mandir'])) $trip_type = 'pilgrimage';
elseif ($has(['fort', 'palace', 'haveli', 'unesco', 'monument', 'heritage'])) $trip_type = 'heritage';
else $trip_type = 'general';

$kw = '<strong>' . $from . ' to ' . $short_place . ' tempo traveller</strong>';
$who = [
    'wildlife' => 'From ' . $from . ', our ' . $kw . ' is mostly booked by families, friends and school groups for safari weekends. The vehicle drops you at the gate and the resort, waits while you are in the park and keeps the group and its camera gear together.',
    'pilgrimage' => 'Families, satsang groups and society temple committees from ' . $from . ' book our ' . $kw . ' for darshan trips. The driver plans the start time around aarti and darshan, waits while you visit, and the boot takes luggage, prasad and puja items for everyone.',
    'hill' => 'Our ' . $kw . ' is a favourite with ' . $from . ' friend groups, college trips and office teams for summer holidays and long weekends. Everyone travels together, stops for photos whenever they like, and the high roof and pushback seats make the hill drive easy.',
    'heritage' => 'History lovers, families and student groups from ' . $from . ' book our ' . $kw . ' for heritage tours. You can cover the forts, palaces and old markets at your own pace with the vehicle waiting at each stop.',
    'general' => 'Our ' . $kw . ' is booked from ' . $from . ' for family functions, weddings, visits to relatives, business trips and sightseeing. Tell us your plan and we will suggest the right vehicle size, start time and stops.',
];

$about = [];
$about[] = 'By road, ' . $place . ' is about <strong>' . $km . ' km</strong> from ' . $from . ', usually <strong>' . $travel_time . '</strong> in a tempo traveller. ' . $route_text . ' ' . $vs_delhi;
$about[] = $who[$trip_type];
$p = '<strong>Best time to visit:</strong> ' . $best_time;
$p .= $attr_text !== '' ? ' Popular places to cover on the trip include ' . $attr_text . '.' : '';
$about[] = $p;
$about[] = 'For a ' . $days_word . ' round trip from ' . $from . ' (about ' . $suggested_km . ' km), a 12 seater costs around <strong>' . $cost12 . '</strong>, roughly <strong>' . $inr($suggested_km * 30 / 12) . ' per person</strong> for a full group of 12, plus toll, state tax, parking, driver allowance, night charge and GST. Use the calculator above for your own dates, or call <strong>+91 7290885949</strong> for an exact quote.';
$about[] = 'Starting from Delhi instead? See our <a href="' . $delhi_file . '">Delhi to ' . $place . ' tempo traveller</a> page. For local trips, weddings and airport transfers in ' . $from . ', see <a href="' . $o['city_page'] . '">tempo traveller on rent in ' . $from . '</a>.';

$pick_sample = array_slice($o['pickups'][array_keys($o['pickups'])[0]][1], 0, 6);
$faqs = [
    ['How far is ' . $place . ' from ' . $from . ' by road?', 'About <strong>' . $km . ' km</strong>, which usually takes <strong>' . $travel_time . '</strong> in a tempo traveller with normal breaks. ' . $vs_delhi],
    ['Which route does the driver take from ' . $from . ' to ' . $place . '?', $route_text . ' The driver may change the road on the day to avoid traffic jams or road work.'],
    ['Where in ' . $from . ' can you pick up our group?', 'Anywhere in ' . $o['long_name'] . ' – for example ' . implode(', ', $pick_sample) . '. We also pick up from metro stations, hotels, offices and the airport. Share the exact address when you book.'],
    ['How much does a tempo traveller from ' . $from . ' to ' . $place . ' cost?', 'For a ' . $days_word . ' round trip (about ' . $suggested_km . ' km), a 12 seater is around <strong>' . $cost12 . '</strong>, a 16 seater around <strong>' . $cost16 . '</strong> and a 20 seater around <strong>' . $cost20 . '</strong>, plus toll, state tax, parking, driver allowance, night charge and GST. Billing is per km with a minimum of 250 km per day.'],
    ['Is the per-km rate from ' . $from . ' different from Delhi?', 'No. The rate card is the same – ₹30/km for a 12 seater, ₹35/km for a 16 seater and ₹40/km for a 20 seater. Only the distance changes: about ' . $km . ' km one way from ' . $from . ' against about ' . $delhi_km . ' km from Delhi.'],
    ['What time should we leave ' . $from . ' for ' . $place . '?', $tip],
];

// Other places from the same city: same state first, then closest distance
$nearby = [];
$cands = [];
foreach ($ncr_routes[$route_origin] as $slug => $okm) {
    if ($slug === $route_slug || !isset($routes_data[$slug])) continue;
    $cands[$slug] = abs($okm - $km) + ($routes_data[$slug][1] === $state ? 0 : 100000) + (in_array($slug, $ncr_indexed, true) ? 0 : 50);
}
asort($cands);
foreach (array_slice($cands, 0, 11, true) as $slug => $unused) {
    $nearby[$route_origin . '-to-' . $slug . '-tempo-on-rent.php'] = $from . ' to ' . $routes_data[$slug][0] . ' Tempo Traveller';
}
$nearby[$delhi_file] = 'Delhi to ' . $place . ' Tempo Traveller';

// Pickup points of this city
$localities = [];
foreach ($o['pickups'] as $group => $g) $localities[$group] = ['icon' => $g[0], 'items' => $g[1]];

// ---------------------------------------------------------------------------
// Title, meta tags and the page
// ---------------------------------------------------------------------------
$page_title = $from . ' to ' . $place . ' Tempo Traveller – ' . $km . ' km, from ₹30/km';
if (strlen($page_title) > 70) $page_title = $from . ' to ' . $short_place . ' Tempo Traveller on Rent';
$page_description = 'Hire a tempo traveller from ' . $from . ' to ' . $place . ' (about ' . $km . ' km, ' . $travel_time . '). Pickup from ' . implode(', ', $o['hubs']) . ' or anywhere in ' . $from . '. 9 to 25 seater, from ₹30/km.';
$og_title = $from . ' to ' . $place . ' Tempo Traveller on Rent';
$og_description = $page_description;
$twitter_title = $og_title;
$twitter_description = $page_description;
$page_image_alt = $og_title;
$meta_keywords = strtolower($from . ' to ' . $short_place . ' tempo traveller, tempo traveller from ' . $from . ' to ' . $short_place . ', ' . $from . ' to ' . $short_place . ' tempo on rent, 12 seater tempo traveller ' . $from . ', tempo traveller on rent in ' . $from);

$trip = [
    'kind' => 'route',
    'own_content' => true,
    'from' => $from,
    'place' => $place,
    'name' => $place,
    'h1' => $from . ' to ' . $place . ' Tempo Traveller on Rent',
    'hero_image' => $hero_image,
    'hero_alt' => $from . ' to ' . $place . ' tempo traveller on rent',
    'price_from' => '₹30',
    'price_unit' => '/km',
    'distance_km' => $km,
    'lead' => 'Book a 9 to 25 seater tempo traveller from ' . $from . ' to ' . $place . ' with pickup from ' . implode(', ', $o['hubs']) . ' or anywhere in ' . $o['long_name'] . '. About ' . $km . ' km, ' . $travel_time . ', from ₹30/km.',
    'facts' => [
        [$km . ' km', 'Distance', 'fas fa-road'],
        [$travel_time, 'Travel Time', 'fas fa-clock'],
        ['9-25 Seats', 'Vehicle Options', 'fas fa-users'],
        [$best_short, 'Best Time', 'fas fa-calendar-check'],
    ],
    'intro' => [
        $o['intro'],
        'For ' . $place . ', the drive from ' . $from . ' is about <strong>' . $km . ' km</strong> (' . $travel_time . '). ' . $vs_delhi . ' Pick a 12, 16 or 20 seater, a bigger tempo for large groups, or a Maharaja tempo for extra comfort – the fare is per km with no hidden charges.',
    ],
    'features' => [
        '9, 12, 16, 20 & 25 Seater Tempo',
        'Pickup Anywhere in ' . $from,
        'Experienced Outstation Drivers',
        'Same Per-km Rates as Delhi',
        'Open 24 Hours for Booking & Support',
        'Fully Insured Vehicles',
        'Clean & Sanitized',
        'Instant Confirmation',
    ],
    'about' => $about,
    'localities' => $localities,
    'extras_strip' => true,
    'guide' => $guide,
    'highlights' => [],
    'price_rows' => $price_rows,
    'reviews' => [],
    'faqs' => $faqs,
    'nearby' => $nearby,
    'searches' => [
        $from . ' to ' . $short_place . ' Tempo Traveller',
        $short_place . ' Tempo Traveller from ' . $from,
        '12 Seater Tempo Traveller ' . $from . ' to ' . $short_place,
        'Tempo Traveller on Rent in ' . $from,
    ],
    'text' => [
        'overview_h2' => $from . ' to ' . $place . ' Tempo Traveller Service',
        'faq_intro' => 'Quick answers about travelling from ' . $from . ' to ' . $place . ' by tempo traveller.',
        'about_h2' => 'About ' . $place . ' & Your Tempo Traveller Trip from ' . $from,
        'pickup_h3' => 'Tempo Traveller Pickup Points in ' . $o['long_name'],
        'pickup_intro' => 'We pick up your group from home, office, hotel, metro station or the airport. Popular pickup points in ' . $from . ':',
        'pickup_dd' => 'Anywhere in ' . $o['long_name'],
    ],
    'region' => $region,
    'calculator' => [
        'mode' => 'route',
        'distance' => $km,
        'vehicles' => [
            [30, '12 Seater - ₹30/km'],
            [35, '16 Seater - ₹35/km'],
            [40, '20 Seater - ₹40/km'],
            [43, '25 Seater - ₹43/km'],
            [35, 'Maharaja 9 Seater - ₹35/km'],
            [35, 'Maharaja 12 Seater - ₹35/km'],
            [40, 'Maharaja 16 Seater - ₹40/km'],
        ],
        'distance_label' => 'One-way Distance (km)',
        'days' => $suggested_days,
        'message_title' => $from . ' to ' . $place . ' Tempo on Rent',
        'extra_line' => null,
    ],
];

include 'trip-page.php';
