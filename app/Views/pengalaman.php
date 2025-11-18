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
        <h1 class="text-4xl md:text-5xl font-bold text-slate-800 mb-4 animate-fade-in">Pengalaman Organisasi</h1>
        <div class="w-24 h-1 bg-sage-600 mx-auto mb-4 rounded-full animate-expand"></div>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto animate-fade-in-delay">
            Berbagai kegiatan dan posisi yang telah saya jalani dalam organisasi
        </p>
    </div>
</section>

<!-- Filter Tabs -->
<section class="container mx-auto px-4 md:px-8 mb-8">
    <div class="flex justify-center" data-aos="fade-up">
        <div class="glass-card rounded-2xl p-2 inline-flex flex-wrap gap-2 shadow-lg">
            <button class="filter-btn active px-6 py-3 rounded-xl transition-all duration-500 font-medium transform hover:scale-105" data-filter="all">
                <i class="fas fa-th-large mr-2"></i>Semua
            </button>
            <?php
            $types = array_unique(array_column($pengalaman, 'tipe'));
            foreach ($types as $type):
            ?>
                <button class="filter-btn px-6 py-3 rounded-xl transition-all duration-500 font-medium transform hover:scale-105" data-filter="<?= esc($type) ?>">
                    <i class="fas fa-<?= $type == 'organisasi' ? 'users' : ($type == 'proyek' ? 'project-diagram' : ($type == 'pekerjaan' ? 'briefcase' : ($type == 'magang' ? 'user-graduate' : 'circle'))) ?> mr-2"></i><?= ucfirst(esc($type)) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Experience Cards Grid -->
