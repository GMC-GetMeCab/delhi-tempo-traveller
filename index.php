<?php
require_once 'image-meta.php';
// ---------------------------------------------------------------------------
// Quote form handler: validates the enquiry and forwards it to WhatsApp.
// Works without JavaScript (plain POST → 302 redirect to wa.me).
// ---------------------------------------------------------------------------
$whatsapp_number = '917290885949';
$quote_errors = [];
$quote = ['name' => '', 'phone' => '', 'pickup' => '', 'destination' => '', 'travel_date' => '', 'vehicle' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quote_submit'])) {
    foreach ($quote as $key => $unused) {
        $quote[$key] = trim(strip_tags((string) filter_input(INPUT_POST, $key)));
    }
    if (!empty($_POST['website'])) {
        // Honeypot filled in: silently ignore bots.
        header('Location: index.php');
        exit;
    }
    if ($quote['name'] === '') $quote_errors[] = 'Please enter your name.';
    if (!preg_match('/^[0-9+\s-]{10,15}$/', $quote['phone'])) $quote_errors[] = 'Please enter a valid mobile number.';
    if ($quote['pickup'] === '') $quote_errors[] = 'Please enter your pickup location.';
    if ($quote['destination'] === '') $quote_errors[] = 'Please enter your destination.';
    if ($quote['travel_date'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $quote['travel_date'])) $quote_errors[] = 'Please choose a valid travel date.';

    if (empty($quote_errors)) {
        $message = "New Tempo Traveller Enquiry\n"
            . "Name: {$quote['name']}\n"
            . "Mobile: {$quote['phone']}\n"
            . "Pickup: {$quote['pickup']}\n"
            . "Destination: {$quote['destination']}\n"
            . 'Travel Date: ' . ($quote['travel_date'] !== '' ? date('d M Y', strtotime($quote['travel_date'])) : 'Not decided') . "\n"
            . 'Vehicle: ' . ($quote['vehicle'] !== '' ? $quote['vehicle'] : 'Please suggest');
        header('Location: https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode($message));
        exit;
    }
}

// Home page SEO variables
$page_title = 'Tempo Traveller on Rent in Delhi | 12, 16, 20 & 25 Seater with Driver';
$meta_title = $page_title;
$page_description = 'Tempo traveller on rent in Delhi with driver: 12, 16, 20 and 25 seater AC tempo travellers and 9, 12 and 16 seater Maharaja tempos from ₹30/km. Begumpur, opp. Rohini Sector-22. Open 24 hours, call +91 7290885949.';
$meta_keywords = 'tempo traveller on rent in delhi, tempo traveller hire in delhi, 12 seater tempo traveller delhi, 16 seater tempo traveller delhi, 20 seater tempo traveller delhi, maharaja tempo traveller delhi, tempo traveller rohini';
$og_title = 'Tempo Traveller on Rent in Delhi | 12, 16, 20 & 25 Seater';
$og_description = '12, 16, 20 and 25 seater AC tempo travellers and 9, 12 and 16 seater Maharaja tempos with driver, from ₹30/km. Pickup anywhere in Delhi NCR.';
$twitter_title = 'Tempo Traveller on Rent in Delhi | 12, 16, 20 & 25 Seater';
$twitter_description = 'Affordable & luxury tempo traveller hire in Delhi NCR for outstation tours, family trips, and corporate events with experienced drivers.';
$canonical_url = 'https://www.delhitempotravelleronrent.com/';
$page_css = ['blog.css', 'home.css'];

$home_faqs = [
    ['What is the tempo traveller on rent rate per km in Delhi?', 'A 12 seater tempo traveller starts at ₹30/km, a 16 seater at ₹35/km, a 20 seater at ₹40/km and a 25 seater at ₹43/km. Maharaja tempos are ₹35/km for the 9 seater, ₹35/km for the 12 seater and ₹40/km for the 16 seater. Outstation trips are billed for at least 250 km a day, and the final fare depends on the route, days and vehicle.'],
    ['Are toll, parking and driver allowance included in the rate?', 'No. The per km rate includes fuel only. Toll tax, state tax, parking, driver allowance, the ₹500 driver night charge (10 PM to 6 AM) and GST are extra. Before you book we send an itemised quote with every extra charge listed, so there are no hidden charges after the trip.'],
    ['Can we book a tempo traveller for a personal or private group trip?', 'Yes. The whole vehicle is booked only for your group, whether it is family, friends, a kitty party, a wedding party or an office team. You choose the pickup point, stops and timing, and no other passengers are added. Tell us the group size and we suggest the right seater.'],
    ['How do I book and how much advance do I pay?', 'Call or WhatsApp +91 7290885949 with your date, route, pickup point and number of people. We send a clear quote, and a small advance confirms the booking; the rest is paid at the start of or during the trip. The confirmation comes on WhatsApp, and the driver\'s name and number are shared before the trip.'],
    ['Do you give tempo travellers for local use in Delhi?', 'Yes. We do local hire across Delhi NCR in 8 hours / 80 km and 12 hours / 120 km packages. Local hire is ideal for Delhi sightseeing, wedding guest transfers, airport pickup and drop, and family functions. Share the date, hours and places to get a quote.'],
    ['Which should I choose: 9, 12, 16, 20 or 25 seater?', 'A 9 seater Maharaja suits a small family that wants extra comfort, and a 12 seater suits families and groups of 10 to 12 people. A 16 seater fits big families and office teams, while the 20 and 25 seaters suit weddings, school trips and large groups. Tell us your group size and we suggest the right vehicle, so you never pay for seats you do not need.'],
    ['How is a Maharaja tempo traveller different from a normal one?', 'A Maharaja tempo has recliner or captain seats, more legroom, a luxury interior, a refrigerator and WiFi. It is more comfortable than a normal pushback tempo for long journeys, trips with senior citizens and premium family tours. It comes as a 9 seater, 12 seater and 16 seater.'],
    ['Does the tempo traveller come with a driver?', 'Yes. Every tempo traveller comes with an experienced commercial driver; we do not offer self drive. Our drivers know Delhi NCR well and are experienced on hill routes such as Manali, Shimla, Haridwar and the Char Dham.'],
    ['Will the AC work in hilly areas?', 'The AC runs fully on plains and highways. On steep hill climbs the driver may switch the AC off for a while to reduce the load on the engine. This is needed for safety and vehicle performance, so we tell you about it before you book.'],
    ['Where is the pickup? Do you offer doorstep pickup?', 'Yes. We pick up from your doorstep anywhere in Delhi NCR: your home, hotel, IGI Airport T1 or T3, New Delhi Railway Station or any one point you choose. For pickups from Noida, Gurgaon, Ghaziabad or Faridabad, tell us in advance so the vehicle reaches on time.'],
    ['What if I need to cancel or change the date?', 'If you tell us before the trip, we change the date subject to vehicle availability. On cancellation, the advance refund depends on how many days before the trip date you cancel. The exact policy is sent on WhatsApp with your booking confirmation.'],
    ['Can I see the vehicle before booking?', 'Yes. You can visit our point in Begumpur, opposite Rohini Sector-22, to check the vehicle condition, seat comfort and luggage space. Please call before you come so the seater you want to see is there.'],
];
// Home page structured data, printed in <head> by header.php instead of the shared site schema
$skip_site_schema = true;
$page_schema = <<<'SCHEMA'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "AutoRental",
      "@id": "https://www.delhitempotravelleronrent.com/#serviceprovider",
      "name": "Delhi Tempo Traveller on Rent",
      "url": "https://www.delhitempotravelleronrent.com/",
      "logo": "https://www.delhitempotravelleronrent.com/images/logo.png",
      "image": "https://www.delhitempotravelleronrent.com/images/maintempotraveller.jpg",
      "telephone": "+91-7290885949",
      "email": "bookingsgetmecab@gmail.com",
      "priceRange": "₹₹",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "B/2A, Khasra No-16/5, Near Jai Mata Bakery, Opposite Rohini Sector-22, Begumpur",
        "addressLocality": "Delhi",
        "addressRegion": "Delhi",
        "postalCode": "110086",
        "addressCountry": "IN"
      },
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
          "Sunday"
        ],
        "opens": "00:00",
        "closes": "23:59"
      },
      "areaServed": [
        {
          "@type": "City",
          "name": "Delhi"
        },
        {
          "@type": "City",
          "name": "Noida"
        },
        {
          "@type": "City",
          "name": "Gurgaon"
        },
        {
          "@type": "City",
          "name": "Ghaziabad"
        },
        {
          "@type": "City",
          "name": "Faridabad"
        }
      ],
      "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Tempo Traveller Rental Services",
        "itemListElement": [
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "12 Seater Tempo Traveller on Rent",
              "description": "2x1 pushback seats, AC, from ₹30/km."
            }
          },
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "16 Seater Tempo Traveller on Rent",
              "description": "Pushback seats, AC, large windows, from ₹35/km."
            }
          },
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "20 Seater Tempo Traveller on Rent",
              "description": "For weddings and large groups, AC, from ₹40/km."
            }
          },
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "25 Seater Tempo Traveller on Rent",
              "description": "For school trips and big groups, AC, from ₹43/km."
            }
          },
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "9 Seater Maharaja Tempo Traveller",
              "description": "Recliner seats and luxury interiors for small families, from ₹35/km."
            }
          },
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "12 Seater Maharaja Tempo Traveller",
              "description": "Recliner seats and luxury interiors, from ₹35/km."
            }
          },
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "16 Seater Maharaja Tempo Traveller",
              "description": "Recliner seats for VIP and corporate groups, from ₹40/km."
            }
          }
        ]
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://www.delhitempotravelleronrent.com/#webpage",
      "url": "https://www.delhitempotravelleronrent.com/",
      "name": "Tempo Traveller on Rent in Delhi | 12, 16, 20 & 25 Seater with Driver",
      "description": "Book luxury tempo travellers on rent from Delhi for local sightseeing and outstation trips with experienced drivers at honest rates.",
      "inLanguage": "en",
      "isPartOf": {
        "@type": "WebSite",
        "@id": "https://www.delhitempotravelleronrent.com/#website",
        "url": "https://www.delhitempotravelleronrent.com/",
        "name": "Delhi Tempo Traveller on Rent"
      }
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.delhitempotravelleronrent.com/#faq",
      "mainEntity": %FAQ%
    }
  ]
}
</script>
SCHEMA;
$page_schema = str_replace('%FAQ%', json_encode(array_map(function ($f) {
    return ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]];
}, $home_faqs), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), $page_schema);
$page_schema .= "\n";

