<section id="testimonials" class="section-pad bg-surface">
    <div class="container-nexera">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <span class="section-label">Testimoni</span>
            <h2 class="section-title">Apa kata klien kami</h2>
            <p class="section-desc mx-auto mt-4 hidden md:block">
                Kolaborasi jangka panjang dengan hasil yang terukur—bukan sekadar pujian kosong.
            </p>
        </div>

        <div class="testimonials-track mt-14 reveal-stagger" data-reveal>
            @foreach([
                ['Sarah Johnson', 'CEO, TechStart', 'SJ', 'NEXERA mengubah citra digital kami secara menyeluruh. Timnya profesional, kreatif, dan hasilnya melampaui ekspektasi.'],
                ['Michael Chen', 'Founder, Creative Co', 'MC', 'Kualitas kerjanya luar biasa. Mereka memahami visi kami dan mengeksekusinya dengan detail yang sangat rapi.'],
                ['Emma Martinez', 'Director, Brand Hub', 'EM', 'Kolaborasi dengan NEXERA mengubah cara kami tampil di pasar. Strategi dan eksekusinya benar-benar terukur.'],
            ] as [$name, $role, $initials, $quote])
            <blockquote class="card-glass flex flex-col">
                <div class="mb-4 flex gap-0.5 text-amber-400/90" aria-label="5 dari 5 bintang">
                    @for ($i = 0; $i < 5; $i++)
                        <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="flex-1 text-sm leading-relaxed text-zinc-400 md:text-base">"{{ $quote }}"</p>
                <footer class="mt-6 flex items-center gap-3 border-t border-white/[0.06] pt-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-violet-500/40 to-cyan-500/30 text-xs font-semibold text-zinc-100 ring-1 ring-white/10">{{ $initials }}</div>
                    <div>
                        <cite class="not-italic text-sm font-semibold text-zinc-200">{{ $name }}</cite>
                        <p class="text-xs text-zinc-500">{{ $role }}</p>
                    </div>
                </footer>
            </blockquote>
            @endforeach
        </div>

        <p class="mt-6 text-center text-xs text-zinc-600 md:hidden">Geser untuk testimoni lainnya →</p>
    </div>
</section>
