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
        <h1 class="text-4xl md:text-5xl font-bold text-slate-800 mb-4 animate-fade-in">Portofolio & Proyek</h1>
        <div class="w-24 h-1 bg-sage-600 mx-auto mb-4 rounded-full animate-expand"></div>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto animate-fade-in-delay">
            Kumpulan project dan karya yang telah saya kerjakan
        </p>
    </div>
</section>

<!-- Portfolio Grid -->
<section class="container mx-auto px-4 md:px-8 py-12">
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($portofolio as $index => $project): ?>
            <div class="glass-card rounded-2xl overflow-hidden transform transition-all duration-700 hover:scale-105 hover:shadow-sage group" 
                 data-aos="fade-up" 
                 data-aos-delay="<?= ($index % 3) * 150 ?>">
                
                <!-- Project Image/Icon -->
                <div class="relative h-48 bg-gradient-to-br from-sage-600 to-sage-700 overflow-hidden">
                    <?php if (!empty($project['gambar'])): ?>
                        <img src="<?= esc($project['gambar']) ?>" 
                             alt="<?= esc($project['judul']) ?>" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-sage-900 bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-500"></div>
                    <?php else: ?>
                        <div class="absolute inset-0 flex items-center justify-center animate-float">
                            <i class="fas fa-project-diagram text-white text-6xl opacity-50"></i>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-br from-sage-600/50 to-sage-800/50"></div>
                    <?php endif; ?>
                    
                    <!-- Year Badge -->
                    <div class="absolute top-4 right-4 bg-white text-sage-700 px-4 py-2 rounded-full font-bold shadow-lg transform transition-all duration-300 hover:scale-110 animate-pulse-badge">
                        <?= esc($project['tahun']) ?>
                    </div>
                </div>
                
                <!-- Project Info -->
                <div class="p-6 bg-gradient-to-br from-white to-sage-50">
                    <h3 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-sage-700 transition-colors duration-300 line-clamp-2">
                        <?= esc($project['judul']) ?>
                    </h3>
                    
                    <p class="text-gray-600 mb-4 line-clamp-3 leading-relaxed">
                        <?= esc($project['deskripsi']) ?>
                    </p>
                    
                    <!-- Technologies -->
                    <?php if (!empty($project['teknologi'])): ?>
                        <div class="mb-4">
                            <p class="text-sm font-semibold text-gray-700 mb-2">Teknologi:</p>
                            <div class="flex flex-wrap gap-2">
                                <?php 
                                $techs = explode(',', $project['teknologi']);
                                foreach ($techs as $tech): 
                                ?>
                                    <span class="text-xs bg-gradient-to-r from-sage-50 to-sage-100 text-sage-700 px-3 py-1 rounded-full font-medium border border-sage-200 hover:scale-110 transition-transform duration-300">
                                        <?= trim(esc($tech)) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Action Buttons -->
                    <div class="flex gap-3 pt-4 border-t border-sage-100">
                        <?php if (!empty($project['url_demo'])): ?>
                            <a href="<?= esc($project['url_demo']) ?>" 
                               target="_blank"
                               class="flex-1 bg-sage-600 text-white px-4 py-2 rounded-xl text-center hover:shadow-sage-glow hover:bg-sage-700 transition-all text-sm font-semibold transform hover:-translate-y-1 duration-300">
                                <i class="fas fa-external-link-alt mr-2"></i>Demo
                            </a>
                        <?php endif; ?>
                        
                        <?php if (!empty($project['url_github'])): ?>
                            <a href="<?= esc($project['url_github']) ?>" 
                               target="_blank"
                               class="flex-1 bg-slate-800 text-white px-4 py-2 rounded-xl text-center hover:shadow-lg hover:bg-slate-900 transition-all text-sm font-semibold transform hover:-translate-y-1 duration-300">
                                <i class="fab fa-github mr-2"></i>Code
                            </a>
                        <?php endif; ?>
                        
                        <?php if (empty($project['url_demo']) && empty($project['url_github'])): ?>
                            <button onclick="showProjectDetail(<?= $index ?>)" 
                                    class="flex-1 bg-sage-600 text-white px-4 py-2 rounded-xl text-center hover:shadow-sage-glow hover:bg-sage-700 transition-all text-sm font-semibold transform hover:-translate-y-1 duration-300">
                                <i class="fas fa-info-circle mr-2"></i>Detail
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Portfolio Stats -->
<section class="container mx-auto px-4 md:px-8 py-12">
    <div class="glass-card rounded-3xl p-8 md:p-12 shadow-xl" data-aos="zoom-in" data-aos-duration="1000">
        <h2 class="text-3xl font-bold text-slate-800 text-center mb-2">Statistik Portofolio</h2>
        <div class="w-20 h-1 bg-sage-600 mx-auto mb-8 rounded-full animate-expand"></div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Total Projects -->
            <div class="text-center p-8 bg-gradient-to-br from-sage-50 to-white rounded-2xl shadow-lg transform transition-all duration-700 hover:scale-105 hover:shadow-sage border-2 border-sage-100 hover:border-sage-300 group" 
                 data-aos="flip-up" 
                 data-aos-delay="100">
                <div class="w-20 h-20 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-700 group-hover:rotate-12 group-hover:scale-110 animate-float">
                    <i class="fas fa-folder text-white text-3xl animate-pulse-slow"></i>
                </div>
                <div class="text-5xl font-bold text-sage-700 mb-2 animate-count-up">
                    <?= count($portofolio) ?>
                </div>
                <p class="text-gray-600 font-medium text-lg">Total Proyek</p>
            </div>
            
            <!-- Technologies Used -->
            <div class="text-center p-8 bg-gradient-to-br from-sage-50 to-white rounded-2xl shadow-lg transform transition-all duration-700 hover:scale-105 hover:shadow-sage border-2 border-sage-100 hover:border-sage-300 group" 
                 data-aos="flip-up" 
                 data-aos-delay="300">
                <div class="w-20 h-20 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-700 group-hover:rotate-12 group-hover:scale-110 animate-float-delay">
                    <i class="fas fa-code text-white text-3xl animate-pulse-slow"></i>
                </div>
                <div class="text-5xl font-bold text-sage-700 mb-2 animate-count-up">
                    <?php
                    $allTechs = [];
                    foreach ($portofolio as $project) {
                        if (!empty($project['teknologi'])) {
                            $techs = array_map('trim', explode(',', $project['teknologi']));
                            $allTechs = array_merge($allTechs, $techs);
                        }
                    }
                    $uniqueTechs = array_unique($allTechs);
                    echo count($uniqueTechs);
                    ?>
                </div>
                <p class="text-gray-600 font-medium text-lg">Teknologi Digunakan</p>
            </div>
            
            <!-- Latest Year -->
            <div class="text-center p-8 bg-gradient-to-br from-sage-50 to-white rounded-2xl shadow-lg transform transition-all duration-700 hover:scale-105 hover:shadow-sage border-2 border-sage-100 hover:border-sage-300 group" 
                 data-aos="flip-up" 
                 data-aos-delay="500">
                <div class="w-20 h-20 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-700 group-hover:rotate-12 group-hover:scale-110 animate-float-delay-2">
                    <i class="fas fa-calendar text-white text-3xl animate-pulse-slow"></i>
                </div>
                <div class="text-5xl font-bold text-sage-700 mb-2 animate-count-up">
                    <?php
                    $years = array_column($portofolio, 'tahun');
                    echo !empty($years) ? max($years) : date('Y');
                    ?>
                </div>
                <p class="text-gray-600 font-medium text-lg">Proyek Terbaru</p>
            </div>
        </div>
    </div>