include 'header.php';

$vehicles = [
    ['12 Seater Tempo Traveller', 'Families & small groups', 30, 'Most Booked', false, ['Pushback seats', 'Air conditioned', 'Music system', 'Charging points']],
    ['16 Seater Tempo Traveller', 'Office teams & big families', 35, 'Best Value', false, ['Pushback seats', 'Air conditioned', 'Large windows', 'Luggage carrier']],
    ['20 Seater Tempo Traveller', 'Weddings & large groups', 40, 'Large Groups', false, ['Comfort seating', 'Air conditioned', 'Music system', 'Charging points']],
    ['25 Seater Tempo Traveller', 'School trips & big groups', 43, 'Big Groups', false, ['Pushback seats', 'Air conditioned', 'Extra luggage space', 'Charging points']],
    ['9 Seater Maharaja Tempo', 'Small families, extra comfort', 35, 'Luxury', true, ['Recliner seats', 'Refrigerator', 'WiFi', 'Luxury interiors'], 'tempo10str.webp'],
    ['12 Seater Maharaja Tempo', 'Premium family & group tours', 35, 'Luxury', true, ['Recliner seats', 'Refrigerator', 'WiFi', 'Luxury interiors']],
    ['16 Seater Maharaja Tempo', 'VIP & corporate groups', 40, 'Luxury', true, ['Recliner seats', 'Refrigerator', 'WiFi', 'Luxury interiors']],
];
$popular_routes = [
    ['manali', 'Manali', '540 km', '12-14 hrs', 30],
    ['agra', 'Agra', '230 km', '4-5 hrs', 30],
    ['jaipur', 'Jaipur', '280 km', '5-6 hrs', 30],
    ['haridwar', 'Haridwar', '220 km', '5-6 hrs', 30],
    ['rishikesh', 'Rishikesh', '240 km', '6-7 hrs', 30],
    ['nainital', 'Nainital', '320 km', '7-8 hrs', 30],
    ['mussoorie', 'Mussoorie', '280 km', '7-8 hrs', 30],
    ['amritsar', 'Amritsar', '450 km', '8-9 hrs', 30],
];
$packages = [
    ['chardham-tempo-package.php', 'Char Dham Yatra', 'chardham', '10-12 Days', '₹8,000/day'],
    ['golden-triangle-tempo-package.php', 'Golden Triangle Tour', 'golden-triangle', '5-7 Days', '₹30/km'],
    ['himachal-tempo-package.php', 'Himachal Tour', 'himachal', '7-9 Days', '₹30/km'],
    ['uttarakhand-tempo-package.php', 'Uttarakhand Tour', 'uttarakhand', '8-10 Days', '₹30/km'],
    ['kashmir-tempo-package.php', 'Kashmir Tour', 'kashmir', '7-9 Days', '₹30/km'],
    ['leh-ladakh-tempo-package.php', 'Leh Ladakh Tour', 'leh-ladakh', '10-12 Days', '₹8,000/day'],
    ['rajasthan-tempo-package.php', 'Rajasthan Tour', 'rajasthan', '10-12 Days', '₹30/km'],
    ['pilgrimage-tempo-package.php', 'Pilgrimage Tours', 'pilgrimage', '10-15 Days', '₹30/km'],
    ['wildlife-tempo-package.php', 'Wildlife Safari Tour', 'wildlife', '5-7 Days', '₹30/km'],
];
// Home page guide: one plain guide about hiring a tempo traveller in Delhi (the seater pages have the details)
$guide_intro = 'A tempo traveller keeps your whole group in one vehicle, with one driver, one bill and room for everyone\'s luggage. Here is what to know before you hire one in Delhi: which size to pick, what it costs, what is included and how booking works.';
$guide_sections = [
    ['fa-people-group', 'Which size do you need?', [
        'Count everyone who is travelling, including children, and leave a little room for luggage. A <a href="12-seater-tempo-traveller-on-rent-in-delhi.php">12 seater tempo traveller</a> suits a family or a group of friends of 8 to 11 people. The <a href="16-seater-tempo-traveller-on-rent-in-delhi.php">16 seater</a> is the usual choice for office teams and two families travelling together, and the <a href="20-seater-tempo-traveller-on-rent-in-delhi.php">20 seater</a> and 25 seater are for weddings, school trips and large groups.',
        'If comfort matters more than seats, the <a href="maharaja-tempo-traveller-on-rent-in-delhi.php">Maharaja tempo traveller</a> (9, 12 or 16 seats) has recliner seats and a more spacious cabin. Not sure? Tell us the group size and the route and we will suggest the right vehicle.',
    ]],
    ['fa-indian-rupee-sign', 'What does it cost?', [
        'Outstation trips are charged per kilometre: ₹30/km for the 12 seater, ₹35/km for the 16 seater, ₹40/km for the 20 seater and ₹43/km for the 25 seater. Maharaja tempos are ₹35/km for the 9 seater, ₹35/km for the 12 seater and ₹40/km for the 16 seater. A day is billed for at least 250 km.',
        'For example, a same-day Delhi – Agra – Delhi trip is about 460 km, so a 12 seater comes to about ₹13,800 plus the extras below. The <a href="#instant-quote">fare calculator</a> above gives you an estimate for any route in a few seconds.',
    ]],
    ['fa-receipt', 'What is included and what is extra', [
        'The per km rate includes fuel. Toll tax, state tax, parking, driver allowance, driver night charge and GST are extra, and we list them in your quote before you book, so the final bill has no surprises. On hill routes the AC is switched off, as the climb needs the engine\'s full power.',
    ]],
    ['fa-location-dot', 'Pickup from anywhere in Delhi NCR', [
        'We are based in Begumpur, opposite Rohini Sector-22, so pickups in Rohini, Pitampura, Shalimar Bagh, Prashant Vihar, Bawana, Narela and the rest of North Delhi are quick. We pick up across Delhi as well, from homes, hotels and offices, from IGI Airport and from the New Delhi, Old Delhi and Hazrat Nizamuddin railway stations.',
        'Groups starting outside Delhi can book from <a href="tempo-traveller-on-rent-in-noida.php">Noida</a>, <a href="tempo-traveller-on-rent-in-gurgaon.php">Gurugram</a>, <a href="tempo-traveller-on-rent-in-ghaziabad.php">Ghaziabad</a> and <a href="tempo-traveller-on-rent-in-faridabad.php">Faridabad</a>.',
    ]],
    ['fa-scale-balanced', 'One tempo traveller or several cars?', [
        'For a group of 10 or more, one tempo traveller is usually cheaper than three or four cabs: you pay one driver, one set of tolls and one parking fee, and nobody gets left behind at a dhaba or a wrong turn. The group stays together, plans change in one phone call and there is space for everyone\'s bags in one place.',
        'Cars still make sense for a small family of four, or when people start from very different places. For groups of 30 and more, a bus may suit better. Our guides on <a href="12-16-20-seater-tempo-traveller-which-to-choose.php">choosing between a 12, 16 and 20 seater</a> and <a href="tempo-traveller-vs-force-urbania-vs-mini-bus.php">tempo traveller vs Force Urbania vs mini bus</a> explain the choice in more detail.',
    ]],
    ['fa-mountain', 'Planning a hill trip from Delhi', [
        'For Manali, Shimla, Nainital, Mussoorie or the Char Dham, start early in the morning so the mountain part of the drive happens in daylight, and plan a night halt on longer routes instead of driving straight through. Keep a day spare in winter and in the monsoon, when roads can close for a few hours.',
        'Our drivers do these routes regularly and know the safe halts and food stops on the way. Remember that the AC is switched off on hill climbs, so carry a light jacket even in summer, and keep medicines for travel sickness handy for children and elders.',
    ]],
    ['fa-champagne-glasses', 'Weddings, events and local hire', [
        'For weddings in Delhi NCR, tempo travellers move guests between the hotel, the venue and the station without a fleet of cars to manage. Tell us the number of guests, the timings and the places, and we will suggest how many vehicles you need and plan the rounds.',
        'We also do local hire for office outings, airport and station transfers, school and college trips and city sightseeing in Delhi. Share the date, the hours you need and the places to visit, and we will send a quote for the day.',
    ]],
    ['fa-route', 'Popular trips from Delhi', [
        'The most booked trips are weekend runs to <a href="delhi-to-agra-tempo-on-rent.php">Agra</a> (about 230 km), <a href="delhi-to-jaipur-tempo-on-rent.php">Jaipur</a> (280 km), <a href="delhi-to-haridwar-tempo-on-rent.php">Haridwar</a> and <a href="delhi-to-rishikesh-tempo-on-rent.php">Rishikesh</a> (220 to 240 km), and longer hill trips to <a href="delhi-to-manali-tempo-on-rent.php">Manali</a>, <a href="delhi-to-nainital-tempo-on-rent.php">Nainital</a> and <a href="delhi-to-mussoorie-tempo-on-rent.php">Mussoorie</a>. Pilgrim groups book the <a href="chardham-tempo-package.php">Char Dham Yatra</a> and Mathura – Vrindavan.',
        'For weddings and events in Delhi, one or two tempo travellers often work out cheaper and simpler than a fleet of cars, and everyone arrives together.',
    ]],
    ['fa-circle-check', 'How booking works', [
        'Call or WhatsApp <a href="tel:+917290885949">+91 7290885949</a> (open 24 hours) or fill in the quote form at the top of this page. Share your travel date, pickup point, destination and number of people. We send you a clear quote with the vehicle, the rate and the extras, and your booking is confirmed once you agree. Book early for wedding dates, long weekends and the summer holidays, when vehicles get booked fast.',
    ]],
];
function wa_link($text) { return 'https://wa.me/917290885949?text=' . rawurlencode($text); }
?>

