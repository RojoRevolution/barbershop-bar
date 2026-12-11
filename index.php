<?php
// Google Maps API key, kept out of this repo and out of the web root.
// Read from (in order of priority):
//   1. The GOOGLE_MAPS_API_KEY environment variable, if the server sets one
//   2. secrets/barbershop-bar.env in the folder ABOVE the web root
//      (on Namecheap: /home/<you>/secrets/barbershop-bar.env)
$googleMapsApiKey = getenv('GOOGLE_MAPS_API_KEY') ?: '';
if ($googleMapsApiKey === '') {
    $secretsFile = dirname($_SERVER['DOCUMENT_ROOT']) . '/secrets/barbershop-bar.env';
    if (is_readable($secretsFile)) {
        $secrets = parse_ini_file($secretsFile, false, INI_SCANNER_RAW);
        $googleMapsApiKey = trim($secrets['GOOGLE_MAPS_API_KEY'] ?? '', " \"'");
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-155133026-2"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'UA-155133026-2');
    </script>
    <!-- ============ -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbershop Craft Beer Bar | Dripping Springs, Texas</title>


    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">


    <meta name="description"
        content="The Barbershop is a no-frills craft beer and wine bar located in historic down town Dripping Springs, Texas.">
    <meta name="author" content="RojoRevolution">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Raleway:wght@400;600;700&family=Rye&display=swap"
        rel="stylesheet">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="./assets/css/resets.css">
    <link rel="stylesheet" href="./assets/css/styles.css">
    <link rel="stylesheet" href="./assets/css/bubbles.css">
    <link rel="stylesheet" href="./assets/css/media-queries.css">
</head>

<body>
    <!-- Menu -->
    <div id="side-menu" class="menu-container closed-pos d-none " status="closed">
        <div class="pos-rel">
            <div class="close-btn">
                <div class="close-line-a"></div>
                <div class="close-line-b"></div>
            </div>
        </div>
        <nav>
            <ul>
                <li class="onpage-nav"><a href="#about">About Us</a></li>
                <li class="onpage-nav"><a href="#weekly">Weekly Happenings</a></li>
                <li class="onpage-nav"><a href="#location">Location & Hours</a></li>
                <li><a href="https://www.toasttab.com/barbershop-207-mercer-st/giftcards" target="_blank"
                        rel="noopener noreferrer">Buy a Gift Card</a></li>
            </ul>
        </nav>
    </div>
    <!-- Header -->
    <header id="main-header" class="row">
        <div class="logo">
            <img class="img" src="./assets/images/logos/Barbershop_red.svg">
        </div>
        <div class="menu">
            <div class="menu-btn">
                Menu
            </div>
            <div class="img-go">
            </div>
        </div>
    </header>
    <section id="welcome">
        <div id="intro-bg" class="backgrounds">
            <div class="bg-1"></div>
            <div class="container-flex height-screen">
                <div class="container-content col">
                    <h1>Welcome to <br>The Barbershop</h1>
                    <div class="pos-rel my-20">
                        <h3>Craft Beer and Wine Bar</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-overlay z-index-2"></div>
        <!-- <div id="slider4" class="bg-4"></div> -->
        <div id="slider3" class="bg-3"></div>
        <div id="slider2" class="bg-2"></div>
        <div id="slider1" class="bg-1"></div>

        <div class="intro-gradient z-index-3"></div>
        <div class="bubbles-b-left z-index-3"></div>
        <div class="bubbles-b-right z-index-3"></div>
        <div id="bubbles z-index-3" class="bubble-container">
            <div id="animation-parent" class="row">
                <!-- Animation Divs -->
            </div>
        </div>
    </section>
    <section>
        <div id="about" class="container-flex">
            <div class="container-content row row-to-col">
                <div class="col mx-20 about-content">
                    <h2>A Clean and Close Pub</h2>
                    <p>
                        The Barbershop is a no-frills beer and wine bar located in historic, downtown Dripping Springs,
                        Tx. Our main focus revolves around Texas Craft Beer, but we carry options for all. Established
                        in 2009, The Barbershop has become a favorite for locals to enjoy great beer and make new
                        friends. We have live music every Saturday, and host a Pickers Circle every Sunday, for anyone
                        who wants to get in on the action.
                    </p>
                    <h2 class="mt-60">A brief history</h2>
                    <img class="img" src="./assets/images/about/history.png">
                    <p>
                        Old timers chuckle at calling this building “the old barber shop,” but that’s what it was for
                        the past quarter century. Our building started its life around November 1924 as a wooden and tin
                        garage. In 1938, when it was owned by D.W. Crenshaw, it was given its rock exterior. The
                        building served as a garage and gas station until around 1960. After that, it was not used
                        commercially for most of the next 25 years when it was then remodeled and turned into a barber
                        shop. As a point of interest, in 1937, Crenshaw and a mechanic who worked for him, James
                        Farrell, bought the lot across the street from the then garage to build a movie theater. While
                        it had its fits and starts, it was actually used as a movie theater for a bit. That is now the
                        Wells Fargo building. For a truly detailed history of Dripping Springs, read The Complete
                        History of Dripping Springs, Texas and the P.A. Smith Survey by Carl Waits.
                    </p>
                </div>
                <div id="weekly" class="col mx-20">
                    <h3 class="align-c">Weekly Happenings</h3>
                    <ul id="daily-specials">
                        <li class="special">
                            Every Sunday<br>
                            Picker's Circle from 5-8<br>
                            $5 Acopon Pints 6pm to Close
                        </li>
                        <li class="special">
                            Every Monday:<br>
                            $3 Crap Can Monday
                        </li>
                        <li class="special">
                            Every Tuesday & Wednesday:<br>
                            $1 Off Pints for Members
                        </li>
                        <!-- <li class="special">
                            Every Wednesday:<br>
                            $1 Off Pints <br>
                            for Mug Club Members
                        </li> -->
                        <li class="special">
                            Every Thursday:<br>
                            $5 Acopon Amber
                        </li>
                        <li class="special">
                            Every Friday:<br>
                            $6 Pints of Fireman’s #4
                        </li>
                        <li class="special">
                            Every Saturday:<br>
                            Live Music 3-5pm
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <section id="bottom-hero">
        <div class="container-flex bottom-hero">
            <div class="overlay py-100">
                <div class="container-content col">
                    <h2>18 Craft Beers On Tap</h2>
                    <div class="pos-rel my-20">
                        <h3 class="hyperfocus">with a hyper focus on Texas Breweries</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="bubbles-t-left"></div>
        <div class="bubbles-t-right"></div>
        <div class="bubbles-b-left"></div>
        <div class="bubbles-b-right"></div>
    </section>
    <section>
        <div id="location" class="container-flex py-100">
            <div class="container-content col px-20">
                <h2 class="align-c">Don't be shy, stop on by</h2>
                <h4 class="align-c">We are a pet friendly establishment, and outside food is welcome.</h4>
                <div class="row justify-c">
                    <div class="map-container">
                        <div id="map">
                            <script>
                                function initMap() {
                                    var uluru = { lat: 30.192616, lng: -98.088784 };
                                    var map = new google.maps.Map(document.getElementById('map'), {
                                        zoom: 17,
                                        center: uluru,
                                    });
                                    var marker = new google.maps.Marker({
                                        position: uluru,
                                        map: map
                                    });
                                    var noPoi = [
                                        {
                                            featureType: "poi",
                                            stylers: [
                                                { visibility: "off" }
                                            ]
                                        }
                                    ];

                                    map.setOptions({ styles: noPoi });
                                }

                            </script>
                            <script async defer
                                src="https://maps.googleapis.com/maps/api/js?key=<?= htmlspecialchars(rawurlencode($googleMapsApiKey)) ?>&callback=initMap">
                                </script>

                        </div>
                    </div>
                </div>
                <div class="row justify-c row-to-col justify-even media-align-center">
                    <div class="col">
                        <h4>The Barbershop</h4>
                        <p>
                            207 Mercer Street<br>
                            Dripping Springs, Texas 78620<br>
                            P: (512) 829-4636
                        </p>
                    </div>
                    <div class="col">
                        <h4>Hours</h4>
                        <p>
                            Mon-Sat: 3pm - 11pm<br>
                            Sun: 2pm - 9pm
                        </p>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
    <footer>
        <div class="container-flex col pos-rel">
            <div id="back-to-top">
                <div class="message pos-rel d-none">
                    Back to the top, gov'na?
                </div>
                <a href="#"><img class="pointer-up pos-abs" src="./assets/images/menu/handpointing.svg"></a>
            </div>
            <div class="container py-50">
                <div class="footer-logo align-c">
                    <img src="./assets/images/logos/Barbershop_red.svg">
                    <p>A clean and close pub</p>
                    <ul class="row justify-c mt-60">

                        <li id="gift-card" class="mx-20 pos-rel"><a
                                href="https://www.toasttab.com/barbershop-207-mercer-st/giftcards" target="_blank"
                                rel="noopener noreferrer">Buy a Gift Card</a></li>
                    </ul>
                </div>
            </div>
            <div class="container">
                <p class="copyright align-c">Copyright &copy;
                    <script>document.write(new Date().getFullYear())</script> The Barbershop. All Rights Reserved.<br>
                    Designed and built by <a href="https://rojorevolution.com" target="_blank"
                        rel="noreferrer noopener">RojoRevolution</a>
                </p>
            </div>
        </div>
    </footer>
    <script src="./assets/js/intro-bg.js" type="text/javascript"></script>
    <script src="./assets/js/bubbles.js" type="text/javascript"></script>
    <script src="./assets/js/app.js" type="text/javascript"></script>
</body>

</html>