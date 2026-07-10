<?php
$header_background = cjescapes_managed_image_url( 'cjescapes_header_background_image_id', 'images/reddress_small-1769739716794.png' );
$mobile_logo       = cjescapes_managed_image_url( 'cjescapes_header_mobile_logo_image_id', 'images/cjlogo-1769777552795.png' );
$desktop_logo      = cjescapes_managed_image_url( 'cjescapes_header_desktop_logo_image_id', 'images/chandracompressed-1769809064796.jpg' );
?><!doctype html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind = window.tailwind || {};
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['Playfair Display', 'serif'],
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                        montserrat: ['Montserrat', 'sans-serif']
                    },
                    colors: {
                        teal: {50:'#f0fdfa',100:'#ccfbf1',200:'#99f6e4',300:'#5eead4',400:'#2dd4bf',500:'#14b8a6',600:'#0d9488',700:'#0f766e',800:'#115e59',900:'#134e4a'},
                        sky: {50:'#f0f9ff',100:'#e0f2fe',200:'#bae6fd',300:'#7dd3fc',400:'#38bdf8',500:'#0ea5e9',600:'#0284c7',700:'#0369a1',800:'#075985',900:'#0c4a6e'},
                        gold: {300:'#FDE68A',400:'#FBBF24',500:'#D4AF37',600:'#B45309',700:'#92400E',900:'#78350F'},
                        chocolate: {400:'#8B7355',600:'#5C4033',800:'#3C2A21',900:'#2A1C14'},
                        beige: {100:'#F5F1E6',300:'#E8E2D1'},
                        sunshine: {300:'#FCD34D',400:'#FBBF24',600:'#D97706',900:'#78350F'}
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'pulse-slow': 'pulse 3s ease-in-out infinite'
                    },
                    keyframes: {
                        fadeIn: {'0%': {opacity: '0'}, '100%': {opacity: '1'}}
                    }
                }
            }
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="sticky top-0 z-50 shadow-xl scrolled-header" style="background-size:cover;background-position:center 30%;background-image:url('<?php echo esc_url( $header_background ); ?>');">
    <div class="absolute inset-0 bg-gradient-to-r from-chocolate-900/40 via-teal-900/30 to-gold-900/20 backdrop-blur-sm"></div>
    <nav class="relative mx-auto flex max-w-7xl items-center justify-between px-4 sm:px-6 py-3">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>#home" class="flex items-center gap-3 z-10">
            <div class="md:hidden w-20 h-20 rounded-full bg-black/70 backdrop-blur-sm flex items-center justify-center transition-all duration-300">
                <img src="<?php echo esc_url( $mobile_logo ); ?>" alt="<?php esc_attr_e( 'Luxury Travel Logo', 'cjescapes' ); ?>" class="w-16 h-16">
            </div>
            <div class="hidden lg:flex items-center gap-3">
                <div class="h-12 w-12 rounded-full overflow-hidden border-2 border-gold-500 shadow-lg">
                    <img src="<?php echo esc_url( $desktop_logo ); ?>" alt="<?php esc_attr_e( 'CJ Travel Escapes Logo', 'cjescapes' ); ?>" class="w-full h-full object-cover">
                </div>
                <div class="flex flex-col">
                    <span class="text-xl font-serif font-bold text-beige-100 tracking-tight">CJ Travel Escapes</span>
                    <span class="text-xs font-montserrat text-gold-300 tracking-wider">with Chandra</span>
                </div>
            </div>
        </a>
        <div class="hidden lg:flex items-center gap-6 text-sm font-medium">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>#home" class="relative px-3 py-2 text-beige-100 hover:text-gold-300 transition-colors duration-300 group"><i class="fas fa-home mr-2 opacity-70"></i>Home<span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gold-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span></a>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>#about" class="relative px-3 py-2 text-beige-100 hover:text-gold-300 transition-colors duration-300 group"><i class="fas fa-user mr-2 opacity-70"></i>About<span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gold-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span></a>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>#services" class="relative px-3 py-2 text-beige-100 hover:text-gold-300 transition-colors duration-300 group"><i class="fas fa-concierge-bell mr-2 opacity-70"></i>Services<span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gold-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span></a>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>#destinations" class="relative px-3 py-2 text-beige-100 hover:text-gold-300 transition-colors duration-300 group"><i class="fas fa-map-marked-alt mr-2 opacity-70"></i>Destinations<span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gold-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span></a>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>#reviews" class="relative px-3 py-2 text-beige-100 hover:text-gold-300 transition-colors duration-300 group"><i class="fas fa-star mr-2 opacity-70"></i>Reviews<span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gold-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span></a>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" class="ml-4 px-5 py-2.5 bg-gold-gradient text-chocolate-900 rounded-full font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center gap-2"><i class="fas fa-calendar-check"></i><span>Book Consultation</span></a>
        </div>
        <button id="menu-button" class="lg:hidden flex items-center justify-center rounded-full bg-beige-100/20 backdrop-blur-sm p-3 text-beige-100 border border-beige-300/30 shadow-lg hover:bg-beige-100/30 transition-colors z-10" aria-label="<?php esc_attr_e( 'Toggle navigation', 'cjescapes' ); ?>" aria-expanded="false">
            <i class="fas fa-bars text-lg"></i>
        </button>
    </nav>
    <div id="mobile-menu" class="hidden absolute top-full left-0 right-0 bg-chocolate-900/95 backdrop-blur-lg shadow-2xl border-t border-gold-500/30 lg:hidden z-40">
        <div class="flex flex-col p-5 space-y-1">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>#about" class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-beige-100 hover:bg-chocolate-800/50 transition-colors group"><i class="fas fa-user text-gold-300 w-8"></i><span class="font-medium">About</span></a>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>#services" class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-beige-100 hover:bg-chocolate-800/50 transition-colors group"><i class="fas fa-concierge-bell text-teal-300 w-8"></i><span class="font-medium">Services</span></a>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>#reviews" class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-beige-100 hover:bg-chocolate-800/50 transition-colors group"><i class="fas fa-star text-gold-300 w-8"></i><span class="font-medium">Reviews</span></a>
            <div class="pt-4 mt-2 border-t border-gold-500/20"><a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" class="flex items-center justify-center gap-2 px-4 py-3.5 rounded-xl bg-gold-gradient text-chocolate-900 font-semibold shadow-lg"><i class="fas fa-calendar-check"></i><span>Book Consultation</span></a></div>
        </div>
    </div>
</header>
