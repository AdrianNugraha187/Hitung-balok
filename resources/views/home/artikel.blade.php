<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel - Rumus Balok</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 text-gray-800">

    <!-- Navbar sederhana -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-4xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-lg font-semibold text-indigo-600">
                Belajar Matematika
            </h1>
            <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-indigo-600">
                Kembali
            </a>
        </div>
    </nav>

    <!-- Container Artikel -->
    <div class="max-w-3xl mx-auto px-6 py-10">

        <!-- Card Artikel -->
        <article class="bg-white shadow-md rounded-xl p-8">

            <!-- Judul -->
            <h1 class="text-3xl font-bold text-gray-900 mb-3">
                Rumus Balok
            </h1>

            <!-- Meta -->
            <div class="text-sm text-gray-500 mb-6">
                Ditulis oleh <span class="font-medium">Admin</span> • 
                {{ date('d F Y') }}
            </div>

            <!-- Featured Image Placeholder -->
            <div class="w-full h-56 bg-gray-200 rounded-lg overflow-hidden mb-6">
    <img src="{{ asset('hq720.jpg') }}" 
         alt="Rumus Balok" 
         class="w-full h-full object-cover">
</div>

            <!-- Isi Artikel -->
            <div class="prose max-w-none">
                <p>
                    <!-- Isi artikel kamu tulis di sini -->
                   Dikutip dari ruangguru, <strong>Balok</strong>  adalah bangun ruang tiga dimensi yang terdiri dari enam sisi. Balok memiliki tiga pasang sisi yang saling berhadapan. Tiga pasang sisi tersebut memiliki bentuk dan ukuran yang sama. Kamu tahu nggak sisi setiap balok tersebut berbentuk apa?

Tepat sekali. Tiap sisi dalam sebuah balok itu berbentuk persegi panjang. Dengan kata lain, balok itu merupakan bangun ruang sisi datar yang memiliki tiga pasang sisi berbentuk persegi panjang saling berhadapan.

Balok dapat dikatakan sebagai pengembangan dari kubus, tetapi sebenarnya berbeda, loh. Salah satu perbedaan kubus dan balok adalah kubus memiliki sisi-sisi dengan ukuran sama panjang, sedangkan balok memiliki ukuran yang berbeda untuk panjang, lebar, dan tingginya.
                </p>
                <br>

                <h2>Rumus Volume Balok</h2>
                <p>
                    Volume Balok = Panjang × Lebar × Tinggi
                </p>
                <br>

                <h2>Rumus Luas Permukaan Balok</h2>
                <p>
                    Luas Permukaan Balok = 2 × ((Panjang × Lebar) + (Panjang × Tinggi) + (Lebar × Tinggi))
                </p>
                <br>

                
            </div>

        </article>

    </div>

</body>
</html>
