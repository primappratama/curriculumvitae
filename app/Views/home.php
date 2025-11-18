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

<!-- Hero Section -->
<section class="container mx-auto px-4 md:px-8 py-12 md:py-16">
    <div class="glass-card rounded-3xl p-8 md:p-12 shadow-xl" data-aos="fade-up" data-aos-duration="1000">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <!-- Profile Image -->
            <div class="flex justify-center" data-aos="zoom-in" data-aos-delay="200">
                <div class="relative group">
                    <div class="absolute inset-0 bg-gradient-to-br from-sage-600 to-sage-800 rounded-full blur-3xl opacity-20 group-hover:opacity-30 transition-opacity duration-500 animate-pulse-slow"></div>
                    <div class="relative w-64 h-64 md:w-80 md:h-80 rounded-full overflow-hidden border-4 border-sage-200 shadow-2xl transform transition-all duration-500 group-hover:scale-105 group-hover:rotate-3">
                        <?php if (!empty($biodata['foto_profil'])): ?>
                            <img src="<?= esc($biodata['foto_profil']) ?>" alt="<?= esc($biodata['nama_lengkap']) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <!-- Placeholder Avatar -->
                            <div class="w-full h-full bg-gradient-to-br from-sage-100 to-sage-200 flex items-center justify-center">
                                <svg class="w-32 h-32 text-sage-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Profile Info -->
            <div data-aos="fade-left" data-aos-delay="300">
                <h1 class="text-4xl md:text-5xl font-bold mb-4 text-slate-800 animate-fade-in">
                    <?= esc($biodata['nama_lengkap']) ?>
                </h1>
                <div class="w-20 h-1 bg-sage-600 mb-4 rounded-full animate-expand"></div>
                <p class="text-xl text-sage-700 mb-6 font-medium animate-fade-in-delay">
                    Mahasiswa Teknik Informatika | Web Developer | UI/UX Designer
                </p>
                
                <!-- Contact Info -->
                <div class="space-y-3 mb-8">
                    <?php if (!empty($biodata['email'])): ?>
                    <div class="flex items-center space-x-3 text-sage-700 hover:text-sage-900 transition-all duration-300 group transform hover:translate-x-2">
                        <div class="w-10 h-10 rounded-xl bg-sage-50 group-hover:bg-sage-100 flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:rotate-6">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <a href="mailto:<?= esc($biodata['email']) ?>" class="hover:underline font-medium">
                            <?= esc($biodata['email']) ?>
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($biodata['telepon'])): ?>
                    <div class="flex items-center space-x-3 text-sage-700 hover:text-sage-900 transition-all duration-300 group transform hover:translate-x-2">
                        <div class="w-10 h-10 rounded-xl bg-sage-50 group-hover:bg-sage-100 flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:rotate-6">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <a href="tel:<?= esc($biodata['telepon']) ?>" class="font-medium">
                            <?= esc($biodata['telepon']) ?>
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($biodata['alamat'])): ?>
                    <div class="flex items-start space-x-3 text-sage-700">
                        <div class="w-10 h-10 rounded-xl bg-sage-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <span class="font-medium"><?= esc($biodata['alamat']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Social Links -->
                <div class="flex flex-wrap gap-3">
                    <?php if (!empty($biodata['linkedin'])): ?>
                    <a href="<?= esc($biodata['linkedin']) ?>" target="_blank" class="bg-sage-600 text-white px-6 py-3 rounded-xl hover:shadow-sage-glow hover:bg-sage-700 transition-all duration-300 flex items-center space-x-2 transform hover:-translate-y-1 font-semibold">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                        </svg>
                        <span>LinkedIn</span>
                    </a>
                    <?php endif; ?>
                    
                    <?php if (!empty($biodata['github'])): ?>
                    <a href="<?= esc($biodata['github']) ?>" target="_blank" class="bg-slate-800 text-white px-6 py-3 rounded-xl hover:shadow-lg transition-all duration-300 flex items-center space-x-2 hover:bg-slate-900 transform hover:-translate-y-1 font-semibold">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                        <span>GitHub</span>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="container mx-auto px-4 md:px-8 py-12">
    <div class="glass-card rounded-3xl p-8 md:p-12 shadow-xl" data-aos="fade-up">
        <h2 class="text-3xl md:text-4xl font-bold mb-2 text-slate-800 text-center">Tentang Saya</h2>
        <div class="w-20 h-1 bg-sage-600 mx-auto mb-6 rounded-full animate-expand"></div>
        <p class="text-lg text-gray-700 leading-relaxed text-center max-w-4xl mx-auto">
            <?= nl2br(esc($biodata['tentang_saya'])) ?>
        </p>
    </div>
</section>