</section>

<!-- Technology Cloud -->
<section class="container mx-auto px-4 md:px-8 py-12 mb-12">
    <div class="glass-card rounded-3xl p-8 md:p-12 shadow-xl" data-aos="fade-up">
        <h2 class="text-3xl font-bold text-slate-800 text-center mb-2">Teknologi yang Digunakan</h2>
        <div class="w-20 h-1 bg-sage-600 mx-auto mb-8 rounded-full animate-expand"></div>
        
        <div class="flex flex-wrap justify-center gap-3">
            <?php
            $techCount = [];
            foreach ($portofolio as $project) {
                if (!empty($project['teknologi'])) {
                    $techs = array_map('trim', explode(',', $project['teknologi']));
                    foreach ($techs as $tech) {
                        $techCount[$tech] = ($techCount[$tech] ?? 0) + 1;
                    }
                }
            }
            
            arsort($techCount);
            $index = 0;
            foreach ($techCount as $tech => $count):
            ?>
                <div class="bg-white border-2 border-sage-200 rounded-xl px-5 py-3 hover:border-sage-600 hover:shadow-sage transition-all cursor-pointer transform hover:scale-110 duration-300"
                     data-aos="zoom-in" 
                     data-aos-delay="<?= $index * 30 ?>">
                    <div class="flex items-center space-x-2">
                        <span class="font-semibold text-gray-800"><?= esc($tech) ?></span>
                        <span class="text-xs bg-sage-600 text-white rounded-full w-6 h-6 flex items-center justify-center font-bold">
                            <?= $count ?>
                        </span>
                    </div>
                </div>
            <?php 
                $index++;
            endforeach; 
            ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="container mx-auto px-4 md:px-8 py-12 mb-12">
    <div class="glass-card rounded-3xl p-8 md:p-12 text-center shadow-xl" data-aos="zoom-in">
        <h2 class="text-3xl md:text-4xl font-bold mb-4 text-slate-800">Tertarik dengan Pekerjaan Saya?</h2>
        <div class="w-24 h-1 bg-sage-600 mx-auto mb-6 rounded-full"></div>
        <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto leading-relaxed">
            Saya selalu terbuka untuk proyek baru dan kolaborasi yang menarik. Mari diskusikan ide Anda!
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="mailto:<?= esc($biodata['email']) ?>" 
               class="group relative overflow-hidden bg-sage-600 text-white px-8 py-4 rounded-xl hover:shadow-sage-glow transition-all duration-500 transform hover:-translate-y-2 hover:bg-sage-700 font-semibold text-lg">
                <span class="relative z-10 flex items-center">
                    <i class="fas fa-envelope mr-2"></i>Hubungi Saya
                </span>
                <div class="absolute inset-0 bg-sage-700 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
            </a>
            <a href="<?= base_url('/') ?>" 
               class="group relative overflow-hidden bg-white text-gray-700 px-8 py-4 rounded-xl hover:shadow-2xl transition-all duration-500 border-2 border-gray-200 transform hover:-translate-y-2 hover:border-sage-600 font-semibold text-lg">
                <span class="relative z-10 flex items-center">
                    <i class="fas fa-home mr-2 transition-transform duration-500 group-hover:rotate-12"></i>
                    Kembali ke Home
                </span>
                <div class="absolute inset-0 bg-sage-50 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
            </a>
        </div>
    </div>
