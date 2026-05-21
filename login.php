<?php 
require_once 'config/functions.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPERPUS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-900 flex items-center justify-center h-screen px-4 relative overflow-hidden font-sans antialiased">

    <div class="absolute -top-40 -left-40 w-96 h-96 bg-indigo-600/10 rounded-full filter blur-3xl"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-violet-600/10 rounded-full filter blur-3xl"></div>

    <div class="w-full max-w-md z-10">
        
        <div class="mb-4">
            <?php display_flash(); ?>
        </div>

        <div class="text-center mb-8">
            <div class="bg-gradient-to-tr from-indigo-600 to-violet-600 w-16 h-16 rounded-2xl shadow-xl shadow-indigo-500/20 flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-book-open text-2xl text-white"></i>
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">SIPERPUS<span class="text-indigo-500">.</span></h1>
            <p class="text-slate-400 text-sm font-medium mt-1">Sistem Informasi Perpustakaan Digital</p>
        </div>

        <div class="bg-slate-950/40 p-8 rounded-3xl shadow-2xl border border-slate-800/80 backdrop-blur-md">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-white">Selamat datang kembali</h2>
                <p class="text-xs text-slate-400 mt-1">Silakan masukkan akun petugas untuk mengelola perpustakaan.</p>
            </div>
            
            <form action="core/Auth.php" method="POST" class="space-y-5">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2 ml-1">Username</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                            <i class="fa-solid fa-user text-sm"></i>
                        </span>
                        <input type="text" name="username" required placeholder="Masukkan username"
                            class="w-full bg-slate-900 border border-slate-800 rounded-xl pl-11 pr-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all placeholder:text-slate-600">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2 ml-1">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </span>
                        <input type="password" name="password" required placeholder="••••••••"
                            class="w-full bg-slate-900 border border-slate-800 rounded-xl pl-11 pr-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all placeholder:text-slate-600">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" name="login"
                        class="w-full bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white text-sm font-bold py-3.5 rounded-xl transition-all shadow-lg shadow-indigo-600/20 active:scale-[0.99]">
                        Masuk Dashboard
                    </button>
                </div>
            </form>
        </div>

        <p class="text-center mt-8 text-slate-500 text-xs font-medium tracking-wide">
            &copy; 2026 SIPERPUS &bull; Enterprise Library Control
        </p>
    </div>

</body>
</html>