<!-- Quick Stats -->
<section class="container mx-auto px-4 md:px-8 py-12">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <!-- Education Count -->
        <div class="glass-card rounded-2xl p-6 text-center transform transition-all duration-700 hover:scale-105 hover:shadow-sage" data-aos="flip-left" data-aos-delay="100">
            <div class="w-16 h-16 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-500 hover:rotate-12 hover:scale-110 animate-float">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M12 14l9-5-9-5-9 5 9 5z"></path>
                    <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path>
                </svg>
            </div>
            <div class="text-4xl md:text-5xl font-bold text-sage-700 mb-2 animate-count-up">
                <?= isset($pendidikan) ? count($pendidikan) : 0 ?>
            </div>
            <p class="text-gray-600 font-medium">Pendidikan</p>
        </div>
        
        <!-- Experience Count -->
        <div class="glass-card rounded-2xl p-6 text-center transform transition-all duration-700 hover:scale-105 hover:shadow-sage" data-aos="flip-left" data-aos-delay="200">
            <div class="w-16 h-16 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-500 hover:rotate-12 hover:scale-110 animate-float-delay">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div class="text-4xl md:text-5xl font-bold text-sage-700 mb-2 animate-count-up">
                <?= isset($pengalaman) ? count($pengalaman) : 0 ?>
            </div>
            <p class="text-gray-600 font-medium">Pengalaman</p>
        </div>
        
        <!-- Skills Count -->
        <div class="glass-card rounded-2xl p-6 text-center transform transition-all duration-700 hover:scale-105 hover:shadow-sage" data-aos="flip-left" data-aos-delay="300">
            <div class="w-16 h-16 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-500 hover:rotate-12 hover:scale-110 animate-float-delay-2">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                </svg>
            </div>
            <div class="text-4xl md:text-5xl font-bold text-sage-700 mb-2 animate-count-up">
                <?php 
                $skillCount = 0;
                if (isset($keahlian)) {
                    foreach ($keahlian as $kategori => $skills) {
                        $skillCount += count($skills);
                    }
                }
                echo $skillCount;
                ?>
            </div>
            <p class="text-gray-600 font-medium">Keahlian</p>
        </div>
        
        <!-- Portfolio Count -->
        <div class="glass-card rounded-2xl p-6 text-center transform transition-all duration-700 hover:scale-105 hover:shadow-sage" data-aos="flip-left" data-aos-delay="400">
            <div class="w-16 h-16 bg-sage-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform transition-all duration-500 hover:rotate-12 hover:scale-110 animate-float">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
            </div>
            <div class="text-4xl md:text-5xl font-bold text-sage-700 mb-2 animate-count-up">
                <?= isset($portofolio) ? count($portofolio) : 0 ?>
            </div>
            <p class="text-gray-600 font-medium">Portofolio</p>
        </div>
    </div>
</section>

<!-- Skills Preview -->
<section class="container mx-auto px-4 md:px-8 py-12">
    <div class="glass-card rounded-3xl p-8 md:p-12 shadow-xl" data-aos="fade-up">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-slate-800">Keahlian Utama</h2>
                <div class="w-16 h-1 bg-sage-600 mt-2 rounded-full"></div>
            </div>
            <a href="<?= base_url('/keahlian') ?>" class="text-sage-700 hover:text-sage-900 transition-all duration-300 flex items-center space-x-2 group font-semibold">
                <span>Lihat Semua</span>
                <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
        
        <div class="grid md:grid-cols-2 gap-8">
            <?php 
            $count = 0;
            if (isset($keahlian)):
                foreach ($keahlian as $kategori => $skills): 
                    if ($count >= 2) break;
            ?>
                <div data-aos="fade-up" data-aos-delay="<?= $count * 100 ?>">
                    <h3 class="text-xl font-semibold text-slate-800 mb-4 flex items-center space-x-2">
                        <span class="w-2 h-2 bg-sage-600 rounded-full animate-pulse"></span>
                        <span><?= esc($kategori) ?></span>
                    </h3>
                    <div class="space-y-4">
                        <?php foreach (array_slice($skills, 0, 4) as $skill): ?>
                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-gray-700 font-medium"><?= esc($skill['nama_skill']) ?></span>
                                    <span class="text-sage-700 font-semibold"><?= esc($skill['persentase']) ?>%</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill" data-percentage="<?= esc($skill['persentase']) ?>" style="width: 0%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php 
                $count++;
                endforeach;
            else: ?>
                <div class="col-span-2 text-center py-8">
                    <p class="text-gray-500">Belum ada data keahlian</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Latest Experience -->
