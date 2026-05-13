<?php 
require_once 'config/functions.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPERPUS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#98FFD9] flex items-center justify-center h-screen px-4">

    <?php display_flash(); ?>

    <div class="w-full max-w-md">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="bg-white w-20 h-20 rounded-2xl shadow-lg flex items-center justify-center mx-auto mb-4 border-b-4 border-emerald-500">
                <i class="fa-solid fa-book-open text-3xl text-emerald-600"></i>
            </div>
            <h1 class="text-3xl font-bold text-emerald-900 tracking-tight">SIPERPUS</h1>
            <p class="text-emerald-800 font-medium opacity-70">Sistem Informasi Perpustakaan</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white p-8 rounded-3xl shadow-2xl shadow-emerald-900/10 border border-white">
            <h2 class="text-xl font-bold text-gray-800 mb-6 text-center">Selamat Datang Kembali</h2>
            
            <form action="core/Auth.php" method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-emerald-900 mb-2 ml-1">Username</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-emerald-500">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input type="text" name="username" required placeholder="Masukkan username"
                            class="w-full bg-emerald-50 border-2 border-emerald-100 rounded-2xl px-10 py-3 text-emerald-900 focus:outline-none focus:border-emerald-400 transition-all placeholder:text-emerald-300">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-emerald-900 mb-2 ml-1">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-emerald-500">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="password" required placeholder="••••••••"
                            class="w-full bg-emerald-50 border-2 border-emerald-100 rounded-2xl px-10 py-3 text-emerald-900 focus:outline-none focus:border-emerald-400 transition-all placeholder:text-emerald-300">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" name="login"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 rounded-2xl transition-all shadow-lg shadow-emerald-200 active:scale-[0.98]">
                        MASUK SEKARANG
                    </button>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <p class="text-center mt-8 text-emerald-900 text-sm font-medium opacity-60">
            &copy; 2026 SIPERPUS - Professional Library Management
        </p>
    </div>

</body>
</html>