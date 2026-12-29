<?php
// The four NCR starting cities for "{City} to X" route pages (ncr-route-builder.php).
// Each city has its own pickup points, the road out of the city for each direction, a traffic tip and a short intro,
// so a Noida page reads differently from a Gurgaon page for the same destination.
if (basename($_SERVER['SCRIPT_FILENAME']) === 'ncr-origins.php') { header('Location: destinations.php', true, 301); exit; }

$ncr_origins = [
    'noida' => [
        'name' => 'Noida',
        'long_name' => 'Noida & Greater Noida',
        'city_page' => 'tempo-traveller-on-rent-in-noida.php',
        'hubs' => ['Sector 18', 'Sector 62', 'Pari Chowk (Greater Noida)'],
        // Road out of the city for each direction. {P} = destination, {HILL} = "Garhwal hill roads" etc.
        'roads' => [
            'garhwal' => 'Noida → NH-9 via Ghaziabad → Delhi–Meerut Expressway → Meerut → Muzaffarnagar → Roorkee → Haridwar/Dehradun, then {LAST} to {P}.',
            'kumaon' => 'Noida → NH-9 via Ghaziabad → Hapur → Moradabad → Rampur → Rudrapur/Haldwani, then {LAST} to {P}.',
            'north' => 'Noida → Eastern Peripheral Expressway from Greater Noida (skips Delhi traffic) → Kundli → NH-44 via Panipat, Karnal and Ambala, then on to {P}.',
            'himachal' => 'Noida → Eastern Peripheral Expressway (skips Delhi traffic) → Kundli → NH-44 to Ambala, then via Chandigarh, Kiratpur or Una into the hills to {P}.',
            'jammu' => 'Noida → Eastern Peripheral Expressway → Kundli → NH-44 via Ambala, Ludhiana, Jalandhar and Pathankot to Jammu{THEN}',
            'west' => 'Noida → DND Flyway → Faridabad → Delhi–Mumbai Expressway near Sohna, or NH-48 via Gurugram, then on state highways to {P}.',
            'south' => 'Noida → Yamuna Expressway from Pari Chowk → Agra → Gwalior on NH-44, then onwards to {P}.',
            'braj' => 'Noida → Yamuna Expressway from Pari Chowk (via Jewar and Tappal) → Mathura/Agra exits → {P}.',
            'east' => 'Noida → Yamuna Expressway from Pari Chowk → Agra–Lucknow Expressway, or NH-9 via Ghaziabad, depending on which part of the state {P} is in.',
            'haryana' => 'Out of Noida on the DND Flyway or the Eastern Peripheral Expressway, then NH-44, NH-48 or NH-9 depending on which side of Delhi {P} is.',
        ],
        'tip' => 'Leave Noida by 5–6 am to clear the DND, Kalindi Kunj and Mahamaya flyover traffic before the office rush.',
        'intro' => 'Noida groups – IT teams from Sector 62 and the expressway offices, housing-society families and Greater Noida college students – usually want to start from their own gate rather than travel into Delhi first. We send the tempo traveller to your sector, society or office, so the whole group boards in one place.',
        'pickups' => [
            'Noida & Greater Noida' => ['fa-location-dot', ['Sector 15', 'Sector 18', 'Sector 27', 'Sector 37', 'Sector 44', 'Sector 50', 'Sector 51', 'Sector 62', 'Sector 63', 'Sector 76', 'Sector 78', 'Sector 93', 'Sector 100', 'Sector 104', 'Sector 110', 'Sector 120', 'Sector 128', 'Sector 137', 'Sector 143', 'Sector 150', 'Noida Extension (Greater Noida West)', 'Gaur City', 'Pari Chowk', 'Knowledge Park', 'Alpha & Beta Sectors']],
            'Metro Stations' => ['fa-train-subway', ['Noida City Centre Metro', 'Noida Sector 18 Metro', 'Botanical Garden Metro', 'Noida Sector 52 Metro', 'Noida Electronic City Metro', 'Pari Chowk Metro (Aqua Line)', 'Knowledge Park II Metro']],
            'Landmarks & Offices' => ['fa-landmark', ['DLF Mall of India', 'The Great India Place', 'Atta Market', 'Film City', 'Okhla Bird Sanctuary', 'ISKCON Noida', 'India Expo Centre & Mart', 'Buddh International Circuit', 'Amity University', 'Noida–Greater Noida Expressway offices']],
            'Airport & Stations Nearby' => ['fa-plane', ['Delhi Airport (IGI) T1 & T3', 'Anand Vihar Railway Terminal', 'Hazrat Nizamuddin Railway Station', 'Ghaziabad Railway Station']],
        ],
    ],
    'gurgaon' => [
        'name' => 'Gurgaon',
        'long_name' => 'Gurgaon (Gurugram)',
        'city_page' => 'tempo-traveller-on-rent-in-gurgaon.php',
        'hubs' => ['Cyber Hub', 'Golf Course Road', 'Sector 29'],
        'roads' => [
            'garhwal' => 'Gurgaon → KMP and Eastern Peripheral Expressways around Delhi → Delhi–Meerut Expressway at Duhai → Muzaffarnagar → Roorkee → Haridwar/Dehradun, then {LAST} to {P}.',
            'kumaon' => 'Gurgaon → KMP and Eastern Peripheral Expressways around Delhi → NH-9 at Dasna → Hapur → Moradabad → Rudrapur/Haldwani, then {LAST} to {P}.',
            'north' => 'Gurgaon → KMP Expressway from Manesar (no Delhi traffic) → Kundli → NH-44 via Panipat, Karnal and Ambala, then on to {P}.',
            'himachal' => 'Gurgaon → KMP Expressway (no Delhi traffic) → Kundli → NH-44 to Ambala, then via Chandigarh, Kiratpur or Una into the hills to {P}.',
            'jammu' => 'Gurgaon → KMP Expressway → Kundli → NH-44 via Ambala, Ludhiana, Jalandhar and Pathankot to Jammu{THEN}',
            'west' => 'Gurgaon → NH-48 (Delhi–Jaipur highway) via Manesar and Behror, or the Delhi–Mumbai Expressway from Sohna, then on state highways to {P}.',
            'south' => 'Gurgaon → KMP Expressway to Palwal → NH-19 → Mathura → Agra → Gwalior on NH-44, then onwards to {P}.',
            'braj' => 'Gurgaon → KMP Expressway to Palwal → NH-19 (Mathura Road) via Hodal and Kosi Kalan → {P}.',
            'east' => 'Gurgaon → KMP Expressway to Palwal → NH-19 or the Yamuna Expressway towards Agra and Lucknow, depending on which part of the state {P} is in.',
            'haryana' => 'Out of Gurgaon on NH-48, the KMP Expressway or the Sohna road, depending on which side of Gurgaon {P} is.',
        ],
        'tip' => 'Leave Gurgaon by 5–6 am to beat the Rajiv Chowk, Hero Honda Chowk and NH-48 office traffic.',
        'intro' => 'Gurgaon bookings are mostly corporate – team offsites, client visits and annual trips from Cyber City, Golf Course Road and the Sohna Road offices – along with family and wedding groups from the DLF phases and the new sectors. We pick up from your office tower, condominium or hotel lobby.',
        'pickups' => [
            'Gurgaon Areas' => ['fa-location-dot', ['DLF Phase 1–5', 'Cyber City', 'Golf Course Road', 'Golf Course Extension Road', 'Sohna Road', 'MG Road', 'Sector 14', 'Sector 29', 'Sector 44', 'Sector 56', 'Sector 57', 'Sushant Lok', 'South City', 'Palam Vihar', 'Nirvana Country', 'Udyog Vihar', 'New Gurgaon (Sectors 82–95)', 'Dwarka Expressway sectors', 'Manesar']],
            'Metro Stations' => ['fa-train-subway', ['Millennium City Centre Metro', 'IFFCO Chowk Metro', 'MG Road Metro', 'Sikanderpur Metro', 'Guru Dronacharya Metro', 'Cyber City Rapid Metro']],
            'Hotels & Landmarks' => ['fa-hotel', ['Cyber Hub', 'Ambience Mall', 'Galleria Market', 'Leisure Valley Park', 'Sultanpur National Park', 'Medanta Hospital', 'The Oberoi Gurgaon', 'The Leela Ambience Gurugram', 'Trident Gurgaon', 'Hyatt Regency Gurgaon', 'The Westin Gurgaon', 'ITC Grand Bharat']],
            'Airport & Stations Nearby' => ['fa-plane', ['Delhi Airport (IGI) T1 & T3', 'Gurgaon Railway Station', 'Rajiv Chowk Bus Stand', 'Delhi Cantt Railway Station']],
        ],
    ],
    'ghaziabad' => [
        'name' => 'Ghaziabad',
        'long_name' => 'Ghaziabad',
        'city_page' => 'tempo-traveller-on-rent-in-ghaziabad.php',
        'hubs' => ['Indirapuram', 'Vaishali', 'Raj Nagar Extension'],
        'roads' => [
            'garhwal' => 'Ghaziabad → Delhi–Meerut Expressway → Meerut → Muzaffarnagar → Roorkee → Haridwar/Dehradun, then {LAST} to {P}.',
            'kumaon' => 'Ghaziabad → NH-9 → Hapur → Moradabad → Rampur → Rudrapur/Haldwani, then {LAST} to {P}.',
            'north' => 'Ghaziabad → Eastern Peripheral Expressway (skips Delhi traffic) → Kundli → NH-44 via Panipat, Karnal and Ambala, then on to {P}.',
            'himachal' => 'Ghaziabad → Eastern Peripheral Expressway (skips Delhi traffic) → Kundli → NH-44 to Ambala, then via Chandigarh, Kiratpur or Una into the hills to {P}.',
            'jammu' => 'Ghaziabad → Eastern Peripheral Expressway → Kundli → NH-44 via Ambala, Ludhiana, Jalandhar and Pathankot to Jammu{THEN}',
            'west' => 'Ghaziabad → Eastern Peripheral and KMP Expressways around Delhi → NH-48 at Manesar or the Delhi–Mumbai Expressway, then on state highways to {P}.',
            'south' => 'Ghaziabad → Greater Noida → Yamuna Expressway → Agra → Gwalior on NH-44, then onwards to {P}.',
            'braj' => 'Ghaziabad → Greater Noida → Yamuna Expressway → Mathura/Agra exits → {P}.',
            'east' => 'Ghaziabad → NH-9 (Lucknow highway) via Hapur, or the Yamuna Expressway via Greater Noida, depending on which part of the state {P} is in.',
            'haryana' => 'Out of Ghaziabad on the Eastern Peripheral Expressway, then NH-44, NH-48 or NH-9 depending on which side of Delhi {P} is.',
        ],
        'tip' => 'Leave Ghaziabad by 5–6 am to get past the Hindon bridge, Meerut Road and NH-9 traffic before it builds up.',
        'intro' => 'Ghaziabad is the natural starting point for the Haridwar, Rishikesh and Kumaon side, since the Delhi–Meerut Expressway and NH-9 both begin here. Families from Indirapuram, Vaishali and Raj Nagar Extension book us for darshan trips, weddings and hill holidays, and we pick up from your society gate.',
        'pickups' => [
            'Ghaziabad Areas' => ['fa-location-dot', ['Indirapuram', 'Vaishali', 'Vasundhara', 'Kaushambi', 'Raj Nagar', 'Raj Nagar Extension', 'Crossings Republik', 'Kavi Nagar', 'Shastri Nagar', 'Nehru Nagar', 'Govindpuram', 'Sahibabad', 'Mohan Nagar', 'Siddharth Vihar', 'Shipra Suncity', 'Loni', 'Modinagar']],
            'Metro & Namo Bharat Stations' => ['fa-train-subway', ['Vaishali Metro', 'Kaushambi Metro', 'Shaheed Sthal (New Bus Adda) Metro', 'Hindon River Metro', 'Mohan Nagar Metro', 'Sahibabad Namo Bharat', 'Ghaziabad Namo Bharat', 'Duhai Namo Bharat']],
            'Landmarks' => ['fa-landmark', ['Shipra Mall', 'Swarn Jayanti Park', 'ISKCON Ghaziabad', 'Dudheshwar Nath Temple', 'City Forest', 'Hindon Airport']],
            'Stations Nearby' => ['fa-train', ['Ghaziabad Railway Station', 'Anand Vihar Railway Terminal', 'ISBT Anand Vihar', 'Delhi Airport (IGI) T1 & T3']],
        ],
    ],
    'faridabad' => [
        'name' => 'Faridabad',
        'long_name' => 'Faridabad',
        'city_page' => 'tempo-traveller-on-rent-in-faridabad.php',
        'hubs' => ['Sector 15', 'NIT Faridabad', 'Badarpur Border'],
        'roads' => [
            'garhwal' => 'Faridabad → Eastern Peripheral Expressway (via Palwal) or DND → Delhi–Meerut Expressway → Muzaffarnagar → Roorkee → Haridwar/Dehradun, then {LAST} to {P}.',
            'kumaon' => 'Faridabad → Eastern Peripheral Expressway (via Palwal) → NH-9 at Dasna → Hapur → Moradabad → Rudrapur/Haldwani, then {LAST} to {P}.',
            'north' => 'Faridabad → KMP Expressway from Palwal (skips Delhi traffic) → Kundli → NH-44 via Panipat, Karnal and Ambala, then on to {P}.',
            'himachal' => 'Faridabad → KMP Expressway from Palwal (skips Delhi traffic) → Kundli → NH-44 to Ambala, then via Chandigarh, Kiratpur or Una into the hills to {P}.',
            'jammu' => 'Faridabad → KMP Expressway → Kundli → NH-44 via Ambala, Ludhiana, Jalandhar and Pathankot to Jammu{THEN}',
            'west' => 'Faridabad → Delhi–Mumbai Expressway via the Faridabad–Sohna link, or NH-48 via Gurugram, then on state highways to {P}.',
            'south' => 'Faridabad → NH-19 (Mathura Road) → Palwal → Mathura → Agra → Gwalior on NH-44, then onwards to {P}.',
            'braj' => 'Faridabad → NH-19 (Mathura Road) via Ballabgarh, Palwal and Kosi Kalan → {P}.',
            'east' => 'Faridabad → NH-19 (Mathura Road) to Mathura and Agra, or the Yamuna Expressway, depending on which part of the state {P} is in.',
            'haryana' => 'Out of Faridabad on NH-19, the KMP Expressway or the Gurugram road, depending on which side of Faridabad {P} is.',
        ],
        'tip' => 'Leave Faridabad by 5–6 am to beat the Mathura Road, Badarpur Border and Bata Chowk traffic.',
        'intro' => 'Faridabad sits on NH-19 (Mathura Road), so it is the quickest NCR start for Mathura, Vrindavan and Agra, and the Delhi–Mumbai Expressway link makes Rajasthan easy too. Families from the NIT, the sectors and Greater Faridabad book us for darshan trips, weddings and holidays, with pickup at the door.',
        'pickups' => [
            'Faridabad Areas' => ['fa-location-dot', ['NIT 1–5', 'Sector 9–12', 'Sector 15', 'Sector 16', 'Sector 21', 'Sector 28', 'Sector 37', 'Sector 46', 'Old Faridabad', 'Ballabgarh', 'Greater Faridabad (Neharpar)', 'Surajkund', 'Charmwood Village', 'Eros Garden', 'Badarpur Border', 'Palwal']],
            'Metro Stations (Violet Line)' => ['fa-train-subway', ['Badarpur Border Metro', 'Sarai Metro', 'NHPC Chowk Metro', 'Sector 28 Metro', 'Badkhal Mor Metro', 'Old Faridabad Metro', 'Neelam Chowk Ajronda Metro', 'Bata Chowk Metro', 'Escorts Mujesar Metro', 'Raja Nahar Singh (Ballabgarh) Metro']],
            'Hotels & Landmarks' => ['fa-hotel', ['Surajkund', 'Badkhal Lake', 'Crown Interiorz Mall', 'ISKCON Faridabad', 'Asian Hospital', 'Amrita Hospital', 'Radisson Blu Faridabad', 'Vivanta Surajkund']],
            'Stations Nearby' => ['fa-train', ['Faridabad Railway Station', 'Faridabad New Town Station', 'Ballabgarh Railway Station', 'Hazrat Nizamuddin Railway Station', 'Delhi Airport (IGI) T1 & T3']],
        ],
    ],
];

