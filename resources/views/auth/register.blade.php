<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Animasi: muncul dari blur */
    @keyframes blur-in {
      0% {
        opacity: 0;
        filter: blur(10px);
      }
      100% {
        opacity: 1;
        filter: blur(0);
      }
    }
    .animate-blur-in {
      animation: blur-in 0.8s ease-out forwards;
    }
    .close-btn {
      position: absolute;
      top: 20px;
      right: 20px;
      font-size: 24px;
      color: #4CAF50;
      cursor: pointer;
      transition: transform 0.2s;
    }
    .close-btn:hover {
      transform: scale(1.2);
      color: #388E3C;
    }
  </style>
</head>
<body class="font-[Poppins] bg-green-50 flex items-center justify-center min-h-screen"
      style="background-image: url('https://i.pinimg.com/736x/de/24/a7/de24a702b8f6ad435927755a345ff583.jpg'); background-size: cover; background-position: center;">

  <div class="relative h-full w-[500px] bg-gray-300 rounded-xl bg-clip-padding
              backdrop-filter backdrop-blur-sm bg-opacity-40 border border-gray-100
              shadow-lg p-10 text-green-900 animate-blur-in">
    
    <!-- Close button (added this) -->
    <a href="{{ route('welcome') }}" class="close-btn" title="Kembali ke halaman utama">
      &times;
    </a>

    <div class="flex justify-center mb-6">
      <img src="https://img.icons8.com/ios-filled/100/4CAF50/leaf.png"
           alt="Logo Daun" class="h-16">
    </div>

    <h2 class="text-2xl font-extrabold text-center text-green-800 mb-6">Daftar Akun Baru</h2>

    <!-- Pesan sukses -->
    @if(session('success'))
      <p class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4 text-sm">
        {{ session('success') }}
      </p>
    @endif

    <!-- Pesan error -->
    @if($errors->any())
      <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4 text-sm">
        <ul class="list-disc list-inside">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
      @csrf
      <div>
        <label class="block text-green-800 font-semibold mb-1">Nama Lengkap</label>
        <input type="text" name="name" required
               class="w-full px-4 py-2 border border-green-300 rounded-lg
                      focus:ring-2 focus:ring-green-500 focus:outline-none
                      transition duration-300 focus:scale-105">
      </div>

      <div>
        <label class="block text-green-800 font-semibold mb-1">Email</label>
        <input type="email" name="email" required
               class="w-full px-4 py-2 border border-green-300 rounded-lg
                      focus:ring-2 focus:ring-green-500 focus:outline-none
                      transition duration-300 focus:scale-105">
      </div>

      <div>
        <label class="block text-green-800 font-semibold mb-1">Password</label>
        <input type="password" name="password" required
               class="w-full px-4 py-2 border border-green-300 rounded-lg
                      focus:ring-2 focus:ring-green-500 focus:outline-none
                      transition duration-300 focus:scale-105">
      </div>

      <div>
        <label class="block text-green-800 font-semibold mb-1">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required
               class="w-full px-4 py-2 border border-green-300 rounded-lg
                      focus:ring-2 focus:ring-green-500 focus:outline-none
                      transition duration-300 focus:scale-105">
      </div>

      <button type="submit"
              class="w-full bg-green-600 hover:bg-green-700 text-white
                     font-semibold py-2 rounded-lg transition duration-200">
        Daftar
      </button>
    </form>

    <p class="mt-6 text-center text-sm">
      Sudah punya akun?
      <a href="{{ route('login.form') }}"
         class="text-green-700 hover:underline font-medium">
        Login di sini
      </a>
    </p>
  </div>
</body>
</html>