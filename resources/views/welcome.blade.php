<!DOCTYPE html>
<html lang="id" class="scroll-smooth dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sisi Utara Car Wash - Perawatan Premium Mobil & Motor</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                            accent: '#10B981'
                        },
                        dark: {
                            900: '#090D16',
                            800: '#111827',
                            700: '#1F2937',
                            600: '#374151'
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Google Font Plus Jakarta Sans & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-dark {
            background: rgba(17, 24, 39, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .hero-gradient {
            background: radial-gradient(circle at 50% 20%, rgba(5, 150, 105, 0.15) 0%, rgba(9, 13, 22, 1) 70%);
        }
        .green-glow {
            box-shadow: 0 0 30px -5px rgba(5, 150, 105, 0.4);
        }
    </style>
</head>
<body class="bg-dark-900 text-slate-100 antialiased selection:bg-brand-600 selection:text-white min-h-screen relative overflow-x-hidden">

    <!-- SUBTLE BACKGROUND WATERMARK (Gambar 2: WhatsApp Image 2026-11-08 at 22.08.40.jpg) -->
    <div class="fixed bottom-0 left-0 z-0 pointer-events-none opacity-5 sm:opacity-10 overflow-hidden select-none transition-opacity duration-500">
        <img src="WhatsApp Image 2026-11-08 at 22.08.40.jpg" alt="Watermark Car Wash" class="w-72 sm:w-96 md:w-[30rem] h-auto object-contain rounded-tr-3xl" onerror="this.style.display='none'">
    </div>

    <!-- MAIN CONTAINER -->
    <div class="relative z-10 flex flex-col min-h-screen">

        

        <!-- HERO SECTION -->
        <section id="beranda" class="hero-gradient relative py-20 lg:py-32 overflow-hidden border-b border-slate-800/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    
                    <!-- Left Hero Text -->
                    <div class="lg:col-span-7 space-y-6 text-left">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold uppercase tracking-wider">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            Buka Setiap Hari 08:00 - 18:00 WIB
                        </div>

                        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight text-white">
                            Perawatan Presisi <br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-teal-200">Kendaraan Anda</span>
                        </h1>

                        <p class="text-base sm:text-lg text-slate-400 font-light leading-relaxed max-w-xl">
                            Nikmati hasil cuci steam kinclong maksimal dengan formula sabun premium khusus, pengerjaan cepat, dan pencatatan poin member otomatis via WhatsApp.
                        </p>

                        <div class="pt-4 flex flex-wrap gap-4 items-center">
                            <a href="https://wa.me/6281234567890?text=Halo%20Sisi%20Utara%20Car%20Wash,%20saya%20ingin%20booking%20cuci%20kendaraan" target="_blank" class="px-6 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm shadow-lg green-glow transition-all flex items-center gap-2">
                                <i class="fa-brands fa-whatsapp text-lg"></i>
                                <span>Pesan via WA</span>
                            </a>
                            <button onclick="openPointModal()" class="px-6 py-3.5 rounded-xl glass-dark hover:bg-slate-800 text-slate-300 font-semibold text-sm transition-all flex items-center gap-2">
                                <i class="fa-solid fa-star text-amber-400"></i>
                                <span>Cek Poin Hadiah</span>
                            </button>
                        </div>
                    </div>

                    <!-- Right Brand Image Frame -->
                    <div class="lg:col-span-5 flex justify-center">
                        <div class="relative w-full max-w-md p-4 rounded-3xl glass-dark border border-emerald-500/20 green-glow">
                            <div class="rounded-2xl overflow-hidden bg-black flex items-center justify-center p-6 border border-slate-800">
                                <img src="logo.jpg" alt="Branding Sisi Utara" class="w-full h-auto object-contain transform hover:scale-105 transition-transform duration-500" onerror="this.onerror=null; this.src='https://placehold.co/400x200/090D16/059669?text=Sisi+Utara+Car+Wash';">
                            </div>
                            <div class="mt-4 flex justify-between items-center px-2 text-xs text-slate-400">
                                <span><i class="fa-solid fa-location-dot text-emerald-400 mr-1"></i> Selabintana, Sukabumi</span>
                                <span class="text-emerald-400 font-semibold">100% Guaranteed Clean</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- STATS HIGHLIGHT -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="glass-dark p-5 rounded-2xl border border-slate-800 text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-emerald-400">100%</div>
                    <div class="text-xs text-slate-400 mt-1 font-medium">Sabun Steam Premium</div>
                </div>
                <div class="glass-dark p-5 rounded-2xl border border-slate-800 text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-emerald-400">+10 Poin</div>
                    <div class="text-xs text-slate-400 mt-1 font-medium">Bonus Tiap Cuci</div>
                </div>
                <div class="glass-dark p-5 rounded-2xl border border-slate-800 text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-emerald-400">Gratis 1x</div>
                    <div class="text-xs text-slate-400 mt-1 font-medium">Tukar 100 Poin Member</div>
                </div>
                <div class="glass-dark p-5 rounded-2xl border border-slate-800 text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-emerald-400">WA Struk</div>
                    <div class="text-xs text-slate-400 mt-1 font-medium">Otomatis Kirim WA</div>
                </div>
            </div>
        </section>

        <!-- PRICING & SERVICES SECTION -->
        <section id="layanan" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Pilihan Layanan</span>
                <h2 class="text-3xl font-extrabold text-white tracking-tight mt-1">Tarif Transparan & Terjangkau</h2>
                <p class="text-sm text-slate-400 mt-2">Pilih kategori kendaraan Anda dan booking slot dengan cepat.</p>

                <!-- Category Filter Tabs -->
                <div class="inline-flex p-1.5 glass-dark rounded-xl mt-6 gap-1 border border-slate-800">
                    <button id="tab-all" onclick="filterServices('all')" class="px-5 py-2 rounded-lg text-xs font-bold transition-all bg-emerald-600 text-white shadow-sm">Semua Layanan</button>
                    <button id="tab-mobil" onclick="filterServices('mobil')" class="px-5 py-2 rounded-lg text-xs font-bold transition-all text-slate-400 hover:text-white">Cuci Mobil</button>
                    <button id="tab-motor" onclick="filterServices('motor')" class="px-5 py-2 rounded-lg text-xs font-bold transition-all text-slate-400 hover:text-white">Cuci Motor</button>
                </div>
            </div>

            <!-- Service Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Mobil Regular -->
                <div class="service-card mobil glass-dark p-6 rounded-2xl border border-slate-800 hover:border-emerald-500/50 transition-all flex flex-col justify-between group">
                    <div>
                        <div class="flex justify-between items-start mb-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-blue-500/20 text-blue-400 border border-blue-500/30">Mobil</span>
                            <i class="fa-solid fa-car text-slate-600 group-hover:text-emerald-400 text-xl transition-colors"></i>
                        </div>
                        <h3 class="font-bold text-lg text-white">Cuci Mobil Regular</h3>
                        <p class="text-xs text-slate-400 mt-2 leading-relaxed">Pencucian bodi luar dengan sabun khusus, pembersihan kaca, dan pengeringan lap mikrofiber.</p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-800/80 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 block">Tarif</span>
                            <span class="text-xl font-extrabold text-emerald-400">Rp 35.000</span>
                        </div>
                        <a href="https://wa.me/6281234567890?text=Halo%20Sisi%20Utara%20Car%20Wash,%20saya%20ingin%20booking%20Cuci%20Mobil%20Regular" target="_blank" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs transition-all flex items-center gap-1.5">
                            <i class="fa-brands fa-whatsapp"></i> Pesan
                        </a>
                    </div>
                </div>

                <!-- Mobil Interior Detail + Vakum -->
                <div class="service-card mobil glass-dark p-6 rounded-2xl border border-slate-800 hover:border-emerald-500/50 transition-all flex flex-col justify-between group">
                    <div>
                        <div class="flex justify-between items-start mb-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-blue-500/20 text-blue-400 border border-blue-500/30">Mobil</span>
                            <i class="fa-solid fa-car-side text-slate-600 group-hover:text-emerald-400 text-xl transition-colors"></i>
                        </div>
                        <h3 class="font-bold text-lg text-white">Cuci Mobil + Vakum Interior</h3>
                        <p class="text-xs text-slate-400 mt-2 leading-relaxed">Pencucian bodi luar komplit, penyedotan debu jok & karpet kabin interior, serta pengharum kabin.</p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-800/80 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 block">Tarif</span>
                            <span class="text-xl font-extrabold text-emerald-400">Rp 50.000</span>
                        </div>
                        <a href="https://wa.me/6281234567890?text=Halo%20Sisi%20Utara%20Car%20Wash,%20saya%20ingin%20booking%20Cuci%20Mobil%20Vakum" target="_blank" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs transition-all flex items-center gap-1.5">
                            <i class="fa-brands fa-whatsapp"></i> Pesan
                        </a>
                    </div>
                </div>

                <!-- Motor Matic / Bebek -->
                <div class="service-card motor glass-dark p-6 rounded-2xl border border-slate-800 hover:border-emerald-500/50 transition-all flex flex-col justify-between group">
                    <div>
                        <div class="flex justify-between items-start mb-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-purple-500/20 text-purple-400 border border-purple-500/30">Motor</span>
                            <i class="fa-solid fa-motorcycle text-slate-600 group-hover:text-emerald-400 text-xl transition-colors"></i>
                        </div>
                        <h3 class="font-bold text-lg text-white">Cuci Motor Regular (Matic/Bebek)</h3>
                        <p class="text-xs text-slate-400 mt-2 leading-relaxed">Pembersihan sasis bawah, velg, bodi motor dengan sabun steam berbusa dan penyemir ban.</p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-800/80 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 block">Tarif</span>
                            <span class="text-xl font-extrabold text-emerald-400">Rp 15.000</span>
                        </div>
                        <a href="https://wa.me/6281234567890?text=Halo%20Sisi%20Utara%20Car%20Wash,%20saya%20ingin%20booking%20Cuci%20Motor%20Regular" target="_blank" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs transition-all flex items-center gap-1.5">
                            <i class="fa-brands fa-whatsapp"></i> Pesan
                        </a>
                    </div>
                </div>

                <!-- Motor Sport / Moge -->
                <div class="service-card motor glass-dark p-6 rounded-2xl border border-slate-800 hover:border-emerald-500/50 transition-all flex flex-col justify-between group">
                    <div>
                        <div class="flex justify-between items-start mb-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-purple-500/20 text-purple-400 border border-purple-500/30">Motor</span>
                            <i class="fa-solid fa-motorcycle text-slate-600 group-hover:text-emerald-400 text-xl transition-colors"></i>
                        </div>
                        <h3 class="font-bold text-lg text-white">Cuci Motor Sport / Moge</h3>
                        <p class="text-xs text-slate-400 mt-2 leading-relaxed">Perawatan detail mesin luar, kolong fender, bodi halus, rantai, dan proteksi pengeringan.</p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-800/80 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 block">Tarif</span>
                            <span class="text-xl font-extrabold text-emerald-400">Rp 25.000</span>
                        </div>
                        <a href="https://wa.me/6281234567890?text=Halo%20Sisi%20Utara%20Car%20Wash,%20saya%20ingin%20booking%20Cuci%20Motor%20Sport" target="_blank" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs transition-all flex items-center gap-1.5">
                            <i class="fa-brands fa-whatsapp"></i> Pesan
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- LOYALTY PROGRAM HIGHLIGHT -->
        <section id="loyalty" class="py-20 border-t border-slate-800/80 bg-gradient-to-b from-dark-900 via-dark-800 to-dark-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-6">
                        <span class="px-3 py-1 rounded-full text-xs font-bold tracking-widest uppercase bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">Program Member Loyalitas</span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">Tukar 100 Poin, Gratis 1x Cuci!</h2>
                        <p class="text-slate-400 text-sm leading-relaxed font-light">
                            Setiap cuci kendaraan di Sisi Utara Car Wash memberikan Anda **+10 Poin Harian**. Tidak perlu membawa kartu fisik, poin tersimpan otomatis di database POS dan terkirim ke WhatsApp Anda.
                        </p>
                        <div class="space-y-4 pt-2">
                            <div class="flex items-start gap-4">
                                <div class="w-8 h-8 rounded-lg bg-emerald-500/20 border border-emerald-500/30 flex items-center justify-center text-emerald-400 shrink-0">
                                    <i class="fa-solid fa-mobile-screen-button"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-white">Tanpa Kartu Fisik</h4>
                                    <p class="text-xs text-slate-400">Sebutkan nomor WhatsApp terdaftar saat pembayaran kasir.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-8 h-8 rounded-lg bg-emerald-500/20 border border-emerald-500/30 flex items-center justify-center text-emerald-400 shrink-0">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-white">Struk WA Real-time</h4>
                                    <p class="text-xs text-slate-400">Total poin & status sisa gratis cuci dikirim langsung ke WhatsApp Anda.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Point Checker Interactive Box -->
                    <div class="glass-dark p-6 sm:p-8 rounded-3xl border border-emerald-500/30 shadow-2xl">
                        <h3 class="font-extrabold text-lg text-white mb-1">Cek Poin Member</h3>
                        <p class="text-xs text-slate-400 mb-6">Masukkan nomor WhatsApp terdaftar untuk melihat total poin Anda.</p>
                        
                        <form onsubmit="handleQuickCheck(event)" class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Nomor WhatsApp Member</label>
                                <input type="text" id="phoneInput" placeholder="Contoh: 081234567890" required class="w-full px-4 py-3 rounded-xl bg-dark-900 border border-slate-700 text-sm text-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                            </div>
                            <button type="submit" class="w-full py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm transition-all shadow-md green-glow">
                                Periksa Poin Saya
                            </button>
                        </form>

                        <!-- Mock Result Box -->
                        <div id="quickResult" class="hidden mt-6 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 space-y-2">
                            <div class="flex justify-between items-center text-xs text-emerald-300">
                                <span>Status Member: <strong id="resName">Aktif</strong></span>
                                <span id="resPoints" class="px-2.5 py-0.5 rounded-full bg-emerald-600 text-white font-bold text-[11px]">80 Poin</span>
                            </div>
                            <div class="w-full bg-slate-800 h-2.5 rounded-full overflow-hidden">
                                <div id="resProgress" class="bg-emerald-500 h-full transition-all duration-500" style="width: 80%;"></div>
                            </div>
                            <p id="resMsg" class="text-[11px] text-emerald-400 font-medium">Kumpulkan 20 poin lagi untuk klaim 1x GRATIS CUCI!</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- LOCATION & HOURS -->
        <section id="lokasi" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                
                <!-- Left Info Panel -->
                <div class="lg:col-span-5 glass-dark p-8 rounded-3xl border border-slate-800 flex flex-col justify-between">
                    <div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold tracking-widest uppercase bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">Lokasi Kami</span>
                        <h2 class="text-2xl font-extrabold text-white mt-3">Sisi Utara Car Wash Selabintana</h2>
                        <p class="text-xs text-slate-400 mt-1">Kabupaten Sukabumi, Jawa Barat</p>

                        <div class="space-y-5 mt-8 text-sm">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-500/20">
                                    <i class="fa-solid fa-clock text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white">Jam Operasional</h4>
                                    <p class="text-xs text-slate-400 mt-0.5">Senin - Minggu: <strong>08:00 - 18:00 WIB</strong></p>
                                    <span class="inline-block mt-1 text-[10px] bg-emerald-500/20 text-emerald-300 font-bold px-2 py-0.5 rounded border border-emerald-500/30">Buka Setiap Hari</span>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-500/20">
                                    <i class="fa-solid fa-location-dot text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white">Alamat Lengkap</h4>
                                    <p class="text-xs text-slate-400 mt-0.5">Jl. Selabintana No. 88, Kopo, Kab. Sukabumi, Jawa Barat</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-500/20">
                                    <i class="fa-brands fa-whatsapp text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white">Kontak WhatsApp</h4>
                                    <p class="text-xs text-slate-400 mt-0.5">+62 812-3456-7890</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-800">
                        <a href="https://maps.google.com" target="_blank" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs flex items-center justify-center gap-2 transition-all shadow-md green-glow">
                            <i class="fa-solid fa-diamond-turn-right"></i>
                            <span>Petunjuk Arah Google Maps</span>
                        </a>
                    </div>
                </div>

                <!-- Right Map Preview Frame -->
                <div class="lg:col-span-7 rounded-3xl overflow-hidden glass-dark border border-slate-800 min-h-[350px]">
                    <iframe 
                        title="Peta Lokasi Sisi Utara Car Wash"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15844.757827599763!2d106.9298!3d-6.8972!2m3!1f0!1f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e64c3905cdcd%3A0x86b033e5c942978a!2sSelabintana%2C%20Sukabumi!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                        class="w-full h-full min-h-[350px] border-0 grayscale invert opacity-85 hover:grayscale-0 hover:invert-0 transition-all duration-500" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="bg-dark-900 text-slate-500 py-12 border-t border-slate-800/80 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-3">
                    <img src="logo.jpg" alt="Logo Sisi Utara" class="h-6 w-auto object-contain" onerror="this.onerror=null; this.src='https://placehold.co/100x30/059669/ffffff?text=Sisi+Utara';">
                    <span class="text-xs font-medium text-slate-400">Selabintana Car Wash</span>
                </div>
                <p class="text-xs text-slate-500">&copy; 2026 Sisi Utara Car Wash. All rights reserved.</p>
                <div class="flex gap-6 text-xs text-slate-400">
                    <a href="#beranda" class="hover:text-emerald-400 transition-colors">Beranda</a>
                    <a href="#layanan" class="hover:text-emerald-400 transition-colors">Layanan</a>
                    <a href="/admin" class="hover:text-emerald-400 transition-colors">Login Kasir</a>
                </div>
            </div>
        </footer>

    </div>

    <!-- INTERACTIVE POINT MODAL -->
    <div id="pointModal" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md hidden flex items-center justify-center p-4">
        <div class="glass-dark rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative border border-emerald-500/30">
            <button onclick="closePointModal()" class="absolute top-5 right-5 text-slate-400 hover:text-white w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-sm font-bold">✕</button>

            <div class="text-center">
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center mx-auto mb-3 text-xl border border-emerald-500/30">
                    <i class="fa-solid fa-gift"></i>
                </div>
                <h3 class="text-xl font-extrabold text-white">Cek Poin Member</h3>
                <p class="text-xs text-slate-400 mt-1">Masukkan nomor WhatsApp terdaftar untuk mengecek progress gratis cuci.</p>
            </div>

            <form onsubmit="handleModalCheck(event)" class="space-y-4 mt-6">
                <div>
                    <input type="text" id="modalPhone" placeholder="Nomor WhatsApp (misal: 0812...)" required class="w-full px-4 py-3 rounded-xl bg-dark-900 border border-slate-700 text-sm text-white focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm transition-all shadow-md green-glow">
                    Cek Poin Sekarang
                </button>
            </form>

            <div id="modalResult" class="hidden mt-6 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-left space-y-2">
                <div class="flex justify-between items-center text-xs text-emerald-300">
                    <span class="font-bold">Member Terdaftar</span>
                    <span id="modalPointBadge" class="px-2.5 py-0.5 rounded-full bg-emerald-600 text-white font-bold">70 Poin</span>
                </div>
                <div class="w-full bg-slate-800 h-2 rounded-full overflow-hidden">
                    <div id="modalBar" class="bg-emerald-500 h-full" style="width: 70%;"></div>
                </div>
                <p id="modalMsg" class="text-xs text-emerald-400 font-medium">Kumpulkan 30 poin lagi untuk klaim 1x GRATIS CUCI!</p>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT FOR INTERACTION -->
    <script>
        function filterServices(category) {
            const cards = document.querySelectorAll('.service-card');
            const tabs = ['all', 'mobil', 'motor'];

            tabs.forEach(t => {
                const btn = document.getElementById(`tab-${t}`);
                if (t === category) {
                    btn.className = "px-5 py-2 rounded-lg text-xs font-bold transition-all bg-emerald-600 text-white shadow-sm";
                } else {
                    btn.className = "px-5 py-2 rounded-lg text-xs font-bold transition-all text-slate-400 hover:text-white";
                }
            });

            cards.forEach(card => {
                if (category === 'all' || card.classList.contains(category)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function openPointModal() {
            document.getElementById('pointModal').classList.remove('hidden');
        }

        function closePointModal() {
            document.getElementById('pointModal').classList.add('hidden');
        }

        function handleQuickCheck(e) {
            e.preventDefault();
            const phone = document.getElementById('phoneInput').value;
            if(!phone) return;
            
            const pts = Math.min(100, (phone.length * 10) % 110);
            document.getElementById('quickResult').classList.remove('hidden');
            document.getElementById('resPoints').innerText = `${pts} Poin`;
            document.getElementById('resProgress').style.width = `${pts}%`;

            if(pts >= 100) {
                document.getElementById('resMsg').innerText = "SELAMAT! Poin Anda sudah mencapai 100 Poin. Berhak klaim 1x GRATIS CUCI!";
            } else {
                document.getElementById('resMsg').innerText = `Kumpulkan ${100 - pts} poin lagi untuk klaim 1x GRATIS CUCI!`;
            }
        }

        function handleModalCheck(e) {
            e.preventDefault();
            const phone = document.getElementById('modalPhone').value;
            if(!phone) return;

            const pts = Math.min(100, (phone.length * 12) % 110);
            document.getElementById('modalResult').classList.remove('hidden');
            document.getElementById('modalPointBadge').innerText = `${pts} Poin`;
            document.getElementById('modalBar').style.width = `${pts}%`;

            if(pts >= 100) {
                document.getElementById('modalMsg').innerText = "SELAMAT! Poin Anda mencapai 100 Poin. Berhak klaim 1x GRATIS CUCI!";
            } else {
                document.getElementById('modalMsg').innerText = `Kumpulkan ${100 - pts} poin lagi untuk klaim 1x GRATIS CUCI!`;
            }
        }
    </script>
</body>
</html>