// Mathura–Agra side of UP: reached on the Yamuna Expressway or NH-19 (Mathura Road)
$ncr_braj = ['agra', 'mathura', 'vrindavan', 'fatehpur-sikri', 'firozabad', 'govardhan', 'barsana', 'achhnera', 'bichpuri', 'kosi-kalan', 'shikohabad', 'etawah', 'tundla'];

// Popular destinations: linked first from the city pages and between route pages (all NCR pages are open to Google since 29 Dec 2026).
$ncr_indexed = ['agra', 'amritsar', 'chandigarh', 'dehradun', 'dharamshala', 'haridwar', 'jaipur', 'jodhpur', 'lucknow', 'manali', 'mussoorie', 'nainital', 'rishikesh', 'shimla', 'udaipur', 'varanasi',
    'mathura', 'vrindavan', 'kedarnath', 'badrinath', 'kasol', 'dalhousie', 'kasauli', 'jim-corbett', 'ranikhet', 'almora', 'kausani', 'auli', 'chopta', 'lansdowne', 'bhimtal', 'mukteshwar', 'vaishno-devi',
    'khatu-shyam', 'salasar', 'pushkar', 'ajmer', 'jaisalmer', 'mount-abu', 'ranthambore', 'alwar', 'neemrana', 'ayodhya', 'prayagraj', 'kurukshetra', 'kullu', 'spiti-valley', 'gangotri', 'yamunotri', 'kufri'];

// Links from a city page (e.g. tempo-traveller-on-rent-in-noida.php) to its popular outstation route pages
function ncr_city_routes($origin) {
    global $ncr_origins, $ncr_indexed, $routes_data, $ncr_routes;
    require_once 'routes-data.php';
    require_once 'ncr-routes-data.php';
    $links = [];
    foreach ($ncr_indexed as $slug) {
        if (!isset($ncr_routes[$origin][$slug], $routes_data[$slug])) continue;
        $links[$origin . '-to-' . $slug . '-tempo-on-rent.php'] = $ncr_origins[$origin]['name'] . ' to ' . $routes_data[$slug][0] . ' Tempo Traveller';
    }
    return $links;
}
