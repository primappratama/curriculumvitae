<?= view('layouts/header') ?>

<!-- Google Fonts - Poppins -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    * {
        font-family: 'Poppins', sans-serif;
    }
</style>

<!-- Page Header -->
<section class="container mx-auto px-4 md:px-8 py-12">
    <div class="text-center mb-12" data-aos="fade-down" data-aos-duration="1000">
        <h1 class="text-4xl md:text-5xl font-bold text-slate-800 mb-4 animate-fade-in">Riwayat Pendidikan</h1>
        <div class="w-24 h-1 bg-sage-600 mx-auto mb-4 rounded-full animate-expand"></div>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto animate-fade-in-delay">
            Perjalanan pendidikan formal yang telah saya tempuh
        </p>
    </div>
</section>

<!-- Education Timeline -->
<section class="container mx-auto px-4 md:px-8 py-12">
    <div class="max-w-5xl mx-auto">
        <!-- Timeline Container -->
        <div class="relative">
            <!-- Timeline Line -->
            <div class="absolute left-8 md:left-1/2 top-0 bottom-0 w-1 bg-gradient-to-b from-sage-300 via-sage-500 to-sage-700 transform -translate-x-1/2 rounded-full"></div>
            
            <?php foreach ($pendidikan as $index => $edu): 
                $isEven = $index % 2 == 0;
            ?>
                <!-- Timeline Item -->
                <div class="relative mb-12 md:mb-16" data-aos="fade-up" data-aos-delay="<?= $index * 150 ?>">
                    <div class="flex flex-col md:flex-row md:justify-between items-center">
                        <!-- Content Card -->
                        <div class="w-full md:w-5/12 <?= $isEven ? 'md:order-1 md:text-right' : 'md:order-2' ?>">
                            <div class="glass-card rounded-2xl p-6 md:p-8 shadow-xl transform transition-all duration-700 hover:scale-105 hover:shadow-sage group">
                                <!-- Year Badge -->
                                <div class="inline-flex items-center bg-sage-600 text-white px-4 py-2 rounded-full shadow-md mb-4 text-sm font-semibold">
                                    <i class="far fa-calendar-alt mr-2"></i>
                                    <?= esc($edu['tahun_mulai']) ?> - <?= $edu['tahun_selesai'] ? esc($edu['tahun_selesai']) : 'Sekarang' ?>
                                </div>
                                
                                <!-- Institution -->
                                <h3 class="text-2xl font-bold text-slate-800 mb-2 group-hover:text-sage-700 transition-colors duration-300">
                                    <?= esc($edu['institusi']) ?>
                                </h3>
                                
                                <!-- Program -->
                                <?php if (!empty($edu['jurusan']) && $edu['jurusan'] != '-'): ?>
                                    <p class="text-sage-700 font-semibold mb-3">
                                        <?= esc($edu['jurusan']) ?>
                                        <?php if (!empty($edu['gelar']) && $edu['gelar'] != '-'): ?>
                                            <span class="text-gray-600 text-sm"> • <?= esc($edu['gelar']) ?></span>
                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>
                                
                                <!-- IPK Badge -->
                                <?php if (!empty($edu['ipk'])): ?>
                                    <div class="mb-3">
                                        <div class="inline-flex items-center bg-amber-500 text-white px-4 py-1.5 rounded-lg shadow-md">
                                            <i class="fas fa-star mr-2 text-sm"></i>
                                            <span class="font-bold text-sm">IPK: <?= number_format($edu['ipk'], 2) ?></span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Description -->
                                <?php if (!empty($edu['deskripsi'])): ?>
                                    <div class="pt-3 border-t border-sage-100">
                                        <p class="text-gray-600 leading-relaxed text-sm">
                                            <?= nl2br(esc($edu['deskripsi'])) ?>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Timeline Node -->
                        <div class="absolute left-8 md:left-1/2 transform -translate-x-1/2 flex items-center justify-center md:order-2 z-10">
                            <div class="relative">
                                <!-- Outer Ring -->
                                <div class="w-20 h-20 bg-white rounded-full border-4 border-sage-600 flex items-center justify-center shadow-lg animate-pulse-ring">
                                    <!-- Inner Circle with Number -->
                                    <div class="w-14 h-14 bg-sage-600 rounded-full flex items-center justify-center text-white text-xl font-bold shadow-inner transform transition-all duration-500 hover:rotate-180 hover:scale-110">
                                        <?= $index + 1 ?>
                                    </div>
                                </div>
                                <!-- Glow Effect -->
                                <div class="absolute inset-0 bg-sage-600 rounded-full blur-xl opacity-20 animate-pulse-slow"></div>
                            </div>
                        </div>
                        
                        <!-- Spacer for opposite side on desktop -->
                        <div class="hidden md:block w-5/12 <?= $isEven ? 'md:order-2' : 'md:order-1' ?>"></div>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <!-- Timeline End Badge -->
            <div class="relative" data-aos="fade-up">
                <div class="absolute left-8 md:left-1/2 transform -translate-x-1/2 flex items-center justify-center">
                    <div class="w-16 h-16 bg-sage-600 rounded-full flex items-center justify-center shadow-lg animate-bounce-slow">
                        <i class="fas fa-check text-white text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Education Stats -->
