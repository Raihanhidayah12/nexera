<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXERA - Building the Next Era of Digital Experience</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- AOS untuk animasi -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
        :root {
            --gray-500: #6B7280;
            --gray-600: #4B5563;
            --gray-700: #2D3748;
        }

        body {
            font-family: 'Instrument Sans', system-ui, sans-serif;
            @apply bg-white dark:bg-[#0a0a0a] text-gray-900 dark:text-white;
        }

        .text-gradient {
            background: linear-gradient(to right, var(--gray-600), var(--gray-700));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ─── SMOOTH CARD (main animation upgrade) ─── */
        .smooth-card {
            transition: 
                transform 0.48s cubic-bezier(0.34, 1.56, 0.64, 1),
                box-shadow 0.5s cubic-bezier(0.4, 0, 0.2, 1),
                opacity 0.7s ease-out;
            will-change: transform, box-shadow, opacity;
            backface-visibility: hidden;
            transform: translateZ(0);
        }

        .smooth-card:hover {
            transform: translateY(-12px) scale(1.03);
            box-shadow: 0 25px 55px -12px rgba(75, 85, 99, 0.18);
        }

        .smooth-card:active {
            transform: translateY(-4px) scale(0.975);
            transition-duration: 0.18s;
            box-shadow: 0 15px 40px -10px rgba(75, 85, 99, 0.28);
        }

        /* Project card image smooth zoom */
        .group:hover .project-img {
            transform: scale(1.085);
            transition: transform 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        /* ─── BETTER RIPPLE BUTTON ─── */
        .btn-ripple {
            position: relative;
            overflow: hidden;
            transform: translateZ(0);
            will-change: transform;
            transition: 
                transform 0.32s cubic-bezier(0.4, 0, 0.2, 1),
                background-color 0.28s ease;
        }

        .btn-ripple:hover {
            transform: scale(1.065);
        }

        .btn-ripple:active {
            transform: scale(0.96);
            transition-duration: 0.16s;
        }

        .btn-ripple::after {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            border-radius: 9999px;
            transform: scale(0);
            opacity: 0.9;
            background: radial-gradient(circle at 50% 50%, rgba(255,255,255,0.4) 10%, transparent 60%);
            transition: 
                transform 0.75s cubic-bezier(0.05, 0.8, 0.15, 1),
                opacity 0.8s ease-out;
        }

        .btn-ripple:active::after {
            transform: scale(4);
            opacity: 0;
        }

        /* Pulse ring (WhatsApp) */
        @keyframes pulse-ring {
            0%   { transform: scale(1);   opacity: 0.9; }
            70%  { transform: scale(1.32); opacity: 0.5; }
            100% { transform: scale(1.5);  opacity: 0;   }
        }

        .pulse-ring {
            animation: pulse-ring 2.3s infinite ease-out;
        }

        /* Navbar glassmorphism */
        .navbar-bubble {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(10, 10, 10, 0.3);
            border: 1px solid rgba(255,255,255,0.08);
            backdrop-filter: blur(20px);
        }

        .navbar-bubble.scrolled {
            background: rgba(10, 10, 10, 0.75) !important;
            border-color: rgba(255,255,255,0.12);
            box-shadow: 0 12px 40px -12px rgba(236, 232, 232, 0.35);
            backdrop-filter: blur(24px);
        }
    </style>
</head>
<body class="bg-[#0a0a0a] text-white overflow-x-hidden">

    @if($settings->show_navbar)
        @include('components.navbar')
    @endif

    @if($settings->show_hero)
        @include('components.hero')
    @endif

    @if($settings->show_features)
        @include('components.features')
    @endif

    @if($settings->show_services)
        @include('components.services')
    @endif

    @if($settings->show_projects)
        @include('components.projects')
    @endif

    @if($settings->show_testimonials)
        @include('components.testimonials')
    @endif

    @if($settings->show_contact)
        @include('components.contact')
    @endif

    @if($settings->show_footer)
        @include('components.footer')
    @endif

    @if($settings->show_whatsapp)
        @include('components.whatsapp-button')
    @endif

    <!-- JavaScript untuk efek scroll navbar -->
    <script>
        const navbarBubble = document.querySelector('.navbar-bubble');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                navbarBubble.classList.add('scrolled');
            } else {
                navbarBubble.classList.remove('scrolled');
            }
        });
    </script>

    <!-- AOS Init -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out',
            offset: 120
        });
    </script>
</body>
</html>