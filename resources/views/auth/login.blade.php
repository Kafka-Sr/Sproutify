<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Animasi baru: muncul dari blur */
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
    <!-- Close button -->
    <a href="{{ route('welcome') }}" class="close-btn" title="Kembali ke halaman utama">
      &times;
    </a>

    <div class="flex justify-center mb-6">
      <img src="https://img.icons8.com/ios-filled/100/4CAF50/leaf.png"
           alt="Logo Daun" class="h-16">
    </div>

    <h2 class="text-2xl font-extrabold text-center text-green-800 mb-6">Login</h2>

    <!-- Pesan error/sukses -->
    @if(session('error'))
      <p class="text-red-600 text-sm mb-4">{{ session('error') }}</p>
    @endif
    @if(session('success'))
      <p class="text-green-600 text-sm mb-4">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
      @csrf
      <div>
        <label class="block text-green-800 font-semibold mb-1">Email</label>
        <input type="email" name="email"
               class="w-full px-4 py-2 border border-green-300 rounded-lg
                      focus:ring-2 focus:ring-green-500 focus:outline-none
                      transition duration-300 focus:scale-105"
               required>
      </div>

      <div>
        <label class="block text-green-800 font-semibold mb-1">Password</label>
        <input type="password" name="password"
               class="w-full px-4 py-2 border border-green-300 rounded-lg
                      focus:ring-2 focus:ring-green-500 focus:outline-none
                      transition duration-300 focus:scale-105"
               required>
      </div>

      <button type="submit"
              class="w-full bg-green-600 hover:bg-green-700 text-white
                     font-semibold py-2 rounded-lg transition duration-200">
        Login
      </button>
    </form>

    <div class="text-center mt-6 text-sm">
      Belum punya akun?
      <a href="{{ route('register.form') }}"
         class="text-green-700 hover:underline font-medium">
        Daftar di sini
      </a>
    </div>
  </div>
</body>
</html>