<section class="container mx-auto px-4 md:px-8 py-16 mb-12">
    <div class="glass-card rounded-3xl p-8 md:p-12 shadow-xl" data-aos="zoom-in" data-aos-duration="1000">
        <h2 class="text-3xl font-bold text-slate-800 text-center mb-2">Ringkasan Pendidikan</h2>
        <div class="w-20 h-1 bg-sage-600 mx-auto mb-8 rounded-full animate-expand"></div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Total Years -->
            <div class="text-center p-8 bg-gradient-to-br from-sage-50 to-white rounded-2xl shadow-lg transform transition-all duration-700 hover:scale-105 hover:shadow-sage border-2 border-sage-100 hover:border-sage-300 group" 
                 data-aos="flip-left" 
                 data-aos-delay="100">
                <div class="w-20 h-20 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-700 group-hover:rotate-12 group-hover:scale-110 animate-float">
                    <i class="fas fa-clock text-white text-3xl"></i>
                </div>
                <div class="text-5xl font-bold text-sage-700 mb-2 animate-count-up">
                    <?php
                    $firstYear = !empty($pendidikan[0]['tahun_mulai']) ? $pendidikan[0]['tahun_mulai'] : date('Y');
                    $lastYear = !empty(end($pendidikan)['tahun_selesai']) ? end($pendidikan)['tahun_selesai'] : date('Y');
                    echo ($lastYear - $firstYear);
                    ?>+
                </div>
                <p class="text-gray-600 font-medium text-lg">Tahun Pendidikan</p>
            </div>
            
            <!-- Total Institutions -->
            <div class="text-center p-8 bg-gradient-to-br from-sage-50 to-white rounded-2xl shadow-lg transform transition-all duration-700 hover:scale-105 hover:shadow-sage border-2 border-sage-100 hover:border-sage-300 group" 
                 data-aos="flip-left" 
                 data-aos-delay="300">
                <div class="w-20 h-20 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-700 group-hover:rotate-12 group-hover:scale-110 animate-float-delay">
                    <i class="fas fa-school text-white text-3xl"></i>
                </div>
                <div class="text-5xl font-bold text-sage-700 mb-2 animate-count-up">
                    <?= count($pendidikan) ?>
                </div>
                <p class="text-gray-600 font-medium text-lg">Institusi</p>
            </div>
            
            <!-- Current Status -->
            <div class="text-center p-8 bg-gradient-to-br from-sage-50 to-white rounded-2xl shadow-lg transform transition-all duration-700 hover:scale-105 hover:shadow-sage border-2 border-sage-100 hover:border-sage-300 group" 
                 data-aos="flip-left" 
                 data-aos-delay="500">
                <div class="w-20 h-20 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-700 group-hover:rotate-12 group-hover:scale-110 animate-float-delay-2">
                    <i class="fas fa-graduation-cap text-white text-3xl"></i>
                </div>
                <div class="text-5xl font-bold text-sage-700 mb-2 animate-fade-in">
                    <?php
                    $lastEdu = end($pendidikan);
                    echo empty($lastEdu['tahun_selesai']) ? 'Aktif' : 'Lulus';
                    ?>
                </div>
                <p class="text-gray-600 font-medium text-lg">Status Saat Ini</p>
            </div>
        </div>
    </div>
</section>

