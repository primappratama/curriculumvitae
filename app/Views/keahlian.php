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
        <h1 class="text-4xl md:text-5xl font-bold text-slate-800 mb-4 animate-fade-in">Keahlian & Kompetensi</h1>
        <div class="w-24 h-1 bg-sage-600 mx-auto mb-4 rounded-full animate-expand"></div>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto animate-fade-in-delay">
            Berbagai teknologi dan tools yang saya kuasai
        </p>
    </div>
</section>

<!-- Skills by Category -->
<section class="container mx-auto px-4 md:px-8 py-12">
    <?php foreach ($keahlian as $kategori => $skills): ?>
        <div class="glass-card rounded-3xl p-8 md:p-12 mb-8 shadow-xl" data-aos="fade-up">
            <div class="flex items-center mb-8">
                <div class="flex-shrink-0 w-16 h-16 bg-sage-600 rounded-2xl flex items-center justify-center text-white text-2xl mr-4 shadow-lg transform transition-all duration-500 hover:rotate-12 hover:scale-110 animate-float">
                    <i class="fas fa-<?= 
                        $kategori == 'Frontend' ? 'laptop-code' : 
                        ($kategori == 'Backend' ? 'server' : 
                        ($kategori == 'Design' ? 'palette' : 
                        ($kategori == 'Tools' ? 'tools' : 'code'))) 
                    ?>"></i>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-slate-800"><?= esc($kategori) ?></h2>
                    <p class="text-gray-600 font-medium"><?= count($skills) ?> Keahlian</p>
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-8">
                <?php foreach ($skills as $skill): ?>
                    <div class="space-y-3 p-4 hover:bg-sage-50 rounded-xl transition-all duration-300">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-3 flex-1">
                                <h3 class="text-lg font-semibold text-gray-800"><?= esc($skill['nama_skill']) ?></h3>
                                <span class="text-xs px-3 py-1 rounded-full font-medium border <?= 
                                    $skill['tingkat'] == 'expert' ? 'bg-purple-100 text-purple-700 border-purple-200' : 
                                    ($skill['tingkat'] == 'mahir' ? 'bg-green-100 text-green-700 border-green-200' : 
                                    ($skill['tingkat'] == 'menengah' ? 'bg-blue-100 text-blue-700 border-blue-200' : 'bg-gray-100 text-gray-700 border-gray-200'))
                                ?>">
                                    <?= ucfirst(esc($skill['tingkat'])) ?>
                                </span>
                            </div>
                            <span class="text-2xl font-bold text-sage-700 ml-4"><?= esc($skill['persentase']) ?>%</span>
                        </div>
                        
                        <div class="progress-bar">
                            <div class="progress-fill" data-percentage="<?= esc($skill['persentase']) ?>" style="width: 0%"></div>
                        </div>
                        
                        <!-- Skill Level Description -->
                        <p class="text-sm text-gray-600 leading-relaxed">
                            <?php
                            switch ($skill['tingkat']) {
                                case 'expert':
                                    echo 'Memiliki keahlian tingkat lanjut dan pengalaman mendalam';
                                    break;
                                case 'mahir':
                                    echo 'Dapat menggunakan dengan baik untuk berbagai proyek';
                                    break;
                                case 'menengah':
                                    echo 'Memiliki pemahaman yang solid dan terus berkembang';
                                    break;
                                default:
                                    echo 'Sedang mempelajari dan mengembangkan kemampuan';
                            }
                            ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<!-- Skills Summary -->