<section class="container mx-auto px-4 md:px-8 py-12">
    <div class="glass-card rounded-3xl p-8 md:p-12 shadow-xl" data-aos="fade-up">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-slate-800">Pengalaman Terkini</h2>
                <div class="w-16 h-1 bg-sage-600 mt-2 rounded-full"></div>
            </div>
            <a href="<?= base_url('/pengalaman') ?>" class="text-sage-700 hover:text-sage-900 transition-all duration-300 flex items-center space-x-2 group font-semibold">
                <span>Lihat Semua</span>
                <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
        
        <div class="space-y-6">
            <?php 
            if (isset($pengalaman) && !empty($pengalaman)):
                foreach (array_slice($pengalaman, -3) as $index => $exp): 
            ?>
                <div class="border-l-4 border-sage-600 pl-6 py-4 hover:bg-sage-50 rounded-xl transition-all duration-300 transform hover:translate-x-2" data-aos="fade-right" data-aos-delay="<?= $index * 100 ?>">
                    <div class="flex flex-wrap items-start justify-between mb-2">
                        <h3 class="text-xl font-semibold text-slate-800"><?= esc($exp['judul']) ?></h3>
                        <span class="bg-gradient-to-r from-sage-50 to-sage-100 text-sage-700 text-sm px-4 py-1 rounded-full font-medium border border-sage-200">
                            <?= esc($exp['tahun_mulai']) ?> - <?= $exp['masih_berlangsung'] ? 'Sekarang' : esc($exp['tahun_selesai']) ?>
                        </span>
                    </div>
                    <p class="text-sage-700 font-medium mb-2"><?= esc($exp['organisasi']) ?></p>
                    <p class="text-gray-600 leading-relaxed"><?= esc($exp['deskripsi']) ?></p>
                </div>
            <?php 
                endforeach;
            else: ?>
                <div class="text-center py-8">
                    <p class="text-gray-500">Belum ada data pengalaman</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="container mx-auto px-4 md:px-8 py-12 mb-12">
    <div class="glass-card rounded-3xl p-8 md:p-12 text-center shadow-xl" data-aos="zoom-in">
        <h2 class="text-3xl md:text-4xl font-bold mb-4 text-slate-800">Mari Berkolaborasi!</h2>
        <div class="w-24 h-1 bg-sage-600 mx-auto mb-6 rounded-full"></div>
        <p class="text-lg text-gray-700 mb-8 max-w-2xl mx-auto leading-relaxed">
            Tertarik untuk bekerja sama atau ingin tahu lebih lanjut tentang saya? Jangan ragu untuk menghubungi!
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="mailto:<?= esc($biodata['email']) ?>" class="group relative overflow-hidden bg-sage-600 text-white px-8 py-4 rounded-xl hover:shadow-sage-glow transition-all duration-500 text-lg flex items-center space-x-2 transform hover:-translate-y-2 hover:bg-sage-700 font-semibold">
                <span class="relative z-10 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Hubungi Saya
                </span>
                <div class="absolute inset-0 bg-sage-700 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
            </a>
            <a href="<?= base_url('/portofolio') ?>" class="group relative overflow-hidden bg-white text-gray-700 px-8 py-4 rounded-xl hover:shadow-2xl transition-all duration-500 text-lg border-2 border-gray-200 flex items-center space-x-2 transform hover:-translate-y-2 hover:border-sage-600 font-semibold">
                <span class="relative z-10 flex items-center">
                    <svg class="w-5 h-5 mr-2 transition-transform duration-500 group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Lihat Portofolio
                </span>
                <div class="absolute inset-0 bg-sage-50 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
            </a>
        </div>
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
    .bg-sage-200 { background-color: var(--sage-200); }
    .bg-sage-600 { background-color: var(--sage-600); }
    .bg-sage-700 { background-color: var(--sage-700); }
    .bg-sage-800 { background-color: var(--sage-800); }
    
    .text-sage-500 { color: var(--sage-500); }
    .text-sage-600 { color: var(--sage-600); }
    .text-sage-700 { color: var(--sage-700); }
    .text-sage-900 { color: var(--sage-900); }
    
    .border-sage-200 { border-color: var(--sage-200); }
    .border-sage-600 { border-color: var(--sage-600); }
    
    .hover\:bg-sage-50:hover { background-color: var(--sage-50); }
    .hover\:bg-sage-100:hover { background-color: var(--sage-100); }
    .hover\:bg-sage-700:hover { background-color: var(--sage-700); }
    .hover\:bg-sage-900:hover { background-color: var(--sage-900); }
    .hover\:text-sage-900:hover { color: var(--sage-900); }
    .hover\:border-sage-600:hover { border-color: var(--sage-600); }
    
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

    /* Progress Bar Styles */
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

    /* Count Up Animation */
    @keyframes countUp {
        from { opacity: 0; transform: scale(0.5); }
        to { opacity: 1; transform: scale(1); }
    }

    .animate-count-up {
        animation: countUp 0.8s ease-out;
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
    // Animate progress bars
    setTimeout(() => {
        document.querySelectorAll('.progress-fill').forEach(bar => {
            const percentage = bar.dataset.percentage;
            bar.style.width = percentage + '%';
        });
    }, 500);
</script>

<?= view('layouts/footer') ?>