@extends('layouts.app')

@section('title', 'Tentang WeBites - Cita Rasa Terbaik Warisan Borneo')

@section('content')
<!-- Header Banner -->
<div class="bg-gradient-to-r from-brand-950 via-brand-900 to-brand-950 text-white py-14 border-b border-brand-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-3">
        <span class="inline-block bg-brand-800 border border-brand-700 text-amber-300 text-xs font-bold px-3.5 py-1 rounded-full uppercase tracking-wider">
            Cerita Brand Kami
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight">Kisah Di Balik WeBites</h1>
        <p class="text-xs sm:text-sm text-emerald-100/70 max-w-xl mx-auto leading-relaxed">
            Menghubungkan kehangatan tradisi kuliner pulau Kalimantan dengan pecinta rasa di seluruh pelosok nusantara.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">
    
    <!-- Brand Story Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-6 space-y-4">
            <span class="text-xs font-bold text-amberborneo-600 uppercase tracking-widest block">Sejarah & Identitas</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-zinc-900 leading-tight">
                Membawa Kelezatan Kalimantan Menembus Batas Wilayah
            </h2>
            <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">
                <strong>WeBites</strong> bermula dari kecintaan mendalam terhadap kekayaan pangan lokal pulau Borneo. Kalimantan tidak hanya memukau lewat bentang alamnya yang eksotis, tetapi juga menyimpan resep-resep warisan leluhur yang otentik: kerenyahan amplang dari ikan segar Sungai Mahakam, kenikmatan lauk fermentasi mandai tiwadak khas suku Banjar, hingga aroma khas kopi Liberika dari tanah gambut.
            </p>
            <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">
                Melalui platform digital WeBites, kami bermitra langsung dengan kelompok perajin dan UMKM lokal di Samarinda, Balikpapan, Banjarmasin, dan Pontianak untuk menghadirkan produk dengan standar mutu, kebersihan, dan pengemasan yang aman sampai ke tangan pelanggan.
            </p>
        </div>

        <div class="lg:col-span-6">
            <div class="relative rounded-3xl overflow-hidden shadow-xl aspect-video bg-zinc-100">
                <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=900&auto=format&fit=crop&q=80" 
                     alt="Dapur Pengolahan Oleh-Oleh Borneo" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                <div class="absolute bottom-4 left-4 text-white">
                    <p class="text-xs font-bold">UMKM & Sentra Tradisional Borneo</p>
                    <p class="text-[10px] text-zinc-300">Bahan baku alami bermutu pilihan tanpa kompromi</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Vision & Mission -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded-3xl border border-zinc-200/80 p-8 shadow-sm space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-800 flex items-center justify-center text-xl">
                <i class="fa-solid fa-eye"></i>
            </div>
            <h3 class="text-lg font-extrabold text-zinc-900">Visi Kami</h3>
            <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">
                Menjadi platform e-commerce dan pusat rujukan oleh-oleh kuliner Kalimantan paling terpercaya dan terlengkap di Indonesia, yang berdaya saing modern sembari melestarikan warisan budaya rasa nusantara.
            </p>
        </div>

        <div class="bg-white rounded-3xl border border-zinc-200/80 p-8 shadow-sm space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-amberborneo-50 text-amberborneo-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-bullseye"></i>
            </div>
            <h3 class="text-lg font-extrabold text-zinc-900">Misi Kami</h3>
            <ul class="text-xs sm:text-sm text-zinc-600 space-y-2 list-disc list-inside leading-relaxed">
                <li>Menjamin keaslian cita rasa dan kehigienisan setiap produk oleh-oleh yang dipasarkan.</li>
                <li>Memberdayakan ekosistem perajin kuliner tradisional dan UMKM daerah di penjuru Kalimantan.</li>
                <li>Menyediakan kemudahan belanja daring yang cepat, transparan, dan terintegrasi dari pemesanan hingga pengiriman.</li>
            </ul>
        </div>
    </div>

    <!-- Regional Culinary Highlights -->
    <div class="space-y-6">
        <div class="text-center max-w-xl mx-auto">
            <span class="text-xs font-bold text-amberborneo-600 uppercase tracking-widest block mb-1">Eksplorasi Wilayah</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-zinc-900">Sentra Kuliner Khas di Kalimantan</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-cream-50 p-5 rounded-2xl border border-cream-200 space-y-2">
                <span class="text-xs font-black text-brand-900 block">Samarinda (Kaltim)</span>
                <p class="text-xs text-zinc-600 leading-relaxed">
                    Terkenal dengan amplang pipih belida gurih renyah dari tepian Sungai Mahakam serta kue keminting manis legit.
                </p>
            </div>

            <div class="bg-cream-50 p-5 rounded-2xl border border-cream-200 space-y-2">
                <span class="text-xs font-black text-brand-900 block">Banjarmasin (Kalsel)</span>
                <p class="text-xs text-zinc-600 leading-relaxed">
                    Pusat olahan mandai cempedak goreng crispy yang gurih pedas dan kelezatan kue basah bingka pandan barandam.
                </p>
            </div>

            <div class="bg-cream-50 p-5 rounded-2xl border border-cream-200 space-y-2">
                <span class="text-xs font-black text-brand-900 block">Pontianak (Kalbar)</span>
                <p class="text-xs text-zinc-600 leading-relaxed">
                    Sumber kerupuk basah ikan toman Kapuas Hulu serta kesegaran sirup sari jeruk siam madu khas Sambas.
                </p>
            </div>

            <div class="bg-cream-50 p-5 rounded-2xl border border-cream-200 space-y-2">
                <span class="text-xs font-black text-brand-900 block">Pedalaman Tropis Borneo</span>
                <p class="text-xs text-zinc-600 leading-relaxed">
                    Madu murni pohon Sialang dari belantara hutan hujan serta tanaman herbal bawang Dayak berkhasiat tinggi.
                </p>
            </div>
        </div>
    </div>

    <!-- Store Contact & Location Card -->
    <div class="bg-white rounded-3xl border border-zinc-200/80 p-8 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <h3 class="text-lg font-extrabold text-zinc-900">Gerai & Kantor Operasional WeBites</h3>
                <div class="space-y-3 text-xs text-zinc-600">
                    <p class="flex items-start gap-2.5">
                        <i class="fa-solid fa-location-dot text-amberborneo-600 text-sm mt-0.5"></i>
                        <span>Jl. Mulawarman No. 45, Samarinda, Kalimantan Timur 75112, Indonesia</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <i class="fa-solid fa-phone text-amberborneo-600 text-sm"></i>
                        <span>Customer Service: +62 812-3456-7890 (WhatsApp Tersedia)</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <i class="fa-solid fa-envelope text-amberborneo-600 text-sm"></i>
                        <span>support@webites.id / info@webites.id</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <i class="fa-solid fa-clock text-amberborneo-600 text-sm"></i>
                        <span>Operasional Toko: Setiap Hari, 08:00 - 21:00 WITA</span>
                    </p>
                </div>
            </div>

            <div class="bg-brand-950 text-white rounded-2xl p-6 text-center space-y-3">
                <i class="fa-solid fa-handshake-angle text-amberborneo-400 text-3xl"></i>
                <h4 class="text-sm font-bold">Ingin Bermitra Sebagai Pemasok UMKM?</h4>
                <p class="text-xs text-zinc-300 leading-relaxed">
                    Kami selalu membuka pintu kerja sama bagi produsen oleh-oleh lokal berkualitas di seluruh penjuru Kalimantan.
                </p>
                <a href="https://wa.me/6281234567890?text=Halo%20Admin%20WeBites,%20saya%20tertarik%20menjadi%20mitra%20UMKM" target="_blank"
                   class="inline-block px-5 py-2.5 bg-amberborneo-500 hover:bg-amberborneo-600 text-white font-bold text-xs rounded-xl shadow-sm transition-colors">
                    Hubungi Kemitraan
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
