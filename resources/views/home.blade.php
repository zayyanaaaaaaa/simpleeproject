<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Suka Suka 1 - Pendidikan Berkualitas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-white text-gray-900" x-data="{ selectedProgram: null, showModal: false }" @click.outside="showModal = false">
    <!-- Header -->
    <header class="sticky top-0 z-50 bg-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="flex items-center gap-2 text-xl font-bold text-gray-900">
                <div class="w-10 h-10 bg-gray-900 rounded"></div>
                SMK Suka Suka 1
            </a>
            <nav class="flex gap-8">
                <a href="#beranda" class="text-gray-900 font-medium hover:text-blue-500 transition">Beranda</a>
                <a href="#profile" class="text-gray-900 font-medium hover:text-blue-500 transition">Profile</a>
                <a href="#program" class="text-gray-900 font-medium hover:text-blue-500 transition">Program</a>
                <a href="#keunggulan" class="text-gray-900 font-medium hover:text-blue-500 transition">Keunggulan</a>
                <a href="#contact" class="text-gray-900 font-medium hover:text-blue-500 transition">Kontak</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="beranda" class="bg-gradient-to-br from-gray-100 to-indigo-100 py-24 px-4 text-center">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 text-gray-900">Pendidikan Berkualitas untuk<br>Masa Depan Cerah</h1>
            <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">Sekolah Harapan memberikan pendidikan terbaik dengan biaya terjangkau untuk membangun generasi yang cerdas dan berakhlak mulia</p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="#contact" class="bg-blue-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-blue-600 transition transform hover:translate-x-2 inline-flex items-center justify-center gap-2">
                    Hubungi Kami →
                </a>
                <a href="#program" class="bg-white text-blue-500 border-2 border-blue-500 px-8 py-3 rounded-full font-semibold hover:bg-blue-50 transition inline-flex items-center justify-center gap-2">
                    Lihat Program
                </a>
            </div>
        </div>
    </section>

    <!-- Profile Section -->
    <section id="profile" class="max-w-6xl mx-auto my-16 px-4">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900">Profile Sekolah</h2>
        <p class="text-center text-gray-600 mb-12 text-lg">Yayasan Pendidikan Suka Suka 1 telah melayani pendidikan berkualitas sejak 2010</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-8 pt-8 border-t border-gray-200">
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-500">25+</div>
                <div class="font-semibold text-gray-900 mt-2">Tahun Berpengalaman</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-500">500+</div>
                <div class="font-semibold text-gray-900 mt-2">Siswa Aktif</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-500">20+</div>
                <div class="font-semibold text-gray-900 mt-2">Guru Profesional</div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-12">
            <div class="p-8 border-2 border-gray-300 rounded-lg bg-gray-50">
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Visi</h3>
                <p class="text-gray-600 leading-relaxed">Menjadi sekolah unggulan yang menghasilkan lulusan berkarakter, berprestasi, dan berbudaya global.</p>
            </div>
            <div class="p-8 border-2 border-gray-300 rounded-lg bg-gray-50">
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Misi</h3>
                <p class="text-gray-600 leading-relaxed">Menyelenggarakan pendidikan berkualitas yang mengembangkan potensi akademik dan non-akademik siswa.</p>
            </div>
        </div>
    </section>

    <!-- Program Section -->
    <section id="program" class="bg-gradient-to-br from-sky-100 to-blue-100 py-16 px-4 my-16">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-900">Program & Layanan</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">
            @forelse($programs as $program)
            <div class="p-8 border-2 border-gray-300 rounded-lg text-center hover:border-blue-500 hover:shadow-lg transition cursor-pointer overflow-hidden">
                <h3 class="text-xl font-bold mb-4 text-gray-900 break-words">{{ $program->title }}</h3>
                <p class="text-gray-600 text-sm leading-relaxed mb-4 break-words whitespace-normal">{{ $program->description }}</p>
                <button 
                    @click="selectedProgram = { title: '{{ $program->title }}', kategori: '{{ $program->kategori }}', description: '{{ addslashes($program->description) }}', deskripsi_panjang: `{{ addslashes($program->deskripsi_panjang) }}` }; showModal = true"
                    class="mt-4 inline-block text-blue-500 font-semibold hover:text-blue-700 transition">
                    Baca Selengkapnya →
                </button>
            </div>
            @empty
            <div class="col-span-full text-center text-gray-500">
                Belum ada program yang ditambahkan
            </div>
            @endforelse
        </div>
        </div>
    </section>

    <!-- Keunggulan Section -->
    <section id="keunggulan" class="max-w-6xl mx-auto my-16 px-4">
        <h2 class="text-4xl font-bold text-center mb-12 text-gray-900">Keunggulan</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
            @forelse($advantages as $advantage)
            <div class="p-6 border-2 border-gray-300 rounded-lg text-center bg-white">
                <h3 class="text-lg font-bold mb-3 text-gray-900 break-words">{{ $advantage->title }}</h3>
                <p class="text-gray-600 text-sm leading-relaxed break-words whitespace-normal">{{ $advantage->description }}</p>
            </div>
            @empty
            <div class="col-span-full text-center text-gray-500">
                Belum ada keunggulan yang ditambahkan
            </div>
            @endforelse
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="bg-gradient-to-br from-sky-100 to-blue-100 py-16 px-4 my-16">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-4xl font-bold text-center mb-4 text-gray-900">Hubungi Kami</h2>
            <p class="text-center text-gray-600 mb-12 text-lg">Kami siap menjawab pertanyaan Anda tentang pendaftaran dan informasi lainnya</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-12">
            <div>
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">📍 Alamat</h3>
                    <p class="text-gray-600">Jl. Pendidikan No. 123, Jakarta Selatan<br>DKI Jakarta 12345</p>
                </div>
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">📞 Telepon</h3>
                    <p><a href="tel:021-1234-5678" class="text-blue-500 hover:underline">(021) 1234-5678</a></p>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">✉️ Email</h3>
                    <p><a href="mailto:smksukasuka1@gmail.com" class="text-blue-500 hover:underline">smksukasuka1@gmail.com</a></p>
                </div>
            </div>
            <div class="border-2 border-green-500 rounded-lg p-8 text-center bg-green-50">
                <div class="text-5xl mb-4">💬</div>
                <p class="text-gray-600 mb-6">Hubungi kami langsung melalui WhatsApp untuk informasi lebih lanjut dan pendaftaran</p>
                <a href="https://wa.me/6281102404756" class="bg-green-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-green-600 transition inline-block">Hubungi Via Whatsapp</a>
            </div>
        </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16">
        <div class="max-w-6xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h2 class="text-xl font-bold mb-4 flex items-center gap-2">🎓 SMK Suka Suka 1</h2>
                <p class="text-gray-400 text-sm leading-relaxed">Pendidikan berkualitas dengan biaya terjangkau untuk masa depan cerah anak Indonesia</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-4">Kontak</h3>
                <p class="text-gray-400 text-sm mb-3"><strong>Telepon</strong><br>08310240756</p>
                <p class="text-gray-400 text-sm mb-3"><strong>Facebook</strong><br>@smksukasuka1</p>
                <p class="text-gray-400 text-sm"><strong>Instagram</strong><br>@smksukasuka1</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-4">Kontak</h3>
                <p class="text-gray-400 text-sm leading-relaxed"><strong>Jl. Pendidikan No. 123</strong><br>Jakarta Selatan, DKI Jakarta<br>(021) 1234-5678<br>info@smksukasuka1.sch.id</p>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
            © 2026 SMK Suka Suka 1. All rights reserved.
        </div>
    </footer>

    <!-- Modal Detail Program -->
    <div 
        x-show="showModal" 
        x-transition:enter="transition ease-out duration-200"
        x-transition:leave="transition ease-in duration-100"
        class="fixed inset-0 bg-white bg-opacity-50 z-50 flex items-center justify-center p-4"
        @keydown.escape="showModal = false"
    >
        <div 
            @click.stop 
            class="bg-white rounded-lg max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl"
        >
            <!-- Header -->
            <div class="sticky top-0 bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-4 flex justify-between items-center">
                <h2 class="text-2xl font-bold" x-text="selectedProgram?.title"></h2>
                <button 
                    @click="showModal = false"
                    class="text-white hover:bg-white hover:bg-opacity-20 rounded-full p-2 transition"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Content -->
            <div class="px-6 py-6">
                <!-- Kategori Badge -->
                <div class="mb-4">
                    <span 
                        class="inline-block px-4 py-2 rounded-full text-sm font-semibold"
                        :class="{
                            'bg-blue-100 text-blue-800': selectedProgram?.kategori === 'Pendidikan',
                            'bg-green-100 text-green-800': selectedProgram?.kategori === 'Layanan Ekstrakurikuler',
                            'bg-purple-100 text-purple-800': selectedProgram?.kategori === 'Layanan Bimbingan',
                            'bg-orange-100 text-orange-800': selectedProgram?.kategori === 'Layanan Umum'
                        }"
                        x-text="selectedProgram?.kategori"
                    ></span>
                </div>

                <!-- Deskripsi Singkat -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Ringkas Singkat</h3>
                    <p class="text-gray-700 leading-relaxed break-words" x-text="selectedProgram?.description"></p>
                </div>

                <!-- Divider -->
                <hr class="my-6">

                <!-- Deskripsi Panjang -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Selengkapnya</h3>
                    <p class="text-gray-700 leading-relaxed break-words" x-text="selectedProgram?.deskripsi_panjang"></p>
                </div>
            </div>

            <!-- Footer -->
            <div class="sticky bottom-0 bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-end">
                <button 
                    @click="showModal = false"
                    class="px-6 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold rounded-lg transition"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>
</body>
</html>
