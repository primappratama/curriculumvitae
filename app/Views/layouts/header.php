<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'CV Prima Pratama Putra') ?></title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts - Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: #FFFFFF;
            min-height: 100vh;
            position: relative;
        }
        
        /* Premium Background Pattern - Sage Green */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(74, 97, 73, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(74, 97, 73, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(74, 97, 73, 0.02) 0%, transparent 50%);
            z-index: -1;
            pointer-events: none;
        }
        
        /* Sage Green Color Variables */
        :root {
            --sage-50: #f6f7f6;
            --sage-100: #e8ebe8;
            --sage-200: #d1d7d1;
            --sage-300: #a8b5a8;
            --sage-400: #7d927d;
            --sage-500: #5f7a5f;
            --sage-600: #4a6149;
            --sage-700: #3d503c;
            --sage-800: #334233;
            --sage-900: #2b372b;
        }
        
        /* Custom Scrollbar - Sage Green */
        ::-webkit-scrollbar {
            width: 12px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--sage-50);
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--sage-600), var(--sage-700));
            border-radius: 10px;
            border: 3px solid var(--sage-50);
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, var(--sage-700), var(--sage-800));
        }
        
        /* Glass Card Effect */
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(74, 97, 73, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .glass-card:hover {
            box-shadow: 0 20px 60px rgba(74, 97, 73, 0.15);
            transform: translateY(-2px);
        }
        
        /* Navbar Premium */
        .navbar-premium {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(74, 97, 73, 0.1);
            transition: all 0.3s ease;
        }
        
        .navbar-premium.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 4px 20px rgba(74, 97, 73, 0.1);
        }
        
        /* Mobile Menu */
        .mobile-menu {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: -4px 0 30px rgba(74, 97, 73, 0.15);
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }
        
        .mobile-menu.active {
            transform: translateX(0);
        }
        
        /* Icon Badge */
        .icon-badge {
            width: 48px;
            height: 48px;
            background: var(--sage-50);
            transition: all 0.3s ease;
        }
        
        .icon-badge:hover {
            background: var(--sage-100);
            transform: scale(1.1) rotate(5deg);
        }
        
        /* Progress Bar */
        .progress-bar {
            position: relative;
            height: 12px;
            background: #e5e7eb;
            border-radius: 999px;
            overflow: hidden;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--sage-600), var(--sage-700));
            border-radius: 999px;
            transition: width 1.5s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(74, 97, 73, 0.5);
        }
        
        /* Luxury Divider */
        .luxury-divider {
            height: 1px;
            background: linear-gradient(90deg, 
                transparent 0%, 
                rgba(74, 97, 73, 0.2) 20%, 
                rgba(74, 97, 73, 0.4) 50%, 
                rgba(74, 97, 73, 0.2) 80%, 
                transparent 100%);
        }
        
        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }
    </style>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sage: {
                            50: '#f6f7f6',
                            100: '#e8ebe8',
                            200: '#d1d7d1',
                            300: '#a8b5a8',
                            400: '#7d927d',
                            500: '#5f7a5f',
                            600: '#4a6149',
                            700: '#3d503c',
                            800: '#334233',
                            900: '#2b372b'
                        }
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>
<body class="relative bg-white">
    
    <!-- Navbar Premium -->
    <nav class="navbar-premium fixed w-full top-0 z-50 px-4 py-4 md:px-8">
        <div class="container mx-auto">
            <div class="flex items-center justify-between">
                <!-- Logo Premium -->
                <a href="<?= base_url('/') ?>" class="flex items-center space-x-3 group" data-aos="fade-right">
                    <!-- <div class="relative">
                        <div class="absolute inset-0 bg-sage-600 rounded-2xl blur opacity-20 group-hover:opacity-30 transition-opacity duration-300"></div>
                        <div class="relative w-12 h-12 bg-sage-600 rounded-2xl flex items-center justify-center shadow-lg transform transition-all duration-300 group-hover:scale-110 group-hover:rotate-6">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    </div> -->
                    <div class="hidden md:block">
                        <span class="text-xl font-bold text-slate-800">Curiculum Vitae</span>
                        <p class="text-xs text-sage-700">Software Engineer</p>
                    </div>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-2" data-aos="fade-left">
                    <a href="<?= base_url('/') ?>" class="px-4 py-2 rounded-xl text-gray-700 hover:bg-sage-50 hover:text-sage-700 transition-all duration-300 font-medium <?= ($active_menu ?? '') == 'home' ? 'bg-sage-100 text-sage-700' : '' ?>">
                        Home
                    </a>
                    <a href="<?= base_url('/pendidikan') ?>" class="px-4 py-2 rounded-xl text-gray-700 hover:bg-sage-50 hover:text-sage-700 transition-all duration-300 font-medium <?= ($active_menu ?? '') == 'pendidikan' ? 'bg-sage-100 text-sage-700' : '' ?>">
                        Pendidikan
                    </a>
                    <a href="<?= base_url('/pengalaman') ?>" class="px-4 py-2 rounded-xl text-gray-700 hover:bg-sage-50 hover:text-sage-700 transition-all duration-300 font-medium <?= ($active_menu ?? '') == 'pengalaman' ? 'bg-sage-100 text-sage-700' : '' ?>">
                        Pengalaman
                    </a>
                    <a href="<?= base_url('/keahlian') ?>" class="px-4 py-2 rounded-xl text-gray-700 hover:bg-sage-50 hover:text-sage-700 transition-all duration-300 font-medium <?= ($active_menu ?? '') == 'keahlian' ? 'bg-sage-100 text-sage-700' : '' ?>">
                        Keahlian
                    </a>
                    <a href="<?= base_url('/portofolio') ?>" class="px-4 py-2 rounded-xl text-gray-700 hover:bg-sage-50 hover:text-sage-700 transition-all duration-300 font-medium <?= ($active_menu ?? '') == 'portofolio' ? 'bg-sage-100 text-sage-700' : '' ?>">
                        Portofolio
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-gray-700 p-2 hover:bg-sage-50 rounded-xl transition-all duration-300" id="mobile-menu-btn">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </nav>
    
    <!-- Mobile Menu Premium -->
    <div class="mobile-menu md:hidden fixed right-0 top-0 h-full w-80 z-50" id="mobile-menu">
        <div class="p-6 h-full overflow-y-auto">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Menu</h3>
                    <p class="text-xs text-sage-700">Navigate</p>
                </div>
                <button id="close-menu-btn" class="text-gray-600 hover:text-sage-700 p-2 hover:bg-sage-50 rounded-xl transition-all duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="luxury-divider mb-6"></div>
            
            <div class="space-y-2">
                <a href="<?= base_url('/') ?>" class="flex items-center space-x-3 py-3 px-4 rounded-xl transition-all duration-300 <?= ($active_menu ?? '') == 'home' ? 'bg-sage-600 text-white shadow-lg' : 'text-gray-700 hover:bg-sage-50' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="font-medium">Home</span>
                </a>
                <a href="<?= base_url('/pendidikan') ?>" class="flex items-center space-x-3 py-3 px-4 rounded-xl transition-all duration-300 <?= ($active_menu ?? '') == 'pendidikan' ? 'bg-sage-600 text-white shadow-lg' : 'text-gray-700 hover:bg-sage-50' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 14l9-5-9-5-9 5 9 5z"></path>
                        <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path>
                    </svg>
                    <span class="font-medium">Pendidikan</span>
                </a>
                <a href="<?= base_url('/pengalaman') ?>" class="flex items-center space-x-3 py-3 px-4 rounded-xl transition-all duration-300 <?= ($active_menu ?? '') == 'pengalaman' ? 'bg-sage-600 text-white shadow-lg' : 'text-gray-700 hover:bg-sage-50' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="font-medium">Pengalaman</span>
                </a>
                <a href="<?= base_url('/keahlian') ?>" class="flex items-center space-x-3 py-3 px-4 rounded-xl transition-all duration-300 <?= ($active_menu ?? '') == 'keahlian' ? 'bg-sage-600 text-white shadow-lg' : 'text-gray-700 hover:bg-sage-50' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                    </svg>
                    <span class="font-medium">Keahlian</span>
                </a>
                <a href="<?= base_url('/portofolio') ?>" class="flex items-center space-x-3 py-3 px-4 rounded-xl transition-all duration-300 <?= ($active_menu ?? '') == 'portofolio' ? 'bg-sage-600 text-white shadow-lg' : 'text-gray-700 hover:bg-sage-50' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    <span class="font-medium">Portofolio</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <main class="pt-24">