<!-- Navigation Links -->
<section class="container mx-auto px-4 md:px-8 py-12 mb-12">
    <div class="flex flex-wrap justify-center gap-4" data-aos="fade-up" data-aos-duration="1000">
        <a href="<?= base_url('/') ?>" 
           class="group relative overflow-hidden bg-white text-gray-700 px-8 py-4 rounded-xl hover:shadow-2xl transition-all duration-500 border-2 border-gray-200 transform hover:-translate-y-2 hover:border-sage-600 font-semibold">
            <span class="relative z-10 flex items-center">
                <i class="fas fa-home mr-2 transition-transform duration-500 group-hover:rotate-12"></i>
                Kembali ke Home
            </span>
            <div class="absolute inset-0 bg-sage-50 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
        </a>
        <a href="<?= base_url('/pengalaman') ?>" 
           class="group relative overflow-hidden bg-sage-600 text-white px-8 py-4 rounded-xl hover:shadow-sage-glow transition-all duration-500 transform hover:-translate-y-2 hover:bg-sage-700 font-semibold">
            <span class="relative z-10 flex items-center">
                Lihat Pengalaman 
                <i class="fas fa-arrow-right ml-2 transition-transform duration-500 group-hover:translate-x-2"></i>
            </span>
            <div class="absolute inset-0 bg-sage-700 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
        </a>
    </div>
</section>

<!-- Custom CSS for Sage Green Theme & Animations -->
<style>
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

    .bg-sage-50 { background-color: var(--sage-50); }
    .bg-sage-100 { background-color: var(--sage-100); }
    .bg-sage-300 { background-color: var(--sage-300); }
    .bg-sage-500 { background-color: var(--sage-500); }
    .bg-sage-600 { background-color: var(--sage-600); }
    .bg-sage-700 { background-color: var(--sage-700); }
    
    .text-sage-700 { color: var(--sage-700); }
    
    .border-sage-100 { border-color: var(--sage-100); }
    .border-sage-300 { border-color: var(--sage-300); }
    .border-sage-600 { border-color: var(--sage-600); }
    
    .hover\:bg-sage-700:hover { background-color: var(--sage-700); }
    .hover\:text-sage-700:hover { color: var(--sage-700); }
    .hover\:border-sage-600:hover { border-color: var(--sage-600); }
    .hover\:border-sage-300:hover { border-color: var(--sage-300); }
    
    .shadow-sage {
        box-shadow: 0 20px 60px rgba(74, 97, 73, 0.25);
    }
    
    .shadow-sage-glow {
        box-shadow: 0 20px 60px rgba(74, 97, 73, 0.4);
    }
    
    .hover\:shadow-sage:hover {
        box-shadow: 0 20px 60px rgba(74, 97, 73, 0.25);
    }

    /* Glass Effect */
    .glass-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(74, 97, 73, 0.1);
    }

    /* Pulse Ring Animation */
    @keyframes pulseRing {
        0% {
            box-shadow: 0 0 0 0 rgba(74, 97, 73, 0.4);
        }
        70% {
            box-shadow: 0 0 0 15px rgba(74, 97, 73, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(74, 97, 73, 0);
        }
    }

    .animate-pulse-ring {
        animation: pulseRing 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    /* Floating Animation */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    @keyframes float-delay {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    @keyframes float-delay-2 {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    .animate-float {
        animation: float 3s ease-in-out infinite;
    }
    
    .animate-float-delay {
        animation: float-delay 3s ease-in-out infinite 0.5s;
    }
    
    .animate-float-delay-2 {
        animation: float-delay-2 3s ease-in-out infinite 1s;
    }

    /* Fade In */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-fade-in {
        animation: fadeIn 1s ease-out;
    }

    .animate-fade-in-delay {
        animation: fadeIn 1s ease-out 0.3s backwards;
    }

    /* Expand */
    @keyframes expand {
        from { width: 0; opacity: 0; }
        to { width: 5rem; opacity: 1; }
    }

    .animate-expand {
        animation: expand 1s ease-out 0.5s backwards;
    }

    /* Pulse Slow */
    @keyframes pulseSlow {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }

    .animate-pulse-slow {
        animation: pulseSlow 3s ease-in-out infinite;
    }

    /* Bounce Slow */
    @keyframes bounceSlow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .animate-bounce-slow {
        animation: bounceSlow 2s ease-in-out infinite;
    }

    /* Count Up */
    @keyframes countUp {
        from { opacity: 0; transform: scale(0.5); }
        to { opacity: 1; transform: scale(1); }
    }

    .animate-count-up {
        animation: countUp 0.8s ease-out;
    }

    /* Smooth scroll */
    html {
        scroll-behavior: smooth;
    }

    /* Smooth transitions */
    * {
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }
</style>

<?= view('layouts/footer') ?>