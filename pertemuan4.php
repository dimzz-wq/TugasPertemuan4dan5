<!DOCTYPE html>
<html lang="id" class="scroll-smooth dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio | Neon & Dark/Light Mode</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {}
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');

        body {
            font-family: 'Outfit', sans-serif;
            overflow-x: hidden;
            transition: background-color 0.5s ease, color 0.5s ease;
        }

        /* Kustomisasi Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 4px; }
        .dark ::-webkit-scrollbar-thumb { background: #334155; }
        ::-webkit-scrollbar-thumb:hover { background: #0ea5e9; }

        /* Latar Belakang Ambient (Glow Effect) */
        .ambient-bg {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            z-index: -1;
            overflow: hidden;
        }
        .glow-blob {
            position: absolute;
            width: 40vw; height: 40vw;
            border-radius: 50%;
            filter: blur(80px);
            animation: pulseGlow 10s infinite alternate ease-in-out;
            opacity: 0.5;
            transition: opacity 0.5s;
        }
        .dark .glow-blob { opacity: 0.15; filter: blur(60px); }
        .glow-blob.top-left { 
            top: -10vw; left: -10vw; 
            background: radial-gradient(circle, rgba(14,165,233,1) 0%, rgba(255,255,255,0) 70%); 
        }
        .glow-blob.bottom-right { 
            bottom: -10vw; right: -10vw; 
            background: radial-gradient(circle, rgba(168,85,247,1) 0%, rgba(255,255,255,0) 70%); 
            animation-delay: -5s; 
        }

        @keyframes pulseGlow {
            0% { transform: scale(1) translate(0, 0); }
            100% { transform: scale(1.2) translate(5%, 5%); }
        }

        .glass-theme {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.5s ease;
        }
        .dark .glass-theme {
            background: rgba(15, 23, 42, 0.6);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .text-gradient {
            background: linear-gradient(to right, #0284c7, #6366f1, #9333ea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .dark .text-gradient {
            background: linear-gradient(to right, #38bdf8, #818cf8, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Hover Kartu Premium */
        .card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card:hover {
            transform: translateY(-5px);
            border-color: rgba(56, 189, 248, 0.4);
            box-shadow: 0 10px 30px -10px rgba(14, 165, 233, 0.3);
        }

        /* Animasi Scroll */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Input Form */
        .input-theme {
            transition: all 0.3s;
        }
        .input-theme:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.2);
            outline: none;
        }

        /* Notifikasi Toast */
        #toast {
            visibility: hidden;
            min-width: 250px; text-align: center; border-radius: 8px;
            padding: 14px 24px; position: fixed; z-index: 100;
            left: 50%; bottom: 20px; transform: translate(-50%, 20px);
            opacity: 0; transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            font-weight: 500; box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            color: white; border: 1px solid rgba(255,255,255,0.1);
        }
        #toast.show {
            visibility: visible; opacity: 1;
            transform: translate(-50%, 0); bottom: 40px;
        }
        .toast-success { background: #0f172a; border-left: 4px solid #10b981 !important; }
        .toast-error { background: #0f172a; border-left: 4px solid #ef4444 !important; }
        .dark .toast-success { background: #1e293b; }
        .dark .toast-error { background: #1e293b; }

        
        /* 1. Garis Neon Navigasi (Bergerak di sudut bawah menu) */
        .neon-line {
            position: absolute;
            bottom: -1px; left: 0; width: 100%; height: 2px;
            background: linear-gradient(90deg, transparent, #38bdf8, #a855f7, #38bdf8, transparent);
            background-size: 200% 100%;
            animation: moveNeonLine 3s linear infinite;
            opacity: 0.8;
        }
        @keyframes moveNeonLine {
            0% { background-position: 100% 0; }
            100% { background-position: -100% 0; }
        }

        /* 2. Border Neon Berputar pada Foto Profil */
        .profile-neon-wrapper {
            position: relative;
            border-radius: 1.5rem; /* 24px */
            padding: 4px; /* Ketebalan border neon */
            overflow: hidden;
        }
        .profile-neon-wrapper::before {
            content: '';
            position: absolute;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: conic-gradient(from 0deg, transparent 60%, #0ea5e9 80%, #a855f7 100%);
            animation: spinNeon 4s linear infinite;
        }
        .profile-inner {
            position: relative;
            z-index: 10;
            border-radius: inherit;
            overflow: hidden;
            height: 100%; width: 100%;
        }
        @keyframes spinNeon {
            100% { transform: rotate(360deg); }
        }

        /* Todo List Styles */
        .todo-item {
            transition: all 0.3s ease;
        }
        .todo-item:hover {
            transform: translateX(4px);
        }
        .todo-text.done {
            text-decoration: line-through;
            opacity: 0.5;
        }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-700 dark:bg-slate-950 dark:text-slate-300 selection:bg-sky-500 selection:text-white transition-colors duration-500">

    <!-- Efek Cahaya Latar -->
    <div class="ambient-bg">
        <div class="glow-blob top-left"></div>
        <div class="glow-blob bottom-right"></div>
    </div>

    <!-- Navigasi -->
    <nav class="fixed top-0 w-full z-50 transition-all duration-300">
        <div class="glass-theme w-full relative">
            <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
                <div class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-2 tracking-tight cursor-pointer">
                    <svg class="w-7 h-7 text-sky-500 dark:text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    Dev<span class="text-sky-500 dark:text-sky-400">Folio.</span>
                </div>
                
                <div class="hidden md:flex space-x-8 text-sm font-medium">
                    <a href="#beranda" class="text-slate-600 hover:text-sky-500 dark:text-slate-300 dark:hover:text-sky-400 transition-colors">Beranda</a>
                    <a href="#tentang" class="text-slate-600 hover:text-sky-500 dark:text-slate-300 dark:hover:text-sky-400 transition-colors">Tentang</a>
                    <a href="#portofolio" class="text-slate-600 hover:text-sky-500 dark:text-slate-300 dark:hover:text-sky-400 transition-colors">Karya</a>
                    <a href="#proyek" class="text-slate-600 hover:text-sky-500 dark:text-slate-300 dark:hover:text-sky-400 transition-colors">CRUD</a>
                    <a href="#todo-section" class="text-slate-600 hover:text-sky-500 dark:text-slate-300 dark:hover:text-sky-400 transition-colors">Todo</a>
                    <a href="#contact" class="text-slate-600 hover:text-sky-500 dark:text-slate-300 dark:hover:text-sky-400 transition-colors">Kontak</a>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Tombol Toggle Mode Terang/Gelap -->
                    <button id="themeToggle" class="p-2 rounded-full bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-yellow-400 hover:bg-slate-300 dark:hover:bg-slate-700 transition-colors focus:outline-none ring-2 ring-transparent focus:ring-sky-500" title="Ganti Tema">
                        <!-- Icon Sun (Muncul saat mode gelap) -->
                        <svg id="sunIcon" class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <!-- Icon Moon (Muncul saat mode terang) -->
                        <svg id="moonIcon" class="w-5 h-5 block dark:hidden text-slate-700" fill="currentColor" viewBox="0 0 24 24"><path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                    </button>
                    
                    <a href="https://github.com/dimzz-wq" target="_blank" class="hidden md:flex items-center gap-2 bg-slate-900 dark:bg-slate-800 hover:bg-slate-800 dark:hover:bg-slate-700 text-white px-4 py-2 rounded-full text-sm font-semibold transition border border-slate-700">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"></path></svg>
                        GitHub
                    </a>
                </div>
            </div>
            <!-- Garis Neon Animasi di bawah Menu -->
            <div class="neon-line"></div>
        </div>
    </nav>

    <!-- ==================== BERANDA ==================== -->
    <section id="beranda" class="max-w-6xl mx-auto px-6 pt-40 pb-20 flex flex-col md:flex-row items-center justify-between min-h-[90vh] gap-12">
        <div class="md:w-3/5 z-10 reveal">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-sky-100 dark:bg-sky-500/10 border border-sky-200 dark:border-sky-500/20 text-sky-600 dark:text-sky-400 text-sm font-semibold mb-6 shadow-sm">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sky-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-sky-500"></span>
                </span>
                Tersedia untuk proyek baru
            </div>
            <h1 class="text-5xl md:text-7xl font-bold text-slate-900 dark:text-white leading-tight mb-6">
                Hi, Saya <br>
                <span class="text-gradient">Mahasiswa TI.</span>
            </h1>
            <p class="text-slate-600 dark:text-slate-400 text-lg md:text-xl mb-8 max-w-xl leading-relaxed">
                Web Developer | Informatics Engineering Student at UIR. Saya merancang dan membangun aplikasi web modern yang interaktif, responsif, dan memiliki pengalaman pengguna yang luar biasa.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="#proyek" class="bg-sky-500 hover:bg-sky-600 dark:hover:bg-sky-400 text-white font-semibold py-3 px-8 rounded-lg shadow-lg shadow-sky-500/30 transition-all flex items-center gap-2">
                    Eksplor Proyek
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
                <a href="#tentang" class="bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-800 dark:text-white font-semibold py-3 px-8 rounded-lg border border-slate-200 dark:border-slate-700 transition-all shadow-sm">
                    Tentang Saya
                </a>
            </div>
        </div>
        
        <div class="md:w-2/5 z-10 flex justify-center reveal" style="transition-delay: 200ms;">
            <div class="profile-neon-wrapper shadow-2xl dark:shadow-[0_0_40px_rgba(168,85,247,0.2)]">
                <div class="profile-inner bg-slate-100 dark:bg-slate-800 p-2 flex items-center justify-center">
                    <img src="image .jpeg" alt="Foto Profil" class="w-full h-full object-cover rounded-2xl grayscale hover:grayscale-0 transition-all duration-500" style="max-width: 350px; max-height: 350px;">
                </div>
                <!-- Elemen Mengambang di Foto -->
                <div class="absolute -bottom-4 -left-4 bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200 dark:border-slate-700 shadow-xl animate-bounce z-20" style="animation-duration: 3s;">
                    <svg class="w-8 h-8 text-sky-500 dark:text-sky-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== TENTANG ==================== -->
    <section id="tentang" class="py-24 border-t border-slate-200 dark:border-slate-800/50 bg-white/50 dark:bg-slate-900/30 relative">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center mb-16 reveal">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white mb-4">Tentang <span class="text-sky-500 dark:text-sky-400">Saya</span></h2>
                <div class="w-16 h-1 bg-sky-500 mx-auto rounded-full"></div>
            </div>

            <div class="flex flex-col md:flex-row gap-12 items-center reveal">
                <div class="md:w-1/2 text-slate-600 dark:text-slate-300 leading-relaxed space-y-4 text-lg">
                    <p>
                        Saya adalah mahasiswa Teknik Informatika Universitas Islam Riau yang memiliki semangat tinggi dalam menyelesaikan masalah melalui baris kode. Fokus utama saya adalah membangun antarmuka web interaktif yang nyaman dilihat di ruang terang maupun gelap.
                    </p>
                    <p>
                        Sejak mengenal dunia pemrograman, saya terus belajar teknologi terbaru untuk memastikan produk yang saya buat selalu memenuhi standar industri, rapi, dan berkualitas.
                    </p>
                </div>
                
                <div class="md:w-1/2 w-full">
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6">Tech Stack & Tools</h3>
                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-4">
                        <div class="card bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4 rounded-xl flex flex-col items-center justify-center gap-2 group">
                            <svg class="w-8 h-8 text-slate-400 group-hover:text-orange-500 transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M1.5 0h21l-1.91 21.563L11.977 24l-8.564-2.438L1.5 0zm7.031 9.75l-.232-2.718 10.059.003.23-2.622L5.412 4.41l.698 8.01h9.126l-.326 3.426-2.91.804-2.955-.81-.188-2.11H6.248l.33 4.171L12 19.351l5.379-1.443.744-8.157H8.531z"/></svg>
                            <span class="text-xs font-medium text-slate-700 dark:text-slate-300">HTML5</span>
                        </div>
                        <div class="card bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4 rounded-xl flex flex-col items-center justify-center gap-2 group">
                            <svg class="w-8 h-8 text-slate-400 group-hover:text-blue-500 transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M1.5 0h21l-1.91 21.563L11.977 24l-8.564-2.438L1.5 0zm13.09 4.413L5.41 4.41l.213 2.622 10.125.002-.255 2.716h-6.64l.24 2.573h6.182l-.366 3.523-2.91.804-2.956-.81-.188-2.11h-2.61l.29 3.855L12 19.351l5.379-1.443.744-8.157z"/></svg>
                            <span class="text-xs font-medium text-slate-700 dark:text-slate-300">CSS3</span>
                        </div>
                        <div class="card bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4 rounded-xl flex flex-col items-center justify-center gap-2 group">
                            <svg class="w-8 h-8 text-slate-400 group-hover:text-yellow-400 transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M3 3h18v18H3V3zm11.364 12.391c-1.391 0-2.308-.574-2.868-1.43l1.834-1.28c.37.568.802.894 1.346.894.555 0 .895-.259.895-.679 0-.469-.371-.692-1.346-.926-1.556-.358-2.507-.976-2.507-2.347 0-1.284 1.037-2.297 2.605-2.297 1.371 0 2.223.519 2.741 1.284l-1.68 1.186c-.308-.433-.63-.642-1.074-.642-.432 0-.741.222-.741.58 0 .432.321.605 1.259.815 1.63.358 2.605 1.025 2.605 2.408 0 1.482-1.124 2.434-2.969 2.434zm-6.074 0c-.802 0-1.482-.247-2.025-.667l1.198-1.531c.42.284.778.445 1.136.445.42 0 .667-.185.667-.47v-4.814H9.68v4.987c0 1.272-.753 2.05-2.39 2.05z"/></svg>
                            <span class="text-xs font-medium text-slate-700 dark:text-slate-300">JavaScript</span>
                        </div>
                        <div class="card bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4 rounded-xl flex flex-col items-center justify-center gap-2 group">
                            <svg class="w-8 h-8 text-slate-400 group-hover:text-indigo-500 transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M7.01 10.207h-.944l-.515 2.648h.838c.556 0 .97-.105 1.242-.314.272-.21.455-.559.55-1.049.092-.47.05-.802-.124-.995-.175-.193-.523-.29-1.047-.29zM12 5.688C5.373 5.688 0 8.514 0 12s5.373 6.313 12 6.313S24 15.486 24 12c0-3.486-5.373-6.312-12-6.312zm-3.26 7.451c-.261.25-.575.438-.917.551-.336.108-.765.164-1.285.164H5.357l-.327 1.681H3.652l1.23-6.326h2.65c.797 0 1.378.209 1.744.628.366.418.476 1.002.33 1.752a2.836 2.836 0 01-.402.97c-.2.3-.46.55-.764.737l-.7-.157zm4.89.637l.588-3.033h-1.366l-.588 3.033c-.09.462.006.654.282.654.08 0 .173-.02.282-.06l-.212 1.074c-.24.08-.48.12-.72.12-.54 0-.94-.14-1.2-.42-.26-.28-.34-.72-.24-1.32l.6-3.048h-.96l.18-.96h.96l.36-1.8h1.38l-.36 1.8h1.38l-.18.96h-1.38l-.588 3.024c-.036.168-.006.288.084.36s.216.108.384.108c.12 0 .24-.012.36-.036l-.21 1.068c-.264.072-.528.108-.792.108-.576 0-1.008-.144-1.296-.432-.288-.288-.36-.72-.252-1.296zm5.31-1.727l-.09.462h-3.124c-.036.252.006.444.126.576.12.132.324.198.612.198.168 0 .348-.024.54-.072.192-.048.372-.12.54-.216l-.198 1.02c-.228.108-.48.192-.756.252-.276.06-.552.09-.828.09-.66 0-1.146-.18-1.458-.54-.312-.36-.396-.888-.252-1.584.132-.66.444-1.2.936-1.62.492-.42 1.068-.63 1.728-.63.612 0 1.056.174 1.332.522.276.348.348.846.216 1.494l-.324.048z"/></svg>
                            <span class="text-xs font-medium text-slate-700 dark:text-slate-300">PHP</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Riwayat Pendidikan -->
            <div class="mt-24 reveal">
                <div class="flex flex-col md:flex-row gap-12">
                    <div class="md:w-1/2">
                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-8 flex items-center gap-3">
                            <span class="p-2 bg-purple-100 dark:bg-purple-500/10 rounded-lg text-purple-600 dark:text-purple-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                            </span>
                            Riwayat Pendidikan
                        </h3>
                        <div class="space-y-8 border-l-2 border-slate-300 dark:border-slate-800 ml-4 pl-6 relative">
                            <div class="relative">
                                <div class="absolute -left-[33px] top-1.5 h-4 w-4 rounded-full bg-purple-500 border-4 border-white dark:border-slate-900 shadow-[0_0_10px_rgba(168,85,247,0.5)]"></div>
                                <span class="text-xs text-purple-600 dark:text-purple-400 font-bold tracking-wider uppercase">2022 - Sekarang</span>
                                <h4 class="text-lg font-bold text-slate-900 dark:text-white mt-1">Teknik Informatika</h4>
                                <span class="text-sm text-slate-500 font-medium">Universitas Islam Riau</span>
                                <p class="text-slate-600 dark:text-slate-400 text-sm mt-3 leading-relaxed">Berfokus pada pengembangan web, database relasional, dan implementasi UI/UX modern.</p>
                            </div>
                            <div class="relative">
                                <div class="absolute -left-[33px] top-1.5 h-4 w-4 rounded-full bg-slate-400 border-4 border-white dark:border-slate-900"></div>
                                <span class="text-xs text-slate-500 dark:text-slate-400 font-bold tracking-wider uppercase">2020 - 2022</span>
                                <h4 class="text-lg font-bold text-slate-900 dark:text-white mt-1">IPA</h4>
                                <span class="text-sm text-slate-500 font-medium">SMA Negeri 2 Singingi</span>
                            </div>
                        </div>
                    </div>

                    <div class="md:w-1/2">
                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-8 flex items-center gap-3">
                            <span class="p-2 bg-sky-100 dark:bg-sky-500/10 rounded-lg text-sky-600 dark:text-sky-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </span>
                            Keahlian
                        </h3>
                        <div class="space-y-4">
                            <div class="card bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700/50 p-5 rounded-xl">
                                <div class="flex justify-between mb-2">
                                    <span class="text-sm font-semibold text-slate-900 dark:text-white">HTML & CSS</span>
                                    <span class="text-sm text-sky-500 font-bold">90%</span>
                                </div>
                                <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-sky-500 to-blue-600 h-2 rounded-full" style="width: 90%"></div>
                                </div>
                            </div>
                            <div class="card bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700/50 p-5 rounded-xl">
                                <div class="flex justify-between mb-2">
                                    <span class="text-sm font-semibold text-slate-900 dark:text-white">JavaScript</span>
                                    <span class="text-sm text-purple-500 font-bold">75%</span>
                                </div>
                                <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-2 rounded-full" style="width: 75%"></div>
                                </div>
                            </div>
                            <div class="card bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700/50 p-5 rounded-xl">
                                <div class="flex justify-between mb-2">
                                    <span class="text-sm font-semibold text-slate-900 dark:text-white">PHP & MySQL</span>
                                    <span class="text-sm text-emerald-500 font-bold">70%</span>
                                </div>
                                <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-emerald-500 to-teal-500 h-2 rounded-full" style="width: 70%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== GALERI PORTOFOLIO ==================== -->
    <section id="portofolio" class="py-24 relative z-10">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 reveal">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white mb-4">Galeri <span class="text-sky-500 dark:text-sky-400">Portofolio</span></h2>
                    <p class="text-slate-600 dark:text-slate-400 max-w-xl">Beberapa proyek unggulan yang pernah saya bangun, berfokus pada pengalaman pengguna dan kode yang bersih.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Kartu Galeri 1 -->
                <div class="card bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700/50 rounded-2xl overflow-hidden group reveal shadow-sm">
                    <div class="relative h-52 overflow-hidden bg-slate-200 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700/50">
                        <div class="absolute inset-0 flex items-center justify-center group-hover:scale-105 transition-transform duration-700">
                            <img src="https://placehold.co/600x400/94a3b8/ffffff?text=E-Commerce+App" alt="E-Commerce" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 transition-opacity dark:hidden">
                            <img src="https://placehold.co/600x400/0f172a/38bdf8?text=E-Commerce+App" alt="E-Commerce" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity hidden dark:block">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-white dark:from-slate-900 to-transparent opacity-90"></div>
                        <div class="absolute bottom-4 left-4 flex gap-2">
                            <span class="px-2.5 py-1 bg-white/90 dark:bg-slate-900/90 backdrop-blur text-[10px] font-bold text-sky-600 dark:text-sky-400 rounded uppercase tracking-wider border border-slate-200 dark:border-slate-700 shadow-sm">HTML/CSS</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2 group-hover:text-sky-500 dark:group-hover:text-sky-400 transition-colors">Sistem E-Commerce</h3>
                        <p class="text-slate-600 dark:text-slate-400 text-sm mb-5 line-clamp-2 leading-relaxed">Platform penjualan online lengkap dengan keranjang belanja dinamis dan integrasi gateway pembayaran.</p>
                    </div>
                </div>

                <!-- Kartu Galeri 2 -->
                <div class="card bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700/50 rounded-2xl overflow-hidden group reveal shadow-sm" style="transition-delay: 150ms;">
                    <div class="relative h-52 overflow-hidden bg-slate-200 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700/50">
                        <div class="absolute inset-0 flex items-center justify-center group-hover:scale-105 transition-transform duration-700">
                            <img src="https://placehold.co/600x400/94a3b8/ffffff?text=Fintech+Dashboard" alt="Fintech" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 transition-opacity dark:hidden">
                            <img src="https://placehold.co/600x400/0f172a/a855f7?text=Fintech+Dashboard" alt="Fintech" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity hidden dark:block">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-white dark:from-slate-900 to-transparent opacity-90"></div>
                        <div class="absolute bottom-4 left-4 flex gap-2">
                            <span class="px-2.5 py-1 bg-white/90 dark:bg-slate-900/90 backdrop-blur text-[10px] font-bold text-purple-600 dark:text-purple-400 rounded uppercase tracking-wider border border-slate-200 dark:border-slate-700 shadow-sm">PHP</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2 group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors">Dasbor Keuangan</h3>
                        <p class="text-slate-600 dark:text-slate-400 text-sm mb-5 line-clamp-2 leading-relaxed">Aplikasi pencatatan arus kas dengan visualisasi data interaktif.</p>
                    </div>
                </div>

                <!-- Kartu Galeri 3 -->
                <div class="card bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700/50 rounded-2xl overflow-hidden group reveal shadow-sm" style="transition-delay: 300ms;">
                    <div class="relative h-52 overflow-hidden bg-slate-200 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700/50">
                        <div class="absolute inset-0 flex items-center justify-center group-hover:scale-105 transition-transform duration-700">
                            <img src="https://placehold.co/600x400/94a3b8/ffffff?text=Todo+App" alt="Todo" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 transition-opacity dark:hidden">
                            <img src="https://placehold.co/600x400/0f172a/10b981?text=Todo+App" alt="Todo" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity hidden dark:block">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-white dark:from-slate-900 to-transparent opacity-90"></div>
                        <div class="absolute bottom-4 left-4 flex gap-2">
                            <span class="px-2.5 py-1 bg-white/90 dark:bg-slate-900/90 backdrop-blur text-[10px] font-bold text-emerald-600 dark:text-emerald-400 rounded uppercase tracking-wider border border-slate-200 dark:border-slate-700 shadow-sm">JavaScript</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2 group-hover:text-emerald-500 dark:group-hover:text-emerald-400 transition-colors">Todo App</h3>
                        <p class="text-slate-600 dark:text-slate-400 text-sm mb-5 line-clamp-2 leading-relaxed">Aplikasi manajemen tugas dengan fitur CRUD dan penyimpanan localStorage.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== CRUD PLAYGROUND ==================== -->
    <section id="proyek" class="py-24 border-t border-slate-200 dark:border-slate-800/50 relative bg-white/50 dark:bg-slate-900/30">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 reveal">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white mb-4">Playground <span class="text-sky-500 dark:text-sky-400">CRUD</span></h2>
                <p class="text-slate-600 dark:text-slate-400">Simulasi dasbor interaktif CRUD menggunakan JavaScript. Responsif pada tema Terang/Gelap.</p>
            </div>

            <div class="flex flex-col lg:flex-row gap-8 items-start">
                
                <!-- Panel Form (Tambah/Edit) -->
                <div class="lg:w-1/3 w-full card bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700/50 p-6 md:p-8 rounded-2xl sticky top-24 z-10 reveal shadow-lg">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-200 dark:border-slate-700">
                        <div id="iconBox" class="p-2 bg-sky-100 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400 rounded-lg transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                        <h3 id="formTitle" class="text-xl font-semibold text-slate-900 dark:text-white">Tambah Proyek</h3>
                    </div>
                    
                    <form id="crudForm" class="space-y-5">
                        <input type="hidden" id="projectId">
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Nama Proyek</label>
                            <input type="text" id="judul" required class="w-full px-4 py-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/80 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-fuchsia-50 input-theme text-sm" placeholder="Contoh: E-Commerce Web">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Kategori Tech</label>
                            <select id="kategori" class="w-full px-4 py-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/80 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-fuchsia-50 input-theme text-sm cursor-pointer appearance-none">
                                <option value="Frontend">Frontend Development</option>
                                <option value="Backend">Backend (PHP/Node)</option>
                                <option value="Fullstack">Fullstack App</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Deskripsi</label>
                            <textarea id="deskripsi" rows="4" required class="w-full px-4 py-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/80 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-fuchsia-50 input-theme text-sm resize-none" placeholder="Tuliskan detail singkat..."></textarea>
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="submit" id="btnSubmit" class="flex-1 bg-sky-500 hover:bg-sky-600 dark:hover:bg-sky-400 text-white font-medium py-2.5 px-4 rounded-lg transition-colors text-sm shadow-md">
                                Simpan Data
                            </button>
                            <button type="button" id="btnCancel" onclick="resetForm()" class="hidden flex-1 bg-slate-500 dark:bg-slate-700 hover:bg-slate-600 dark:hover:bg-slate-600 text-white font-medium py-2.5 px-4 rounded-lg transition-colors text-sm">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Daftar Proyek (Read Output) -->
                <div class="lg:w-2/3 w-full">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-semibold text-slate-900 dark:text-white">Daftar Repositori</h3>
                        <span id="projectCount" class="text-sm text-slate-600 dark:text-slate-400 bg-slate-200 dark:bg-slate-800 px-3 py-1 rounded-full border border-slate-300 dark:border-slate-700">0 Proyek</span>
                    </div>
                    <div id="projectList" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Konten via JS -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== TODO LIST ==================== -->
    <section id="todo-section" class="py-24 relative z-10">
        <div class="max-w-2xl mx-auto px-6">
            <div class="text-center mb-12 reveal">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white mb-4">My <span class="text-purple-500 dark:text-purple-400">Tasks</span></h2>
                <p class="text-slate-600 dark:text-slate-400">Kelola daftar tugas Anda dengan mudah. Data tersimpan di browser.</p>
            </div>

            <div class="card bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700/50 p-6 md:p-8 rounded-2xl reveal shadow-lg">
                <div class="flex gap-3 mb-6">
                    <input type="text" id="todo-input" placeholder="Tambah tugas baru..." class="flex-1 px-4 py-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/80 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white input-theme text-sm">
                    <button id="add-btn" class="bg-purple-500 hover:bg-purple-600 dark:hover:bg-purple-400 text-white font-medium py-2.5 px-6 rounded-lg transition-colors text-sm shadow-md flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                        Tambah
                    </button>
                </div>
                <ul id="todo-list" class="space-y-3">
                    <!-- Konten via JS -->
                </ul>
            </div>
        </div>
    </section>

    <!-- ==================== KONTAK ==================== -->
    <section id="contact" class="py-24 border-t border-slate-200 dark:border-slate-800/50 bg-white/50 dark:bg-slate-900/30 relative">
        <div class="max-w-3xl mx-auto px-6">
            <div class="text-center mb-16 reveal">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white mb-4">Hubungi <span class="text-sky-500 dark:text-sky-400">Saya</span></h2>
                <div class="w-16 h-1 bg-sky-500 mx-auto rounded-full"></div>
            </div>

            <div class="card bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700/50 p-6 md:p-8 rounded-2xl reveal shadow-lg">
                <form id="contactForm" class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Nama Lengkap</label>
                        <input type="text" id="contactName" required class="w-full px-4 py-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/80 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white input-theme text-sm" placeholder="Masukkan nama Anda">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Email</label>
                        <input type="email" id="contactEmail" required class="w-full px-4 py-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/80 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white input-theme text-sm" placeholder="contoh@email.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Pesan</label>
                        <textarea id="contactMessage" rows="4" required class="w-full px-4 py-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/80 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white input-theme text-sm resize-none" placeholder="Tulis pesan Anda di sini..."></textarea>
                    </div>
                    <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 dark:hover:bg-sky-400 text-white font-semibold py-3 px-6 rounded-lg transition-colors shadow-lg shadow-sky-500/20 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-slate-200 dark:border-slate-800/50 py-10 mt-10 transition-colors">
        <div class="max-w-6xl mx-auto px-6 text-center text-slate-500 text-sm">
            <p>&copy; 2026 Teknik Informatika UIR. Didesain dengan mode Terang & Gelap.</p>
        </div>
    </footer>

    <!-- Notifikasi -->
    <div id="toast">Notifikasi Berhasil</div>

    <script>
        // --- LOGIKA DARK/LIGHT MODE ---
        const htmlElement = document.documentElement;
        const themeToggle = document.getElementById('themeToggle');

        if (localStorage.theme === 'light') {
            htmlElement.classList.remove('dark');
        } else {
            htmlElement.classList.add('dark');
        }

        themeToggle.addEventListener('click', () => {
            htmlElement.classList.toggle('dark');
            localStorage.theme = htmlElement.classList.contains('dark') ? 'dark' : 'light';
        });

        // --- ANIMASI SCROLL ---
        function revealOnScroll() {
            const reveals = document.querySelectorAll('.reveal');
            for (let i = 0; i < reveals.length; i++) {
                const windowHeight = window.innerHeight;
                const elementTop = reveals[i].getBoundingClientRect().top;
                if (elementTop < windowHeight - 100) { reveals[i].classList.add('active'); }
            }
        }
        window.addEventListener('scroll', revealOnScroll);
        revealOnScroll();

        // --- LOGIKA CRUD PROYEK ---
        let projects = [];
        let isEditing = false;
        let toastTimer;

        const projectList = document.getElementById('projectList');
        const projectCount = document.getElementById('projectCount');
        const crudForm = document.getElementById('crudForm');
        const inputId = document.getElementById('projectId');
        const inputJudul = document.getElementById('judul');
        const inputKategori = document.getElementById('kategori');
        const inputDeskripsi = document.getElementById('deskripsi');
        const btnSubmit = document.getElementById('btnSubmit');
        const btnCancel = document.getElementById('btnCancel');
        const formTitle = document.getElementById('formTitle');
        const iconBox = document.getElementById('iconBox');

        function showToast(message, type = 'success') {
            const toast = document.getElementById("toast");
            toast.innerText = message;
            toast.className = type === 'error' ? 'toast-error' : 'toast-success';
            toast.classList.add("show");
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => { toast.classList.remove("show"); }, 3000);
        }

        // READ PROYEK
        async function fetchProjects() {
            try {
                const response = await fetch('api_proyek.php');
                const result = await response.json();
                if (result.status === 'success') {
                    projects = result.data;
                    renderProjects();
                } else {
                    showToast(result.message, 'error');
                }
            } catch (error) {
                showToast("Gagal mengambil data proyek", "error");
            }
        }

        function renderProjects() {
            projectList.innerHTML = '';
            projectCount.innerText = `${projects.length} Proyek`;
            
            if (projects.length === 0) {
                projectList.innerHTML = `
                    <div class="col-span-1 md:col-span-2 card bg-white dark:bg-slate-800 p-10 flex flex-col items-center justify-center text-center rounded-2xl border-dashed border-2 border-slate-300 dark:border-slate-700 reveal active shadow-sm">
                        <p class="text-slate-500 dark:text-slate-400">Tidak ada proyek yang ditemukan.<br>Tambahkan repositori baru.</p>
                    </div>`;
                return;
            }

            projects.forEach((project) => {
                const card = document.createElement('div');
                card.className = `card bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700/50 p-6 rounded-2xl flex flex-col justify-between reveal active shadow-sm`;
                
                let badgeColor = "bg-sky-100 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400 border-sky-200 dark:border-sky-500/20";
                if(project.kategori === "Backend") badgeColor = "bg-purple-100 dark:bg-purple-500/10 text-purple-600 dark:text-purple-400 border-purple-200 dark:border-purple-500/20";
                if(project.kategori === "Fullstack") badgeColor = "bg-emerald-100 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-200 dark:border-emerald-500/20";

                card.innerHTML = `
                    <div>
                        <div class="flex justify-between items-start mb-4">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded border ${badgeColor}">
                                ${project.kategori}
                            </span>
                            <div class="flex gap-1">
                                <button onclick="editProject(${project.id})" class="p-1.5 text-slate-400 hover:text-sky-500 hover:bg-slate-100 dark:hover:bg-slate-700 rounded transition" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                </button>
                                <button onclick="deleteProject(${project.id})" class="p-1.5 text-slate-400 hover:text-red-500 hover:bg-slate-100 dark:hover:bg-slate-700 rounded transition" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </div>
                        <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-2 cursor-pointer hover:text-sky-500 transition-colors">${project.judul}</h4>
                        <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed mb-4">${project.deskripsi}</p>
                    </div>
                `;
                projectList.appendChild(card);
            });
        }

        // CREATE / UPDATE PROYEK
        crudForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const id = inputId.value;
            const judul = inputJudul.value.trim();
            const kategori = inputKategori.value;
            const deskripsi = inputDeskripsi.value.trim();

            if (!judul || !deskripsi) {
                showToast("Data tidak boleh kosong!", "error"); return;
            }

            const payload = {
                action: isEditing ? 'update' : 'create',
                judul, kategori, deskripsi
            };
            if (isEditing) payload.id = id;

            try {
                const response = await fetch('api_proyek.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const result = await response.json();
                
                if (result.status === 'success') {
                    showToast(result.message);
                    resetForm(); 
                    fetchProjects();
                } else {
                    showToast(result.message, 'error');
                }
            } catch (error) {
                showToast("Terjadi kesalahan sistem", "error");
            }
        });

        window.editProject = function(id) {
            const project = projects.find(p => p.id === parseInt(id));
            if (project) {
                inputId.value = project.id; inputJudul.value = project.judul;
                inputKategori.value = project.kategori; inputDeskripsi.value = project.deskripsi;
                isEditing = true;
                
                formTitle.innerText = "Edit Proyek";
                iconBox.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>`;
                iconBox.className = "p-2 bg-purple-100 dark:bg-purple-500/10 text-purple-600 dark:text-purple-400 rounded-lg";
                btnSubmit.textContent = "Simpan Perubahan";
                btnCancel.classList.remove('hidden');
                crudForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        // DELETE PROYEK
        window.deleteProject = async function(id) {
            if(!confirm("Yakin ingin menghapus proyek ini?")) return;

            try {
                const response = await fetch('api_proyek.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'delete', id: parseInt(id) })
                });
                const result = await response.json();
                
                if (result.status === 'success') {
                    showToast(result.message);
                    if(isEditing && inputId.value == id) resetForm();
                    fetchProjects();
                } else {
                    showToast(result.message, 'error');
                }
            } catch (error) {
                showToast("Gagal menghapus proyek", "error");
            }
        }

        function resetForm() {
            crudForm.reset(); inputId.value = ''; isEditing = false;
            formTitle.innerText = "Tambah Proyek";
            iconBox.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>`;
            iconBox.className = "p-2 bg-sky-100 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400 rounded-lg transition-colors";
            btnSubmit.textContent = "Simpan Data";
            btnCancel.classList.add('hidden');
        }

        fetchProjects(); // Load data awal

        // --- LOGIKA TODO LIST ---
        const todoInput = document.getElementById('todo-input');
        const addBtn = document.getElementById('add-btn');
        const todoList = document.getElementById('todo-list');
        let todos = [];

        // READ TODO
        async function fetchTodos() {
            try {
                const response = await fetch('api_todo.php');
                const result = await response.json();
                if (result.status === 'success') {
                    todos = result.data;
                    renderTodos();
                }
            } catch (error) {
                console.error("Gagal mengambil data todo");
            }
        }

        function renderTodos() {
            todoList.innerHTML = '';

            if (todos.length === 0) {
                todoList.innerHTML = `<li class="text-center text-slate-400 dark:text-slate-500 py-6 text-sm">Belum ada tugas. Tambahkan yang baru!</li>`;
                return;
            }

            todos.forEach((todo) => {
                const isCompleted = todo.status === 1;
                const li = document.createElement('li');
                li.className = `todo-item flex items-center justify-between p-3 rounded-lg border ${isCompleted ? 'bg-emerald-50 dark:bg-emerald-500/5 border-emerald-200 dark:border-emerald-500/20' : 'bg-slate-50 dark:bg-slate-900/50 border-slate-200 dark:border-slate-700'}`;

                li.innerHTML = `
                    <span class="todo-text flex-1 cursor-pointer select-none text-sm ${isCompleted ? 'done text-slate-400 dark:text-slate-500' : 'text-slate-800 dark:text-slate-200'}" onclick="toggleTodo(${todo.id}, ${todo.status})">
                        ${isCompleted ? '✓ ' : ''}${todo.tugas}
                    </span>
                    <button onclick="deleteTodo(${todo.id})" class="ml-3 p-1.5 text-slate-400 hover:text-red-500 hover:bg-slate-100 dark:hover:bg-slate-700 rounded transition" title="Hapus">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                `;

                todoList.appendChild(li);
            });
        }

        // CREATE TODO
        async function addTodo() {
            const value = todoInput.value.trim();
            if (value === '') return;

            try {
                const response = await fetch('api_todo.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'create', tugas: value })
                });
                const result = await response.json();
                
                if (result.status === 'success') {
                    showToast(result.message);
                    todoInput.value = '';
                    todoInput.focus();
                    fetchTodos();
                } else {
                    showToast(result.message, 'error');
                }
            } catch (error) {
                showToast("Gagal menambah tugas", "error");
            }
        }

        addBtn.addEventListener('click', addTodo);
        todoInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') addTodo();
        });

        // UPDATE TODO STATUS
        window.toggleTodo = async function(id, currentStatus) {
            const newStatus = currentStatus === 1 ? 0 : 1;
            try {
                const response = await fetch('api_todo.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'toggle', id: id, status: newStatus })
                });
                const result = await response.json();
                if (result.status === 'success') {
                    fetchTodos();
                }
            } catch (error) {
                console.error("Gagal mengubah status tugas");
            }
        };

        // DELETE TODO
        window.deleteTodo = async function(id) {
            try {
                const response = await fetch('api_todo.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'delete', id: parseInt(id) })
                });
                const result = await response.json();
                if (result.status === 'success') {
                    showToast(result.message);
                    fetchTodos();
                }
            } catch (error) {
                showToast("Gagal menghapus tugas", "error");
            }
        };

        fetchTodos(); // Load data awal

        // --- KONTAK FORM ---
        document.getElementById('contactForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const nama = document.getElementById('contactName').value.trim();
            const email = document.getElementById('contactEmail').value.trim();
            const pesan = document.getElementById('contactMessage').value.trim();
            
            if (nama && email && pesan) {
                try {
                    const response = await fetch('api_kontak.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ nama, email, pesan })
                    });
                    const result = await response.json();
                    
                    if (result.status === 'success') {
                        showToast(result.message);
                        this.reset();
                    } else {
                        showToast(result.message, 'error');
                    }
                } catch (error) {
                    showToast("Gagal mengirim pesan", "error");
                }
            } else {
                showToast("Mohon lengkapi semua field.", "error");
            }
        });
    </script>
</body>
</html>