<section class="container mx-auto px-4 md:px-8 py-12">
    <div class="glass-card rounded-3xl p-8 md:p-12 shadow-xl" data-aos="zoom-in" data-aos-duration="1000">
        <h2 class="text-3xl font-bold text-slate-800 text-center mb-2">Ringkasan Keahlian</h2>
        <div class="w-20 h-1 bg-sage-600 mx-auto mb-8 rounded-full animate-expand"></div>
        
        <div class="grid md:grid-cols-4 gap-6 mb-8">
            <!-- Total Skills -->
            <div class="text-center p-8 bg-gradient-to-br from-sage-50 to-white rounded-2xl shadow-lg transform transition-all duration-700 hover:scale-105 hover:shadow-sage border-2 border-sage-100 hover:border-sage-300 group" 
                 data-aos="flip-up" 
                 data-aos-delay="100">
                <div class="w-20 h-20 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-700 group-hover:rotate-12 group-hover:scale-110 animate-float">
                    <i class="fas fa-code text-white text-3xl animate-pulse-slow"></i>
                </div>
                <div class="text-5xl font-bold text-sage-700 mb-2 animate-count-up">
                    <?php 
                    $totalSkills = 0;
                    foreach ($keahlian as $skills) {
                        $totalSkills += count($skills);
                    }
                    echo $totalSkills;
                    ?>
                </div>
                <p class="text-gray-600 font-medium text-lg">Total Keahlian</p>
            </div>
            
            <!-- Expert Level -->
            <div class="text-center p-8 bg-gradient-to-br from-purple-50 to-white rounded-2xl shadow-lg transform transition-all duration-700 hover:scale-105 hover:shadow-sage border-2 border-purple-100 hover:border-purple-300 group" 
                 data-aos="flip-up" 
                 data-aos-delay="250">
                <div class="w-20 h-20 bg-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-700 group-hover:rotate-12 group-hover:scale-110 animate-float-delay">
                    <i class="fas fa-star text-white text-3xl animate-pulse-slow"></i>
                </div>
                <div class="text-5xl font-bold text-purple-700 mb-2 animate-count-up">
                    <?php 
                    $expertCount = 0;
                    foreach ($keahlian as $skills) {
                        foreach ($skills as $skill) {
                            if ($skill['tingkat'] == 'expert') $expertCount++;
                        }
                    }
                    echo $expertCount;
                    ?>
                </div>
                <p class="text-gray-600 font-medium text-lg">Expert Level</p>
            </div>
            
            <!-- Advanced Level -->
            <div class="text-center p-8 bg-gradient-to-br from-green-50 to-white rounded-2xl shadow-lg transform transition-all duration-700 hover:scale-105 hover:shadow-sage border-2 border-green-100 hover:border-green-300 group" 
                 data-aos="flip-up" 
                 data-aos-delay="400">
                <div class="w-20 h-20 bg-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-700 group-hover:rotate-12 group-hover:scale-110 animate-float-delay-2">
                    <i class="fas fa-trophy text-white text-3xl animate-pulse-slow"></i>
                </div>
                <div class="text-5xl font-bold text-green-700 mb-2 animate-count-up">
                    <?php 
                    $mahirCount = 0;
                    foreach ($keahlian as $skills) {
                        foreach ($skills as $skill) {
                            if ($skill['tingkat'] == 'mahir') $mahirCount++;
                        }
                    }
                    echo $mahirCount;
                    ?>
                </div>
                <p class="text-gray-600 font-medium text-lg">Mahir</p>
            </div>
            
            <!-- Categories -->
            <div class="text-center p-8 bg-gradient-to-br from-sage-50 to-white rounded-2xl shadow-lg transform transition-all duration-700 hover:scale-105 hover:shadow-sage border-2 border-sage-100 hover:border-sage-300 group" 
                 data-aos="flip-up" 
                 data-aos-delay="550">
                <div class="w-20 h-20 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-700 group-hover:rotate-12 group-hover:scale-110 animate-float">
                    <i class="fas fa-layer-group text-white text-3xl animate-pulse-slow"></i>
                </div>
                <div class="text-5xl font-bold text-sage-700 mb-2 animate-count-up">
                    <?= count($keahlian) ?>
                </div>
                <p class="text-gray-600 font-medium text-lg">Kategori</p>
            </div>
        </div>
        
        <!-- Skill Distribution Chart -->
        <div class="mt-8 p-6 bg-gradient-to-br from-sage-50 to-white rounded-2xl border-2 border-sage-100">
            <h3 class="text-xl font-semibold text-slate-800 mb-4 text-center">Distribusi Tingkat Keahlian</h3>
            <div class="space-y-4">
                <?php
                $levels = ['expert' => 0, 'mahir' => 0, 'menengah' => 0, 'pemula' => 0];
                foreach ($keahlian as $skills) {
                    foreach ($skills as $skill) {
                        $levels[$skill['tingkat']]++;
                    }
                }
                
                $levelNames = [
                    'expert' => 'Expert',
                    'mahir' => 'Mahir',
                    'menengah' => 'Menengah',
                    'pemula' => 'Pemula'
                ];
                
                $levelColors = [
                    'expert' => 'from-purple-500 to-purple-700',
                    'mahir' => 'from-green-500 to-green-700',
                    'menengah' => 'from-blue-500 to-blue-700',
                    'pemula' => 'from-gray-500 to-gray-700'
                ];
                
                foreach ($levels as $level => $count):
                    if ($count > 0):
                        $percentage = ($count / $totalSkills) * 100;
                ?>
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="font-semibold text-gray-700"><?= $levelNames[$level] ?></span>
                            <span class="text-gray-600 font-medium"><?= $count ?> (<?= number_format($percentage, 1) ?>%)</span>
                        </div>
                        <div class="h-4 bg-gray-200 rounded-full overflow-hidden shadow-inner">
                            <div class="h-full bg-gradient-to-r <?= $levelColors[$level] ?> transition-all duration-1000 shadow-md" 
                                 style="width: 0%" 
                                 data-width="<?= $percentage ?>"></div>
                        </div>
                    </div>
                <?php
                    endif;
                endforeach;
                ?>
            </div>
        </div>
    </div>