</section>

<!-- Modal for Project Detail -->
<div id="project-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4 backdrop-blur-sm animate-fade-in">
    <div class="glass-card rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto p-8 transform transition-all duration-500 scale-95 modal-content" onclick="event.stopPropagation()">
        <div class="flex justify-between items-start mb-6">
            <h3 id="project-modal-title" class="text-2xl font-bold text-slate-800"></h3>
            <button onclick="closeProjectDetail()" class="text-gray-500 hover:text-sage-700 transform transition-all duration-300 hover:rotate-90 hover:scale-110">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        <div id="project-modal-content" class="space-y-4"></div>
    </div>
</div>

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
    .bg-sage-800 { background-color: var(--sage-800); }
    .bg-sage-900 { background-color: var(--sage-900); }
    
    .text-sage-600 { color: var(--sage-600); }
    .text-sage-700 { color: var(--sage-700); }
    
    .border-sage-100 { border-color: var(--sage-100); }
    .border-sage-200 { border-color: var(--sage-200); }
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
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(74, 97, 73, 0.1);
    }

    /* Line Clamp */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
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

    /* Fade In Animations */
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

    /* Expand Animation */
    @keyframes expand {
        from { width: 0; opacity: 0; }
        to { width: 6rem; opacity: 1; }
    }

    .animate-expand {
        animation: expand 1s ease-out 0.5s backwards;
    }

    /* Pulse Animations */
    @keyframes pulseSlow {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.9; transform: scale(1.05); }
    }

    .animate-pulse-slow {
        animation: pulseSlow 3s ease-in-out infinite;
    }

    @keyframes pulseBadge {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.95; }
    }

    .animate-pulse-badge {
        animation: pulseBadge 2s ease-in-out infinite;
    }

    /* Count Up Animation */
    @keyframes countUp {
        from { opacity: 0; transform: scale(0.5); }
        to { opacity: 1; transform: scale(1); }
    }

    .animate-count-up {
        animation: countUp 0.8s ease-out;
    }

    /* Modal Animation */
    #project-modal.flex .modal-content {
        animation: modalSlideIn 0.3s ease-out;
        transform: scale(1);
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: scale(0.9) translateY(-20px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    /* Smooth transitions */
    * {
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* Smooth scroll */
    html {
        scroll-behavior: smooth;
    }
</style>

<script>
    const projectData = <?= json_encode($portofolio) ?>;
    
    function showProjectDetail(index) {
        const project = projectData[index];
        const modal = document.getElementById('project-modal');
        const title = document.getElementById('project-modal-title');
        const content = document.getElementById('project-modal-content');
        
        title.textContent = project.judul;
        
        const techs = project.teknologi ? project.teknologi.split(',').map(t => t.trim()) : [];
        const techBadges = techs.map(tech => 
            `<span class="text-xs bg-gradient-to-r from-sage-50 to-sage-100 text-sage-700 px-3 py-1 rounded-full font-medium border border-sage-200">${tech}</span>`
        ).join('');
        
        content.innerHTML = `
            <div class="space-y-6">
                ${project.gambar ? `
                <div class="rounded-xl overflow-hidden animate-fade-in">
                    <img src="${project.gambar}" alt="${project.judul}" class="w-full h-64 object-cover">
                </div>
                ` : ''}
                
                <div class="flex items-center space-x-4 animate-slide-in-left">
                    <div class="flex-shrink-0 w-16 h-16 bg-sage-600 rounded-xl flex items-center justify-center text-white text-2xl shadow-lg animate-float">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Tahun Pembuatan</p>
                        <p class="font-semibold text-gray-800 text-xl">${project.tahun}</p>
                    </div>
                </div>
                
                <div class="animate-fade-in">
                    <h4 class="font-semibold text-gray-800 mb-2">Deskripsi:</h4>
                    <p class="text-gray-700 leading-relaxed">${project.deskripsi}</p>
                </div>
                
                ${techs.length > 0 ? `
                <div class="animate-fade-in">
                    <h4 class="font-semibold text-gray-800 mb-3">Teknologi yang Digunakan:</h4>
                    <div class="flex flex-wrap gap-2">
                        ${techBadges}
                    </div>
                </div>
                ` : ''}
                
                ${(project.url_demo || project.url_github) ? `
                <div class="flex gap-3 pt-4 border-t border-sage-100">
                    ${project.url_demo ? `
                    <a href="${project.url_demo}" target="_blank" 
                    class="flex-1 bg-sage-600 text-white px-6 py-3 rounded-xl text-center hover:shadow-sage-glow hover:bg-sage-700 transition-all font-semibold">
                        <i class="fas fa-external-link-alt mr-2"></i>Lihat Demo
                    </a>
                    ` : ''}
                    ${project.url_github ? `
                    <a href="${project.url_github}" target="_blank" 
                    class="flex-1 bg-slate-800 text-white px-6 py-3 rounded-xl text-center hover:shadow-lg hover:bg-slate-900 transition-all font-semibold">
                        <i class="fab fa-github mr-2"></i>Lihat Code
                    </a>
                    ` : ''}
                </div>
                ` : ''}
            </div>
        `;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    
    function closeProjectDetail() {
        const modal = document.getElementById('project-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    
    // Close modal when clicking outside
    document.getElementById('project-modal').addEventListener('click', closeProjectDetail);
</script>

<?= view('layouts/footer') ?>