<!-- ==========================================================================
     JACOS 2026 NATIVE TRILINGUAL ENGINE (EN / ID / AR) + IBM PLEX SANS ARABIC
     ========================================================================== -->
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* Aktifkan Font IBM Plex Sans Arabic secara menyeluruh saat Bahasa Arab dipilih */
    html[lang="ar"] body,
    html[lang="ar"] h1,
    html[lang="ar"] h2,
    html[lang="ar"] h3,
    html[lang="ar"] h4,
    html[lang="ar"] h5,
    html[lang="ar"] h6,
    html[lang="ar"] p,
    html[lang="ar"] a,
    html[lang="ar"] span,
    html[lang="ar"] button,
    html[lang="ar"] li,
    html[lang="ar"] blockquote,
    html[lang="ar"] label,
    html[lang="ar"] input,
    html[lang="ar"] select,
    html[lang="ar"] textarea,
    html[lang="ar"] .font-heading,
    html[lang="ar"] .font-body,
    html[lang="ar"] .h2,
    html[lang="ar"] .btn,
    html[lang="ar"] .eyebrow,
    html[lang="ar"] .tag,
    html[lang="ar"] .pill-loc,
    html[lang="ar"] .hero-badge,
    html[lang="ar"] .video-meta {
        font-family: 'IBM Plex Sans Arabic', sans-serif !important;
        letter-spacing: 0 !important;
    }

    /* Penyesuaian warna tombol bahasa saat Navbar di-scroll (Putih) */
    header.navbar-scrolled #lang-switcher-btn {
        background-color: #F8FAFC;
        border-color: #E2E8F0;
        color: #2F3181;
    }
    header.navbar-scrolled #lang-switcher-btn:hover {
        border-color: #0D72B5;
        background-color: #EFF6FF;
    }
</style>