</section>

<!-- Tech Stack Showcase -->
<section class="container mx-auto px-4 md:px-8 py-12 mb-12">
    <div class="glass-card rounded-3xl p-8 md:p-12 shadow-xl" data-aos="fade-up">
        <h2 class="text-3xl font-bold text-slate-800 text-center mb-2">Tech Stack Favorit</h2>
        <div class="w-20 h-1 bg-sage-600 mx-auto mb-8 rounded-full animate-expand"></div>
        
        <div class="flex flex-wrap justify-center gap-4">
            <?php
            $allSkills = [];
            foreach ($keahlian as $skills) {
                $allSkills = array_merge($allSkills, $skills);
            }
            
            // Sort by percentage
            usort($allSkills, function($a, $b) {
                return $b['persentase'] - $a['persentase'];
            });
            
            // Take top 8
            $topSkills = array_slice($allSkills, 0, 8);
            
            foreach ($topSkills as $index => $skill):
            ?>
                <div class="bg-white border-2 border-sage-200 rounded-xl px-6 py-4 hover:border-sage-600 hover:shadow-sage transition-all duration-300 cursor-pointer transform hover:scale-110" 
                     data-aos="zoom-in" 
                     data-aos-delay="<?= $index * 50 ?>">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-sage-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-md">
                            <?= substr($skill['nama_skill'], 0, 1) ?>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800"><?= esc($skill['nama_skill']) ?></p>
                            <p class="text-sm text-sage-700 font-medium"><?= esc($skill['persentase']) ?>%</p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Navigation Links -->
<section class="container mx-auto px-4 md:px-8 py-12 mb-12">
    <div class="flex flex-wrap justify-center gap-4" data-aos="fade-up" data-aos-duration="1000">
        <a href="<?= base_url('/pengalaman') ?>" 
           class="group relative overflow-hidden bg-white text-gray-700 px-8 py-4 rounded-xl hover:shadow-2xl transition-all duration-500 border-2 border-gray-200 transform hover:-translate-y-2 hover:border-sage-600 font-semibold">
            <span class="relative z-10 flex items-center">
                <i class="fas fa-arrow-left mr-2 transition-transform duration-500 group-hover:-translate-x-2"></i>
                Lihat Pengalaman
            </span>
            <div class="absolute inset-0 bg-sage-50 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
        </a>
        <a href="<?= base_url('/portofolio') ?>" 
           class="group relative overflow-hidden bg-sage-600 text-white px-8 py-4 rounded-xl hover:shadow-sage-glow transition-all duration-500 transform hover:-translate-y-2 hover:bg-sage-700 font-semibold">
            <span class="relative z-10 flex items-center">
                Lihat Portofolio 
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
    .bg-sage-600 { background-color: var(--sage-600); }
    .bg-sage-700 { background-color: var(--sage-700); }
    
    .text-sage-700 { color: var(--sage-700); }
    
    .border-sage-100 { border-color: var(--sage-100); }
    .border-sage-200 { border-color: var(--sage-200); }
    .border-sage-300 { border-color: var(--sage-300); }
    .border-sage-600 { border-color: var(--sage-600); }
    
    .hover\:bg-sage-50:hover { background-color: var(--sage-50); }
    .hover\:bg-sage-700:hover { background-color: var(--sage-700); }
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
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(74, 97, 73, 0.1);
    }

    /* Progress Bar */
    .progress-bar {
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
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.9; transform: scale(1.05); }
    }

    .animate-pulse-slow {
        animation: pulseSlow 3s ease-in-out infinite;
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

<script>
    // Animate distribution bars
    setTimeout(() => {
        document.querySelectorAll('[data-width]').forEach(bar => {
            bar.style.width = bar.dataset.width + '%';
        });
    }, 500);
</script>

<?= view('layouts/footer') ?>