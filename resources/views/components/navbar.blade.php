<header class="fixed top-0 left-0 right-0 z-50" data-navbar>
    <div class="container-nexera">
        <div class="navbar-shell" data-navbar-shell>
            <div class="flex h-14 items-center justify-between gap-4 px-4 md:h-16 md:px-6">
                <a href="#" class="flex items-center gap-2.5 shrink-0" aria-label="NEXERA home">
                    <img src="/assets/logo.png" alt="" class="h-8 w-8 object-contain" width="32" height="32" />
                    <span class="text-lg font-semibold tracking-tight text-zinc-100" style="font-family: var(--font-display)">NEXERA</span>
                </a>

                <nav class="hidden items-center gap-8 md:flex" aria-label="Main">
                    <a href="#features" class="nav-link" data-nav-link>About</a>
                    <a href="#services" class="nav-link" data-nav-link>Services</a>
                    <a href="#projects" class="nav-link" data-nav-link>Projects</a>
                    <a href="#testimonials" class="nav-link" data-nav-link>Testimonials</a>
                    <a href="#contact" class="nav-link" data-nav-link>Contact</a>
                </nav>

                <div class="flex items-center gap-2">
                    <a href="#contact" class="btn-primary hidden sm:inline-flex text-sm !py-2.5 !px-5">
                        Get in Touch
                    </a>
                    <button
                        type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 text-zinc-300 transition-colors hover:border-violet-400/30 hover:text-white md:hidden"
                        data-mobile-toggle
                        aria-expanded="false"
                        aria-controls="mobile-nav-drawer"
                        aria-label="Buka menu"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="mobile-nav-backdrop md:hidden" data-mobile-backdrop aria-hidden="true"></div>

    <div
        id="mobile-nav-drawer"
        class="mobile-nav-drawer md:hidden"
        data-mobile-drawer
        role="dialog"
        aria-modal="true"
        aria-label="Menu navigasi"
    >
        <button
            type="button"
            class="absolute right-6 top-8 inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 text-zinc-400 hover:text-white"
            data-mobile-close
            aria-label="Tutup menu"
        >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <nav class="flex flex-col" aria-label="Mobile">
            <a href="#features" class="mobile-nav-link" data-nav-link>About</a>
            <a href="#services" class="mobile-nav-link" data-nav-link>Services</a>
            <a href="#projects" class="mobile-nav-link" data-nav-link>Projects</a>
            <a href="#testimonials" class="mobile-nav-link" data-nav-link>Testimonials</a>
            <a href="#contact" class="mobile-nav-link" data-nav-link>Contact</a>
        </nav>

        <a href="#contact" class="btn-primary mt-auto w-full text-center">Get in Touch</a>
    </div>
</header>
