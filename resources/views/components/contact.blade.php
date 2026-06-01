<section id="contact" class="section-pad relative overflow-hidden bg-surface-muted">
    <div class="hero-mesh opacity-60" aria-hidden="true"></div>
    <div class="container-nexera relative z-10">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <span class="section-label">Kontak</span>
            <h2 class="section-title">Siap mulai proyek berikutnya?</h2>
            <p class="section-desc mx-auto">
                Ceritakan kebutuhan Anda—kami akan balas dalam 1×24 jam kerja dengan rencana awal dan estimasi timeline.
            </p>
        </div>

        @if(session('contact_success'))
            <div class="alert-success mx-auto mt-8 max-w-xl" data-reveal role="status">
                Terima kasih! Pesan Anda sudah kami terima. Tim NEXERA akan segera menghubungi Anda.
            </div>
        @endif

        <div class="mt-12 grid gap-10 lg:grid-cols-5 lg:gap-12">
            <form
                action="{{ route('contact.store') }}"
                method="POST"
                class="card-glass space-y-5 lg:col-span-3"
                data-reveal
            >
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="form-input" placeholder="Nama lengkap" />
                        @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required class="form-input" placeholder="nama@perusahaan.com" />
                        @error('email')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label for="budget" class="form-label">Estimasi budget</label>
                    <select id="budget" name="budget" class="form-input">
                        <option value="" @selected(old('budget') === '')>Pilih rentang</option>
                        <option value="under-10m" @selected(old('budget') === 'under-10m')>&lt; Rp 10 juta</option>
                        <option value="10-50m" @selected(old('budget') === '10-50m')>Rp 10 – 50 juta</option>
                        <option value="50-100m" @selected(old('budget') === '50-100m')>Rp 50 – 100 juta</option>
                        <option value="100m-plus" @selected(old('budget') === '100m-plus')>&gt; Rp 100 juta</option>
                    </select>
                </div>
                <div>
                    <label for="message" class="form-label">Pesan</label>
                    <textarea id="message" name="message" rows="4" required class="form-input resize-none" placeholder="Ceritakan singkat proyek Anda...">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn-primary w-full sm:w-auto">
                    Kirim pesan
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </form>

            <div class="flex flex-col gap-5 lg:col-span-2">
                <div class="card-glass" data-reveal>
                    <div class="icon-box">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="font-medium text-zinc-200">Email</p>
                    <a href="mailto:hello@nexera.com" class="mt-1 block text-sm text-zinc-400 transition-colors hover:text-violet-200">hello@nexera.com</a>
                </div>
                <div class="card-glass" data-reveal>
                    <div class="icon-box">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <p class="font-medium text-zinc-200">Telepon</p>
                    <a href="tel:+15551234567" class="mt-1 block text-sm text-zinc-400 transition-colors hover:text-violet-200">+1 (555) 123-4567</a>
                </div>
                <a
                    href="https://wa.me/628xxxxxxxxxx?text=Halo%20NEXERA%2C%20saya%20ingin%20diskusi%20proyek"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-secondary w-full text-center"
                    data-reveal
                >
                    Chat via WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>
