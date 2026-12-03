<div class="min-h-screen bg-gray-50 flex flex-col justify-between p-4 sm:p-8 lg:p-12 overflow-x-hidden">
    
    <!-- 1. TEKS BESAR DI BAGIAN ATAS -->
    <div class="w-full text-center py-4">
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-gray-900 uppercase">
            Sisi Utara Car Wash
        </h1>
    </div>

    <!-- 2. KONTEN UTAMA: GRID 3 KOLOM SIMETRIS -->
    <div class="max-w-7xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center my-auto py-6">
        
        <!-- SISI KIRI: Ilustrasi Cuci Mobil (Mengambil 4 Kolom) -->
        <div class="hidden lg:flex justify-center items-center lg:col-span-4 p-2">
            <img src="https://img.freepik.com/free-vector/car-wash-service-concept-illustration_114360-9177.jpg" 
                 alt="Ilustrasi Cuci Mobil" 
                 class="w-full max-w-sm object-contain drop-shadow-md rounded-2xl">
        </div>

        <!-- BAGIAN TENGAH: Kotak Form Login Asli yang Bersih (Mengambil 4 Kolom) -->
        <div class="w-full lg:col-span-4 flex justify-center">
            <div class="w-full max-w-md bg-white p-6 sm:p-8 rounded-2xl shadow-xl border border-gray-100">
                <div class="text-center mb-6">
                    <h2 class="text-lg font-bold text-gray-900">Sisi Utara Car Wash</h2>
                    <p class="text-sm text-gray-500 mt-1">Masuk ke akun Anda</p>
                </div>

                {{-- Form Login Bawaan Filament (Aman, Bersih, & Berfungsi Sempurna) --}}
                <x-filament-panels::form wire:submit="authenticate">
                    {{ $this->form }}

                    <x-filament-panels::form.actions :actions="$this->getCachedFormActions()" />
                </x-filament-panels::form>
            </div>
        </div>

        <!-- SISI KANAN: Ilustrasi Cuci Motor (Mengambil 4 Kolom) -->
        <div class="hidden lg:flex justify-center items-center lg:col-span-4 p-2">
            <img src="https://img.freepik.com/free-vector/man-washing-motorcycle-concept-illustration_114360-14352.jpg" 
                 alt="Ilustrasi Cuci Motor" 
                 class="w-full max-w-sm object-contain drop-shadow-md rounded-2xl">
        </div>

    </div>

    <!-- 3. FOOTER DI BAWAH -->
    <div class="w-full text-center text-xs text-gray-400 py-2">
        &copy; {{ date('Y') }} Sisi Utara Car Wash. All rights reserved.
    </div>

</div>