<section class="container mx-auto px-4 md:px-8 py-12">
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($pengalaman as $index => $exp): ?>
            <div class="experience-card glass-card rounded-2xl p-6 transform transition-all duration-700 hover:scale-105 hover:shadow-sage group" 
                 data-type="<?= esc($exp['tipe']) ?>"
                 data-aos="fade-up" 
                 data-aos-delay="<?= ($index % 3) * 150 ?>">
                
                <!-- Card Header -->
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-shrink-0 w-14 h-14 bg-sage-600 rounded-xl flex items-center justify-center text-white shadow-lg transform transition-all duration-500 group-hover:rotate-12 group-hover:scale-110 animate-float">
                        <i class="fas fa-<?= $exp['tipe'] == 'organisasi' ? 'users' : ($exp['tipe'] == 'proyek' ? 'project-diagram' : ($exp['tipe'] == 'pekerjaan' ? 'briefcase' : ($exp['tipe'] == 'magang' ? 'user-graduate' : 'circle'))) ?> text-xl"></i>
                    </div>
                    <span class="text-xs bg-sage-600 text-white px-4 py-2 rounded-full uppercase tracking-wider font-semibold shadow-md transform transition-all duration-300 hover:scale-110 hover:bg-sage-700">
                        <?= esc($exp['tipe']) ?>
                    </span>
                </div>
                
                <!-- Title -->
                <h3 class="text-xl font-bold text-slate-800 mb-3 line-clamp-2 transition-colors duration-300 group-hover:text-sage-700">
                    <?= esc($exp['judul']) ?>
                </h3>
                
                <!-- Organization & Location -->
                <div class="space-y-2 mb-4">
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-building mr-2 text-sage-600 w-5"></i>
                        <span class="font-medium"><?= esc($exp['organisasi']) ?></span>
                    </div>
                    
                    <?php if (!empty($exp['lokasi'])): ?>
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-map-marker-alt mr-2 text-sage-600 w-5"></i>
                            <span><?= esc($exp['lokasi']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Period -->
                <div class="flex items-center mb-4">
                    <div class="flex items-center bg-gradient-to-r from-sage-50 to-sage-100 text-sage-700 px-4 py-2 rounded-xl border border-sage-200 w-full">
                        <i class="far fa-calendar mr-2"></i>
                        <span class="font-semibold text-sm">
                            <?= esc($exp['tahun_mulai']) ?> - 
                            <?php if ($exp['masih_berlangsung']): ?>
                                <span class="text-green-600 font-bold">Sekarang</span>
                                <span class="ml-2 inline-flex items-center text-xs bg-green-500 text-white px-2 py-1 rounded-full">
                                    <i class="fas fa-circle mr-1 text-xs animate-pulse"></i>Aktif
                                </span>
                            <?php else: ?>
                                <?= esc($exp['tahun_selesai']) ?>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="border-t border-sage-100 pt-4">
                    <p class="text-gray-700 text-sm leading-relaxed line-clamp-3">
                        <?= esc($exp['deskripsi']) ?>
                    </p>
                </div>
                
                <!-- Read More Button -->
                <button onclick='showDetail(<?= json_encode($exp) ?>)' class="mt-4 text-sage-700 hover:text-sage-800 font-semibold text-sm transition-all duration-300 flex items-center group-hover:translate-x-2">
                    Baca Selengkapnya 
                    <i class="fas fa-arrow-right ml-2 transition-transform duration-300"></i>
                </button>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- No Results Message -->
    <div id="no-results" class="hidden text-center py-12 animate-fade-in">
        <div class="glass-card rounded-3xl p-12">
            <i class="fas fa-search text-6xl text-gray-300 mb-4 animate-pulse"></i>
            <p class="text-xl text-gray-600 font-medium">Tidak ada pengalaman yang sesuai dengan filter</p>
        </div>
    </div>
</section>

<!-- Experience Stats -->
<section class="container mx-auto px-4 md:px-8 py-12 mb-12">
    <div class="glass-card rounded-3xl p-8 md:p-12 shadow-xl animate-fade-in" data-aos="zoom-in" data-aos-duration="1000">
        <h2 class="text-3xl font-bold text-slate-800 text-center mb-2">Statistik Pengalaman</h2>
        <div class="w-20 h-1 bg-sage-600 mx-auto mb-8 rounded-full animate-expand"></div>
        
        <div class="grid md:grid-cols-4 gap-6">
            <!-- Total Experience -->
            <div class="text-center p-8 bg-gradient-to-br from-sage-50 to-white rounded-2xl shadow-lg transform transition-all duration-700 hover:scale-105 hover:shadow-sage border-2 border-sage-100 hover:border-sage-300 group" 
                 data-aos="flip-up" 
                 data-aos-delay="100">
                <div class="w-16 h-16 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-700 group-hover:rotate-12 group-hover:scale-110 animate-float">
                    <i class="fas fa-briefcase text-white text-2xl animate-pulse-slow"></i>
                </div>
                <div class="text-5xl font-bold text-sage-700 mb-2 animate-count-up">
                    <?= count($pengalaman) ?>
                </div>
                <p class="text-gray-600 font-medium text-sm">Total Pengalaman</p>
            </div>
            
            <!-- Organization Experience -->
            <div class="text-center p-8 bg-gradient-to-br from-sage-50 to-white rounded-2xl shadow-lg transform transition-all duration-700 hover:scale-105 hover:shadow-sage border-2 border-sage-100 hover:border-sage-300 group" 
                 data-aos="flip-up" 
                 data-aos-delay="250">
                <div class="w-16 h-16 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-700 group-hover:rotate-12 group-hover:scale-110 animate-float-delay">
                    <i class="fas fa-users text-white text-2xl animate-pulse-slow"></i>
                </div>
                <div class="text-5xl font-bold text-sage-700 mb-2 animate-count-up">
                    <?= count(array_filter($pengalaman, function($exp) { return $exp['tipe'] == 'organisasi'; })) ?>
                </div>
                <p class="text-gray-600 font-medium text-sm">Organisasi</p>
            </div>
            
            <!-- Active Positions -->
            <div class="text-center p-8 bg-gradient-to-br from-sage-50 to-white rounded-2xl shadow-lg transform transition-all duration-700 hover:scale-105 hover:shadow-sage border-2 border-sage-100 hover:border-sage-300 group" 
                 data-aos="flip-up" 
                 data-aos-delay="400">
                <div class="w-16 h-16 bg-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-700 group-hover:rotate-12 group-hover:scale-110 animate-float-delay-2">
                    <i class="fas fa-check-circle text-white text-2xl animate-pulse-slow"></i>
                </div>
                <div class="text-5xl font-bold text-green-600 mb-2 animate-count-up">
                    <?= count(array_filter($pengalaman, function($exp) { return $exp['masih_berlangsung']; })) ?>
                </div>
                <p class="text-gray-600 font-medium text-sm">Posisi Aktif</p>
            </div>
            
            <!-- Years of Experience -->
            <div class="text-center p-8 bg-gradient-to-br from-sage-50 to-white rounded-2xl shadow-lg transform transition-all duration-700 hover:scale-105 hover:shadow-sage border-2 border-sage-100 hover:border-sage-300 group" 
                 data-aos="flip-up" 
                 data-aos-delay="550">
                <div class="w-16 h-16 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-700 group-hover:rotate-12 group-hover:scale-110 animate-float">
                    <i class="fas fa-clock text-white text-2xl animate-pulse-slow"></i>
                </div>
                <div class="text-5xl font-bold text-sage-700 mb-2 animate-count-up">
                    <?php
                    $years = [];
                    foreach ($pengalaman as $exp) {
                        if (!empty($exp['tahun_mulai'])) {
                            $years[] = $exp['tahun_mulai'];
                        }
                        if (!empty($exp['tahun_selesai'])) {
                            $years[] = $exp['tahun_selesai'];
                        }
                    }
                    $minYear = !empty($years) ? min($years) : date('Y');
                    echo (date('Y') - $minYear);
                    ?>+
                </div>
                <p class="text-gray-600 font-medium text-sm">Tahun Pengalaman</p>
            </div>
        </div>
    </div>
</section>

<!-- Navigation Links -->
<section class="container mx-auto px-4 md:px-8 py-12 mb-12">
    <div class="flex flex-wrap justify-center gap-4" data-aos="fade-up" data-aos-duration="1000">
        <a href="<?= base_url('/pendidikan') ?>" 
           class="group relative overflow-hidden bg-white text-gray-700 px-8 py-4 rounded-xl hover:shadow-2xl transition-all duration-500 border-2 border-gray-200 transform hover:-translate-y-2 hover:border-sage-600 font-semibold animate-slide-in-left">
            <span class="relative z-10 flex items-center">
                <i class="fas fa-arrow-left mr-2 transition-transform duration-500 group-hover:-translate-x-2"></i>
                Lihat Pendidikan
            </span>
            <div class="absolute inset-0 bg-sage-50 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
        </a>
        <a href="<?= base_url('/keahlian') ?>" 
           class="group relative overflow-hidden bg-sage-600 text-white px-8 py-4 rounded-xl hover:shadow-sage-glow transition-all duration-500 transform hover:-translate-y-2 hover:bg-sage-700 font-semibold animate-slide-in-right">
            <span class="relative z-10 flex items-center">
                Lihat Keahlian 
                <i class="fas fa-arrow-right ml-2 transition-transform duration-500 group-hover:translate-x-2"></i>
            </span>
            <div class="absolute inset-0 bg-sage-700 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
        </a>
    </div>
</section>

<!-- Modal for Detail -->
<div id="detail-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4 backdrop-blur-sm animate-fade-in">
    <div class="glass-card rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto p-8 transform transition-all duration-500 scale-95 modal-content" onclick="event.stopPropagation()">
        <div class="flex justify-between items-start mb-6">
            <h3 id="modal-title" class="text-2xl font-bold text-slate-800"></h3>
            <button onclick="closeDetail()" class="text-gray-500 hover:text-sage-700 transform transition-all duration-300 hover:rotate-90 hover:scale-110">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        <div id="modal-content" class="space-y-4"></div>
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
    
    .text-sage-600 { color: var(--sage-600); }
    .text-sage-700 { color: var(--sage-700); }
    .text-sage-800 { color: var(--sage-800); }
    
    .border-sage-100 { border-color: var(--sage-100); }
    .border-sage-200 { border-color: var(--sage-200); }
    .border-sage-300 { border-color: var(--sage-300); }
    .border-sage-600 { border-color: var(--sage-600); }
    
    .hover\:bg-sage-700:hover { background-color: var(--sage-700); }
    .hover\:text-sage-700:hover { color: var(--sage-700); }
    .hover\:text-sage-800:hover { color: var(--sage-800); }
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
        50% { transform: translateY(-8px); }
    }
    
    @keyframes float-delay {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-8px); }
    }
    
    @keyframes float-delay-2 {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-8px); }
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

    @keyframes fadeInStagger {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-fade-in-stagger {
        animation: fadeInStagger 0.8s ease-out;
    }

    /* Slide Animations */
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(30px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-slide-in-left {
        animation: slideInLeft 0.6s ease-out;
    }

    .animate-slide-in-right {
        animation: slideInRight 0.6s ease-out;
    }

    .animate-slide-in-up {
        animation: slideInUp 0.8s ease-out;
    }

    .delay-100 {
        animation-delay: 0.1s;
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

    /* Bounce Slow */
    @keyframes bounceSlow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }

    .animate-bounce-slow {
        animation: bounceSlow 2s ease-in-out infinite;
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
    #detail-modal.flex .modal-content {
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

    /* Filter Button Styles */
    .filter-btn {
        color: #374151;
        background: white;
        border: 2px solid transparent;
        font-weight: 600;
    }

    .filter-btn:hover {
        background: var(--sage-50);
        border-color: var(--sage-200);
    }

    .filter-btn.active {
        background: var(--sage-600);
        color: white;
        box-shadow: 0 4px 15px rgba(74, 97, 73, 0.3);
        border-color: var(--sage-600);
    }

    /* Card filter animation */
    .experience-card {
        opacity: 1;
        transform: translateY(0);
        transition: opacity 0.3s ease, transform 0.3s ease;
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
    // Filter functionality
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Update active state
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('active');
            });
            this.classList.add('active');
            
            // Filter cards
            const filter = this.dataset.filter;
            const cards = document.querySelectorAll('.experience-card');
            let visibleCount = 0;
            
            cards.forEach((card, index) => {
                if (filter === 'all' || card.dataset.type === filter) {
                    card.style.display = 'block';
                    // Add stagger animation
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, index * 50);
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Show/hide no results message
            document.getElementById('no-results').classList.toggle('hidden', visibleCount > 0);
        });
    });
    
    // Modal functions
    function showDetail(exp) {
        const modal = document.getElementById('detail-modal');
        const title = document.getElementById('modal-title');
        const content = document.getElementById('modal-content');
        
        title.textContent = exp.judul;
        content.innerHTML = `
            <div class="space-y-4">
                <div class="flex items-center space-x-4 animate-slide-in-left">
                    <div class="flex-shrink-0 w-16 h-16 bg-sage-600 rounded-xl flex items-center justify-center text-white text-2xl shadow-lg animate-float">
                        <i class="fas fa-${exp.tipe == 'organisasi' ? 'users' : (exp.tipe == 'proyek' ? 'project-diagram' : (exp.tipe == 'pekerjaan' ? 'briefcase' : (exp.tipe == 'magang' ? 'user-graduate' : 'circle')))}"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Organisasi</p>
                        <p class="font-semibold text-gray-800 text-lg">${exp.organisasi}</p>
                    </div>
                </div>
                
                ${exp.lokasi ? `
                <div class="flex items-center text-gray-700 animate-slide-in-left delay-100">
                    <i class="fas fa-map-marker-alt mr-3 text-sage-600"></i>
                    <span>${exp.lokasi}</span>
                </div>
                ` : ''}
                
                <div class="flex items-center text-gray-700 animate-slide-in-right">
                    <i class="far fa-calendar mr-3 text-sage-600"></i>
                    <span class="font-semibold">${exp.tahun_mulai} - ${exp.masih_berlangsung ? '<span class="text-green-600 font-bold">Sekarang</span>' : exp.tahun_selesai}</span>
                </div>
                
                <div class="pt-4 border-t border-sage-100 animate-fade-in">
                    <h4 class="font-semibold text-gray-800 mb-3 text-lg">Deskripsi:</h4>
                    <p class="text-gray-700 leading-relaxed">${exp.deskripsi}</p>
                </div>
            </div>
        `;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    
    function closeDetail() {
        const modal = document.getElementById('detail-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    
    // Close modal when clicking outside
    document.getElementById('detail-modal').addEventListener('click', closeDetail);
</script>

<?= view('layouts/footer') ?>