<script>
    // Simbol Bendera SVG (Inggris, Indonesia, Arab Saudi)
    const JACOS_FLAGS = {
        en: `<svg class="w-5 h-3.5 rounded-[3px] shadow-sm" viewBox="0 0 60 30"><path d="M0,0 v30 h60 v-30 z" fill="#012169"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#C8102E" stroke-width="4"/><path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/><path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/></svg>`,
        id: `<svg class="w-5 h-3.5 rounded-[3px] shadow-sm border border-slate-300/60" viewBox="0 0 3 2"><rect width="3" height="1" fill="#E70011"/><rect y="1" width="3" height="1" fill="#FFFFFF"/></svg>`,
        ar: `<svg class="w-5 h-3.5 rounded-[3px] shadow-sm" viewBox="0 0 30 20"><rect width="30" height="20" fill="#006C35"/><rect x="6" y="6" width="18" height="4" rx="1" fill="#FFFFFF" opacity="0.9"/><rect x="8" y="12" width="14" height="1.8" rx="0.9" fill="#FFFFFF"/></svg>`
    };

    // Kamus Terjemahan Kurasi JACOS (Navbar, Footer, Primary School, Preschool, Homepage, Admission, News, Career)
    const JACOS_I18N_KEYS = {
        en: {
            "nav.home": "Home",
            "nav.programs": "Programs",
            "nav.preschool_title": "1. Preschool & Kindergarten",
            "nav.preschool_sub": "Ages 2.5 – 6 Years (P1–P2 & K1–K2)",
            "nav.primary_title": "2. Primary School",
            "nav.primary_sub": "Ages 6 – 12 Years (Grades 1 – 6)",
            "nav.news": "News",
            "nav.career": "Career",
            "nav.admission": "Admission",
            "nav.contact": "Contact Us"
        },
        id: {
            "nav.home": "Beranda",
            "nav.programs": "Program",
            "nav.preschool_title": "1. Preschool & TK",
            "nav.preschool_sub": "Usia 2,5 – 6 Tahun (P1–P2 & K1–K2)",
            "nav.primary_title": "2. Sekolah Dasar (Primary)",
            "nav.primary_sub": "Usia 6 – 12 Tahun (Kelas 1 – 6)",
            "nav.news": "Berita",
            "nav.career": "Karir",
            "nav.admission": "Pendaftaran",
            "nav.contact": "Hubungi Kami"
        },
        ar: {
            "nav.home": "الرئيسية",
            "nav.programs": "البرامج التعليمية",
            "nav.preschool_title": "١. الروضة والتمهيدي",
            "nav.preschool_sub": "الأعمار ٢.٥ – ٦ سنوات (P1–P2 & K1–K2)",
            "nav.primary_title": "٢. المرحلة الابتدائية",
            "nav.primary_sub": "الأعمار ٦ – ١٢ سنة (الصف ١ – ٦)",
            "nav.news": "الأخبار",
            "nav.career": "الوظائف",
            "nav.admission": "القبول والتسجيل",
            "nav.contact": "اتصل بنا"
        }
    };

    // Kamus Pencocokan Konten Seluruh Halaman (Mengubah isi teks halaman secara langsung tanpa Google Translate)
    const JACOS_CONTENT_DICT = {
        // === HERO & HIGHLIGHTS PRIMARY SCHOOL ===
        "Duren Sawit, East Jakarta": {
            id: "Duren Sawit, Jakarta Timur",
            ar: "دورين ساويت، شرق جاكرتا"
        },
        "PRIMARY ADMISSIONS 2027/2028": {
            id: "PENDAFTARAN SD (PRIMARY) 2027/2028",
            ar: "القبول للمرحلة الابتدائية ٢٠٢٧ / ٢٠٢٨"
        },
        "JACOS PRIMARY SCHOOL (GRADES 1 – 6)": {
            id: "SEKOLAH DASAR JACOS (KELAS 1 – 6)",
            ar: "المدرسة الابتدائية جاكوس (الصفوف ١ – ٦)"
        },
        "PRIMARY ISLAMIC SCHOOL WITH INTERNATIONAL CURRICULUM": {
            id: "SEKOLAH DASAR ISLAM DENGAN KURIKULUM INTERNASIONAL",
            ar: "مدرسة ابتدائية إسلامية بمنهج دولي متكامل"
        },
        "Discover joyful learning where Islamic values, character, and curiosity grow together — with English, Arabic, and Indonesian woven into the learning journey.": {
            id: "Temukan pembelajaran yang menyenangkan di mana nilai-nilai Islam, karakter mulia, dan rasa ingin tahu tumbuh bersama — dengan Bahasa Inggris, Arab, dan Indonesia yang terintegrasi dalam setiap perjalanan belajar.",
            ar: "اكتشف التعلّم الممتع حيث تنمو القيم الإسلامية والأخلاق النبيلة وحب الاستطلاع معاً — مع دمج اللغات الإنجليزية والعربية والإندونيسية في رحلة التعلّم اليومية."
        },
        "Empowering future Muslim leaders through an integrated National, Cambridge, and Qur'anic Tahfiz curriculum in a safe, clean, and inspiring \"second home\" environment.": {
            id: "Mencetak pemimpin Muslim masa depan melalui integrasi Kurikulum Nasional, Cambridge, dan Tahfiz Al-Qur'an di lingkungan \"rumah kedua\" yang aman, bersih, dan inspiratif.",
            ar: "تمكين قادة المستقبل المسلمين من خلال منهج متكامل يجمع بين المنهج الوطني ومنهج كامبريدج وتحفيظ القرآن الكريم في بيئة آمنة ونظيفة وملهمة كبيتٍ ثانٍ."
        },
        "Chat With Admissions": {
            id: "Chat Tim Admisi",
            ar: "تحدث مع قسم القبول"
        },
        "Book a Trial Class": {
            id: "Daftar Kelas Percobaan",
            ar: "احجز حصة تجريبية"
        },
        "Apply Primary": {
            id: "Daftar SD (Primary)",
            ar: "التسجيل في الابتدائي"
        },
        "Apply for 2027/2028": {
            id: "Daftar Tahun 2027/2028",
            ar: "سجّل للعام ٢٠٢٧ / ٢٠٢٨"
        },
        "Admissions 2027/2028 Open": {
            id: "Pendaftaran 2027/2028 Dibuka",
            ar: "القبول مفتوح للعام ٢٠٢٧ / ٢٠٢٨"
        },
        "HOLISTIC CURRICULUM": {
            id: "KURIKULUM HOLISTIK",
            ar: "منهج تعليمي شامل"
        },
        "National + Cambridge + Islamic": {
            id: "Nasional + Cambridge + Islam",
            ar: "وطني + كامبريدج + إسلامي"
        },
        "Seamless integration of faith & global STEAM": {
            id: "Integrasi utuh keimanan & STEAM global",
            ar: "تكامل متناغم بين الإيمان والعلوم الحديثة STEAM"
        },
        "GLOBAL COMMUNICATION": {
            id: "KOMUNIKASI GLOBAL",
            ar: "التواصل العالمي"
        },
        "Trilingual Active Immersion": {
            id: "Imersi Aktif Tiga Bahasa",
            ar: "إتقان تفاعلي لثلاث لغات"
        },
        "English, Arabic & Bahasa Indonesia": {
            id: "Inggris, Arab & Bahasa Indonesia",
            ar: "الإنجليزية والعربية والإندونيسية"
        },
        "SECOND HOME ECOSYSTEM": {
            id: "EKOSISTEM RUMAH KEDUA",
            ar: "بيئة البيت الثاني"
        },
        "Character & Well-Being Focus": {
            id: "Fokus Karakter & Kesejahteraan Anak",
            ar: "التركيز على الأخلاق والرفاهية النفسية"
        },
        "Bullying-free, mindful & nurturing environment": {
            id: "Lingkungan bebas perundungan, suportif & penuh kasih",
            ar: "بيئة آمنة خالية من التنمر وداعمة لنمو الطفل"
        },

        // === GROWING SECTION ===
        "Growing in Faith, Character & Knowledge": {
            id: "Bertumbuh dalam Iman, Karakter & Ilmu Pengetahuan",
            ar: "النمو في الإيمان والأخلاق والمعرفة"
        },
        "At JACOS Primary, we nurture students aged 6 to 12 years to become spiritually grounded, intellectually curious, and confident global citizens.": {
            id: "Di JACOS Primary, kami membimbing siswa usia 6 hingga 12 tahun agar memiliki fondasi iman yang kokoh, rasa ingin tahu intelektual yang tinggi, serta percaya diri sebagai warga dunia.",
            ar: "في مدرسة جاكوس الابتدائية، نرعى الطلاب من سن ٦ إلى ١٢ عاماً ليكونوا راسخين إيمانياً، شغوفين بالمعرفة، وواثقين بأنفسهم كروّاد عالميين."
        },
        "Qur'anic & Noble Adab": {
            id: "Al-Qur'an & Adab Mulia",
            ar: "القرآن الكريم والآداب النبيلة"
        },
        "Structured Juz 30–29 Tahfiz, daily Sunnah habits, and Islamic etiquette woven into every lesson.": {
            id: "Program Tahfiz Juz 30–29 yang terstruktur, pembiasaan Sunnah harian, dan adab Islami yang terjalin di setiap pelajaran.",
            ar: "تحفيظ منهجي للجزء ٣٠ و٢٩، وممارسة السنن اليومية والآداب الإسلامية في كل درس."
        },
        "Global STEAM & Academics": {
            id: "STEAM Global & Akademik",
            ar: "العلوم الحديثة والتميز الأكاديمي"
        },
        "Hands-on Science, Coding, Robotics, and Mathematics benchmarked against international standards.": {
            id: "Praktik langsung Sains, Coding, Robotika, dan Matematika yang mengacu pada standar internasional.",
            ar: "تطبيقات عملية في العلوم والبرمجة والروبوتات والرياضيات وفق المعايير الدولية."
        },
        "Cosmopolitan Leadership": {
            id: "Kepemimpinan Kosmopolitan",
            ar: "القيادة العالمية والشخصية"
        },
        "Public speaking, entrepreneurship, and social-emotional intelligence in a supportive House System.": {
            id: "Public speaking, kewirausahaan, dan kecerdasan sosial-emosional melalui House System yang suportif.",
            ar: "فن الخطابة وريادة الأعمال والذكاء العاطفي والاجتماعي ضمن نظام الأسر المدرسية الداعم."
        },

        // === WHY CHOOSE JACOS & FACILITIES ===
        "Why Parents Choose JACOS Primary": {
            id: "Mengapa Orang Tua Memilih JACOS Primary",
            ar: "لماذا يختار أولياء الأمور مدرسة جاكوس الابتدائية؟"
        },
        "Designed by international academic directors, paediatric specialists, and national parenting psychologists to bring out every child's unique potential.": {
            id: "Dirancang oleh direktur akademik internasional, dokter spesialis anak, dan psikolog parenting nasional untuk mengembangkan potensi unik setiap anak.",
            ar: "صُمّم البرنامج بإشراف خبراء أكاديميين دوليين وأطباء أطفال وأخصائيين نفسيين لإبراز القدرات الفريدة لكل طفل."
        },
        "World-Class Integrated Curriculum": {
            id: "Kurikulum Terpadu Berstandar Dunia",
            ar: "منهج متكامل بمعايير عالمية"
        },
        "Combining the National Curriculum, Cambridge International framework, and Al-Qur'an & Sunnah studies so students excel both spiritually and academically.": {
            id: "Memadukan Kurikulum Nasional, kerangka Cambridge International, serta studi Al-Qur'an & Sunnah agar siswa unggul secara spiritual maupun akademik.",
            ar: "الجمع بين المنهج الوطني وإطار كامبريدج الدولي ودراسات القرآن والسنة ليتفوق الطلاب روحياً وأكاديمياً."
        },
        "Small Class Sizes & Individual Attention": {
            id: "Kelas Kecil & Perhatian Personal",
            ar: "فصول دراسية صغيرة واهتمام فردي"
        },
        "Optimal teacher-to-student ratio ensuring personalized mentoring, talent incubation, and active participation for every child.": {
            id: "Rasio guru dan siswa yang optimal untuk memastikan bimbingan personal, pengembangan bakat, dan partisipasi aktif setiap anak.",
            ar: "نسبة مثالية بين المعلمين والطلاب تضمن التوجيه الفردي ورعاية المواهب والمشاركة الفعّالة لكل طالب."
        },
        "Safe, Clean \"Second Home\" Environment": {
            id: "Lingkungan \"Rumah Kedua\" yang Aman & Bersih",
            ar: "بيئة آمنة ونظيفة بمثابة البيت الثاني"
        },
        "Modern, hygienic facilities with strict child safety protocols, nutritious halal meals, and psychological well-being support.": {
            id: "Fasilitas modern dan higienis dengan protokol keamanan anak yang ketat, hidangan halal bergizi, serta pendampingan kesejahteraan psikologis.",
            ar: "مرافق حديثة وصحية مع بروتوكولات صارمة لسلامة الأطفال ووجبات حلال صحية ودعم نفسي متكامل."
        },
        "Supporting Facilities for Holistic Growth": {
            id: "Fasilitas Pendukung Pertumbuhan Holistik",
            ar: "مرافق تعليمية متكاملة للنمو الشامل"
        },
        "Interactive Smart Classrooms": {
            id: "Ruang Kelas Pintar Interaktif",
            ar: "فصول دراسية ذكية وتفاعلية"
        },
        "STEAM, Coding & Science Lab": {
            id: "Laboratorium STEAM, Coding & Sains",
            ar: "مختبر العلوم والبرمجة والابتكار STEAM"
        },
        "Library & Reading Lounge": {
            id: "Perpustakaan & Ruang Baca Nyaman",
            ar: "المكتبة وصالة القراءة المعرفية"
        },
        "Sports & Co-Curricular Arena": {
            id: "Arena Olahraga & Ekstrakurikuler",
            ar: "الساحة الرياضية والأنشطة اللاصفية"
        },

        // === STRONG START & ADMISSION JOURNEY ===
        "Give Your Child a Strong Start at JACOS Primary": {
            id: "Berikan Awal Terbaik bagi Buah Hati Anda di JACOS Primary",
            ar: "امنح طفلك بداية قوية في مدرسة جاكوس الابتدائية"
        },
        "Limited seats available for the upcoming Academic Year. Book a private campus tour or trial class today.": {
            id: "Kuota terbatas untuk Tahun Ajaran mendatang. Jadwalkan kunjungan kampus privat atau kelas percobaan hari ini.",
            ar: "المقاعد محدودة للعام الدراسي القادم. احجز جولة تعريفية خاصة في الحرم المدرسي أو حصة تجريبية اليوم."
        },
        "ENROLLMENT 2027 / 2028": {
            id: "PENDAFTARAN 2027 / 2028",
            ar: "التسجيل للعام ٢٠٢٧ / ٢٠٢٨"
        },
        "Begin Your Child's Journey at Jakarta Cosmopolite Islamic School": {
            id: "Mulai Perjalanan Pendidikan Anak Anda di Jakarta Cosmopolite Islamic School",
            ar: "ابدأ رحلة طفلك التعليمية في مدرسة جاكرتا كوزموبوليت الإسلامية"
        },
        "Download our official Primary School brochure or speak directly with our Admissions Counselor via WhatsApp.": {
            id: "Unduh brosur resmi Sekolah Dasar kami atau berkonsultasi langsung dengan Konselor Admisi melalui WhatsApp.",
            ar: "قم بتحميل الكتيب التعريفي الرسمي للمرحلة الابتدائية أو تواصل مباشرة مع مستشار القبول عبر واتساب."
        },
        "WhatsApp Us": {
            id: "Hubungi via WhatsApp",
            ar: "تواصل عبر واتساب"
        },
        "Download Brochure": {
            id: "Unduh Brosur",
            ar: "تحميل الكتيب التعريفي"
        },
        "Your Child's Admission Journey": {
            id: "Alur Pendaftaran Putra-Putri Anda",
            ar: "خطوات القبول والتسجيل لطفلك"
        },
        "Follow our streamlined 5-step admission procedure to join the JACOS Primary family.": {
            id: "Ikuti 5 tahapan mudah prosedur pendaftaran untuk bergabung bersama keluarga besar JACOS Primary.",
            ar: "اتبع خطوات التسجيل الخمس الميسّرة للانضمام إلى عائلة مدرسة جاكوس الابتدائية."
        },
        "Consultation & Tour": {
            id: "Konsultasi & Tur Sekolah",
            ar: "الاستشارة وجولة المدرسة"
        },
        "Connect with our Admissions Team and schedule a private school tour.": {
            id: "Hubungi Tim Admisi kami dan jadwalkan kunjungan tur sekolah secara langsung.",
            ar: "تواصل مع فريق القبول وحدد موعداً لجولة تعريفية خاصة في المدرسة."
        },
        "Online Registration": {
            id: "Pendaftaran Online",
            ar: "التسجيل الإلكتروني"
        },
        "Complete the online application form and submit required student documents.": {
            id: "Lengkapi formulir pendaftaran daring dan unggah dokumen persyaratan siswa.",
            ar: "أكمل نموذج التقديم عبر الإنترنت وأرفق المستندات المطلوبة للطالب."
        },
        "KEY STAGE": {
            id: "TAHAP UTAMA",
            ar: "المرحلة الأساسية"
        },
        "Readiness Observation": {
            id: "Observasi Kesiapan Anak",
            ar: "ملاحظة الجاهزية والمقابلة"
        },
        "Student developmental observation, readiness assessment & parent interview.": {
            id: "Observasi tumbuh kembang siswa, asesmen kesiapan belajar, serta wawancara orang tua.",
            ar: "ملاحظة نمو الطالب وتقييم جاهزيته التعليمية ومقابلة أولياء الأمور."
        },
        "Acceptance & Policy": {
            id: "Pengumuman & Kebijakan",
            ar: "خطاب القبول والسياسات"
        },
        "Receive official assessment results, acceptance letter, and policy review.": {
            id: "Menerima hasil resmi observasi, surat penerimaan siswa, dan panduan kebijakan sekolah.",
            ar: "استلام نتائج التقييم الرسمية وخطاب القبول ومراجعة اللوائح المدرسية."
        },
        "Final Enrollment": {
            id: "Daftar Ulang & Orientasi",
            ar: "إتمام التسجيل النهائي"
        },
        "Complete administration, uniform fitting, and welcome to JACOS Primary!": {
            id: "Penyelesaian administrasi, pengukuran seragam, dan selamat bergabung di JACOS Primary!",
            ar: "إتمام الإجراءات الإدارية وقياس الزي المدرسي، وأهلاً بكم في جاكوس الابتدائية!"
        },

        // === VIDEO TOUR, STUDENT LIFE & SPACES ===
        "Experience JACOS Primary in Action": {
            id: "Saksikan Suasana Belajar di JACOS Primary",
            ar: "شاهد الحياة التعليمية في جاكوس الابتدائية"
        },
        "Take a closer look at our learning atmosphere, facilities, and joyful daily activities.": {
            id: "Lihat lebih dekat suasana belajar, fasilitas modern, dan aktivitas harian yang menyenangkan di sekolah kami.",
            ar: "تعرّف عن قرب على أجواء التعلّم والمرافق الحديثة والأنشطة اليومية المبهجة."
        },
        "School Tour Primary JACOS": {
            id: "Tur Kampus Primary JACOS",
            ar: "جولة تعريفية في مدرسة جاكوس الابتدائية"
        },
        "Learning Moments at JACOS": {
            id: "Momen Belajar di JACOS",
            ar: "لحظات التعلّم الممتع في جاكوس"
        },
        "Explore Student Life at JACOS": {
            id: "Jelajahi Kehidupan Siswa di JACOS",
            ar: "استكشف حياة الطلاب في جاكوس"
        },
        "Beyond academics, our students thrive through enriching co-curricular clubs, House Guardians camaraderie, and real-world projects.": {
            id: "Lebih dari sekadar akademik, siswa berkembang melalui klub ekstrakurikuler, kebersamaan House Guardians, dan proyek karya nyata.",
            ar: "إلى جانب التفوق الأكاديمي، يزدهر طلابنا من خلال الأندية الإثرائية ونظام الأسر المدرسية والمشاريع العملية."
        },
        "STEAM, Coding & Robotics": {
            id: "STEAM, Coding & Robotika",
            ar: "العلوم والبرمجة والروبوتات STEAM"
        },
        "Developing computational thinking, engineering creativity, and problem-solving skills through hands-on experiments.": {
            id: "Mengembangkan pola pikir komputasional, kreativitas rekayasa, dan pemecahan masalah lewat eksperimen langsung.",
            ar: "تنمية التفكير الحاسوبي والإبداع الهندسي ومهارات حل المشكلات عبر التجارب العملية."
        },
        "Qur'anic Tahfiz & Daily Dhuha": {
            id: "Tahfiz Al-Qur'an & Dhuha Harian",
            ar: "تحفيظ القرآن الكريم وصلاة الضحى"
        },
        "Nurturing love for the Qur'an, congregational prayers, and noble character in a warm, encouraging circle.": {
            id: "Menumbuhkan kecintaan pada Al-Qur'an, salat berjamaah, dan akhlak mulia dalam suasana yang hangat dan suportif.",
            ar: "غرس حب القرآن الكريم وصلاة الجماعة والأخلاق الحميدة في حلقات تربوية دافئة ومشجعة."
        },
        "Trilingual Public Speaking": {
            id: "Public Speaking Tiga Bahasa",
            ar: "الخطابة والإلقاء بثلاث لغات"
        },
        "Building confidence in English, Arabic, and Bahasa Indonesia through storytelling, debate, and student assemblies.": {
            id: "Membangun kepercayaan diri berbahasa Inggris, Arab, dan Indonesia melalui bercerita, debat, dan presentasi siswa.",
            ar: "بناء الثقة في التحدث بالإنجليزية والعربية والإندونيسية من خلال السرد القصصي والحوار والإذاعة المدرسية."
        },
        "House System & Sports": {
            id: "House System & Olahraga",
            ar: "نظام الأسر والأنشطة الرياضية"
        },
        "Fostering teamwork, resilience, and healthy sportsmanship across our four school houses: Bearie, Glee, Foppy, and Roarie.": {
            id: "Memupuk kerja sama tim, ketangguhan, dan sportivitas sehat melalui empat House sekolah: Bearie, Glee, Foppy, dan Roarie.",
            ar: "تعزيز العمل الجماعي والمرونة والروح الرياضية عبر أسر المدرسة الأربع: بيري، غلي، فوبي، وروري."
        },
        "Inspiring Spaces Designed as a Second Home": {
            id: "Ruang Inspiratif yang Dirancang Sebagai Rumah Kedua",
            ar: "مساحات ملهمة مصممة لتكون بيتاً ثانياً"
        },
        "Every corner of JACOS Primary is thoughtfully designed for safety, cleanliness, and joyful exploration.": {
            id: "Setiap sudut JACOS Primary dirancang dengan penuh perhatian untuk keamanan, kebersihan, dan eksplorasi belajar yang menyenangkan.",
            ar: "صُمّم كل ركن في جاكوس الابتدائية بعناية فائقة لضمان الأمان والنظافة والاستكشاف الممتع."
        },
        "All Spaces": { id: "Semua Ruang", ar: "جميع المرافق" },
        "Academic": { id: "Akademik", ar: "المرافق الأكاديمية" },
        "Islamic & Character": { id: "Islami & Karakter", ar: "الإسلامية والتربوية" },
        "Sports & Arts": { id: "Olahraga & Seni", ar: "الرياضة والفنون" },
        "Bright, Ergonomic Classrooms & Integrated STEAM Laboratory": {
            id: "Ruang Kelas Terang, Ergonomis & Laboratorium STEAM Terpadu",
            ar: "فصول دراسية مشرقة ومريحة ومختبر متكامل للعلوم والابتكار STEAM"
        },
        "Clean & Serene Musalla for Congregational Prayer & Tahfiz": {
            id: "Musala Bersih & Tenang untuk Salat Berjamaah & Tahfiz",
            ar: "مصلى نظيف وهادئ لصلاة الجماعة وحلقات تحفيظ القرآن الكريم"
        },
        "Safe Outdoor & Indoor Activity Zones for Physical Growth": {
            id: "Zona Aktivitas Indoor & Outdoor yang Aman untuk Pertumbuhan Fisik",
            ar: "مناطق أنشطة داخلية وخارجية آمنة للنمو البدني والحركي"
        },

        // === PARENTS TESTIMONIALS, FAQ & ARTICLES ===
        "What Parents Say About JACOS": {
            id: "Apa Kata Orang Tua Tentang JACOS",
            ar: "ماذا يقول أولياء الأمور عن جاكوس؟"
        },
        "Hear from families who have entrusted their children's spiritual and academic growth to Jakarta Cosmopolite Islamic School.": {
            id: "Dengarkan kisah para orang tua yang telah mempercayakan pertumbuhan spiritual dan akademik buah hati mereka kepada Jakarta Cosmopolite Islamic School.",
            ar: "استمع إلى تجارب العائلات التي وثقت بمدرسة جاكرتا كوزموبوليت الإسلامية لرعاية النمو الروحي والأكاديمي لأبنائها."
        },
        "FEATURED STORY": { id: "KISAH PILIHAN", ar: "قصة مميزة" },
        "“What matters most to us is knowing that our child feels safe, understood, and encouraged at school. At JACOS, we’ve seen our child become more confident in sharing ideas, more independent in daily routines, and more thoughtful towards others.”": {
            id: "“Hal terpenting bagi kami adalah mengetahui bahwa anak kami merasa aman, dipahami, dan didukung di sekolah. Di JACOS, kami melihat anak kami semakin percaya diri menyampaikan gagasan, lebih mandiri dalam rutinitas harian, dan lebih peduli terhadap sesama.”",
            ar: "«أكثر ما يهمنا هو أن يشعر طفلنا بالأمان والتفهّم والتشجيع في المدرسة. في جاكوس، رأينا طفلنا يصبح أكثر ثقة في مشاركة أفكاره، وأكثر استقلالية في روتينه اليومي، وأكثر لطفاً واهتماماً بالآخرين.»"
        },
        "Frequently Asked Questions": {
            id: "Pertanyaan yang Sering Diajukan (FAQ)",
            ar: "الأسئلة الشائعة"
        },
        "Find quick answers to common questions regarding JACOS Primary curriculum, admissions, and daily school life.": {
            id: "Temukan jawaban cepat atas pertanyaan umum seputar kurikulum JACOS Primary, pendaftaran, dan kegiatan harian sekolah.",
            ar: "تعرّف على إجابات وافية للأسئلة الشائعة حول منهج جاكوس الابتدائي والقبول والحياة المدرسية اليومية."
        },
        "What curriculum does JACOS Primary use?": {
            id: "Kurikulum apa yang digunakan di JACOS Primary?",
            ar: "ما هو المنهج المعتمد في مدرسة جاكوس الابتدائية؟"
        },
        "JACOS Primary integrates the National Curriculum, Cambridge International Primary framework (English, Mathematics, and Science), and our signature Islamic & Qur'anic Tahfiz curriculum based on Al-Qur'an and Sunnah.": {
            id: "JACOS Primary mengintegrasikan Kurikulum Nasional, kerangka Cambridge International Primary (Bahasa Inggris, Matematika, dan Sains), serta kurikulum unggulan Islam & Tahfiz Al-Qur'an berlandaskan Al-Qur'an dan Sunnah.",
            ar: "تدمج مدرسة جاكوس الابتدائية بين المنهج الوطني، وإطار كامبريدج الدولي للمرحلة الابتدائية (الإنجليزية والرياضيات والعلوم)، ومنهجنا الإسلامي المتميز لتحفيظ القرآن الكريم القائم على الكتاب والسنة."
        },
        "What languages are used in daily learning?": {
            id: "Bahasa apa saja yang digunakan dalam pembelajaran sehari-hari?",
            ar: "ما هي اللغات المستخدمة في التعلّم اليومي؟"
        },
        "We implement a Trilingual Immersion program: English is used for international STEAM and global discourse, Arabic for Islamic and Qur'anic studies, and Bahasa Indonesia for national identity and civic subjects.": {
            id: "Kami menerapkan program Imersi Tiga Bahasa (Trilingual): Bahasa Inggris untuk STEAM internasional dan komunikasi global, Bahasa Arab untuk studi Islam dan Al-Qur'an, serta Bahasa Indonesia untuk identitas nasional dan muatan lokal.",
            ar: "نطبّق برنامج الانغماس اللغوي الثلاثي: تُستخدم الإنجليزية للعلوم الدولية والتواصل العالمي، والعربية للدراسات الإسلامية والقرآنية، والإندونيسية للهوية الوطنية والمواد الاجتماعية."
        },
        "What is the age requirement for Primary Grade 1?": {
            id: "Berapa usia minimal untuk masuk Kelas 1 SD (Primary Grade 1)?",
            ar: "ما هو السن المطلوب للقبول في الصف الأول الابتدائي؟"
        },
        "Prospective students entering Primary Grade 1 should be at least 6 years old by July of the new academic year and complete our developmental readiness observation with the Admissions Team.": {
            id: "Calon siswa Kelas 1 SD berusia minimal 6 tahun pada bulan Juli tahun ajaran baru serta mengikuti observasi kesiapan tumbuh kembang bersama Tim Admisi kami.",
            ar: "يجب أن يبلغ الطالب المتقدم للصف الأول الابتدائي ٦ سنوات على الأقل بحلول شهر يوليو من العام الدراسي الجديد، مع اجتياز ملاحظة الجاهزية النمائية مع فريق القبول."
        },
        "How can parents book a school tour or trial class?": {
            id: "Bagaimana cara orang tua menjadwalkan tur sekolah atau kelas percobaan?",
            ar: "كيف يمكن لأولياء الأمور حجز جولة مدرسية أو حصة تجريبية؟"
        },
        "You can book a private school tour or free trial class directly by clicking the WhatsApp button on this page (+62 821-4000-0477) or visiting our Online Admission page.": {
            id: "Anda dapat menjadwalkan tur sekolah privat atau kelas percobaan gratis secara langsung dengan mengklik tombol WhatsApp di halaman ini (+62 821-4000-0477) atau mengunjungi halaman Pendaftaran Online kami.",
            ar: "يمكنكم حجز جولة مدرسية خاصة أو حصة تجريبية مجانية مباشرة عبر النقر على زر واتساب في هذه الصفحة (+62 821-4000-0477) أو زيارة بوابة القبول الإلكتروني."
        },
        "Have More Questions About JACOS Primary?": {
            id: "Punya Pertanyaan Lain Seputar JACOS Primary?",
            ar: "هل لديكم استفسارات أخرى حول جاكوس الابتدائية؟"
        },
        "Our Admissions Team is ready to assist you with curriculum details, tuition fees, and scheduling your private school tour in Duren Sawit, East Jakarta.": {
            id: "Tim Admisi kami siap membantu Anda terkait detail kurikulum, rincian biaya pendidikan, serta penjadwalan tur sekolah privat di Duren Sawit, Jakarta Timur.",
            ar: "فريق القبول لدينا مستعد لمساعدتكم في تفاصيل المنهج والرسوم الدراسية وتحديد موعد جولتكم الخاصة في دورين ساويت، شرق جاكرتا."
        },
        "Chat on WhatsApp": { id: "Chat via WhatsApp", ar: "تحدث عبر واتساب" },
        "Online Admission Portal": { id: "Portal Pendaftaran Online", ar: "بوابة القبول الإلكتروني" },
        "Latest News & Educational Insights": {
            id: "Berita Terbaru & Wawasan Pendidikan",
            ar: "أحدث الأخبار والرؤى التربوية"
        },
        "Explore stories, parenting insights, and achievements from the Jakarta Cosmopolite Islamic School community.": {
            id: "Jelajahi berbagai cerita, wawasan parenting, dan pencapaian dari komunitas Jakarta Cosmopolite Islamic School.",
            ar: "استكشف القصص الملهمة والرؤى التربوية وإنجازات مجتمع مدرسة جاكرتا كوزموبوليت الإسلامية."
        },
        "Read More →": { id: "Baca Selengkapnya →", ar: "اقرأ المزيد ←" },

        // === FOOTER GLOBAL ===
        "Ready to Experience JACOS Primary Firsthand?": {
            id: "Siap Merasakan Pengalaman Belajar di JACOS Secara Langsung?",
            ar: "هل أنتم مستعدون لتجربة التعلّم في جاكوس عن قرب؟"
        },
        "Schedule a Private School Tour or Free Trial Class for Preschool, Kindergarten, or Primary School.": {
            id: "Jadwalkan Tur Sekolah Privat atau Kelas Percobaan Gratis untuk jenjang Preschool, TK, maupun Sekolah Dasar.",
            ar: "احجز جولة مدرسية خاصة أو حصة تجريبية مجانية لمرحلة الروضة أو التمهيدي أو المرحلة الابتدائية."
        },
        "WhatsApp Admissions": { id: "WhatsApp Admisi", ar: "واتساب القبول" },
        "Online Admission": { id: "Pendaftaran Online", ar: "التسجيل الإلكتروني" },
        "Navigation": { id: "Navigasi", ar: "روابط سريعة" },
        "Educational Stages": { id: "Jenjang Pendidikan", ar: "المراحل التعليمية" },
        "Contact Us": { id: "Hubungi Kami", ar: "اتصل بنا" }
    };

    function setJacosLanguage(lang) {
        if (!['en', 'id', 'ar'].includes(lang)) lang = 'en';
        localStorage.setItem('jacos_lang', lang);

        // 1. Set atribut lang & arah baca (RTL untuk Bahasa Arab)
        document.documentElement.setAttribute('lang', lang);
        document.documentElement.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr');

        // 2. Perbarui tombol indikator bendera di Navbar
        const flagEl = document.getElementById('current-lang-flag');
        const codeEl = document.getElementById('current-lang-code');
        const dropdown = document.getElementById('lang-dropdown-menu');
        if (flagEl) flagEl.innerHTML = JACOS_FLAGS[lang];
        if (codeEl) codeEl.textContent = lang.toUpperCase();
        if (dropdown) dropdown.classList.add('hidden');

        // Highlight pilihan bahasa aktif
        document.querySelectorAll('[data-lang-opt]').forEach(btn => {
            const isMatch = btn.getAttribute('data-lang-opt') === lang;
            btn.classList.toggle('bg-jacos-blue/10', isMatch);
            btn.classList.toggle('border-jacos-blue', isMatch);
        });

        // 3. Terjemahkan semua elemen beratribut data-i18n
        const keyMap = JACOS_I18N_KEYS[lang] || JACOS_I18N_KEYS.en;
        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.getAttribute('data-i18n');
            if (keyMap[key]) {
                el.textContent = keyMap[key];
            }
        });

        // 4. Terjemahkan seluruh elemen konten halaman berdasarkan kamus kurasi
        const contentSelectors = 'h1, h2, h3, h4, p, span, small, strong, em, blockquote, a.more, .eyebrow, .tag, button[data-filter], .faq-q span, .btn span';
        document.querySelectorAll(contentSelectors).forEach(el => {
            if (el.hasAttribute('data-i18n')) return;
            // Pastikan hanya mengubah elemen teks langsung (atau h1 dengan <br>)
            if (el.children.length > 0 && el.tagName !== 'H1') return;

            if (!el.dataset.origText) {
                el.dataset.origText = el.textContent.replace(/\s+/g, ' ').trim();
                el.dataset.origHtml = el.innerHTML;
            }

            const orig = el.dataset.origText;
            if (lang === 'en') {
                if (el.tagName === 'H1') {
                    el.innerHTML = el.dataset.origHtml;
                } else {
                    el.textContent = orig;
                }
            } else if (JACOS_CONTENT_DICT[orig] && JACOS_CONTENT_DICT[orig][lang]) {
                el.textContent = JACOS_CONTENT_DICT[orig][lang];
            }
        });
    }

    // Tutup dropdown bahasa saat klik di luar
    document.addEventListener('click', function (e) {
        const container = document.getElementById('lang-switcher-container');
        const dropdown = document.getElementById('lang-dropdown-menu');
        if (container && dropdown && !container.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });

    // Terapkan bahasa tersimpan saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function () {
        const savedLang = localStorage.getItem('jacos_lang') || 'en';
        setJacosLanguage(savedLang);
    });
</script>