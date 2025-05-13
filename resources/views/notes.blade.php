<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>raden - My Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="font-[Poppins] bg-gray-100 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white shadow-md py-4 px-6 flex justify-between items-center">
        <h1 class="text-xl font-bold text-blue-600">{{ $user['name'] }}</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">
                Logout
            </button>
        </form>
    </nav>
    <!-- Content -->
    <div class="p-6 max-w-5xl mx-auto">
        <h2 class="text-2xl font-semibold text-gray-800 mb-4">Selamat datang, {{ $user['email'] }}</h2>
        <div class="mb-6 space-x-2">
            <a href="{{ route('posts.create') }}"
                class="inline-block bg-blue-600 text-white
            px-4 py-2 rounded hover:bg-blue-700 transition">
                + Tambah Postingan
            </a>
            <a href="{{ route('posts.index') }}"
                class="inline-block bg-gray-600 text-white
            px-4 py-2 rounded hover:bg-gray-700 transition">
                Lihat Semua Postingan
            </a>
        </div>
        <p class="text-gray-600 mb-6">Ini adalah dashboard Anda. Di sini Anda
            bisa mengelola postingan blog.</p>
        <!-- Card Dummy Blog Post Preview -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- <div class="bg-white p-5 rounded-lg shadow hover:shadow-lg transition">
                <h3 class="text-lg font-bold text-gray-800 mb-2">Judul Postingan
                    Pertama</h3>
                <p class="text-gray-600 text-sm">Ini adalah preview singkat dari isi
                    postingan. Konten akan ditampilkan di sini.</p>
                <a href="#" class="text-blue-600 hover:underline text-sm mt-2 inline-block">Baca
                    Selengkapnya</a>
            </div>
            <div class="bg-white p-5 rounded-lg shadow hover:shadow-lg transition">
                <h3 class="text-lg font-bold text-gray-800 mb-2">Judul Postingan
                    Kedua</h3>
                <p class="text-gray-600 text-sm">Preview konten singkat dari artikel
                    ini akan muncul di sini juga.</p>
                <a href="#" class="text-blue-600 hover:underline text-sm mt-2 inline-block">Baca
                    Selengkapnya</a>
            </div> --}}
        </div>
    </div>
</body>

</html>
