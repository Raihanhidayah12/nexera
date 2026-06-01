<section id="projects" class="section-pad bg-surface-muted">
    <div class="container-nexera">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <span class="section-label">Portfolio</span>
            <h2 class="section-title">Proyek pilihan kami</h2>
            <p class="section-desc mx-auto">
                Cuplikan kolaborasi dengan klien di berbagai industri—dari fintech hingga hospitality.
            </p>
        </div>

        <div class="mt-10 flex flex-wrap justify-center gap-2" id="project-filters" data-reveal>
            <button type="button" class="btn-filter is-active" data-filter="all">Semua</button>
            <button type="button" class="btn-filter" data-filter="ux-design">UX Design</button>
            <button type="button" class="btn-filter" data-filter="web">Web</button>
            <button type="button" class="btn-filter" data-filter="branding">Branding</button>
        </div>

        <p id="project-filter-status" class="sr-only" aria-live="polite">Menampilkan 6 proyek</p>

        <div class="relative mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" id="project-grid">
            @foreach([
                ['web', 'Mobile Banking App', 'Fintech', 'https://images.unsplash.com/photo-1512941691920-25bda36dc643?w=600&h=480&fit=crop&q=80'],
                ['web', 'E-Commerce Platform', 'Retail', 'https://images.unsplash.com/photo-1611532736579-6b16e2b50449?w=600&h=480&fit=crop&q=80'],
                ['branding', 'Luxury Hotel Branding', 'Hospitality', 'https://images.unsplash.com/photo-1484480974693-6ca0a78fb36b?w=600&h=480&fit=crop&q=80'],
                ['ux-design', 'Restaurant Redesign', 'F&B', 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&h=480&fit=crop&q=80'],
                ['branding', 'Social Campaign', 'Marketing', 'https://images.unsplash.com/photo-1516534775068-bb6c3f1b912d?w=600&h=480&fit=crop&q=80'],
                ['web', 'E-Commerce Store', 'Online retail', 'https://images.unsplash.com/photo-1633356122544-f134324ef6db?w=600&h=480&fit=crop&q=80'],
            ] as [$cat, $title, $tag, $img])
            <article class="project-card group" data-category="{{ $cat }}" data-reveal>
                <div class="project-thumb aspect-[4/3]">
                    <img src="{{ $img }}" alt="{{ $title }}" loading="lazy" width="600" height="480" />
                    <div class="project-overlay">
                        <span class="project-cta">
                            Lihat studi kasus
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-violet-400/80">{{ $tag }}</p>
                    <h3 class="mt-1 text-lg font-semibold text-zinc-100 transition-colors group-hover:text-violet-100">{{ $title }}</h3>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
