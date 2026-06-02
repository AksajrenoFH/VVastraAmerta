<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'VVastra Amerta' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FFE8BE; overflow-x: hidden; }
        .glass-card { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.4); }
        .input-custom { 
            background: white; border: 2px solid transparent; transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .input-custom:focus { border-color: #427AB5; outline: none; transform: translateY(-1px); }
        .blob { position: absolute; z-index: -1; filter: blur(60px); border-radius: 50%; opacity: 0.5; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative">
    <div class="blob w-[300px] h-[300px] bg-[#427AB5] top-[-100px] left-[-50px]"></div>
    <div class="blob w-[400px] h-[400px] bg-[#F7DD7D] bottom-[-150px] right-[-50px]"></div>

    <div class="w-full max-w-[480px]">
        <div class="flex items-center justify-center gap-3 mb-10">
            <div class="w-14 h-14 bg-[#1F2A44]/90 rounded-2xl flex items-center justify-center shadow-2xl rotate-3">
                <img src="{{ asset('VVastra/logoVV.png') }}" alt="" class="w-full h-full" >
            </div>
            <span class="text-2xl font-[800] text-[#1F2A44] tracking-tight">VVastra Amerta<span class="text-[#427AB5]">.</span></span>
        </div>

        <div class="glass-card p-8 md:p-10 rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.1)]">
            {{ $slot }}
        </div>

        <footer class="mt-8 text-center text-sm font-semibold text-[#1F2A44]/40">
            &copy; 2026 VVastra Amerta Service
        </footer>
    </div>
</body>
</html>