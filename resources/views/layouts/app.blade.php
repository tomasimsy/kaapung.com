<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <meta name="description"
        content="Professional roofing services in North Carolina, offering top-quality roof repair, service, and maintenance for commercial properties.">

    <meta name="description"
        content="Onesquare Roofing LLC Serving Charlotte, Raleigh, Greensboro, Durham, Winston-Salem, and surrounding areas. Choose us for reliable roofing maintenance. Over 2000 installs completed.">
    <!-- Keywoard -->
    <meta name="keywords"
        content="roofing, roof repair, roof installation, roof maintenance, commercial roofing, commercial roofs, roofs for commercial buildings, North Carolina roofing, residential roofing, commercial roofing, roofing services, licensed roofers, roofing contractors, roof maintenance, insured roofers, ">
    <!-- Geo location  -->
    <meta name="geo.region" content="US-NC" />
    <meta name="geo.placename" content="Charlotte" />
    <meta name="geo.position" content="35.2271;-80.8431" />
    <meta name="ICBM" content="35.2271, -80.8431" />

    <meta name="geo.region" content="US-NC" />
    <meta name="geo.placename" content="Raleigh" />
    <meta name="geo.position" content="35.7796;-78.6382" />
    <meta name="ICBM" content="35.7796, -78.6382" />

    <meta name="geo.region" content="US-NC" />
    <meta name="geo.placename" content="Greensboro" />
    <meta name="geo.position" content="36.0726;-79.7920" />
    <meta name="ICBM" content="36.0726, -79.7920" />

    <meta name="geo.region" content="US-SC" />
    <meta name="geo.placename" content="Columbia" />
    <meta name="geo.position" content="34.0007;-81.0348" />
    <meta name="ICBM" content="34.0007, -81.0348" />

    <meta name="author" content="Reliable Roofing Co.">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">
    <meta name="geo.region" content="US-NC">
    <meta name="geo.placename" content="Raleigh">
    <meta name="geo.position" content="35.779590;-78.638179">
    <meta name="ICBM" content="35.779590, -78.638179">
    <!-- End Geo location  -->

    <!-- HTML Meta Tags -->
    {{-- <title>{{ $title}}OneSquare Roofing</title> --}}
    <title>@yield('title') OneSquare Roofing</title>
    <meta name="description" content="Onesquare Roofing LLC specializes in tpo, epdm, flat roof. With 15
years of experience, we offer roof maintenance and fixing damaging roofs.">

    <!-- Open Graph Meta Tags -->
    <meta property="og:url" content="http://www.onesquareroof.com/about_us.html">
    <meta property="og:type" content="website">
    <meta property="og:title" content="OneSquare Roofing">
    <meta property="og:description" content="Onesquare Roofing LLC specializes in tpo, epdm, flat roof. With 15
years of experience, we offer roof maintenance and fixing damaging roofs.">
    <meta property="og:image" content="http://www.onesquareroof.com/assets/images/roofOP.png">
    <meta property="og:image:width" content="5054">
    <meta property="og:image:height" content="3366">

    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta property="twitter:domain" content="onesquareroof.com">
    <meta property="twitter:url" content="http://www.onesquareroof.com/about_us.html">
    <meta name="twitter:title" content="OneSquare Roofing">
    <meta name="twitter:description" content="Onesquare Roofing LLC specializes in tpo, epdm, flat roof. With 15
years of experience, we offer roof maintenance and fixing damaging roofs.">
    <meta name="twitter:image" content="http://www.onesquareroof.com/assets/images/roofOP.png">

    <!-- Meta Tags Generated via https://opengraph.dev -->

    <!-- favicon  -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon//apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon//favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon//favicon-16x16.png">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous">

    <!-- <link rel="manifest" href="/site.webmanifest"> -->

    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">

    <!-- bootstrap link  -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>


        <link href="{{ asset('css/styles.css')}}" rel="stylesheet" />
        <link href="{{ asset('css/style.min.css')}}" rel="stylesheet" />
 <!-- Styles -->
 @livewireStyles
    </head>
    <body id="page-top">
        @if (session('success'))
        <div class="alert alert-success" id="success-message">
            <strong>{{ session('success') }}</strong>
        </div>
    @endif
        <main class="flex-shrink-0">
            <!-- show only on mobile  -->
            <div class="container-fluid  py-0 px-0 show_mobile d-md-none fixed-top ">
                <div class="container">
                    <div class="row align-items-center justify-content-between bg-secondary">
                        <div class="col bg-primary  align-items-center py-2 flex-grow-1">
                            <h3 class="sub_heading text-uppercase "><a href="{{ route('freequote') }}" title="Free inspection"
                                    class="text-secondary">{{ "Free inspection" }}</a>
                            </h3>
                        </div>
                        <div class="col ">
                            <a class="phone_link text-primary" href="tel:7049533869">{{ "(704) 953-3869" }}</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end show only on mobile  -->

            <div class="container-fluid  d-none d-md-block bg-light ">
                <div class="container py-1 px-4 d-flex justify-content-between align-items-center">
                    <a class="navbar-brand navbar_logo" href="{{ route('home') }}">
                        <!-- logo  -->
                        <img src="assets/logo/OneSquare_logo_fn_dark.png" alt="OneSquare roofing logo"
                            title="OneSquare Roofing Logo"></a>
                    <a class="phone_link text-secondary " href="tel:7049533869">{{ "(704) 953-3869" }}</a>
                </div>
            </div>

            <!-- Header-->
            <header class="header_section d-flex justify-content-center mt-4 mt-md-0 pt-3 pt-md-0">
                <div class="container px-0 px-md">
                    <!-- Navigation-->
                    @include('layouts.navbar')

                    <div class="content-wrapper py-4 px-2">
                        {{ $slot }}
                    </div>


                {{-- </div>

            </header> --}}
        </main>

        {{-- Footer  --}}
        @livewire('footer')

        @livewireScripts
            
    {{-- Drap and drop upload script  --}}
    <script src="https://cdn.jsdelivr.net/npm/dropzone@5.7.0/dist/min/dropzone.min.js"></script>
    {{-- End Drap and drop upload script  --}}
    
        <!-- Footer -->
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>

        {{-- Sticky bottom Navbar JS  --}}
        <script src="https://code.jquery.com/jquery-latest.js"></script>

        <!-- Get current year script  -->
        <script>
            document.getElementById("currentYear").textContent = new Date().getFullYear();
        </script>

                <!-- Bottom-nav show on scroll  -->
                <script type="text/javascript">
                    (function($) {
                        $(document).ready(function(){
                             // hide .navbar first
                             $("#bottom-nav").hide();

                            $(window).scroll(function(){
                                if ($(this).scrollTop() > 400) {
                                    $('#bottom-nav').fadeIn(1800);
                                } else {
                                    $('#bottom-nav').fadeOut(400);
                                }
                            });
                        });
                    })(jQuery);
                  </script>

        {{-- Print feature  --}}
        <script>
            function printPage() {
                window.print();
            }
        </script>

            

                  
    </body>

        {{-- @stack('modals') --}}
        {{-- @livewireScripts

        @vite('resources/js/app.js')
        @stack('third_party_scripts')
        @stack('page_scripts') --}}

</html>