<main class="home">

    <!-- ============ HERO + QUOTE FORM ============ -->
    <section class="hero-home" id="home">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="hero-badge"><b>Open 24 Hours</b></span>
                <h1>Tempo Traveller on Rent in <span>Delhi</span></h1>
                <p class="hero-lead">Comfortable, safe and affordable group travel across Delhi NCR and North India. Hire a 12, 16, 20 or 25 seater AC tempo traveller or a luxury 9, 12 or 16 seater Maharaja tempo with an experienced driver, starting at just ₹30/km.</p>
                <ul class="hero-points">
                    <li><i class="fas fa-check"></i>Experienced drivers who know every North India route</li>
                    <li><i class="fas fa-check"></i>Clean, well-maintained AC vehicles from 9 to 25 seats</li>
                    <li><i class="fas fa-check"></i>Transparent pricing: only fuel included, all extras shared upfront</li>
                </ul>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="tel:+917290885949"><i class="fas fa-phone-alt"></i> Call +91 7290885949</a>
                    <a class="btn btn-ghost" href="<?php echo wa_link('Hi, I need a tempo traveller on rent in Delhi'); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Chat on WhatsApp</a>
                </div>
                <div class="hero-quick">
                    <span>Popular:</span>
                    <a href="delhi-to-agra-tempo-on-rent.php">Agra</a>
                    <a href="delhi-to-manali-tempo-on-rent.php">Manali</a>
                    <a href="delhi-to-rishikesh-tempo-on-rent.php">Rishikesh</a>
                    <a href="delhi-to-jaipur-tempo-on-rent.php">Jaipur</a>
                    <a href="chardham-tempo-package.php">Char Dham</a>
                </div>
            </div>

            <div class="quote-card" id="quote">
                <div class="quote-card-head">
                    <h2>Get a Free Quote</h2>
                    <p><i class="fab fa-whatsapp"></i> Fast reply on WhatsApp, usually within minutes</p>
                </div>
                <form class="quote-form" method="post" action="index.php#quote" novalidate>
                    <?php if (!empty($quote_errors)): ?>
                        <div class="form-errors" role="alert"><?php echo implode('<br>', array_map('htmlspecialchars', $quote_errors)); ?></div>
                    <?php endif; ?>
                    <div class="field">
                        <label for="q-name">Your name</label>
                        <div class="control"><i class="fas fa-user"></i><input id="q-name" name="name" type="text" autocomplete="name" placeholder="Full name" required value="<?php echo htmlspecialchars($quote['name']); ?>"></div>
                    </div>
                    <div class="field">
                        <label for="q-phone">Mobile number</label>
                        <div class="control"><i class="fas fa-phone-alt"></i><input id="q-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="10-digit mobile" required pattern="[0-9+\s-]{10,15}" value="<?php echo htmlspecialchars($quote['phone']); ?>"></div>
                    </div>
                    <div class="field">
                        <label for="q-pickup">Pickup location</label>
                        <div class="control"><i class="fas fa-map-marker-alt"></i><input id="q-pickup" name="pickup" type="text" placeholder="e.g. Dwarka, Noida" required value="<?php echo htmlspecialchars($quote['pickup']); ?>"></div>
                    </div>
                    <div class="field">
                        <label for="q-destination">Destination</label>
                        <div class="control"><i class="fas fa-flag-checkered"></i><input id="q-destination" name="destination" type="text" list="destinations" placeholder="e.g. Manali" required value="<?php echo htmlspecialchars($quote['destination']); ?>"></div>
                        <datalist id="destinations">
                            <?php foreach ($nav_routes as $name): ?><option value="<?php echo $name; ?>"><?php endforeach; ?>
                            <option value="Char Dham Yatra"><option value="Local Delhi NCR"><option value="Airport transfer">
                        </datalist>
                    </div>
                    <div class="field">
                        <label for="q-date">Travel date</label>
                        <div class="control"><i class="fas fa-calendar-alt"></i><input id="q-date" name="travel_date" type="date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($quote['travel_date']); ?>"></div>
                    </div>
                    <div class="field">
                        <label for="q-vehicle">Vehicle</label>
                        <div class="control"><i class="fas fa-van-shuttle"></i>
                            <select id="q-vehicle" name="vehicle">
                                <option value="">Help me choose</option>
                                <?php foreach ($vehicles as $v): ?>
                                    <option<?php echo $quote['vehicle'] === $v[0] ? ' selected' : ''; ?>><?php echo $v[0]; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="hp-field" aria-hidden="true"><label for="q-website">Website</label><input id="q-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
                    <button class="btn btn-primary btn-block full" type="submit" name="quote_submit" value="1"><i class="fab fa-whatsapp"></i> Get My Quote on WhatsApp</button>
                    <p class="form-note full"><i class="fas fa-lock"></i> No spam. We only use your number to send your quote.</p>
                </form>
            </div>
        </div>
    </section>

    <!-- ============ STATS ============ -->
    <div class="container stats-wrap">
        <div class="stats-bar">
            <div class="stat"><span class="ico"><i class="fas fa-award"></i></span><div><strong><span data-count="10">10</span>+ Years</strong><span>In group travel</span></div></div>
            <div class="stat"><span class="ico"><i class="fas fa-users"></i></span><div><strong><span data-count="500">500</span>+</strong><span>Happy clients</span></div></div>
            <div class="stat"><span class="ico"><i class="fas fa-van-shuttle"></i></span><div><strong><span data-count="20">20</span>+</strong><span>Vehicles in fleet</span></div></div>
            <div class="stat"><span class="ico"><i class="fas fa-map-location-dot"></i></span><div><strong><span data-count="25">25</span>+</strong><span>Routes &amp; tours</span></div></div>
        </div>
    </div>

    <!-- ============ POPULAR ROUTES ============ -->
    <section class="sec" id="routes">
        <div class="container">
            <div class="sec-head sec-head-split reveal">
                <div>
                    <span class="eyebrow-tag">Popular Destinations</span>
                    <h2 class="section-title">Top Tempo Traveller Routes from Delhi</h2>
                </div>
                <p>Our most booked outstation trips, with distance, typical driving time and starting fare. <a href="services.php#routes">View all 16 routes →</a></p>
            </div>
            <div class="bento">
                <?php foreach ($popular_routes as $i => $r): ?>
                    <a class="route-card reveal<?php echo $i === 0 ? ' big' : ($i === 7 ? ' wide' : ''); ?>" href="delhi-to-<?php echo $r[0]; ?>-tempo-on-rent.php">
                        <img src="images/<?php echo $r[0]; ?>-hero-bg.webp" alt="<?php echo htmlspecialchars(dtt_img_alt($r[0] . '-hero-bg', 'Delhi to ' . $r[1] . ' tempo traveller on rent')); ?>" loading="lazy">
                        <span class="route-price">From ₹<?php echo $r[4]; ?>/km</span>
                        <div class="route-info">
                            <h3>Delhi to <?php echo $r[1]; ?></h3>
                            <div class="route-meta"><span><i class="fas fa-road"></i><?php echo $r[2]; ?></span><span><i class="far fa-clock"></i><?php echo $r[3]; ?></span></div>
                        </div>
                        <span class="go"><i class="fas fa-arrow-right"></i></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ============ FLEET ============ -->
    <section class="sec sec-soft" id="fleet">
        <div class="container">
            <div class="sec-head reveal">
                <span class="eyebrow-tag">Our Fleet</span>
                <h2 class="section-title">Choose Your Tempo Traveller</h2>
                <p class="section-sub">Standard AC tempo travellers for everyday group travel, and luxury Maharaja tempos when comfort matters most.</p>
            </div>
            <div class="fleet-tabs" role="tablist" aria-label="Vehicle type">
                <button type="button" role="tab" class="active" aria-selected="true" data-tab="standard"><i class="fas fa-van-shuttle"></i> Standard AC Tempo</button>
                <button type="button" role="tab" aria-selected="false" data-tab="luxury"><i class="fas fa-crown"></i> Luxury Maharaja</button>
            </div>
            <?php foreach (['standard' => false, 'luxury' => true] as $tab => $lux): ?>
            <div class="fleet-grid" data-panel="<?php echo $tab; ?>" role="tabpanel">
                <?php foreach ($vehicles as $v): if ($v[4] !== $lux) continue; ?>
                    <article class="vehicle<?php echo $lux ? ' lux' : ''; ?>">
                        <div class="vehicle-img">
                            <span class="vehicle-tag<?php echo $lux ? ' lux' : ''; ?>"><?php echo $v[3]; ?></span>
                            <img src="images/<?php echo isset($v[6]) ? $v[6] : 'tempo12.webp'; ?>" alt="<?php echo htmlspecialchars($v[0]); ?> on rent in Delhi" width="228" height="150" loading="lazy">
                        </div>
                        <div class="vehicle-body">
                            <div class="vehicle-top">
                                <div><h3><?php echo $v[0]; ?></h3><small><?php echo $v[1]; ?></small></div>
                                <div class="vehicle-price"><small>From</small><strong>₹<?php echo $v[2]; ?><em>/km</em></strong></div>
                            </div>
                            <ul class="vehicle-feats">
                                <?php foreach ($v[5] as $feat): ?><li><i class="fas fa-check-circle"></i><?php echo $feat; ?></li><?php endforeach; ?>
                            </ul>
                            <div class="vehicle-actions">
                                <a class="btn btn-primary" href="<?php echo wa_link('Hi, I want to book a ' . $v[0] . '. Please share availability and price.'); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Get Quote</a>
                                <a class="btn btn-outline" href="fleet.php">Details</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
            <p class="fleet-note">Starting per-km rates for outstation trips (minimum 250 km/day). <strong>Only fuel charge is included.</strong> Toll tax, state tax, parking, driver allowance, driver night charge and GST are extra. <strong>AC will be switched off in hilly areas.</strong></p>
        </div>
    </section>

    <!-- ============ INSTANT QUOTE CALCULATOR ============ -->
    <section class="sec" id="instant-quote">
        <div class="container">
            <div class="sec-head reveal">
                <span class="eyebrow-tag">Instant Quote</span>
                <h2 class="section-title">Tempo Traveller Fare Calculator</h2>
                <p class="section-sub">Pick your destination, vehicle and trip type to see an estimated fare instantly, then send it to us on WhatsApp for a confirmed quote.</p>
            </div>
            <?php require_once 'trips-index.php'; ?>
            <div class="calculator" id="calculator" data-whatsapp="917290885949" data-mode="route" data-title="Tempo Traveller on Rent from Delhi" data-extra-label="" data-extra-value="">
                <div class="calc-head">
                    <h3><i class="fas fa-calculator"></i> Get Instant Quote</h3>
                    <span class="calc-badge"><i class="fas fa-bolt"></i> Quick Estimate</span>
                </div>
                <div class="calc-body">
                    <div class="calc-grid four">
                        <label class="tf"><span><i class="fas fa-location-dot"></i> Destination</span>
                            <select id="calcDest">
                                <?php foreach ($trips_index as $file => $t): if ($t['kind'] !== 'route') continue; ?>
                                    <option value="<?php echo htmlspecialchars($file); ?>" data-km="<?php echo (int) $t['fact']; ?>"<?php echo $file === 'delhi-to-agra-tempo-on-rent.php' ? ' selected' : ''; ?>><?php echo htmlspecialchars(substr($t['name'], 9)); ?></option>
                                <?php endforeach; ?>
                                <option value="" data-km="">Other (enter distance)</option>
                            </select>
                        </label>
                        <label class="tf"><span><i class="fas fa-road"></i> One-way Distance (km)</span><input id="calcDistance" type="number" min="1" inputmode="numeric" value="230"></label>
                        <label class="tf"><span><i class="fas fa-van-shuttle"></i> Choose Vehicle</span>
                            <select id="calcVehicle">
                                <?php foreach ($vehicles as $v): ?><option value="<?php echo $v[2]; ?>"><?php echo htmlspecialchars(str_replace(' Tempo Traveller', '', $v[0])); ?> - ₹<?php echo $v[2]; ?>/km</option><?php endforeach; ?>
                            </select>
                        </label>
                        <label class="tf"><span><i class="fas fa-calendar-day"></i> Number of Days</span><input id="calcDays" type="number" min="1" max="60" inputmode="numeric" value="1"></label>
                    </div>
                    <div class="calc-grid two">
                        <label class="tf"><span><i class="fas fa-user"></i> Your Name</span><input id="calcName" type="text" autocomplete="name" placeholder="Enter your name"></label>
                        <label class="tf"><span><i class="fab fa-whatsapp"></i> WhatsApp Number</span><input id="calcPhone" type="tel" inputmode="tel" autocomplete="tel" placeholder="Enter phone number"></label>
                    </div>
                    <p class="calc-error" id="calcError" role="alert" hidden>Please enter your WhatsApp number so we can send your quote.</p>
                    <div class="calc-result">
                        <div>
                            <span class="calc-label">Estimated Total Price</span>
                            <strong class="calc-total">₹<span id="calcTotal">0</span></strong>
                            <small class="calc-extra"><i class="fas fa-road"></i> <span id="calcKm"></span> (round trip, min 250 km/day)</small>
                            <small class="calc-extra"><i class="fas fa-circle-info"></i> Only fuel included. Toll, state tax, parking, driver allowance, night charge &amp; GST extra. AC switched off in hilly areas.</small>
                        </div>
                        <button type="button" class="btn btn-wa" id="calcSend"><i class="fab fa-whatsapp"></i> Get Quote on WhatsApp</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ SERVICES ============ -->
    <section class="sec sec-soft" id="services">
        <div class="container">
            <div class="sec-head reveal">
                <span class="eyebrow-tag">What We Do</span>
                <h2 class="section-title">Tempo Traveller Services in Delhi NCR</h2>
                <p class="section-sub">One trusted operator for every kind of group journey, from a same-day trip to a two-week tour.</p>
            </div>
            <div class="services-grid">
                <a class="service reveal" href="services.php"><span class="ico"><i class="fas fa-road"></i></span><h3>Outstation Trips</h3><p>Hill stations, heritage cities and weekend getaways across North India, with drivers experienced on every route.</p><span class="more">Explore routes <i class="fas fa-arrow-right"></i></span></a>
                <a class="service reveal" href="services.php"><span class="ico"><i class="fas fa-city"></i></span><h3>Local Delhi NCR Hire</h3><p>City tours, shopping trips, family functions and full-day local use across Delhi, Noida, Gurugram and Faridabad.</p><span class="more">View services <i class="fas fa-arrow-right"></i></span></a>
                <a class="service reveal" href="services.php"><span class="ico"><i class="fas fa-plane-arrival"></i></span><h3>Airport Transfers</h3><p>Group pick-ups and drops at IGI Airport with room for all your luggage, day or night.</p><span class="more">View services <i class="fas fa-arrow-right"></i></span></a>
                <a class="service reveal" href="tempo-traveller-for-wedding-and-corporate-events-in-delhi.php"><span class="ico"><i class="fas fa-ring"></i></span><h3>Weddings &amp; Events</h3><p>Guest transfers, baraat movement and hotel–venue shuttles, planned so every guest arrives on time.</p><span class="more">Plan wedding transport <i class="fas fa-arrow-right"></i></span></a>
                <a class="service reveal" href="tempo-traveller-for-wedding-and-corporate-events-in-delhi.php"><span class="ico"><i class="fas fa-briefcase"></i></span><h3>Corporate Travel</h3><p>Offsites, conferences and employee transport with multiple pick-up points and a single consolidated invoice.</p><span class="more">Corporate travel <i class="fas fa-arrow-right"></i></span></a>
                <a class="service reveal" href="pilgrimage-tempo-package.php"><span class="ico"><i class="fas fa-om"></i></span><h3>Pilgrimage Tours</h3><p>Char Dham, Vaishno Devi, Haridwar–Rishikesh and more, with comfortable seating for elders on long journeys.</p><span class="more">Pilgrimage packages <i class="fas fa-arrow-right"></i></span></a>
            </div>
        </div>
    </section>

    <!-- ============ ABOUT / WHY US ============ -->
    <section class="sec sec-dark" id="about">
        <div class="container about-grid">
            <div class="about-media reveal">
                <img src="images/abouttempotraveller.webp" alt="<?php echo htmlspecialchars(dtt_img_alt('abouttempotraveller', 'tempo traveller for group tours from Delhi')); ?>" loading="lazy">
                <div class="about-badge"><strong>10+</strong><span>Years of trusted<br>group travel</span></div>
            </div>
            <div class="about-copy reveal">
                <span class="eyebrow-tag">Why Choose Us</span>
                <h2>About Our Tempo Traveller Rental Service in Delhi</h2>
                <p>With over 10 years of experience, we are one of Delhi’s most trusted tempo traveller rental services. We specialise in group travel: family holidays, pilgrimages, corporate outings, weddings and airport transfers across Delhi NCR and North India.</p>
                <p>Our fleet of well-maintained tempo travellers ranges from 9 to 25 seats, with pushback or recliner seats, powerful AC and charging points. Every vehicle is driven by a professional, courteous driver who knows Delhi NCR and the hills like the back of their hand.</p>
                <div class="why-list">
                    <div class="why-item"><i class="fas fa-user-tie"></i><div><h3>Professional drivers</h3><p>Experienced, polite and route-trained.</p></div></div>
                    <div class="why-item"><i class="fas fa-shield-alt"></i><div><h3>Safe &amp; insured</h3><p>Fully insured fleet with valid permits.</p></div></div>
                    <div class="why-item"><i class="fas fa-receipt"></i><div><h3>Transparent pricing</h3><p>Itemised quotes, no hidden charges.</p></div></div>
                    <div class="why-item"><i class="fas fa-spray-can-sparkles"></i><div><h3>Clean vehicles</h3><p>Sanitised and checked before every trip.</p></div></div>
                    <div class="why-item"><i class="fas fa-clock"></i><div><h3>On-time pickups</h3><p>Punctual, because your time matters.</p></div></div>
                    <div class="why-item"><i class="fas fa-headset"></i><div><h3>Open 24 Hours</h3><p>Call or WhatsApp us any time.</p></div></div>
                </div>
                <a class="btn btn-primary" href="about.php">More About Us <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- ============ HOW IT WORKS ============ -->
    <section class="sec sec-soft" id="how-it-works">
        <div class="container">
            <div class="sec-head">
                <span class="eyebrow-tag">Simple Booking</span>
                <h2 class="section-title">Book Your Tempo Traveller in 4 Easy Steps</h2>
            </div>
            <div class="steps">
                <div class="step reveal"><div class="ico"><i class="fas fa-clipboard-list"></i></div><h3>Share your trip</h3><p>Tell us your dates, route, pickup points and group size.</p></div>
                <div class="step reveal"><div class="ico"><i class="fas fa-file-invoice-dollar"></i></div><h3>Get a clear quote</h3><p>We suggest the right vehicle and send an itemised price.</p></div>
                <div class="step reveal"><div class="ico"><i class="fas fa-circle-check"></i></div><h3>Confirm booking</h3><p>Confirm with a small advance and receive driver details.</p></div>
                <div class="step reveal"><div class="ico"><i class="fas fa-van-shuttle"></i></div><h3>Enjoy the ride</h3><p>Doorstep pickup and a comfortable, stress-free journey.</p></div>
            </div>
        </div>
    </section>

    <!-- ============ PROMO ============ -->
    <section class="promo">
        <div class="container">
            <div class="promo-card reveal">
                <img src="images/chardham-hero-bg.webp" alt="<?php echo htmlspecialchars(dtt_img_alt('chardham-hero-bg', 'Char Dham Yatra tempo traveller package from Delhi')); ?>" loading="lazy">
                <div class="promo-copy">
                    <span class="eyebrow-tag light">Pilgrimage Special</span>
                    <h2>Char Dham Yatra by Tempo Traveller</h2>
                    <p>Yamunotri, Gangotri, Kedarnath and Badrinath in one comfortable 10–12 day journey, with a driver experienced on Garhwal hill roads. From ₹8,000/day.</p>
                    <div class="promo-actions">
                        <a class="btn btn-primary" href="chardham-tempo-package.php">View Package <i class="fas fa-arrow-right"></i></a>
                        <a class="btn btn-ghost" href="<?php echo wa_link('Hi, I want a quote for Char Dham Yatra by tempo traveller'); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Get Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ TOUR PACKAGES ============ -->
    <section class="sec" id="packages">
        <div class="container">
            <div class="sec-head">
                <span class="eyebrow-tag">Tour Packages</span>
                <h2 class="section-title">Tempo Traveller Tour Packages from Delhi</h2>
                <p class="section-sub">Multi-day tours with a dedicated tempo traveller and driver for your group.</p>
            </div>
            <div class="pkg-grid">
                <?php foreach ($packages as $p): ?>
                    <a class="pkg reveal" href="<?php echo $p[0]; ?>">
                        <img src="images/<?php echo $p[2]; ?>-hero-bg.webp" alt="<?php echo htmlspecialchars(dtt_img_alt($p[2] . '-hero-bg', $p[1] . ' tempo traveller package from Delhi')); ?>" loading="lazy">
                        <div>
                            <h3><?php echo $p[1]; ?></h3>
                            <div class="meta"><span><i class="far fa-calendar"></i><?php echo $p[3]; ?></span><span><i class="fas fa-location-dot"></i>Ex Delhi</span></div>
                            <div class="price">From <strong><?php echo $p[4]; ?></strong></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ============ REVIEWS ============ -->
    <section class="sec sec-soft" id="reviews">
        <div class="container">
            <div class="sec-head">
                <span class="eyebrow-tag">Reviews on Google</span>
                <h2 class="section-title">Customer Reviews</h2>
            </div>
            <?php include 'google-reviews.php'; ?>
        </div>
    </section>

    <!-- ============ TEMPO TRAVELLER GUIDE ============ -->
    <section class="sec" id="guide">
        <div class="container">
            <div class="sec-head">
                <span class="eyebrow-tag">Guide</span>
                <h2 class="section-title">Tempo Traveller on Rent in Delhi: What to Know</h2>
                <p class="section-sub guide-intro"><?php echo $guide_intro; ?></p>
            </div>
            <div class="guide-grid">
                <?php foreach ($guide_sections as $g): ?>
                    <article class="guide-card">
                        <h3><i class="fas <?php echo $g[0]; ?>"></i><?php echo $g[1]; ?></h3>
                        <?php foreach ($g[2] as $para): ?><p><?php echo $para; ?></p><?php endforeach; ?>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="center-cta guide-cta">
                <a class="btn btn-primary" href="#quote"><i class="fas fa-file-invoice"></i> Book Online</a>
                <a class="btn btn-outline" href="tel:+917290885949"><i class="fas fa-phone-alt"></i> Call +91 7290885949</a>
            </div>
        </div>
    </section>

    <!-- ============ FAQ ============ -->
    <section class="sec sec-soft" id="faq">
        <div class="container">
            <div class="sec-head">
                <span class="eyebrow-tag">FAQs</span>
                <h2 class="section-title">Frequently Asked Questions</h2>
            </div>
            <div class="faq-wrap">
                <?php foreach ($home_faqs as $i => $faq): ?>
                    <details class="faq-item"<?php echo $i === 0 ? ' open' : ''; ?>>
                        <summary><?php echo htmlspecialchars($faq[0]); ?></summary>
                        <div class="answer"><?php echo htmlspecialchars($faq[1]); ?></div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ============ LATEST BLOG POSTS ============ -->
    <section class="related-posts sec-soft-bg">
        <div class="container">
            <div class="sec-head">
                <span class="eyebrow-tag">Travel Guides</span>
                <h2 class="section-title">Latest Travel Guides</h2>
                <p class="section-sub">Prices, vehicle guides and complete trip plans for travelling by tempo traveller from Delhi.</p>
            </div>
            <div class="blog-grid">
                <?php require_once 'blog-data.php'; foreach (array_slice($blog_posts, 0, 3, true) as $slug => $p): ?>
                    <a class="blog-card" href="<?php echo $slug; ?>.php">
                        <div class="thumb">
                            <img src="<?php echo $p['image']; ?>" alt="<?php echo htmlspecialchars($p['image_alt']); ?>" loading="lazy">
                            <span class="cat"><?php echo htmlspecialchars($p['category']); ?></span>
                        </div>
                        <div class="body">
                            <div class="meta"><span><i class="far fa-clock"></i><?php echo $p['read_time']; ?></span></div>
                            <h3><?php echo htmlspecialchars($p['title']); ?></h3>
                            <p><?php echo htmlspecialchars($p['excerpt']); ?></p>
                            <span class="more">Read guide <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="center-cta"><a href="blog.php" class="btn btn-outline">View All Travel Guides <i class="fas fa-arrow-right"></i></a></div>
        </div>
    </section>
