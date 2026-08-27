<div>
    <!-- TopAppBar -->
    <header
        class="bg-surface dark:bg-surface w-full top-0 sticky border-b border-outline-variant dark:border-on-surface-variant z-50">
        <div class="max-w-max-width mx-auto flex justify-between items-center px-margin-desktop py-md w-full">
            <!-- Link Logo menuju Beranda -->
            <a class="flex items-center group cursor-pointer active:scale-95 transition-transform" href="/">
                <img src="{{ asset('Desain_tanpa_judul-removebg-preview.png') }}" alt="Manpro-Abus Logo"
                    class="h-8 md:h-10 w-auto object-contain" />
            </a>

            <nav class="hidden md:flex items-center gap-lg">
                <a class="font-label-md text-label-md uppercase tracking-wider text-primary dark:text-on-primary-fixed border-b-2 border-primary pb-1"
                    href="/">Beranda</a>
                <a class="font-label-md text-label-md uppercase tracking-wider text-secondary dark:text-secondary-fixed-dim hover:text-primary transition-colors pb-1 border-b-2 border-transparent hover:border-outline-variant"
                    href="#fitur">Fitur</a>
                <a class="font-label-md text-label-md uppercase tracking-wider text-secondary dark:text-secondary-fixed-dim hover:text-primary transition-colors pb-1 border-b-2 border-transparent hover:border-outline-variant"
                    href="#solusi">Solusi</a>
                <a class="font-label-md text-label-md uppercase tracking-wider text-secondary dark:text-secondary-fixed-dim hover:text-primary transition-colors pb-1 border-b-2 border-transparent hover:border-outline-variant"
                    href="#harga">Harga</a>
            </nav>

            <a href="{{ route('login') }}"
                class="font-label-md text-label-md font-bold px-lg py-sm bg-primary-container text-on-primary rounded hover:bg-surface-variant hover:text-primary-container transition-colors duration-200 cursor-pointer active:scale-95 inline-block text-center">
                Login/Register
            </a>
        </div>
    </header>
    <main class="flex-grow flex flex-col w-full">
        <!-- Hero Section -->
        <section
            class="relative w-full max-w-max-width mx-auto px-margin-desktop py-xl md:py-[80px] grid grid-cols-1 lg:grid-cols-2 gap-xl items-center min-h-[80vh]">
            <div class="flex flex-col gap-lg z-10">
                <div
                    class="inline-flex items-center gap-sm bg-surface-container-high border border-outline-variant rounded-full px-sm py-xs w-max">
                    <span class="material-symbols-outlined text-on-tertiary-container text-sm">verified</span>
                    <span class="font-label-sm text-label-sm uppercase text-secondary">Platform Industri Terpercaya
                        2024</span>
                </div>
                <h1
                    class="font-headline-lg text-[40px] md:text-[56px] leading-[1.1] font-bold text-primary-container tracking-tight">
                    Kelola Proyek Konstruksi &amp; Pengadaan Tanpa Hambatan
                </h1>
                <p class="font-body-lg text-body-lg text-secondary max-w-xl">
                    Sistem manajemen terintegrasi untuk mengendalikan rantai pasok, memantau kemajuan proyek, dan
                    memastikan efisiensi operasional dari hulu ke hilir dengan presisi industri.
                </p>
                <div class="flex flex-wrap items-center gap-md pt-sm">
                    <button
                        class="bg-primary-container text-on-primary px-xl py-md rounded font-label-md text-label-md font-bold tracking-wider uppercase hover:bg-on-tertiary-container transition-colors shadow-[0_4px_12px_rgba(15,23,42,0.15)] flex items-center gap-sm group">
                        Mulai Sekarang
                        <span
                            class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </button>
                    <button
                        class="bg-transparent border border-outline text-secondary px-xl py-md rounded font-label-md text-label-md font-bold tracking-wider uppercase hover:bg-surface-container-high transition-colors flex items-center gap-sm">
                        <span class="material-symbols-outlined">play_circle</span>
                        Lihat Demo
                    </button>
                </div>
                <!-- Quick Stats row -->
                <div class="mt-lg pt-lg border-t border-surface-container-high flex gap-xl">
                    <div>
                        <p class="font-headline-md text-headline-md font-bold text-primary-container">99.9%</p>
                        <p class="font-label-sm text-label-sm text-secondary uppercase tracking-widest mt-1">Uptime
                            Sistem</p>
                    </div>
                    <div class="w-px bg-surface-container-high"></div>
                    <div>
                        <p class="font-headline-md text-headline-md font-bold text-primary-container">500+</p>
                        <p class="font-label-sm text-label-sm text-secondary uppercase tracking-widest mt-1">Proyek
                            Aktif</p>
                    </div>
                    <div class="w-px bg-surface-container-high"></div>
                    <div>
                        <p class="font-headline-md text-headline-md font-bold text-primary-container">$2B+</p>
                        <p class="font-label-sm text-label-sm text-secondary uppercase tracking-widest mt-1">Nilai
                            Dikelola</p>
                    </div>
                </div>
            </div>
            <div
                class="relative h-[400px] lg:h-[600px] w-full rounded border border-outline-variant overflow-hidden shadow-[0_8px_24px_rgba(15,23,42,0.08)] bg-surface-container-low group">
                <img alt="Industrial Construction Render"
                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                    data-alt="A high-quality 3D isometric render of a modern construction site and logistics hub. The scene features detailed cranes, steel structures, and supply trucks. The color palette is industrial and professional, dominated by deep navy blue, pristine whites, and slate grays, with strategic accents of safety orange for machinery and focal points. Bright, clean studio lighting creates a professional, light-mode aesthetic suitable for a high-end enterprise software landing page."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCrMdZngMTONRHAPu4visyYelHkohJGu3xeNn1aW6EOhibqWATx-PdtGzfSiuin7jOQyVz6KNuvNeFpWdeIi0EzrOI-Xg3Ql5ultgrh4fjL2ZvcopXQE8-KnuT8_KGzPsJfTjqzZ0dj99Tr3hUu2KMFnWOdHSBOydcadzll0IrDSE53RER_9tMdntd5mdelsFT8tzf7F3Vlb-dcg4S_mYmaZTVDGNrb0E8XvkNgs0LIkOegyPCw6-cVGQ">
                <!-- Overlay UI Elements mimicking app interface -->
                <div
                    class="absolute top-md left-md right-md bottom-md pointer-events-none flex flex-col justify-between">
                    <div
                        class="bg-surface/90 backdrop-blur border border-outline-variant p-sm rounded shadow-sm max-w-[200px] animate-[pulse_4s_ease-in-out_infinite]">
                        <div class="flex items-center gap-xs mb-1">
                            <span class="w-2 h-2 rounded-full bg-on-tertiary-container"></span>
                            <span class="font-label-sm text-label-sm text-secondary">System Status</span>
                        </div>
                        <p class="font-label-md text-label-md font-bold">All Systems Operational</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Core Capabilities -->
        <section class="w-full bg-surface-container-low py-xl md:py-[100px] border-y border-outline-variant">
            <div class="max-w-max-width mx-auto px-margin-desktop flex flex-col gap-xl">
                <div class="text-center max-w-2xl mx-auto flex flex-col gap-sm">
                    <h2 class="font-headline-md text-headline-md md:text-headline-lg font-bold text-primary-container">
                        Kapabilitas Inti Platform</h2>
                    <p class="font-body-lg text-body-lg text-secondary">Sistem yang dirancang khusus untuk memenuhi
                        standar ketat industri konstruksi dan pengadaan skala besar.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-lg md:gap-xl mt-lg">
                    <!-- Card 1 -->
                    <div
                        class="bg-surface border border-outline-variant rounded flex flex-col h-full hover:border-on-tertiary-container transition-colors group cursor-pointer">
                        <div
                            class="bg-[#F1F5F9] border-b border-outline-variant p-md flex items-center justify-between">
                            <div class="flex items-center gap-sm text-primary-container">
                                <span class="material-symbols-outlined" data-weight="fill">inventory_2</span>
                                <h3 class="font-headline-sm text-headline-sm font-bold">Manajemen Pengadaan</h3>
                            </div>
                            <span
                                class="material-symbols-outlined text-outline group-hover:text-on-tertiary-container transition-colors">arrow_outward</span>
                        </div>
                        <div class="p-lg flex-grow flex flex-col gap-md">
                            <p class="font-body-md text-body-md text-secondary">Otomatisasi siklus pengadaan material
                                dari RFQ hingga PO dengan jejak audit lengkap dan kontrol budget real-time.</p>
                            <div class="mt-auto pt-md border-t border-surface-container-high grid grid-cols-2 gap-sm">
                                <div class="flex items-center gap-xs">
                                    <span
                                        class="material-symbols-outlined text-on-secondary-container text-[16px]">check_circle</span>
                                    <span class="font-label-sm text-label-sm text-on-secondary-container">Vendor
                                        Portal</span>
                                </div>
                                <div class="flex items-center gap-xs">
                                    <span
                                        class="material-symbols-outlined text-on-secondary-container text-[16px]">check_circle</span>
                                    <span class="font-label-sm text-label-sm text-on-secondary-container">PO
                                        Tracking</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Card 2 -->
                    <div
                        class="bg-surface border border-outline-variant rounded flex flex-col h-full hover:border-on-tertiary-container transition-colors group cursor-pointer">
                        <div
                            class="bg-[#F1F5F9] border-b border-outline-variant p-md flex items-center justify-between">
                            <div class="flex items-center gap-sm text-primary-container">
                                <span class="material-symbols-outlined" data-weight="fill">calendar_month</span>
                                <h3 class="font-headline-sm text-headline-sm font-bold">Penjadwalan Konstruksi</h3>
                            </div>
                            <span
                                class="material-symbols-outlined text-outline group-hover:text-on-tertiary-container transition-colors">arrow_outward</span>
                        </div>
                        <div class="p-lg flex-grow flex flex-col gap-md">
                            <p class="font-body-md text-body-md text-secondary">Visualisasi timeline proyek dengan Gantt
                                chart terintegrasi, alokasi sumber daya cerdas, dan deteksi benturan jadwal.</p>
                            <div class="mt-auto pt-md border-t border-surface-container-high grid grid-cols-2 gap-sm">
                                <div class="flex items-center gap-xs">
                                    <span
                                        class="material-symbols-outlined text-on-secondary-container text-[16px]">check_circle</span>
                                    <span class="font-label-sm text-label-sm text-on-secondary-container">Resource
                                        Allocation</span>
                                </div>
                                <div class="flex items-center gap-xs">
                                    <span
                                        class="material-symbols-outlined text-on-secondary-container text-[16px]">check_circle</span>
                                    <span class="font-label-sm text-label-sm text-on-secondary-container">Milestone
                                        Tracking</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <!-- Footer -->
    <footer
        class="bg-primary dark:bg-primary-container w-full mt-auto py-lg px-margin-desktop flex flex-col md:flex-row justify-between items-center gap-md border-t border-on-primary-fixed-variant">
        <div class="flex items-center gap-sm">
            <span class="material-symbols-outlined text-on-primary dark:text-on-primary-container"
                data-weight="fill">precision_manufacturing</span>
            <span
                class="font-label-md text-label-md uppercase tracking-widest text-on-primary dark:text-on-primary-container font-bold">MANPRO-ABUS</span>
        </div>
        <p
            class="font-body-md text-body-md text-on-primary dark:text-on-primary-container opacity-80 text-center md:text-left">
            © 2024 Manpro-Abus Management Systems. All rights reserved.</p>
        <nav class="flex flex-wrap justify-center gap-md">
            <a class="font-body-md text-body-md text-on-primary-fixed-variant dark:text-on-primary-container opacity-80 hover:opacity-100 hover:text-on-tertiary-fixed transition-opacity"
                href="#">Privacy Policy</a>
            <a class="font-body-md text-body-md text-on-primary-fixed-variant dark:text-on-primary-container opacity-80 hover:opacity-100 hover:text-on-tertiary-fixed transition-opacity"
                href="#">Terms of Service</a>
            <a class="font-body-md text-body-md text-on-primary-fixed-variant dark:text-on-primary-container opacity-80 hover:opacity-100 hover:text-on-tertiary-fixed transition-opacity"
                href="#">Contact Support</a>
            <a class="font-body-md text-body-md text-on-primary-fixed-variant dark:text-on-primary-container opacity-80 hover:opacity-100 hover:text-on-tertiary-fixed transition-opacity"
                href="#">Security</a>
        </nav>
    </footer>
</div>
