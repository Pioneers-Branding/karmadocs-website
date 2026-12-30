<?php
$page_key = 'areas-we-serve';
require_once __DIR__ . '/includes/header.php';
?>
<style>
        .aws-hero {
            padding: 120px 20px 80px;
            background: linear-gradient(135deg, #1a0f3c 0%, #603177 100%);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .aws-hero h1 { font-size: 48px; font-weight: 900; letter-spacing: -1px; margin-bottom: 20px; }
        .aws-hero p { font-size: 20px; opacity: 0.9; max-width: 800px; margin: 0 auto; }

        @media (min-width: 768px) {
            .aws-hero h1 { font-size: 64px; letter-spacing: -2px; }
            .aws-hero p { font-size: 22px; }
        }

        .aws-grid-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 50px;
        }
        .aws-grid-header h2 { font-size: 32px; font-weight: 800; color: #603177; }
        .aws-grid-header .line { flex-grow: 1; height: 1px; background: #eee; }

        .aws-location-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 15px;
        }

        .aws-loc-link {
            display: block;
            padding: 15px 20px;
            background: #f9fafb;
            border: 1px solid #eee;
            border-radius: 12px;
            text-decoration: none;
            color: #4b5563;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .aws-loc-badge {
            display: block;
            padding: 12px 16px;
            background: #f9fafb;
            border: 1px solid #eee;
            border-radius: 12px;
            color: #4b5563;
            font-size: 14px;
            font-weight: 500;
        }

        .aws-loc-link:hover {
            background: white;
            border-color: #F48F12;
            color: #F48F12;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(244,143,18,0.1);
        }
    </style>
<main id="main" class="site-main pt-20" role="main">


<section class="aws-hero">
    <div style="position: absolute; top:0; left:0; right:0; bottom:0; background-image: radial-gradient(rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 30px 30px; opacity: 0.3;"></div>
    <h1>Areas We Serve in the Coachella Valley and Inland Empire</h1>
    <p>Our offices are in Palm Springs, Rancho Mirage and Twentynine Palms. Many visits can be by secure video while you are in California.</p>
</section>

<div class="max-w-7xl mx-auto px-4 py-16">
    <div class="aws-grid-header">
        <h2>Clinical Network</h2>
        <div class="line"></div>
        <span style="color: #999; font-weight: 700;">48 Location Pages</span>
    </div>

    <div class="aws-location-grid">
        <a href="<?php echo url('psychiatrist-near-banning'); ?>" class="aws-loc-link">Banning</a>
        <a href="<?php echo url('psychiatrist-near-beaumont'); ?>" class="aws-loc-link">Beaumont</a>
        <a href="<?php echo url('psychiatrist-near-calimesa'); ?>" class="aws-loc-link">Calimesa</a>
        <a href="<?php echo url('psychiatrist-near-calipatria'); ?>" class="aws-loc-link">Calipatria</a>
        <a href="<?php echo url('psychiatrist-near-canyon-lake'); ?>" class="aws-loc-link">Canyon Lake</a>
        <a href="<?php echo url('psychiatrist-near-cathedral-city'); ?>" class="aws-loc-link">Cathedral City</a>
        <a href="<?php echo url('psychiatrist-near-cherry-valley'); ?>" class="aws-loc-link">Cherry Valley</a>
        <a href="<?php echo url('psychiatrist-near-chino'); ?>" class="aws-loc-link">Chino</a>
        <a href="<?php echo url('psychiatrist-near-coachella'); ?>" class="aws-loc-link">Coachella</a>
        <a href="<?php echo url('psychiatrist-near-colton'); ?>" class="aws-loc-link">Colton</a>
        <a href="<?php echo url('psychiatrist-near-desert-hot-springs'); ?>" class="aws-loc-link">Desert Hot Springs</a>
        <a href="<?php echo url('psychiatrist-near-desert-shores'); ?>" class="aws-loc-link">Desert Shores</a>
        <a href="<?php echo url('psychiatrist-near-fontana'); ?>" class="aws-loc-link">Fontana</a>
        <a href="<?php echo url('psychiatrist-near-french-valley'); ?>" class="aws-loc-link">French Valley</a>
        <a href="<?php echo url('psychiatrist-near-hemet'); ?>" class="aws-loc-link">Hemet</a>
        <a href="<?php echo url('psychiatrist-near-homeland'); ?>" class="aws-loc-link">Homeland</a>
        <a href="<?php echo url('psychiatrist-near-indian-wells'); ?>" class="aws-loc-link">Indian Wells</a>
        <a href="<?php echo url('psychiatrist-near-indio'); ?>" class="aws-loc-link">Indio</a>
        <a href="<?php echo url('psychiatrist-near-la-quinta'); ?>" class="aws-loc-link">La Quinta</a>
        <a href="<?php echo url('psychiatrist-near-lake-elsinore'); ?>" class="aws-loc-link">Lake Elsinore</a>
        <a href="<?php echo url('psychiatrist-near-lakeland-village'); ?>" class="aws-loc-link">Lakeland Village</a>
        <a href="<?php echo url('psychiatrist-near-march-air-reserve-base'); ?>" class="aws-loc-link">March Air Reserve Base</a>
        <a href="<?php echo url('psychiatrist-near-mecca'); ?>" class="aws-loc-link">Mecca</a>
        <a href="<?php echo url('psychiatrist-near-menifee'); ?>" class="aws-loc-link">Menifee</a>
        <a href="<?php echo url('psychiatrist-near-moreno-valley'); ?>" class="aws-loc-link">Moreno Valley</a>
        <a href="<?php echo url('psychiatrist-near-murrieta'); ?>" class="aws-loc-link">Murrieta</a>
        <a href="<?php echo url('psychiatrist-near-niland'); ?>" class="aws-loc-link">Niland</a>
        <a href="<?php echo url('psychiatrist-near-nuevo'); ?>" class="aws-loc-link">Nuevo</a>
        <a href="<?php echo url('psychiatrist-near-palm-desert'); ?>" class="aws-loc-link">Palm Desert</a>
        <a href="<?php echo url('psychiatrist-near-palm-springs'); ?>" class="aws-loc-link">Palm Springs</a>
        <a href="<?php echo url('psychiatrist-near-palo-verde'); ?>" class="aws-loc-link">Palo Verde</a>
        <a href="<?php echo url('psychiatrist-near-perris'); ?>" class="aws-loc-link">Perris</a>
        <a href="<?php echo url('psychiatrist-near-rancho-cucamonga'); ?>" class="aws-loc-link">Rancho Cucamonga</a>
        <a href="<?php echo url('psychiatrist-near-rancho-mirage'); ?>" class="aws-loc-link">Rancho Mirage</a>
        <a href="<?php echo url('psychiatrist-near-redlands'); ?>" class="aws-loc-link">Redlands</a>
        <a href="<?php echo url('psychiatrist-near-riverside'); ?>" class="aws-loc-link">Riverside</a>
        <a href="<?php echo url('psychiatrist-near-romoland'); ?>" class="aws-loc-link">Romoland</a>
        <a href="<?php echo url('psychiatrist-near-salton-city'); ?>" class="aws-loc-link">Salton City</a>
        <a href="<?php echo url('psychiatrist-near-san-bernardino'); ?>" class="aws-loc-link">San Bernardino</a>
        <a href="<?php echo url('psychiatrist-near-san-jacinto'); ?>" class="aws-loc-link">San Jacinto</a>
        <a href="<?php echo url('psychiatrist-near-temecula'); ?>" class="aws-loc-link">Temecula</a>
        <a href="<?php echo url('psychiatrist-near-thermal'); ?>" class="aws-loc-link">Thermal</a>
        <a href="<?php echo url('psychiatrist-near-twentynine-palms'); ?>" class="aws-loc-link">Twentynine Palms</a>
        <a href="<?php echo url('psychiatrist-near-upland'); ?>" class="aws-loc-link">Upland</a>
        <a href="<?php echo url('psychiatrist-near-valle-vista'); ?>" class="aws-loc-link">Valle Vista</a>
        <a href="<?php echo url('psychiatrist-near-wildomar'); ?>" class="aws-loc-link">Wildomar</a>
        <a href="<?php echo url('psychiatrist-near-winchester'); ?>" class="aws-loc-link">Winchester</a>
        <a href="<?php echo url('psychiatrist-near-yucca-valley'); ?>" class="aws-loc-link">Yucca Valley</a>
    </div>

    <div class="aws-grid-header mt-16">
        <h2>Additional Communities We Serve</h2>
        <div class="line"></div>
        <span style="color: #999; font-weight: 700;">455 Communities</span>
    </div>

    <div class="aws-location-grid">
        <span class="aws-loc-badge">4S Ranch</span>
        <span class="aws-loc-badge">Agoura Hills</span>
        <span class="aws-loc-badge">Aguanga</span>
        <span class="aws-loc-badge">Alhambra</span>
        <span class="aws-loc-badge">Aliso Viejo</span>
        <span class="aws-loc-badge">Allied Gardens</span>
        <span class="aws-loc-badge">Alpine</span>
        <span class="aws-loc-badge">Altadena</span>
        <span class="aws-loc-badge">Anaheim</span>
        <span class="aws-loc-badge">Andreas Hills</span>
        <span class="aws-loc-badge">Angelus Oaks</span>
        <span class="aws-loc-badge">Anza</span>
        <span class="aws-loc-badge">Apple Valley</span>
        <span class="aws-loc-badge">Arcadia</span>
        <span class="aws-loc-badge">Arlanza</span>
        <span class="aws-loc-badge">Arleta</span>
        <span class="aws-loc-badge">Arlington</span>
        <span class="aws-loc-badge">Arlington Heights</span>
        <span class="aws-loc-badge">Arrowhead Farms</span>
        <span class="aws-loc-badge">Atwater Village</span>
        <span class="aws-loc-badge">Azusa</span>
        <span class="aws-loc-badge">Baldwin Hills</span>
        <span class="aws-loc-badge">Baldwin Park</span>
        <span class="aws-loc-badge">Ballard</span>
        <span class="aws-loc-badge">Bard</span>
        <span class="aws-loc-badge">Barstow</span>
        <span class="aws-loc-badge">Bel Air</span>
        <span class="aws-loc-badge">Bell</span>
        <span class="aws-loc-badge">Bell Canyon</span>
        <span class="aws-loc-badge">Bell Gardens</span>
        <span class="aws-loc-badge">Bellflower</span>
        <span class="aws-loc-badge">Bermuda Dunes</span>
        <span class="aws-loc-badge">Beverly Grove</span>
        <span class="aws-loc-badge">Big Bear City</span>
        <span class="aws-loc-badge">Big Bear Lake</span>
        <span class="aws-loc-badge">Bighorn Golf Club</span>
        <span class="aws-loc-badge">Black Mountain Ranch</span>
        <span class="aws-loc-badge">Bloomington</span>
        <span class="aws-loc-badge">Blue Jay</span>
        <span class="aws-loc-badge">Bombay Beach</span>
        <span class="aws-loc-badge">Bonita</span>
        <span class="aws-loc-badge">Bonsall</span>
        <span class="aws-loc-badge">Borrego Springs</span>
        <span class="aws-loc-badge">Boulevard</span>
        <span class="aws-loc-badge">Boyle Heights</span>
        <span class="aws-loc-badge">Bradbury</span>
        <span class="aws-loc-badge">Brawley</span>
        <span class="aws-loc-badge">Brea</span>
        <span class="aws-loc-badge">Brentwood</span>
        <span class="aws-loc-badge">Buellton</span>
        <span class="aws-loc-badge">Burbank</span>
        <span class="aws-loc-badge">Cabazon</span>
        <span class="aws-loc-badge">Calexico</span>
        <span class="aws-loc-badge">Camarillo</span>
        <span class="aws-loc-badge">Campo</span>
        <span class="aws-loc-badge">Canoga Park</span>
        <span class="aws-loc-badge">Canyon Crest</span>
        <span class="aws-loc-badge">Carlsbad</span>
        <span class="aws-loc-badge">Carmel Valley</span>
        <span class="aws-loc-badge">Carpinteria</span>
        <span class="aws-loc-badge">Carson</span>
        <span class="aws-loc-badge">Carthay Circle</span>
        <span class="aws-loc-badge">Casa Conejo</span>
        <span class="aws-loc-badge">Casmalia</span>
        <span class="aws-loc-badge">Cathedral City South</span>
        <span class="aws-loc-badge">Cedar Glen</span>
        <span class="aws-loc-badge">Century City</span>
        <span class="aws-loc-badge">Cerritos</span>
        <span class="aws-loc-badge">Chatsworth</span>
        <span class="aws-loc-badge">Cheviot Hills</span>
        <span class="aws-loc-badge">Chinatown</span>
        <span class="aws-loc-badge">Chino</span>
        <span class="aws-loc-badge">Chino Hills</span>
        <span class="aws-loc-badge">Chula Vista</span>
        <span class="aws-loc-badge">Clairemont</span>
        <span class="aws-loc-badge">Coachella East</span>
        <span class="aws-loc-badge">Commerce</span>
        <span class="aws-loc-badge">Compton</span>
        <span class="aws-loc-badge">Corona</span>
        <span class="aws-loc-badge">Coronado</span>
        <span class="aws-loc-badge">Costa Mesa</span>
        <span class="aws-loc-badge">Coto de Caza</span>
        <span class="aws-loc-badge">Covina</span>
        <span class="aws-loc-badge">Crenshaw</span>
        <span class="aws-loc-badge">Crestline</span>
        <span class="aws-loc-badge">Cudahy</span>
        <span class="aws-loc-badge">Culver City</span>
        <span class="aws-loc-badge">Cypress</span>
        <span class="aws-loc-badge">Dana Point</span>
        <span class="aws-loc-badge">De Luz</span>
        <span class="aws-loc-badge">Deep Well</span>
        <span class="aws-loc-badge">Del Cerro</span>
        <span class="aws-loc-badge">Del Mar</span>
        <span class="aws-loc-badge">Del Rey</span>
        <span class="aws-loc-badge">Descanso</span>
        <span class="aws-loc-badge">Desert Edge</span>
        <span class="aws-loc-badge">Desert Hot Springs North</span>
        <span class="aws-loc-badge">Devore</span>
        <span class="aws-loc-badge">Diamond Bar</span>
        <span class="aws-loc-badge">Downey</span>
        <span class="aws-loc-badge">Dulzura</span>
        <span class="aws-loc-badge">Eagle Rock</span>
        <span class="aws-loc-badge">Eastvale</span>
        <span class="aws-loc-badge">Echo Park</span>
        <span class="aws-loc-badge">El Cajon</span>
        <span class="aws-loc-badge">El Centro</span>
        <span class="aws-loc-badge">El Mirador</span>
        <span class="aws-loc-badge">El Monte</span>
        <span class="aws-loc-badge">El Rio</span>
        <span class="aws-loc-badge">El Sereno</span>
        <span class="aws-loc-badge">Encinitas</span>
        <span class="aws-loc-badge">Encino</span>
        <span class="aws-loc-badge">Escondido</span>
        <span class="aws-loc-badge">Fairbanks Ranch</span>
        <span class="aws-loc-badge">Faircrest Heights</span>
        <span class="aws-loc-badge">Fairfax District</span>
        <span class="aws-loc-badge">Fallbrook</span>
        <span class="aws-loc-badge">Fawnskin</span>
        <span class="aws-loc-badge">Fern Valley</span>
        <span class="aws-loc-badge">Fillmore</span>
        <span class="aws-loc-badge">Fontana</span>
        <span class="aws-loc-badge">Forest Falls</span>
        <span class="aws-loc-badge">Fountain Valley</span>
        <span class="aws-loc-badge">French Valley</span>
        <span class="aws-loc-badge">Fullerton</span>
        <span class="aws-loc-badge">Garden Grove</span>
        <span class="aws-loc-badge">Gardena</span>
        <span class="aws-loc-badge">Garey</span>
        <span class="aws-loc-badge">Glassell Park</span>
        <span class="aws-loc-badge">Glendale</span>
        <span class="aws-loc-badge">Glendora</span>
        <span class="aws-loc-badge">Goleta</span>
        <span class="aws-loc-badge">Granada Hills</span>
        <span class="aws-loc-badge">Grand Terrace</span>
        <span class="aws-loc-badge">Green Acres</span>
        <span class="aws-loc-badge">Green Valley Lake</span>
        <span class="aws-loc-badge">Guadalupe</span>
        <span class="aws-loc-badge">Guatay</span>
        <span class="aws-loc-badge">Hancock Park</span>
        <span class="aws-loc-badge">Harvard Heights</span>
        <span class="aws-loc-badge">Hawthorne</span>
        <span class="aws-loc-badge">Heber</span>
        <span class="aws-loc-badge">Heritage Lake</span>
        <span class="aws-loc-badge">Hesperia</span>
        <span class="aws-loc-badge">Hidden Hills</span>
        <span class="aws-loc-badge">Highgrove</span>
        <span class="aws-loc-badge">Highland</span>
        <span class="aws-loc-badge">Highland Park</span>
        <span class="aws-loc-badge">Hollywood Beach</span>
        <span class="aws-loc-badge">Hollywood by the Sea</span>
        <span class="aws-loc-badge">Holtville</span>
        <span class="aws-loc-badge">Huntington Beach</span>
        <span class="aws-loc-badge">Huntington Park</span>
        <span class="aws-loc-badge">Idyllwild</span>
        <span class="aws-loc-badge">Imperial</span>
        <span class="aws-loc-badge">Imperial Beach</span>
        <span class="aws-loc-badge">Indian Wells North</span>
        <span class="aws-loc-badge">Indio Hills</span>
        <span class="aws-loc-badge">Industry</span>
        <span class="aws-loc-badge">Inglewood</span>
        <span class="aws-loc-badge">Ironwood Country Club</span>
        <span class="aws-loc-badge">Irvine</span>
        <span class="aws-loc-badge">Irwindale</span>
        <span class="aws-loc-badge">Jacumba</span>
        <span class="aws-loc-badge">Jamul</span>
        <span class="aws-loc-badge">Jefferson Park</span>
        <span class="aws-loc-badge">Johnson Valley</span>
        <span class="aws-loc-badge">Joshua Tree</span>
        <span class="aws-loc-badge">Julian</span>
        <span class="aws-loc-badge">Jurupa Valley</span>
        <span class="aws-loc-badge">Kearny Mesa</span>
        <span class="aws-loc-badge">Koreatown</span>
        <span class="aws-loc-badge">La Crescenta</span>
        <span class="aws-loc-badge">La Habra</span>
        <span class="aws-loc-badge">La Jolla</span>
        <span class="aws-loc-badge">La Mesa</span>
        <span class="aws-loc-badge">La Mirada</span>
        <span class="aws-loc-badge">La Palma</span>
        <span class="aws-loc-badge">La Puente</span>
        <span class="aws-loc-badge">La Quinta West</span>
        <span class="aws-loc-badge">La Sierra</span>
        <span class="aws-loc-badge">La Verne</span>
        <span class="aws-loc-badge">Ladera Ranch</span>
        <span class="aws-loc-badge">Lafayette Square</span>
        <span class="aws-loc-badge">Laguna Beach</span>
        <span class="aws-loc-badge">Laguna Hills</span>
        <span class="aws-loc-badge">Laguna Niguel</span>
        <span class="aws-loc-badge">Laguna Woods</span>
        <span class="aws-loc-badge">Lake Arrowhead</span>
        <span class="aws-loc-badge">Lake Balboa</span>
        <span class="aws-loc-badge">Lake Forest</span>
        <span class="aws-loc-badge">Lake Gregory</span>
        <span class="aws-loc-badge">Lake Sherwood</span>
        <span class="aws-loc-badge">Lake View Terrace</span>
        <span class="aws-loc-badge">Lakeside</span>
        <span class="aws-loc-badge">Lakewood</span>
        <span class="aws-loc-badge">Lancaster</span>
        <span class="aws-loc-badge">Landers</span>
        <span class="aws-loc-badge">Larchmont Village</span>
        <span class="aws-loc-badge">Las Flores</span>
        <span class="aws-loc-badge">Lawndale</span>
        <span class="aws-loc-badge">Leimert Park</span>
        <span class="aws-loc-badge">Lemon Grove</span>
        <span class="aws-loc-badge">Lincoln Heights</span>
        <span class="aws-loc-badge">Loma Linda</span>
        <span class="aws-loc-badge">Lompoc</span>
        <span class="aws-loc-badge">Long Beach</span>
        <span class="aws-loc-badge">Los Alamitos</span>
        <span class="aws-loc-badge">Los Alamos</span>
        <span class="aws-loc-badge">Los Compadres</span>
        <span class="aws-loc-badge">Los Olivos</span>
        <span class="aws-loc-badge">Lucerne Valley</span>
        <span class="aws-loc-badge">Lynwood</span>
        <span class="aws-loc-badge">Malibu</span>
        <span class="aws-loc-badge">Manhattan Beach</span>
        <span class="aws-loc-badge">Mar Vista</span>
        <span class="aws-loc-badge">Marina del Rey</span>
        <span class="aws-loc-badge">Maywood</span>
        <span class="aws-loc-badge">Meadowbrook</span>
        <span class="aws-loc-badge">Mecca North</span>
        <span class="aws-loc-badge">Meiners Oaks</span>
        <span class="aws-loc-badge">Mentone</span>
        <span class="aws-loc-badge">Mid-City</span>
        <span class="aws-loc-badge">Midway City</span>
        <span class="aws-loc-badge">Mira Mesa</span>
        <span class="aws-loc-badge">Mira Monte</span>
        <span class="aws-loc-badge">Miracle Mile</span>
        <span class="aws-loc-badge">Mission Beach</span>
        <span class="aws-loc-badge">Mission Hills</span>
        <span class="aws-loc-badge">Mission Viejo</span>
        <span class="aws-loc-badge">Monrovia</span>
        <span class="aws-loc-badge">Montebello</span>
        <span class="aws-loc-badge">Montecito</span>
        <span class="aws-loc-badge">Monterey Park</span>
        <span class="aws-loc-badge">Moorpark</span>
        <span class="aws-loc-badge">Morgan Hill</span>
        <span class="aws-loc-badge">Morongo Valley</span>
        <span class="aws-loc-badge">Mount Laguna</span>
        <span class="aws-loc-badge">Mount Washington</span>
        <span class="aws-loc-badge">Mountain Center</span>
        <span class="aws-loc-badge">Movie Colony</span>
        <span class="aws-loc-badge">Muscoy</span>
        <span class="aws-loc-badge">National City</span>
        <span class="aws-loc-badge">Navajo</span>
        <span class="aws-loc-badge">Newlove</span>
        <span class="aws-loc-badge">Newport Beach</span>
        <span class="aws-loc-badge">Norco</span>
        <span class="aws-loc-badge">North Hills</span>
        <span class="aws-loc-badge">North Hollywood</span>
        <span class="aws-loc-badge">North Palm Springs</span>
        <span class="aws-loc-badge">North Tustin</span>
        <span class="aws-loc-badge">Northridge</span>
        <span class="aws-loc-badge">Norwalk</span>
        <span class="aws-loc-badge">Nyeland Acres</span>
        <span class="aws-loc-badge">Oak Glen</span>
        <span class="aws-loc-badge">Oak Hills</span>
        <span class="aws-loc-badge">Oak Park</span>
        <span class="aws-loc-badge">Oak View</span>
        <span class="aws-loc-badge">Ocean Beach</span>
        <span class="aws-loc-badge">Oceanside</span>
        <span class="aws-loc-badge">Ocotillo</span>
        <span class="aws-loc-badge">Ojai</span>
        <span class="aws-loc-badge">Old Las Palmas</span>
        <span class="aws-loc-badge">Ontario</span>
        <span class="aws-loc-badge">Orange</span>
        <span class="aws-loc-badge">Orangecrest</span>
        <span class="aws-loc-badge">Orcutt</span>
        <span class="aws-loc-badge">Oxnard</span>
        <span class="aws-loc-badge">Pacific Beach</span>
        <span class="aws-loc-badge">Pacific Palisades</span>
        <span class="aws-loc-badge">Pacoima</span>
        <span class="aws-loc-badge">Palm Desert South</span>
        <span class="aws-loc-badge">Palm Springs East</span>
        <span class="aws-loc-badge">Palm Springs West</span>
        <span class="aws-loc-badge">Palmdale</span>
        <span class="aws-loc-badge">Palms</span>
        <span class="aws-loc-badge">Palomar Mountain</span>
        <span class="aws-loc-badge">Panorama City</span>
        <span class="aws-loc-badge">Paramount</span>
        <span class="aws-loc-badge">Pasadena</span>
        <span class="aws-loc-badge">Paseo del Sol</span>
        <span class="aws-loc-badge">Pauma Valley</span>
        <span class="aws-loc-badge">PGA West</span>
        <span class="aws-loc-badge">Phelan</span>
        <span class="aws-loc-badge">Pico Rivera</span>
        <span class="aws-loc-badge">Pico-Union</span>
        <span class="aws-loc-badge">Pine Cove</span>
        <span class="aws-loc-badge">Pine Valley</span>
        <span class="aws-loc-badge">Pinon Hills</span>
        <span class="aws-loc-badge">Pioneertown</span>
        <span class="aws-loc-badge">Piru</span>
        <span class="aws-loc-badge">Placentia</span>
        <span class="aws-loc-badge">Playa del Rey</span>
        <span class="aws-loc-badge">Playa Vista</span>
        <span class="aws-loc-badge">Point Loma</span>
        <span class="aws-loc-badge">Point Mugu</span>
        <span class="aws-loc-badge">Pomona</span>
        <span class="aws-loc-badge">Port Hueneme</span>
        <span class="aws-loc-badge">Porter Ranch</span>
        <span class="aws-loc-badge">Potrero</span>
        <span class="aws-loc-badge">Poway</span>
        <span class="aws-loc-badge">Quail Valley</span>
        <span class="aws-loc-badge">Racquet Club Estates</span>
        <span class="aws-loc-badge">Ramona</span>
        <span class="aws-loc-badge">Ranchita</span>
        <span class="aws-loc-badge">Rancho Bernardo</span>
        <span class="aws-loc-badge">Rancho Cucamonga</span>
        <span class="aws-loc-badge">Rancho Mirage North</span>
        <span class="aws-loc-badge">Rancho Mirage South</span>
        <span class="aws-loc-badge">Rancho Palos Verdes</span>
        <span class="aws-loc-badge">Rancho Park</span>
        <span class="aws-loc-badge">Rancho Penasquitos</span>
        <span class="aws-loc-badge">Rancho Santa Fe</span>
        <span class="aws-loc-badge">Rancho Santa Margarita</span>
        <span class="aws-loc-badge">Redhawk</span>
        <span class="aws-loc-badge">Redondo Beach</span>
        <span class="aws-loc-badge">Reseda</span>
        <span class="aws-loc-badge">Reynier Village</span>
        <span class="aws-loc-badge">Rialto</span>
        <span class="aws-loc-badge">Rimforest</span>
        <span class="aws-loc-badge">Rolling Hills</span>
        <span class="aws-loc-badge">Rolling Hills Estates</span>
        <span class="aws-loc-badge">Rosemead</span>
        <span class="aws-loc-badge">Rossmoor</span>
        <span class="aws-loc-badge">Running Springs</span>
        <span class="aws-loc-badge">Ruth Hardy Park</span>
        <span class="aws-loc-badge">Salton Sea Beach</span>
        <span class="aws-loc-badge">San Carlos</span>
        <span class="aws-loc-badge">San Clemente</span>
        <span class="aws-loc-badge">San Dimas</span>
        <span class="aws-loc-badge">San Fernando</span>
        <span class="aws-loc-badge">San Gabriel</span>
        <span class="aws-loc-badge">San Juan Capistrano</span>
        <span class="aws-loc-badge">San Manuel Village</span>
        <span class="aws-loc-badge">San Marcos</span>
        <span class="aws-loc-badge">San Marino</span>
        <span class="aws-loc-badge">Santa Ana</span>
        <span class="aws-loc-badge">Santa Barbara</span>
        <span class="aws-loc-badge">Santa Clarita</span>
        <span class="aws-loc-badge">Santa Fe Springs</span>
        <span class="aws-loc-badge">Santa Luz</span>
        <span class="aws-loc-badge">Santa Maria</span>
        <span class="aws-loc-badge">Santa Monica</span>
        <span class="aws-loc-badge">Santa Paula</span>
        <span class="aws-loc-badge">Santa Rosa Valley</span>
        <span class="aws-loc-badge">Santa Ynez</span>
        <span class="aws-loc-badge">Santa Ysabel</span>
        <span class="aws-loc-badge">Santee</span>
        <span class="aws-loc-badge">Saticoy</span>
        <span class="aws-loc-badge">Sawtelle</span>
        <span class="aws-loc-badge">Scripps Miramar Ranch</span>
        <span class="aws-loc-badge">Scripps Ranch</span>
        <span class="aws-loc-badge">Seal Beach</span>
        <span class="aws-loc-badge">Sedco Hills</span>
        <span class="aws-loc-badge">Seeley</span>
        <span class="aws-loc-badge">Seven Lakes</span>
        <span class="aws-loc-badge">Shadow Hills</span>
        <span class="aws-loc-badge">Sherman Oaks</span>
        <span class="aws-loc-badge">Sierra Madre</span>
        <span class="aws-loc-badge">Signal Hill</span>
        <span class="aws-loc-badge">Silver Lake</span>
        <span class="aws-loc-badge">Silver Strand</span>
        <span class="aws-loc-badge">Silverado</span>
        <span class="aws-loc-badge">Silverhawk</span>
        <span class="aws-loc-badge">Silverwood Lake</span>
        <span class="aws-loc-badge">Simi Valley</span>
        <span class="aws-loc-badge">Sisquoc</span>
        <span class="aws-loc-badge">Sky Valley</span>
        <span class="aws-loc-badge">Skyforest</span>
        <span class="aws-loc-badge">Solana Beach</span>
        <span class="aws-loc-badge">Solvang</span>
        <span class="aws-loc-badge">Somis</span>
        <span class="aws-loc-badge">Sorento Valley</span>
        <span class="aws-loc-badge">South Gate</span>
        <span class="aws-loc-badge">South Pasadena</span>
        <span class="aws-loc-badge">Spring Valley</span>
        <span class="aws-loc-badge">Stanton</span>
        <span class="aws-loc-badge">Studio City</span>
        <span class="aws-loc-badge">Sugarloaf</span>
        <span class="aws-loc-badge">Summerland</span>
        <span class="aws-loc-badge">Sun City</span>
        <span class="aws-loc-badge">Sun City Palm Desert</span>
        <span class="aws-loc-badge">Sun City Palms</span>
        <span class="aws-loc-badge">Sun City Shadow Hills</span>
        <span class="aws-loc-badge">Sun Valley</span>
        <span class="aws-loc-badge">Sunland</span>
        <span class="aws-loc-badge">Sylmar</span>
        <span class="aws-loc-badge">Tahquitz River Estates</span>
        <span class="aws-loc-badge">Tarzana</span>
        <span class="aws-loc-badge">Tecate</span>
        <span class="aws-loc-badge">Temple City</span>
        <span class="aws-loc-badge">Terra Lago</span>
        <span class="aws-loc-badge">The Hideaway</span>
        <span class="aws-loc-badge">The Madison Club</span>
        <span class="aws-loc-badge">The Mesa</span>
        <span class="aws-loc-badge">The Reserve</span>
        <span class="aws-loc-badge">The Vintage Club</span>
        <span class="aws-loc-badge">Thermal South</span>
        <span class="aws-loc-badge">Thousand Oaks</span>
        <span class="aws-loc-badge">Thousand Palms</span>
        <span class="aws-loc-badge">Tierrasanta</span>
        <span class="aws-loc-badge">Toluca Lake</span>
        <span class="aws-loc-badge">Torrance</span>
        <span class="aws-loc-badge">Torrey Hills</span>
        <span class="aws-loc-badge">Torrey Pines</span>
        <span class="aws-loc-badge">Trabuco Canyon</span>
        <span class="aws-loc-badge">Trilogy at La Quinta</span>
        <span class="aws-loc-badge">Tujunga</span>
        <span class="aws-loc-badge">Tustin</span>
        <span class="aws-loc-badge">Twin Palms</span>
        <span class="aws-loc-badge">Twin Peaks</span>
        <span class="aws-loc-badge">Upland</span>
        <span class="aws-loc-badge">Upper Ojai</span>
        <span class="aws-loc-badge">Valley Center</span>
        <span class="aws-loc-badge">Valley Glen</span>
        <span class="aws-loc-badge">Valley of Enchantment</span>
        <span class="aws-loc-badge">Valley Village</span>
        <span class="aws-loc-badge">Van Nuys</span>
        <span class="aws-loc-badge">Vandenberg Village</span>
        <span class="aws-loc-badge">Venice</span>
        <span class="aws-loc-badge">Ventura</span>
        <span class="aws-loc-badge">Vernon</span>
        <span class="aws-loc-badge">Victoria Park</span>
        <span class="aws-loc-badge">Victorville</span>
        <span class="aws-loc-badge">View Park</span>
        <span class="aws-loc-badge">Villa Park</span>
        <span class="aws-loc-badge">Vista</span>
        <span class="aws-loc-badge">Vista del Mar</span>
        <span class="aws-loc-badge">Vista Las Palmas</span>
        <span class="aws-loc-badge">Walnut</span>
        <span class="aws-loc-badge">Warm Sands</span>
        <span class="aws-loc-badge">Warner Center</span>
        <span class="aws-loc-badge">Warner Springs</span>
        <span class="aws-loc-badge">West Adams</span>
        <span class="aws-loc-badge">West Covina</span>
        <span class="aws-loc-badge">West Hills</span>
        <span class="aws-loc-badge">Westlake</span>
        <span class="aws-loc-badge">Westlake Village</span>
        <span class="aws-loc-badge">Westminster</span>
        <span class="aws-loc-badge">Westmorland</span>
        <span class="aws-loc-badge">Westwood</span>
        <span class="aws-loc-badge">Whitewater</span>
        <span class="aws-loc-badge">Whittier</span>
        <span class="aws-loc-badge">Wildomar</span>
        <span class="aws-loc-badge">Wilshire Center</span>
        <span class="aws-loc-badge">Windsor Hills</span>
        <span class="aws-loc-badge">Windsor Square</span>
        <span class="aws-loc-badge">Winnetka</span>
        <span class="aws-loc-badge">Winterhaven</span>
        <span class="aws-loc-badge">Wolf Creek</span>
        <span class="aws-loc-badge">Woodcrest</span>
        <span class="aws-loc-badge">Woodland Hills</span>
        <span class="aws-loc-badge">Wrightwood</span>
        <span class="aws-loc-badge">Yorba Linda</span>
        <span class="aws-loc-badge">Yucaipa</span>
    </div>
</div>

</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>