</main>
<script src="calculator.js?v=1" defer></script>

<script>
    (function () {
        // Fleet tabs
        var tabs = document.querySelectorAll('.fleet-tabs button');
        var panels = document.querySelectorAll('.fleet-grid[data-panel]');
        function show(name) {
            tabs.forEach(function (t) { var on = t.getAttribute('data-tab') === name; t.classList.toggle('active', on); t.setAttribute('aria-selected', on ? 'true' : 'false'); });
            panels.forEach(function (p) { p.hidden = p.getAttribute('data-panel') !== name; });
        }
        tabs.forEach(function (t) { t.addEventListener('click', function () { show(t.getAttribute('data-tab')); }); });
        show('standard');

        // Reveal on scroll + counters (content stays visible if JS or IntersectionObserver is unavailable)
        if (!('IntersectionObserver' in window)) return;
        document.documentElement.classList.add('js-reveal');
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (!en.isIntersecting) return;
                en.target.classList.add('in');
                io.unobserve(en.target);
            });
        }, { rootMargin: '0px 0px -8% 0px' });
        document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
        // Safety net: never leave content hidden if the observer does not fire
        setTimeout(function () { document.querySelectorAll('.reveal:not(.in)').forEach(function (el) { el.classList.add('in'); }); }, 2500);

        var co = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (!en.isIntersecting) return;
                var el = en.target, target = parseInt(el.getAttribute('data-count'), 10), start = null;
                function step(ts) {
                    if (!start) start = ts;
                    var p = Math.min(1, (ts - start) / 1200);
                    el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
                co.unobserve(el);
            });
        });
        document.querySelectorAll('[data-count]').forEach(function (el) { co.observe(el); });
    })();
</script>

<?php include 'seo_keywords.php'; ?>
<?php include 'footer.php'; ?>
