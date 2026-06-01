<section id="services" class="section-pad bg-surface">
    <div class="container-nexera">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <span class="section-label">Layanan</span>
            <h2 class="section-title">Solusi digital lengkap untuk brand Anda</h2>
            <p class="section-desc mx-auto">
                Dari discovery hingga launch, kami menangani seluruh siklus produk digital dengan pendekatan yang terstruktur.
            </p>
        </div>

        <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 reveal-stagger">
            @foreach([
                ['01', 'UX/UI Design', 'Antarmuka intuitif yang meningkatkan engagement dan konversi.', 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01'],
                ['02', 'Web Development', 'Website dan aplikasi web cepat, aman, dan mudah dirawat.', 'M10 20l4-16m4 4l4 4m0 6V4m0 0L8 12m12 8l-4-4'],
                ['03', 'Branding Strategy', 'Identitas visual dan pesan brand yang konsisten di semua channel.', 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343'],
                ['04', 'Logo Design', 'Logo memorable yang mencerminkan karakter dan positioning brand.', 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14'],
                ['05', 'Social Media', 'Konten dan kalender editorial yang selaras dengan strategi brand.', 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z'],
                ['06', 'Digital Marketing', 'Kampanye berbasis data untuk menjangkau audiens yang tepat.', 'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z'],
            ] as [$num, $title, $desc, $path])
            <article class="card-glass group" data-reveal>
                <span class="service-number" aria-hidden="true">{{ $num }}</span>
                <div class="icon-box transition-colors group-hover:border-violet-400/30 group-hover:bg-violet-500/15">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $path }}"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-zinc-100">{{ $title }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-zinc-400">{{ $desc }}</p>
            </article>
            @endforeach
        </div>
    </div>
</section>
