<!-- ==========================================================================
     GLOBAL TRILINGUAL ENGINE (EN / ID / AR) + IBM PLEX SANS ARABIC FONT
     Translates text only — preserves 100% of design, layout, CSS & images.
     ========================================================================== -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* Gunakan Font IBM Plex Sans Arabic saat Bahasa Arab (ar) aktif tanpa mengubah layout */
    html[lang="ar"] body,
    html[lang="ar"] p,
    html[lang="ar"] h1,
    html[lang="ar"] h2,
    html[lang="ar"] h3,
    html[lang="ar"] h4,
    html[lang="ar"] h5,
    html[lang="ar"] span,
    html[lang="ar"] a,
    html[lang="ar"] li,
    html[lang="ar"] button,
    html[lang="ar"] label,
    html[lang="ar"] input,
    html[lang="ar"] select,
    html[lang="ar"] textarea,
    html[lang="ar"] th,
    html[lang="ar"] td,
    html[lang="ar"] div {
        font-family: 'IBM Plex Sans Arabic', sans-serif !important;
    }

    html[lang="ar"] p,
    html[lang="ar"] h1,
    html[lang="ar"] h2,
    html[lang="ar"] h3,
    html[lang="ar"] h4,
    html[lang="ar"] h5,
    html[lang="ar"] li,
    html[lang="ar"] label,
    html[lang="ar"] option {
        unicode-bidi: plaintext;
    }

    .lang-option.active-lang {
        background-color: rgba(13, 114, 181, 0.08);
        color: #0D72B5;
    }
</style>

<script>
    const JACOS_FLAGS = {
        en: `<svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0" viewBox="0 0 60 30"><clipPath id="s-nav"><path d="M0,0 v30 h60 v-30 z"/></clipPath><g clip-path="url(#s-nav)"><path d="M0,0 v30 h60 v-30 z" fill="#012169"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#C8102E" stroke-width="4"/><path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/><path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/></g></svg>`,
        id: `<svg class="w-5 h-3.5 rounded-[3px] shadow-sm border border-slate-200 shrink-0" viewBox="0 0 3 2"><rect width="3" height="1" fill="#E70011"/><rect y="1" width="3" height="1" fill="#FFFFFF"/></svg>`,
        ar: `<svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0" viewBox="0 0 30 20"><rect width="30" height="20" fill="#006C35"/><rect x="6" y="6" width="18" height="4" rx="1" fill="#FFFFFF" opacity="0.9"/><rect x="8" y="12" width="14" height="1.8" rx="0.9" fill="#FFFFFF"/></svg>`
    };

    const JACOS_I18N_KEYS = {
    "nav.home": {
        "en": "Home",
        "id": "Beranda",
        "ar": "الرئيسية"
    },
    "nav.programs": {
        "en": "Programs",
        "id": "Program",
        "ar": "البرامج"
    },
    "nav.preschool_title": {
        "en": "1. Preschool & Kindergarten",
        "id": "1. Prasekolah & TK",
        "ar": "1. التمهيدي ورياض الأطفال"
    },
    "nav.preschool_sub": {
        "en": "Ages 2.5 – 6 Years (P1–P2 & K1–K2)",
        "id": "Usia 2.5 – 6 Tahun (P1–P2 & K1–K2)",
        "ar": "الأعمار 2.5 – 6 سنوات (P1–P2 و K1–K2)"
    },
    "nav.primary_title": {
        "en": "2. Primary School",
        "id": "2. Sekolah Dasar (SD)",
        "ar": "2. المرحلة الابتدائية"
    },
    "nav.primary_sub": {
        "en": "Ages 6 – 12 Years (Grades 1 – 6)",
        "id": "Usia 6 – 12 Tahun (Kelas 1 – 6)",
        "ar": "الأعمار 6 – 12 سنة (الصفوف 1 – 6)"
    },
    "nav.news": {
        "en": "News",
        "id": "Berita",
        "ar": "الأخبار"
    },
    "nav.career": {
        "en": "Career",
        "id": "Karier",
        "ar": "الوظائف"
    },
    "nav.admission": {
        "en": "Admission",
        "id": "Pendaftaran",
        "ar": "القبول والتسجيل"
    },
    "nav.merchandise": {
        "en": "Merchandise",
        "id": "Merchandise",
        "ar": "المتجر الرسمي"
    },
    "nav.contact": {
        "en": "Contact Us",
        "id": "Hubungi Kami",
        "ar": "اتصل بنا"
    }
};

    const JACOS_CONTENT_DICT = {
    "Duren Sawit, East Jakarta": {
        "en": "Duren Sawit, East Jakarta",
        "id": "Duren Sawit, Jakarta Timur",
        "ar": "دورين ساويت، شرق جاكرتا"
    },
    "PRIMARY ADMISSIONS 2027/2028": {
        "en": "PRIMARY ADMISSIONS 2027/2028",
        "id": "PENDAFTARAN SD 2027/2028",
        "ar": "القبول للمرحلة الابتدائية 2027/2028"
    },
    "JACOS PRIMARY SCHOOL (GRADES 1 – 6)": {
        "id": "SEKOLAH DASAR JACOS (KELAS 1 – 6)",
        "ar": "المدرسة الابتدائية جاكوس (الصفوف ١ – ٦)"
    },
    "PRIMARY ISLAMIC SCHOOL WITH INTERNATIONAL CURRICULUM": {
        "id": "SEKOLAH DASAR ISLAM DENGAN KURIKULUM INTERNASIONAL",
        "ar": "مدرسة ابتدائية إسلامية بمنهج دولي متكامل"
    },
    "Discover joyful learning where Islamic values, character, and curiosity grow together — with English, Arabic, and Indonesian woven into the learning journey.": {
        "id": "Temukan pembelajaran yang menyenangkan di mana nilai-nilai Islam, karakter mulia, dan rasa ingin tahu tumbuh bersama — dengan Bahasa Inggris, Arab, dan Indonesia yang terintegrasi dalam setiap perjalanan belajar.",
        "ar": "اكتشف التعلّم الممتع حيث تنمو القيم الإسلامية والأخلاق النبيلة وحب الاستطلاع معاً — مع دمج اللغات الإنجليزية والعربية والإندونيسية في رحلة التعلّم اليومية."
    },
    "Empowering future Muslim leaders through an integrated National, Cambridge, and Qur'anic Tahfiz curriculum in a safe, clean, and inspiring \"second home\" environment.": {
        "id": "Mencetak pemimpin Muslim masa depan melalui integrasi Kurikulum Nasional, Cambridge, dan Tahfiz Al-Qur'an di lingkungan \"rumah kedua\" yang aman, bersih, dan inspiratif.",
        "ar": "تمكين قادة المستقبل المسلمين من خلال منهج متكامل يجمع بين المنهج الوطني ومنهج كامبريدج وتحفيظ القرآن الكريم في بيئة آمنة ونظيفة وملهمة كبيتٍ ثانٍ."
    },
    "Chat With Admissions": {
        "en": "Chat With Admissions",
        "id": "Chat dengan Tim Admisi",
        "ar": "تواصل مع قسم القبول"
    },
    "Book a Trial Class": {
        "en": "Book a Trial Class",
        "id": "Daftar Kelas Percobaan",
        "ar": "احجز حصة تجريبية"
    },
    "Apply Primary": {
        "en": "Apply Primary",
        "id": "Daftar SD (Primary)",
        "ar": "التقديم للمرحلة الابتدائية"
    },
    "Apply for 2027/2028": {
        "id": "Daftar Tahun 2027/2028",
        "ar": "سجّل للعام ٢٠٢٧ / ٢٠٢٨"
    },
    "Admissions 2027/2028 Open": {
        "en": "Admissions 2027/2028 Open",
        "id": "Pendaftaran 2027/2028 Dibuka",
        "ar": "باب القبول 2027/2028 مفتوح"
    },
    "HOLISTIC CURRICULUM": {
        "id": "KURIKULUM HOLISTIK",
        "ar": "منهج تعليمي شامل"
    },
    "National + Cambridge + Islamic": {
        "id": "Nasional + Cambridge + Islam",
        "ar": "وطني + كامبريدج + إسلامي"
    },
    "Seamless integration of faith & global STEAM": {
        "id": "Integrasi utuh keimanan & STEAM global",
        "ar": "تكامل متناغم بين الإيمان والعلوم الحديثة STEAM"
    },
    "GLOBAL COMMUNICATION": {
        "id": "KOMUNIKASI GLOBAL",
        "ar": "التواصل العالمي"
    },
    "Trilingual Active Immersion": {
        "id": "Imersi Aktif Tiga Bahasa",
        "ar": "إتقان تفاعلي لثلاث لغات"
    },
    "English, Arabic & Bahasa Indonesia": {
        "id": "Inggris, Arab & Bahasa Indonesia",
        "ar": "الإنجليزية والعربية والإندونيسية"
    },
    "SECOND HOME ECOSYSTEM": {
        "id": "EKOSISTEM RUMAH KEDUA",
        "ar": "بيئة البيت الثاني"
    },
    "Character & Well-Being Focus": {
        "id": "Fokus Karakter & Kesejahteraan Anak",
        "ar": "التركيز على الأخلاق والرفاهية النفسية"
    },
    "Bullying-free, mindful & nurturing environment": {
        "id": "Lingkungan bebas perundungan, suportif & penuh kasih",
        "ar": "بيئة آمنة خالية من التنمر وداعمة لنمو الطفل"
    },
    "Growing in Faith, Character & Knowledge": {
        "id": "Bertumbuh dalam Iman, Karakter & Ilmu Pengetahuan",
        "ar": "النمو في الإيمان والأخلاق والمعرفة"
    },
    "At JACOS Primary, we nurture students aged 6 to 12 years to become spiritually grounded, intellectually curious, and confident global citizens.": {
        "id": "Di JACOS Primary, kami membimbing siswa usia 6 hingga 12 tahun agar memiliki fondasi iman yang kokoh, rasa ingin tahu intelektual yang tinggi, serta percaya diri sebagai warga dunia.",
        "ar": "في مدرسة جاكوس الابتدائية، نرعى الطلاب من سن ٦ إلى ١٢ عاماً ليكونوا راسخين إيمانياً، شغوفين بالمعرفة، وواثقين بأنفسهم كروّاد عالميين."
    },
    "Qur'anic & Noble Adab": {
        "id": "Al-Qur'an & Adab Mulia",
        "ar": "القرآن الكريم والآداب النبيلة"
    },
    "Structured Juz 30–29 Tahfiz, daily Sunnah habits, and Islamic etiquette woven into every lesson.": {
        "id": "Program Tahfiz Juz 30–29 yang terstruktur, pembiasaan Sunnah harian, dan adab Islami yang terjalin di setiap pelajaran.",
        "ar": "تحفيظ منهجي للجزء ٣٠ و٢٩، وممارسة السنن اليومية والآداب الإسلامية في كل درس."
    },
    "Global STEAM & Academics": {
        "id": "STEAM Global & Akademik",
        "ar": "العلوم الحديثة والتميز الأكاديمي"
    },
    "Hands-on Science, Coding, Robotics, and Mathematics benchmarked against international standards.": {
        "id": "Praktik langsung Sains, Coding, Robotika, dan Matematika yang mengacu pada standar internasional.",
        "ar": "تطبيقات عملية في العلوم والبرمجة والروبوتات والرياضيات وفق المعايير الدولية."
    },
    "Cosmopolitan Leadership": {
        "id": "Kepemimpinan Kosmopolitan",
        "ar": "القيادة العالمية والشخصية"
    },
    "Public speaking, entrepreneurship, and social-emotional intelligence in a supportive House System.": {
        "id": "Public speaking, kewirausahaan, dan kecerdasan sosial-emosional melalui House System yang suportif.",
        "ar": "فن الخطابة وريادة الأعمال والذكاء العاطفي والاجتماعي ضمن نظام الأسر المدرسية الداعم."
    },
    "Why Parents Choose JACOS Primary": {
        "id": "Mengapa Orang Tua Memilih JACOS Primary",
        "ar": "لماذا يختار أولياء الأمور مدرسة جاكوس الابتدائية؟"
    },
    "Designed by international academic directors, paediatric specialists, and national parenting psychologists to bring out every child's unique potential.": {
        "id": "Dirancang oleh direktur akademik internasional, dokter spesialis anak, dan psikolog parenting nasional untuk mengembangkan potensi unik setiap anak.",
        "ar": "صُمّم البرنامج بإشراف خبراء أكاديميين دوليين وأطباء أطفال وأخصائيين نفسيين لإبراز القدرات الفريدة لكل طفل."
    },
    "World-Class Integrated Curriculum": {
        "id": "Kurikulum Terpadu Berstandar Dunia",
        "ar": "منهج متكامل بمعايير عالمية"
    },
    "Combining the National Curriculum, Cambridge International framework, and Al-Qur'an & Sunnah studies so students excel both spiritually and academically.": {
        "id": "Memadukan Kurikulum Nasional, kerangka Cambridge International, serta studi Al-Qur'an & Sunnah agar siswa unggul secara spiritual maupun akademik.",
        "ar": "الجمع بين المنهج الوطني وإطار كامبريدج الدولي ودراسات القرآن والسنة ليتفوق الطلاب روحياً وأكاديمياً."
    },
    "Small Class Sizes & Individual Attention": {
        "id": "Kelas Kecil & Perhatian Personal",
        "ar": "فصول دراسية صغيرة واهتمام فردي"
    },
    "Optimal teacher-to-student ratio ensuring personalized mentoring, talent incubation, and active participation for every child.": {
        "id": "Rasio guru dan siswa yang optimal untuk memastikan bimbingan personal, pengembangan bakat, dan partisipasi aktif setiap anak.",
        "ar": "نسبة مثالية بين المعلمين والطلاب تضمن التوجيه الفردي ورعاية المواهب والمشاركة الفعّالة لكل طالب."
    },
    "Safe, Clean \"Second Home\" Environment": {
        "id": "Lingkungan \"Rumah Kedua\" yang Aman & Bersih",
        "ar": "بيئة آمنة ونظيفة بمثابة البيت الثاني"
    },
    "Modern, hygienic facilities with strict child safety protocols, nutritious halal meals, and psychological well-being support.": {
        "id": "Fasilitas modern dan higienis dengan protokol keamanan anak yang ketat, hidangan halal bergizi, serta pendampingan kesejahteraan psikologis.",
        "ar": "مرافق حديثة وصحية مع بروتوكولات صارمة لسلامة الأطفال ووجبات حلال صحية ودعم نفسي متكامل."
    },
    "Supporting Facilities for Holistic Growth": {
        "id": "Fasilitas Pendukung Pertumbuhan Holistik",
        "ar": "مرافق تعليمية متكاملة للنمو الشامل"
    },
    "Interactive Smart Classrooms": {
        "id": "Ruang Kelas Pintar Interaktif",
        "ar": "فصول دراسية ذكية وتفاعلية"
    },
    "STEAM, Coding & Science Lab": {
        "id": "Laboratorium STEAM, Coding & Sains",
        "ar": "مختبر العلوم والبرمجة والابتكار STEAM"
    },
    "Library & Reading Lounge": {
        "id": "Perpustakaan & Ruang Baca Nyaman",
        "ar": "المكتبة وصالة القراءة المعرفية"
    },
    "Sports & Co-Curricular Arena": {
        "id": "Arena Olahraga & Ekstrakurikuler",
        "ar": "الساحة الرياضية والأنشطة اللاصفية"
    },
    "Give Your Child a Strong Start at JACOS Primary": {
        "id": "Berikan Awal Terbaik bagi Buah Hati Anda di JACOS Primary",
        "ar": "امنح طفلك بداية قوية في مدرسة جاكوس الابتدائية"
    },
    "Limited seats available for the upcoming Academic Year. Book a private campus tour or trial class today.": {
        "id": "Kuota terbatas untuk Tahun Ajaran mendatang. Jadwalkan kunjungan kampus privat atau kelas percobaan hari ini.",
        "ar": "المقاعد محدودة للعام الدراسي القادم. احجز جولة تعريفية خاصة في الحرم المدرسي أو حصة تجريبية اليوم."
    },
    "ENROLLMENT 2027 / 2028": {
        "id": "PENDAFTARAN 2027 / 2028",
        "ar": "التسجيل للعام ٢٠٢٧ / ٢٠٢٨"
    },
    "Begin Your Child's Journey at Jakarta Cosmopolite Islamic School": {
        "id": "Mulai Perjalanan Pendidikan Anak Anda di Jakarta Cosmopolite Islamic School",
        "ar": "ابدأ رحلة طفلك التعليمية في مدرسة جاكرتا كوزموبوليت الإسلامية"
    },
    "Download our official Primary School brochure or speak directly with our Admissions Counselor via WhatsApp.": {
        "id": "Unduh brosur resmi Sekolah Dasar kami atau berkonsultasi langsung dengan Konselor Admisi melalui WhatsApp.",
        "ar": "قم بتحميل الكتيب التعريفي الرسمي للمرحلة الابتدائية أو تواصل مباشرة مع مستشار القبول عبر واتساب."
    },
    "WhatsApp Us": {
        "id": "Hubungi via WhatsApp",
        "ar": "تواصل عبر واتساب"
    },
    "Download Brochure": {
        "en": "Download Brochure",
        "id": "Unduh Brosur",
        "ar": "تحميل الكتيب التعريفي"
    },
    "Your Child's Admission Journey": {
        "id": "Alur Pendaftaran Putra-Putri Anda",
        "ar": "خطوات القبول والتسجيل لطفلك"
    },
    "Follow our streamlined 5-step admission procedure to join the JACOS Primary family.": {
        "id": "Ikuti 5 tahapan mudah prosedur pendaftaran untuk bergabung bersama keluarga besar JACOS Primary.",
        "ar": "اتبع خطوات التسجيل الخمس الميسّرة للانضمام إلى عائلة مدرسة جاكوس الابتدائية."
    },
    "Consultation & Tour": {
        "id": "Konsultasi & Tur Sekolah",
        "ar": "الاستشارة وجولة المدرسة"
    },
    "Connect with our Admissions Team and schedule a private school tour.": {
        "id": "Hubungi Tim Admisi kami dan jadwalkan kunjungan tur sekolah secara langsung.",
        "ar": "تواصل مع فريق القبول وحدد موعداً لجولة تعريفية خاصة في المدرسة."
    },
    "Online Registration": {
        "id": "Pendaftaran Online",
        "ar": "التسجيل الإلكتروني"
    },
    "Complete the online application form and submit required student documents.": {
        "id": "Lengkapi formulir pendaftaran daring dan unggah dokumen persyaratan siswa.",
        "ar": "أكمل نموذج التقديم عبر الإنترنت وأرفق المستندات المطلوبة للطالب."
    },
    "KEY STAGE": {
        "en": "KEY STAGE",
        "id": "TAHAP UTAMA",
        "ar": "المرحلة الرئيسية"
    },
    "Readiness Observation": {
        "id": "Observasi Kesiapan Anak",
        "ar": "ملاحظة الجاهزية والمقابلة"
    },
    "Student developmental observation, readiness assessment & parent interview.": {
        "id": "Observasi tumbuh kembang siswa, asesmen kesiapan belajar, serta wawancara orang tua.",
        "ar": "ملاحظة نمو الطالب وتقييم جاهزيته التعليمية ومقابلة أولياء الأمور."
    },
    "Acceptance & Policy": {
        "id": "Pengumuman & Kebijakan",
        "ar": "خطاب القبول والسياسات"
    },
    "Receive official assessment results, acceptance letter, and policy review.": {
        "id": "Menerima hasil resmi observasi, surat penerimaan siswa, dan panduan kebijakan sekolah.",
        "ar": "استلام نتائج التقييم الرسمية وخطاب القبول ومراجعة اللوائح المدرسية."
    },
    "Final Enrollment": {
        "id": "Daftar Ulang & Orientasi",
        "ar": "إتمام التسجيل النهائي"
    },
    "Complete administration, uniform fitting, and welcome to JACOS Primary!": {
        "id": "Penyelesaian administrasi, pengukuran seragam, dan selamat bergabung di JACOS Primary!",
        "ar": "إتمام الإجراءات الإدارية وقياس الزي المدرسي، وأهلاً بكم في جاكوس الابتدائية!"
    },
    "Experience JACOS Primary in Action": {
        "id": "Saksikan Suasana Belajar di JACOS Primary",
        "ar": "شاهد الحياة التعليمية في جاكوس الابتدائية"
    },
    "Take a closer look at our learning atmosphere, facilities, and joyful daily activities.": {
        "id": "Lihat lebih dekat suasana belajar, fasilitas modern, dan aktivitas harian yang menyenangkan di sekolah kami.",
        "ar": "تعرّف عن قرب على أجواء التعلّم والمرافق الحديثة والأنشطة اليومية المبهجة."
    },
    "School Tour Primary JACOS": {
        "en": "School Tour Primary JACOS",
        "id": "Tur Sekolah SD JACOS",
        "ar": "جولة المرحلة الابتدائية في جاكوس"
    },
    "Learning Moments at JACOS": {
        "en": "Learning Moments at JACOS",
        "id": "Momen Belajar di JACOS",
        "ar": "لحظات التعلم في جاكوس"
    },
    "Explore Student Life at JACOS": {
        "id": "Jelajahi Kehidupan Siswa di JACOS",
        "ar": "استكشف حياة الطلاب في جاكوس"
    },
    "Beyond academics, our students thrive through enriching co-curricular clubs, House Guardians camaraderie, and real-world projects.": {
        "id": "Lebih dari sekadar akademik, siswa berkembang melalui klub ekstrakurikuler, kebersamaan House Guardians, dan proyek karya nyata.",
        "ar": "إلى جانب التفوق الأكاديمي، يزدهر طلابنا من خلال الأندية الإثرائية ونظام الأسر المدرسية والمشاريع العملية."
    },
    "STEAM, Coding & Robotics": {
        "id": "STEAM, Coding & Robotika",
        "ar": "العلوم والبرمجة والروبوتات STEAM"
    },
    "Developing computational thinking, engineering creativity, and problem-solving skills through hands-on experiments.": {
        "en": "Developing computational thinking, engineering creativity, and problem-solving skills through hands-on experiments.",
        "id": "Mengembangkan pemikiran komputasional, kreativitas rekayasa, dan keterampilan pemecahan masalah melalui eksperimen langsung.",
        "ar": "تطوير التفكير الحاسوبي والإبداع الهندسي ومهارات حل المشكلات من خلال التجارب العملية."
    },
    "Qur'anic Tahfiz & Daily Dhuha": {
        "id": "Tahfiz Al-Qur'an & Dhuha Harian",
        "ar": "تحفيظ القرآن الكريم وصلاة الضحى"
    },
    "Nurturing love for the Qur'an, congregational prayers, and noble character in a warm, encouraging circle.": {
        "id": "Menumbuhkan kecintaan pada Al-Qur'an, salat berjamaah, dan akhlak mulia dalam suasana yang hangat dan suportif.",
        "ar": "غرس حب القرآن الكريم وصلاة الجماعة والأخلاق الحميدة في حلقات تربوية دافئة ومشجعة."
    },
    "Trilingual Public Speaking": {
        "id": "Public Speaking Tiga Bahasa",
        "ar": "الخطابة والإلقاء بثلاث لغات"
    },
    "Building confidence in English, Arabic, and Bahasa Indonesia through storytelling, debate, and student assemblies.": {
        "id": "Membangun kepercayaan diri berbahasa Inggris, Arab, dan Indonesia melalui bercerita, debat, dan presentasi siswa.",
        "ar": "بناء الثقة في التحدث بالإنجليزية والعربية والإندونيسية من خلال السرد القصصي والحوار والإذاعة المدرسية."
    },
    "House System & Sports": {
        "id": "House System & Olahraga",
        "ar": "نظام الأسر والأنشطة الرياضية"
    },
    "Fostering teamwork, resilience, and healthy sportsmanship across our four school houses: Bearie, Glee, Foppy, and Roarie.": {
        "id": "Memupuk kerja sama tim, ketangguhan, dan sportivitas sehat melalui empat House sekolah: Bearie, Glee, Foppy, dan Roarie.",
        "ar": "تعزيز العمل الجماعي والمرونة والروح الرياضية عبر أسر المدرسة الأربع: بيري، غلي، فوبي، وروري."
    },
    "Inspiring Spaces Designed as a Second Home": {
        "id": "Ruang Inspiratif yang Dirancang Sebagai Rumah Kedua",
        "ar": "مساحات ملهمة مصممة لتكون بيتاً ثانياً"
    },
    "Every corner of JACOS Primary is thoughtfully designed for safety, cleanliness, and joyful exploration.": {
        "id": "Setiap sudut JACOS Primary dirancang dengan penuh perhatian untuk keamanan, kebersihan, dan eksplorasi belajar yang menyenangkan.",
        "ar": "صُمّم كل ركن في جاكوس الابتدائية بعناية فائقة لضمان الأمان والنظافة والاستكشاف الممتع."
    },
    "All Spaces": {
        "en": "All Spaces",
        "id": "Semua Area",
        "ar": "جميع المرافق"
    },
    "Academic": {
        "id": "Akademik",
        "ar": "المرافق الأكاديمية"
    },
    "Islamic & Character": {
        "id": "Islami & Karakter",
        "ar": "الإسلامية والتربوية"
    },
    "Sports & Arts": {
        "id": "Olahraga & Seni",
        "ar": "الرياضة والفنون"
    },
    "Bright, Ergonomic Classrooms & Integrated STEAM Laboratory": {
        "id": "Ruang Kelas Terang, Ergonomis & Laboratorium STEAM Terpadu",
        "ar": "فصول دراسية مشرقة ومريحة ومختبر متكامل للعلوم والابتكار STEAM"
    },
    "Clean & Serene Musalla for Congregational Prayer & Tahfiz": {
        "id": "Musala Bersih & Tenang untuk Salat Berjamaah & Tahfiz",
        "ar": "مصلى نظيف وهادئ لصلاة الجماعة وحلقات تحفيظ القرآن الكريم"
    },
    "Safe Outdoor & Indoor Activity Zones for Physical Growth": {
        "id": "Zona Aktivitas Indoor & Outdoor yang Aman untuk Pertumbuhan Fisik",
        "ar": "مناطق أنشطة داخلية وخارجية آمنة للنمو البدني والحركي"
    },
    "What Parents Say About JACOS": {
        "id": "Apa Kata Orang Tua Tentang JACOS",
        "ar": "ماذا يقول أولياء الأمور عن جاكوس؟"
    },
    "Hear from families who have entrusted their children's spiritual and academic growth to Jakarta Cosmopolite Islamic School.": {
        "id": "Dengarkan kisah para orang tua yang telah mempercayakan pertumbuhan spiritual dan akademik buah hati mereka kepada Jakarta Cosmopolite Islamic School.",
        "ar": "استمع إلى تجارب العائلات التي وثقت بمدرسة جاكرتا كوزموبوليت الإسلامية لرعاية النمو الروحي والأكاديمي لأبنائها."
    },
    "FEATURED STORY": {
        "en": "FEATURED STORY",
        "id": "KISAH PILIHAN",
        "ar": "قصة مميزة"
    },
    "“What matters most to us is knowing that our child feels safe, understood, and encouraged at school. At JACOS, we’ve seen our child become more confident in sharing ideas, more independent in daily routines, and more thoughtful towards others.”": {
        "id": "“Hal terpenting bagi kami adalah mengetahui bahwa anak kami merasa aman, dipahami, dan didukung di sekolah. Di JACOS, kami melihat anak kami semakin percaya diri menyampaikan gagasan, lebih mandiri dalam rutinitas harian, dan lebih peduli terhadap sesama.”",
        "ar": "«أكثر ما يهمنا هو أن يشعر طفلنا بالأمان والتفهّم والتشجيع في المدرسة. في جاكوس، رأينا طفلنا يصبح أكثر ثقة في مشاركة أفكاره، وأكثر استقلالية في روتينه اليومي، وأكثر لطفاً واهتماماً بالآخرين.»"
    },
    "Frequently Asked Questions": {
        "id": "Pertanyaan yang Sering Diajukan (FAQ)",
        "ar": "الأسئلة الشائعة"
    },
    "Find quick answers to common questions regarding JACOS Primary curriculum, admissions, and daily school life.": {
        "id": "Temukan jawaban cepat atas pertanyaan umum seputar kurikulum JACOS Primary, pendaftaran, dan kegiatan harian sekolah.",
        "ar": "تعرّف على إجابات وافية للأسئلة الشائعة حول منهج جاكوس الابتدائي والقبول والحياة المدرسية اليومية."
    },
    "What curriculum does JACOS Primary use?": {
        "id": "Kurikulum apa yang digunakan di JACOS Primary?",
        "ar": "ما هو المنهج المعتمد في مدرسة جاكوس الابتدائية؟"
    },
    "JACOS Primary integrates the National Curriculum, Cambridge International Primary framework (English, Mathematics, and Science), and our signature Islamic & Qur'anic Tahfiz curriculum based on Al-Qur'an and Sunnah.": {
        "id": "JACOS Primary mengintegrasikan Kurikulum Nasional, kerangka Cambridge International Primary (Bahasa Inggris, Matematika, dan Sains), serta kurikulum unggulan Islam & Tahfiz Al-Qur'an berlandaskan Al-Qur'an dan Sunnah.",
        "ar": "تدمج مدرسة جاكوس الابتدائية بين المنهج الوطني، وإطار كامبريدج الدولي للمرحلة الابتدائية (الإنجليزية والرياضيات والعلوم)، ومنهجنا الإسلامي المتميز لتحفيظ القرآن الكريم القائم على الكتاب والسنة."
    },
    "What languages are used in daily learning?": {
        "id": "Bahasa apa saja yang digunakan dalam pembelajaran sehari-hari?",
        "ar": "ما هي اللغات المستخدمة في التعلّم اليومي؟"
    },
    "We implement a Trilingual Immersion program: English is used for international STEAM and global discourse, Arabic for Islamic and Qur'anic studies, and Bahasa Indonesia for national identity and civic subjects.": {
        "id": "Kami menerapkan program Imersi Tiga Bahasa (Trilingual): Bahasa Inggris untuk STEAM internasional dan komunikasi global, Bahasa Arab untuk studi Islam dan Al-Qur'an, serta Bahasa Indonesia untuk identitas nasional dan muatan lokal.",
        "ar": "نطبّق برنامج الانغماس اللغوي الثلاثي: تُستخدم الإنجليزية للعلوم الدولية والتواصل العالمي، والعربية للدراسات الإسلامية والقرآنية، والإندونيسية للهوية الوطنية والمواد الاجتماعية."
    },
    "What is the age requirement for Primary Grade 1?": {
        "id": "Berapa usia minimal untuk masuk Kelas 1 SD (Primary Grade 1)?",
        "ar": "ما هو السن المطلوب للقبول في الصف الأول الابتدائي؟"
    },
    "Prospective students entering Primary Grade 1 should be at least 6 years old by July of the new academic year and complete our developmental readiness observation with the Admissions Team.": {
        "id": "Calon siswa Kelas 1 SD berusia minimal 6 tahun pada bulan Juli tahun ajaran baru serta mengikuti observasi kesiapan tumbuh kembang bersama Tim Admisi kami.",
        "ar": "يجب أن يبلغ الطالب المتقدم للصف الأول الابتدائي ٦ سنوات على الأقل بحلول شهر يوليو من العام الدراسي الجديد، مع اجتياز ملاحظة الجاهزية النمائية مع فريق القبول."
    },
    "How can parents book a school tour or trial class?": {
        "id": "Bagaimana cara orang tua menjadwalkan tur sekolah atau kelas percobaan?",
        "ar": "كيف يمكن لأولياء الأمور حجز جولة مدرسية أو حصة تجريبية؟"
    },
    "You can book a private school tour or free trial class directly by clicking the WhatsApp button on this page (+62 821-4000-0477) or visiting our Online Admission page.": {
        "id": "Anda dapat menjadwalkan tur sekolah privat atau kelas percobaan gratis secara langsung dengan mengklik tombol WhatsApp di halaman ini (+62 821-4000-0477) atau mengunjungi halaman Pendaftaran Online kami.",
        "ar": "يمكنكم حجز جولة مدرسية خاصة أو حصة تجريبية مجانية مباشرة عبر النقر على زر واتساب في هذه الصفحة (+62 821-4000-0477) أو زيارة بوابة القبول الإلكتروني."
    },
    "Have More Questions About JACOS Primary?": {
        "en": "Have More Questions About JACOS Primary?",
        "id": "Punya Pertanyaan Lebih Lanjut Tentang SD JACOS?",
        "ar": "هل لديك المزيد من الأسئلة حول المرحلة الابتدائية في جاكوس؟"
    },
    "Our Admissions Team is ready to assist you with curriculum details, tuition fees, and scheduling your private school tour in Duren Sawit, East Jakarta.": {
        "en": "Our Admissions Team is ready to assist you with curriculum details, tuition fees, and scheduling your private school tour in Duren Sawit, East Jakarta.",
        "id": "Tim Admisi kami siap membantu Anda dengan informasi rincian kurikulum, biaya pendidikan, serta penjadwalan tur sekolah privat di Duren Sawit, Jakarta Timur.",
        "ar": "فريق القبول لدينا مستعد لمساعدتك في تفاصيل المناهج والرسوم الدراسية وتحديد موعد لجولتك المدرسية الخاصة في دورين ساويت، شرق جاكرتا."
    },
    "Chat on WhatsApp": {
        "en": "Chat on WhatsApp",
        "id": "Chat melalui WhatsApp",
        "ar": "تواصل عبر واتساب"
    },
    "Online Admission Portal": {
        "en": "Online Admission Portal",
        "id": "Portal Pendaftaran Online",
        "ar": "بوابة القبول الإلكتروني"
    },
    "Latest News & Educational Insights": {
        "id": "Berita Terbaru & Wawasan Pendidikan",
        "ar": "أحدث الأخبار والرؤى التربوية"
    },
    "Explore stories, parenting insights, and achievements from the Jakarta Cosmopolite Islamic School community.": {
        "id": "Jelajahi berbagai cerita, wawasan parenting, dan pencapaian dari komunitas Jakarta Cosmopolite Islamic School.",
        "ar": "استكشف القصص الملهمة والرؤى التربوية وإنجازات مجتمع مدرسة جاكرتا كوزموبوليت الإسلامية."
    },
    "Read More →": {
        "en": "Read More →",
        "id": "Baca Selengkapnya →",
        "ar": "اقرأ المزيد ←"
    },
    "Ready to Experience JACOS Primary Firsthand?": {
        "en": "Ready to Experience JACOS Primary Firsthand?",
        "id": "Siap Merasakan Langsung Pengalaman Belajar di SD JACOS?",
        "ar": "هل أنت مستعد لخوض تجربة المرحلة الابتدائية في جاكوس عن قرب؟"
    },
    "Schedule a Private School Tour or Free Trial Class for Preschool, Kindergarten, or Primary School.": {
        "en": "Schedule a Private School Tour or Free Trial Class for Preschool, Kindergarten, or Primary School.",
        "id": "Jadwalkan Tur Sekolah Privat atau Kelas Percobaan Gratis untuk jenjang Prasekolah, TK, atau Sekolah Dasar (SD).",
        "ar": "احجز جولة مدرسية خاصة أو حصة تجريبية مجانية للمرحلة التمهيدية أو رياض الأطفال أو المرحلة الابتدائية."
    },
    "WhatsApp Admissions": {
        "en": "WhatsApp Admissions",
        "id": "WhatsApp Admisi",
        "ar": "واتساب قسم القبول"
    },
    "Online Admission": {
        "en": "Online Admission",
        "id": "Pendaftaran Online",
        "ar": "التسجيل عبر الإنترنت"
    },
    "Navigation": {
        "en": "Navigation",
        "id": "Navigasi",
        "ar": "روابط التنقل"
    },
    "Educational Stages": {
        "en": "Educational Stages",
        "id": "Tahapan Pendidikan",
        "ar": "المراحل التعليمية"
    },
    "Contact Us": {
        "en": "Contact Us",
        "id": "Hubungi Kami",
        "ar": "اتصل بنا"
    },
    "— Nurturing Faith, Building Character, and Inspiring Joyful Learning. Progressive • Islamic • International • Academic • Clean.": {
        "en": "— Nurturing Faith, Building Character, and Inspiring Joyful Learning. Progressive • Islamic • International • Academic • Clean.",
        "id": "— Menumbuhkan Iman, Membangun Karakter, dan Menginspirasi Pembelajaran yang Menyenangkan. Progresif • Islami • Internasional • Akademis • Bersih.",
        "ar": "— غرس الإيمان، بناء الشخصية، وإلهام التعلم الممتع. تقدمية • إسلامية • دولية • أكاديمية • نظيفة."
    },
    "\"Kombinasi kurikulum modern dan pembiasaan adab Islami setiap hari terasa nyata hasilnya di rumah. Rayyan sangat senang bersekolah dan antusias belajar setiap paginya.\"": {
        "en": "\"The combination of a modern curriculum and daily Islamic manners brings real results at home. Rayyan loves going to school and is enthusiastic about learning every morning.\"",
        "id": "\"Kombinasi kurikulum modern dan pembiasaan adab Islami setiap hari terasa nyata hasilnya di rumah. Rayyan sangat senang bersekolah dan antusias belajar setiap paginya.\"",
        "ar": "\"إن الجمع بين المنهج الحديث وممارسة الآداب الإسلامية اليومية يظهر أثره الحقيقي في المنزل. ريان سعيد جداً بالذهاب إلى المدرسة ومتحمس للتعلم كل صباح.\""
    },
    "\"Pendekatan trilingual (Inggris, Arab, Indonesia) diajarkan secara kontekstual dan natural. Guru-gurunya sangat atentif, komunikatif, dan selalu memeluk keunikan setiap anak.\"": {
        "en": "\"The trilingual approach (English, Arabic, Indonesian) is taught contextually and naturally. The teachers are very attentive, communicative, and always embrace the uniqueness of every child.\"",
        "id": "\"Pendekatan trilingual (Inggris, Arab, Indonesia) diajarkan secara kontekstual dan natural. Guru-gurunya sangat atentif, komunikatif, dan selalu memeluk keunikan setiap anak.\"",
        "ar": "\"يتم تدريس النهج ثلاثي اللغات (الإنجليزية والعربية والإندونيسية) بشكل سياقي وطبيعي. المعلمون مهتمون للغاية ومتواصلون ويحتضنون دائماً تفرد كل طفل.\""
    },
    "\"Perubahan yang paling kami rasakan adalah kemandirian dan rasa ingin tahu anak yang berkembang pesat. Nilai-nilai adab dan hafalan Qur'an tertanam dengan cara yang sangat membahagiakan tanpa paksaan.\"": {
        "en": "\"The biggest change we've noticed is how rapidly our child's independence and curiosity have grown. Islamic manners and Qur'an memorization are instilled in a truly joyful way without pressure.\"",
        "id": "\"Perubahan yang paling kami rasakan adalah kemandirian dan rasa ingin tahu anak yang berkembang pesat. Nilai-nilai adab dan hafalan Qur'an tertanam dengan cara yang sangat membahagiakan tanpa paksaan.\"",
        "ar": "\"أكبر تغيير لمسناه هو النمو السريع في استقلالية طفلنا وفضوله المعرفي. يتم غرس قيم الأدب وحفظ القرآن الكريم بطريقة مبهجة للغاية ودون أي إكراه.\""
    },
    "\"second home\"": {
        "en": "\"second home\"",
        "id": "\"rumah kedua\"",
        "ar": "\"البيت الثاني\""
    },
    "\"What matters most to us is knowing that our child feels safe, understood, and encouraged at school. At JACOS, we've seen our child become more confident in sharing ideas, more independent in daily routines, and more thoughtful towards others.\"": {
        "en": "\"What matters most to us is knowing that our child feels safe, understood, and encouraged at school. At JACOS, we've seen our child become more confident in sharing ideas, more independent in daily routines, and more thoughtful towards others.\"",
        "id": "\"Hal terpenting bagi kami adalah mengetahui bahwa anak kami merasa aman, dipahami, dan didukung di sekolah. Di JACOS, kami melihat anak kami semakin percaya diri menyampaikan gagasan, lebih mandiri dalam rutinitas harian, dan lebih peduli terhadap sesama.\"",
        "ar": "\"أهم مايعنينا هو معرفة أن طفلنا يشعر بالأمان والتفهم والتشجيع في المدرسة. في جاكوس، رأينا طفلنا يصبح أكثر ثقة في مشاركة الأفكار، وأكثر استقلالية في الروتين اليومي، وأكثر مراعاةً للآخرين.\""
    },
    "(noble character). Through active, child-centered play, sensory exploration, and real-world projects, children cultivate honesty, responsibility, curiosity, and leadership naturally without pressure.": {
        "en": "(noble character). Through active, child-centered play, sensory exploration, and real-world projects, children cultivate honesty, responsibility, curiosity, and leadership naturally without pressure.",
        "id": "(akhlak mulia). Melalui bermain aktif yang berpusat pada anak, eksplorasi sensorik, dan proyek dunia nyata, anak-anak menumbuhkan kejujuran, tanggung jawab, rasa ingin tahu, dan kepemimpinan secara alami tanpa tekanan.",
        "ar": "(الأخلاق النبيلة). من خلال اللعب النشط المتمحور حول الطفل، والاستكشاف الحسي، ومشاريع الحياة الواقعية، ينمّي الأطفال الصدق والمسؤولية والفضول والقيادة بشكل طبيعي دون ضغوط."
    },
    "(Saat Ini Belum Ada Lowongan Pekerjaan yang Tersedia)": {
        "en": "(Currently No Open Job Vacancies Available)",
        "id": "(Saat Ini Belum Ada Lowongan Pekerjaan yang Tersedia)",
        "ar": "(لا توجد وظائف شاغرة متاحة في الوقت الحالي)"
    },
    "(Saat Ini Belum Membuka Pendaftaran Siswa Baru - Stay Tuned untuk Update Selanjutnya!)": {
        "en": "(Currently Not Open for New Student Admissions - Stay Tuned for Upcoming Updates!)",
        "id": "(Saat Ini Belum Membuka Pendaftaran Siswa Baru - Stay Tuned untuk Update Selanjutnya!)",
        "ar": "(باب قبول الطلاب الجدد غير مفتوح حالياً - تابعونا للتحديثات القادمة!)"
    },
    "(trust) and a collaborative journey alongside global scholars and compassionate mentors.": {
        "en": "(trust) and a collaborative journey alongside global scholars and compassionate mentors.",
        "id": "(kepercayaan) serta perjalanan kolaboratif bersama para cendekiawan global dan mentor yang penuh kasih.",
        "ar": "(مسؤولية سامية) ورحلة تعاونية جنباً إلى جنب مع علماء عالميين ومرشدين متميزين."
    },
    "), academic programs, or career opportunities (": {
        "en": "), academic programs, or career opportunities (",
        "id": "), program akademik, atau peluang karier (",
        "ar": ")، أو البرامج الأكاديمية، أو الفرص الوظيفية ("
    },
    "), please contact our team directly through the official channels listed below:": {
        "en": "), please contact our team directly through the official channels listed below:",
        "id": "), silakan hubungi tim kami secara langsung melalui kanal resmi di bawah ini:",
        "ar": ")، يرجى التواصل مع فريقنا مباشرةً عبر القنوات الرسمية الموضحة أدناه:"
    },
    "), spiritual depth rooted in the Qur'an and Sunnah, academic and STEAM excellence, and cosmopolitan leadership.": {
        "en": "), spiritual depth rooted in the Qur'an and Sunnah, academic and STEAM excellence, and cosmopolitan leadership.",
        "id": "), kedalaman spiritual yang berakar pada Al-Qur'an dan Sunnah, keunggulan akademik dan STEAM, serta kepemimpinan kosmopolitan.",
        "ar": ")، والعمق الروحي المتجذر في القرآن والسنة، والتميز الأكاديمي وفي مجالات STEAM، والقيادة العالمية."
    },
    ", and": {
        "en": ", and",
        "id": ", serta",
        "ar": "، و"
    },
    ", family counseling, and collaborative events to harmonize values at school and at home.": {
        "en": ", family counseling, and collaborative events to harmonize values at school and at home.",
        "id": ", konseling keluarga, dan kegiatan kolaboratif untuk menyelaraskan nilai-nilai di sekolah dan di rumah.",
        "ar": "، والاستشارات الأسرية، والفعاليات التعاونية لتحقيق الانسجام بين القيم في المدرسة والمنزل."
    },
    ", JACOS nurtures self-awareness, empathy, emotional regulation, and compassionate peer relationships so every child feels valued, confident, and emotionally secure.": {
        "en": ", JACOS nurtures self-awareness, empathy, emotional regulation, and compassionate peer relationships so every child feels valued, confident, and emotionally secure.",
        "id": ", JACOS menumbuhkan kesadaran diri, empati, regulasi emosi, dan hubungan teman sebaya yang penuh kasih sehingga setiap anak merasa dihargai, percaya diri, dan aman secara emosional.",
        "ar": "، تنمّي جاكوس الوعي الذاتي والتعاطف وتنظيم المشاعر والعلاقات الودية بين الأقران حتى يشعر كل طفل بالتقدير والثقة والأمان العاطفي."
    },
    ", we believe school should be a": {
        "en": ", we believe school should be a",
        "id": ", kami percaya bahwa sekolah harus menjadi",
        "ar": "، نؤمن بأن المدرسة يجب أن تكون"
    },
    ". Our website is currently undergoing scheduled maintenance and security updates to serve our students, parents, and educators better.": {
        "en": ". Our website is currently undergoing scheduled maintenance and security updates to serve our students, parents, and educators better.",
        "id": ". Situs web kami saat ini sedang menjalani pemeliharaan terjadwal dan pembaruan keamanan untuk melayani siswa, orang tua, dan pendidik kami dengan lebih baik.",
        "ar": ". يخضع موقعنا الإلكتروني حالياً لصيانة مجدولة وتحديثات أمنية لخدمة طلابنا وأولياء الأمور والمعلمين بشكل أفضل."
    },
    ". We warmly welcome passionate educators and staff to submit their CV and portfolio to our": {
        "en": ". We warmly welcome passionate educators and staff to submit their CV and portfolio to our",
        "id": ". Kami menyambut hangat para pendidik dan staf yang berdedikasi untuk mengirimkan CV serta portofolio mereka ke",
        "ar": ". نرحب ترحيباً حاراً بالمعلمين والموظفين الشغوفين لتقديم سيرهم الذاتية وملفات أعمالهم إلى"
    },
    "@jacos.school": {
        "en": "@jacos.school",
        "id": "@jacos.school",
        "ar": "@jacos.school"
    },
    "@jacos_id": {
        "en": "@jacos_id",
        "id": "@jacos_id",
        "ar": "@jacos_id"
    },
    "← Kembali ke Halaman Sebelumnya": {
        "en": "← Back to Previous Page",
        "id": "← Kembali ke Halaman Sebelumnya",
        "ar": "→ العودة إلى الصفحة السابقة"
    },
    "← Prev": {
        "en": "← Prev",
        "id": "← Sebelumnya",
        "ar": "السابق"
    },
    "© 2026 Jakarta Cosmopolite Islamic School (JACOS). All Rights Reserved.": {
        "en": "© 2026 Jakarta Cosmopolite Islamic School (JACOS). All Rights Reserved.",
        "id": "© 2026 Jakarta Cosmopolite Islamic School (JACOS). Hak Cipta Dilindungi.",
        "ar": "© 2026 مدرسة جاكرتا كوزموبوليت الإسلامية (JACOS). جميع الحقوق محفوظة."
    },
    "© 2026 Jakarta Cosmopolite Islamic School (JACOS). Nurturing Faith • Building Character • Inspiring Joyful Learning.": {
        "en": "© 2026 Jakarta Cosmopolite Islamic School (JACOS). Nurturing Faith • Building Character • Inspiring Joyful Learning.",
        "id": "© 2026 Jakarta Cosmopolite Islamic School (JACOS). Menumbuhkan Iman • Membangun Karakter • Menginspirasi Pembelajaran yang Menyenangkan.",
        "ar": "© 2026 مدرسة جاكرتا كوزموبوليت الإسلامية (JACOS). غرس الإيمان • بناء الشخصية • إلهام التعلم الممتع."
    },
    "• Global Brotherhood": {
        "en": "• Global Brotherhood",
        "id": "• Persaudaraan Global",
        "ar": "• الأخوة العالمية"
    },
    "• Joyful Discovery": {
        "en": "• Joyful Discovery",
        "id": "• Eksplorasi yang Menyenangkan",
        "ar": "• الاستكشاف الممتع"
    },
    "• Noble Adab & Faith": {
        "en": "• Noble Adab & Faith",
        "id": "• Adab Mulia & Keimanan",
        "ar": "• الأدب الرفيع والإيمان"
    },
    "1 Kursi Peserta": {
        "en": "1 Participant Seat",
        "id": "1 Kursi Peserta",
        "ar": "مقعد مشارك واحد"
    },
    "1 Orang": {
        "en": "1 Person",
        "id": "1 Orang",
        "ar": "شخص واحد"
    },
    "1. Preschool & Kindergarten": {
        "en": "1. Preschool & Kindergarten",
        "id": "1. Prasekolah & TK",
        "ar": "1. التمهيدي ورياض الأطفال"
    },
    "2 Kursi (Ayah & Bunda)": {
        "en": "2 Seats (Father & Mother)",
        "id": "2 Kursi (Ayah & Bunda)",
        "ar": "مقعدان (الأب والأم)"
    },
    "2 Orang": {
        "en": "2 People",
        "id": "2 Orang",
        "ar": "شخصان"
    },
    "2. Primary School": {
        "en": "2. Primary School",
        "id": "2. Sekolah Dasar (SD)",
        "ar": "2. المرحلة الابتدائية"
    },
    "32+ Years Global Expertise": {
        "en": "32+ Years Global Expertise",
        "id": "32+ Tahun Keahlian Global",
        "ar": "+32 عاماً من الخبرة العالمية"
    },
    "32+ Yrs Curriculum": {
        "en": "32+ Yrs Curriculum",
        "id": "32+ Thn Kurikulum",
        "ar": "+32 عاماً في المناهج"
    },
    "5 Core Programs": {
        "en": "5 Core Programs",
        "id": "5 Program Inti",
        "ar": "5 برامج أساسية"
    },
    "5-Min English Demo Video Link": {
        "en": "5-Min English Demo Video Link",
        "id": "Tautan Video Demo Mengajar Bahasa Inggris (5 Menit)",
        "ar": "رابط فيديو عرض تدريسي بالإنجليزية (5 دقائق)"
    },
    "A holistic synthesis of global STEAM standards, active trilingual immersion (English, Arabic & Bahasa Indonesia), and authentic Islamic education rooted in the Qur'an and Sunnah.": {
        "en": "A holistic synthesis of global STEAM standards, active trilingual immersion (English, Arabic & Bahasa Indonesia), and authentic Islamic education rooted in the Qur'an and Sunnah.",
        "id": "Perpaduan holistik antara standar STEAM global, imersi aktif tiga bahasa (Inggris, Arab & Bahasa Indonesia), serta pendidikan Islam autentik yang berakar pada Al-Qur'an dan Sunnah.",
        "ar": "مزيج متكامل يجمع بين معايير STEAM العالمية، والانغماس النشط في ثلاث لغات (الإنجليزية والعربية والإندونيسية)، والتربية الإسلامية الأصيلة المتجذرة في القرآن والسنة."
    },
    "A learning journey that encourages children to think independently, express their ideas, and put Islamic values into practice.": {
        "en": "A learning journey that encourages children to think independently, express their ideas, and put Islamic values into practice.",
        "id": "Perjalanan belajar yang mendorong anak untuk berpikir mandiri, mengekspresikan ide-ide mereka, dan mengamalkan nilai-nilai Islam dalam kehidupan sehari-hari.",
        "ar": "رحلة تعليمية تشجع الأطفال على التفكير المستقل والتعبير عن أفكارهم وتطبيق القيم الإسلامية عملياً."
    },
    "A place where children feel safe, understood, and encouraged to participate, embrace challenges, and grow in confidence.": {
        "en": "A place where children feel safe, understood, and encouraged to participate, embrace challenges, and grow in confidence.",
        "id": "Tempat di mana anak-anak merasa aman, dipahami, dan didukung untuk berpartisipasi, menyambut tantangan, serta tumbuh dengan penuh percaya diri.",
        "ar": "بيئة يشعر فيها الأطفال بالأمان والتفهم والتشجيع على المشاركة، وخوض التحديات، والنمو بثقة."
    },
    "A primary education that connects international academic expectations with a thoughtful understanding of how children learn and develop.": {
        "en": "A primary education that connects international academic expectations with a thoughtful understanding of how children learn and develop.",
        "id": "Pendidikan dasar yang menghubungkan standar akademik internasional dengan pemahaman mendalam tentang bagaimana anak-anak belajar dan berkembang.",
        "ar": "تعليم ابتدائي يربط بين المعايير الأكاديمية الدولية والفهم العميق لكيفية تعلم الأطفال وتطورهم."
    },
    "A respectful, supportive, and bullying free workplace that values teacher well being, creativity, and work-life harmony.": {
        "en": "A respectful, supportive, and bullying free workplace that values teacher well being, creativity, and work-life harmony.",
        "id": "Lingkungan kerja yang saling menghargai, suportif, dan bebas perundungan yang menjunjung kesejahteraan guru, kreativitas, dan keseimbangan hidup.",
        "ar": "بيئة عمل محترمة وداعمة وخالية من التنمر تقدر رفاهية المعلمين وإبداعهم والتوازن بين العمل والحياة."
    },
    "a safe, clean, and inspiring place for students to explore, ask questions, and learn to lead with kindness. Here, we develop a generation that is spiritually grounded, intellectually curious, creative, and ready to compete on the global stage.": {
        "en": "a safe, clean, and inspiring place for students to explore, ask questions, and learn to lead with kindness. Here, we develop a generation that is spiritually grounded, intellectually curious, creative, and ready to compete on the global stage.",
        "id": "tempat yang aman, bersih, dan menginspirasi bagi siswa untuk bereksplorasi, bertanya, dan belajar memimpin dengan kebaikan. Di sini, kami membina generasi yang kokoh spiritualnya, memiliki rasa ingin tahu intelektual, kreatif, dan siap bersaing di panggung global.",
        "ar": "مكاناً آمناً ونظيفاً وملهماً للطلاب للاستكشاف وطرح الأسئلة وتعلم القيادة بلطف. هنا ننشئ جيلاً راسخ الإيمان، شغوفاً بالمعرفة، مبدعاً، ومستعداً للمنافسة على الساحة العالمية."
    },
    "A Supportive Learning Environment": {
        "en": "A Supportive Learning Environment",
        "id": "Lingkungan Belajar yang Suportif",
        "ar": "بيئة تعليمية داعمة"
    },
    "A warm, secure \"second home\" where young learners take their first joyful steps into social interaction, sensory discovery, motor coordination, and loving Islamic habits.": {
        "en": "A warm, secure \"second home\" where young learners take their first joyful steps into social interaction, sensory discovery, motor coordination, and loving Islamic habits.",
        "id": "\"Rumah kedua\" yang hangat dan aman di mana pembelajar cilik mengambil langkah gembira pertama mereka dalam interaksi sosial, eksplorasi sensorik, koordinasi motorik, dan pembiasaan Islami yang penuh kasih.",
        "ar": "\"بيت ثانٍ\" دافئ وآمن يخطو فيه المتعلمون الصغار خطواتهم الأولى المبهجة نحو التفاعل الاجتماعي والاستكشاف الحسي والتناسق الحركي والعادات الإسلامية المحببة."
    },
    "Academic Director": {
        "en": "Academic Director",
        "id": "Direktur Akademik",
        "ar": "المدير الأكاديمي"
    },
    "Academic Excellence": {
        "en": "Academic Excellence",
        "id": "Keunggulan Akademik",
        "ar": "التميز الأكاديمي"
    },
    "ACADEMIC EXCELLENCE": {
        "en": "ACADEMIC EXCELLENCE",
        "id": "KEUNGGULAN AKADEMIK",
        "ar": "التميز الأكاديمي"
    },
    "Academic Pathways &": {
        "en": "Academic Pathways &",
        "id": "Jalur Akademik &",
        "ar": "المسارات الأكاديمية و"
    },
    "Academic Year 2026 / 2027": {
        "en": "Academic Year 2026 / 2027",
        "id": "Tahun Ajaran 2026 / 2027",
        "ar": "العام الدراسي 2026 / 2027"
    },
    "Academic Year 2027/2028": {
        "en": "Academic Year 2027/2028",
        "id": "Tahun Ajaran 2027/2028",
        "ar": "العام الدراسي 2027/2028"
    },
    "Active Arabic": {
        "en": "Active Arabic",
        "id": "Bahasa Arab Aktif",
        "ar": "اللغة العربية النشطة"
    },
    "Activities": {
        "en": "Activities",
        "id": "Kegiatan",
        "ar": "الأنشطة"
    },
    "Adab": {
        "en": "Adab",
        "id": "Adab",
        "ar": "الأدب"
    },
    "Adab Before Knowledge": {
        "en": "Adab Before Knowledge",
        "id": "Adab Sebelum Ilmu",
        "ar": "الأدب قبل العلم"
    },
    "Administration & Operations": {
        "en": "Administration & Operations",
        "id": "Administrasi & Operasional",
        "ar": "الإدارة والعمليات"
    },
    "Administration & Support": {
        "en": "Administration & Support",
        "id": "Administrasi & Dukungan",
        "ar": "الإدارة والدعم"
    },
    "Admission": {
        "en": "Admission",
        "id": "Pendaftaran",
        "ar": "القبول والتسجيل"
    },
    "Admission Procedure": {
        "en": "Admission Procedure",
        "id": "Prosedur Pendaftaran",
        "ar": "إجراءات القبول"
    },
    "admission@jacos.id": {
        "en": "admission@jacos.id",
        "id": "admission@jacos.id",
        "ar": "admission@jacos.id"
    },
    "Admissions & Inquiries": {
        "en": "Admissions & Inquiries",
        "id": "Admisi & Informasi",
        "ar": "القبول والاستفسارات"
    },
    "Admissions 2026 / 2027": {
        "en": "Admissions 2026 / 2027",
        "id": "Pendaftaran 2026 / 2027",
        "ar": "القبول للعام الدراسي 2026 / 2027"
    },
    "Ages 2.5 – 4 Years": {
        "en": "Ages 2.5 – 4 Years",
        "id": "Usia 2.5 – 4 Tahun",
        "ar": "الأعمار 2.5 – 4 سنوات"
    },
    "AGES 2.5 – 6 YEARS": {
        "en": "AGES 2.5 – 6 YEARS",
        "id": "USIA 2.5 – 6 TAHUN",
        "ar": "الأعمار 2.5 – 6 سنوات"
    },
    "Ages 2.5 – 6 Years (P1–P2 & K1–K2)": {
        "en": "Ages 2.5 – 6 Years (P1–P2 & K1–K2)",
        "id": "Usia 2.5 – 6 Tahun (P1–P2 & K1–K2)",
        "ar": "الأعمار 2.5 – 6 سنوات (P1–P2 و K1–K2)"
    },
    "Ages 4 – 6 Years": {
        "en": "Ages 4 – 6 Years",
        "id": "Usia 4 – 6 Tahun",
        "ar": "الأعمار 4 – 6 سنوات"
    },
    "AGES 6 – 12 YEARS": {
        "en": "AGES 6 – 12 YEARS",
        "id": "USIA 6 – 12 TAHUN",
        "ar": "الأعمار 6 – 12 سنة"
    },
    "Ages 6 – 12 Years (Grades 1 – 6)": {
        "en": "Ages 6 – 12 Years (Grades 1 – 6)",
        "id": "Usia 6 – 12 Tahun (Kelas 1 – 6 SD)",
        "ar": "الأعمار 6 – 12 سنة (الصفوف 1 – 6)"
    },
    "Ages 6 – 12 Years (Grades 1–6)": {
        "en": "Ages 6 – 12 Years (Grades 1–6)",
        "id": "Usia 6 – 12 Tahun (Kelas 1–6 SD)",
        "ar": "الأعمار 6 – 12 سنة (الصفوف 1–6)"
    },
    "Akhlaqul Karimah": {
        "en": "Akhlaqul Karimah",
        "id": "Akhlaqul Karimah",
        "ar": "الأخلاق الكريمة"
    },
    "Alamat Email (Wajib untuk E-Ticket) *": {
        "en": "Email Address (Required for E-Ticket) *",
        "id": "Alamat Email (Wajib untuk E-Ticket) *",
        "ar": "البريد الإلكتروني (مطلوب لإرسال التذكرة الإلكترونية) *"
    },
    "Al-Azhar University • IIUM Malaysia": {
        "en": "Al-Azhar University • IIUM Malaysia",
        "id": "Universitas Al-Azhar • IIUM Malaysia",
        "ar": "جامعة الأزهر • الجامعة الإسلامية العالمية بماليزيا"
    },
    "All Departments": {
        "en": "All Departments",
        "id": "Semua Departemen",
        "ar": "جميع الأقسام"
    },
    "All Items": {
        "en": "All Items",
        "id": "Semua Produk",
        "ar": "جميع المنتجات"
    },
    "All News ()": {
        "en": "All News",
        "id": "Semua Berita",
        "ar": "جميع الأخبار"
    },
    "All Profiles": {
        "en": "All Profiles",
        "id": "Semua Profil",
        "ar": "جميع الملفات"
    },
    "All Profiles Directory": {
        "en": "All Profiles Directory",
        "id": "Direktori Semua Profil",
        "ar": "دليل جميع الملفات الشخصية"
    },
    "All profiles have been loaded": {
        "en": "All profiles have been loaded",
        "id": "Semua profil telah dimuat",
        "ar": "تم تحميل جميع الملفات الشخصية"
    },
    "amanah": {
        "en": "amanah",
        "id": "amanah",
        "ar": "أمانة"
    },
    "Ananda: ()": {
        "en": "Student:",
        "id": "Ananda:",
        "ar": "الطالب/ـة:"
    },
    "Apply Now": {
        "en": "Apply Now",
        "id": "Daftar Sekarang",
        "ar": "قدّم الآن"
    },
    "Apply Online or Join Our Educator Talent Pool": {
        "en": "Apply Online or Join Our Educator Talent Pool",
        "id": "Lamar Online atau Bergabung dengan Talent Pool Pendidik Kami",
        "ar": "قدّم عبر الإنترنت أو انضم إلى قاعدة الكفاءات التعليمية"
    },
    "Applying for an open position or registering interest for future roles? Send your complete application package directly to": {
        "en": "Applying for an open position or registering interest for future roles? Send your complete application package directly to",
        "id": "Melamar posisi yang tersedia atau mendaftarkan minat untuk posisi mendatang? Kirimkan berkas lamaran lengkap Anda langsung ke",
        "ar": "هل تتقدم لوظيفة شاغرة أو تسجل اهتمامك بفرص مستقبلية؟ أرسل ملف التقديم الكامل مباشرةً إلى"
    },
    "AR": {
        "en": "AR",
        "id": "AR",
        "ar": "AR"
    },
    "Arabic": {
        "en": "Arabic",
        "id": "Bahasa Arab",
        "ar": "اللغة العربية"
    },
    "Arsip lengkap kegiatan siswa, prestasi, inovasi kurikulum, dan wawasan parenting Jakarta Cosmopolite Islamic School.": {
        "en": "Complete archive of student activities, achievements, curriculum innovations, and parenting insights from Jakarta Cosmopolite Islamic School.",
        "id": "Arsip lengkap kegiatan siswa, prestasi, inovasi kurikulum, dan wawasan parenting Jakarta Cosmopolite Islamic School.",
        "ar": "الأرشيف الكامل لأنشطة الطلاب وإنجازاتهم وابتكارات المناهج ورؤى التربية الأسرية في مدرسة جاكرتا كوزموبوليت الإسلامية."
    },
    "Article Primary": {
        "en": "Primary Articles",
        "id": "Artikel SD (Primary)",
        "ar": "مقالات المرحلة الابتدائية"
    },
    "Articles": {
        "en": "Articles",
        "id": "Artikel",
        "ar": "المقالات"
    },
    "Artikel berita terbaru akan segera ditampilkan di halaman ini.": {
        "en": "The latest news articles will be displayed on this page soon.",
        "id": "Artikel berita terbaru akan segera ditampilkan di halaman ini.",
        "ar": "سيتم عرض أحدث المقالات الإخبارية في هذه الصفحة قريباً."
    },
    "Arts, Sports & Sunnah Activities": {
        "en": "Arts, Sports & Sunnah Activities",
        "id": "Seni, Olahraga & Aktivitas Sunnah",
        "ar": "الفنون والرياضة والأنشطة السنية"
    },
    "As an entrepreneur, she believes that women must be strong and independent. She masterfully blends professional excellence with Islamic values.": {
        "en": "As an entrepreneur, she believes that women must be strong and independent. She masterfully blends professional excellence with Islamic values.",
        "id": "Sebagai seorang wirausahawan, beliau meyakini bahwa perempuan harus tangguh dan mandiri. Beliau memadukan keunggulan profesional dengan nilai-nilai Islam secara harmonis.",
        "ar": "بصفتها رائدة أعمال، تؤمن بأن المرأة يجب أن تكون قوية ومستقلة، وهي تمزج ببراعة بين التميز المهني والقيم الإسلامية."
    },
    "Asesmen dijadwalkan oleh tim admisi setelah formulir pendaftaran dikirim. Detail prosesnya akan diinformasikan kepada orang tua.": {
        "en": "The assessment is scheduled by our admissions team after the registration form is submitted. Full process details will be shared with parents.",
        "id": "Asesmen dijadwalkan oleh tim admisi setelah formulir pendaftaran dikirim. Detail prosesnya akan diinformasikan kepada orang tua.",
        "ar": "يتم تحديد موعد التقييم من قبل فريق القبول بعد إرسال استمارة التسجيل، وسيتم إبلاغ أولياء الأمور بكافة تفاصيل الإجراءات."
    },
    "Ask about our Primary programme and entry requirements.": {
        "en": "Ask about our Primary programme and entry requirements.",
        "id": "Tanyakan mengenai program Sekolah Dasar (Primary) dan persyaratan pendaftaran kami.",
        "ar": "استفسر عن برنامج المرحلة الابتدائية وشروط القبول لدينا."
    },
    "Asking questions, exploring ideas, and applying knowledge through meaningful activities.": {
        "en": "Asking questions, exploring ideas, and applying knowledge through meaningful activities.",
        "id": "Mengajukan pertanyaan, mengeksplorasi gagasan, dan menerapkan ilmu melalui aktivitas yang bermakna.",
        "ar": "طرح الأسئلة واستكشاف الأفكار وتطبيق المعرفة من خلال أنشطة هادفة."
    },
    "Assalamu'alaikum Warahmatullahi Wabarakatuh. Thank you for visiting the official website of": {
        "en": "Assalamu'alaikum Warahmatullahi Wabarakatuh. Thank you for visiting the official website of",
        "id": "Assalamu'alaikum Warahmatullahi Wabarakatuh. Terima kasih telah mengunjungi situs web resmi",
        "ar": "السلام عليكم ورحمة الله وبركاته. نشكركم على زيارة الموقع الرسمي لـ"
    },
    "Assoc. Prof. Dr. KH. Didi Supandi, Lc., M.A.": {
        "en": "Assoc. Prof. Dr. KH. Didi Supandi, Lc., M.A.",
        "id": "Assoc. Prof. Dr. KH. Didi Supandi, Lc., M.A.",
        "ar": "الأستاذ المشارك الدكتور كياهي الحاج ديدي سوباندي"
    },
    "At": {
        "en": "At",
        "id": "Di",
        "ar": "في"
    },
    "At JACOS, teaching is more than a profession it is an": {
        "en": "At JACOS, teaching is more than a profession it is an",
        "id": "Di JACOS, mengajar lebih dari sekadar profesi, melainkan sebuah",
        "ar": "في جاكوس، التدريس أكثر من مجرد مهنة؛ إنه"
    },
    "Ayah Dimas": {
        "en": "Mr. Dimas",
        "id": "Ayah Dimas",
        "ar": "الأب ديماس"
    },
    "Ayah Farhan": {
        "en": "Mr. Farhan",
        "id": "Ayah Farhan",
        "ar": "الأب فرحان"
    },
    "Baca Selengkapnya": {
        "en": "Read More",
        "id": "Baca Selengkapnya",
        "ar": "اقرأ المزيد"
    },
    "Back": {
        "en": "Back",
        "id": "Kembali",
        "ar": "رجوع"
    },
    "Back to Homepage": {
        "en": "Back to Homepage",
        "id": "Kembali ke Beranda",
        "ar": "العودة إلى الصفحة الرئيسية"
    },
    "Back to Homepage Spotlight": {
        "en": "Back to Homepage Spotlight",
        "id": "Kembali ke Sorotan Beranda",
        "ar": "العودة إلى الصفحة الرئيسية"
    },
    "Bagaimana bahasa Inggris dan Arab dapat dipraktikkan tanpa tekanan melalui rutinitas keseharian yang menyenangkan dan penuh afirmasi positif.": {
        "en": "How English and Arabic can be practiced naturally without pressure through joyful daily routines filled with positive affirmation.",
        "id": "Bagaimana bahasa Inggris dan Arab dapat dipraktikkan tanpa tekanan melalui rutinitas keseharian yang menyenangkan dan penuh afirmasi positif.",
        "ar": "كيف يمكن ممارسة اللغتين الإنجليزية والعربية دون ضغوط من خلال روتين يومي ممتع مليء بالتشجيع الإيجابي."
    },
    "Bahasa Indonesia": {
        "en": "Bahasa Indonesia",
        "id": "Bahasa Indonesia",
        "ar": "اللغة الإندونيسية"
    },
    "Bearie": {
        "en": "Bearie",
        "id": "Bearie",
        "ar": "بيري (Bearie)"
    },
    "Beli Sekarang di E-Commerce": {
        "en": "Buy Now on Official E-Commerce",
        "id": "Beli Sekarang di E-Commerce",
        "ar": "اشترِ الآن عبر المتجر الإلكتروني"
    },
    "below for upcoming academic intakes.": {
        "en": "below for upcoming academic intakes.",
        "id": "di bawah ini untuk periode penerimaan tahun ajaran mendatang.",
        "ar": "أدناه للدفعات الأكاديمية القادمة."
    },
    "Belum Ada Artikel Berita": {
        "en": "No News Articles Yet",
        "id": "Belum Ada Artikel Berita",
        "ar": "لا توجد مقالات إخبارية حالياً"
    },
    "Belum Ada Berita Terbaru": {
        "en": "No Latest News Yet",
        "id": "Belum Ada Berita Terbaru",
        "ar": "لا توجد أخبار جديدة حالياً"
    },
    "Belum Ada Berita Utama": {
        "en": "No Featured Headline Yet",
        "id": "Belum Ada Berita Utama",
        "ar": "لا توجد أخبار رئيسية حالياً"
    },
    "Belum Ada Data Profil yang Ditampilkan": {
        "en": "No Profile Data Displayed Yet",
        "id": "Belum Ada Data Profil yang Ditampilkan",
        "ar": "لا توجد بيانات ملفات شخصية معروضة حالياً"
    },
    "Belum Ada Jadwal Open House": {
        "en": "No Open House Schedule Available Yet",
        "id": "Belum Ada Jadwal Open House",
        "ar": "لا يوجد جدول متاح لليوم المفتوح حالياً"
    },
    "Belum ada yang dijual": {
        "en": "No Items Available Yet",
        "id": "Belum ada yang dijual",
        "ar": "لا توجد منتجات معروضة للبيع حالياً"
    },
    "Book Free Trial Class": {
        "en": "Book Free Trial Class",
        "id": "Daftar Kelas Percobaan Gratis",
        "ar": "احجز حصة تجريبية مجانية"
    },
    "Building a joyful foundation of Islamic faith, noble manners (Adab), sensory discovery, and trilingual readiness in a warm, play based environment.": {
        "en": "Building a joyful foundation of Islamic faith, noble manners (Adab), sensory discovery, and trilingual readiness in a warm, play based environment.",
        "id": "Membangun fondasi keimanan Islam yang menyenangkan, adab mulia, eksplorasi sensorik, dan kesiapan tiga bahasa dalam lingkungan bermain yang hangat.",
        "ar": "بناء أساس مبهج من العقيدة الإسلامية والآداب النبيلة والاستكشاف الحسي والاستعداد ثلاثي اللغات في بيئة دافئة قائمة على اللعب."
    },
    "Building Character": {
        "en": "Building Character",
        "id": "Membangun Karakter",
        "ar": "بناء الشخصية"
    },
    "Bunda Kyora": {
        "en": "Mrs. Kyora",
        "id": "Bunda Kyora",
        "ar": "والدة كيورا"
    },
    "Bunda Rania": {
        "en": "Mrs. Rania",
        "id": "Bunda Rania",
        "ar": "والدة رانيا"
    },
    "Buy Now": {
        "en": "Buy Now",
        "id": "Beli Sekarang",
        "ar": "اشترِ الآن"
    },
    "Cancel": {
        "en": "Cancel",
        "id": "Batal",
        "ar": "إلغاء"
    },
    "Candidate Profile": {
        "en": "Candidate Profile",
        "id": "Profil Kandidat",
        "ar": "ملف المرشح"
    },
    "Cap": {
        "en": "Cap",
        "id": "Topi",
        "ar": "قبعة"
    },
    "Career": {
        "en": "Career",
        "id": "Karier",
        "ar": "الوظائف"
    },
    "Career & Educator Opportunities at JACOS": {
        "en": "Career & Educator Opportunities at JACOS",
        "id": "Peluang Karier & Pendidik di JACOS",
        "ar": "الفرص الوظيفية والتعليمية في جاكوس"
    },
    "Career & HRD": {
        "en": "Career & HRD",
        "id": "Karier & HRD",
        "ar": "الوظائف والموارد البشرية"
    },
    "Career: career@jacos.sch.id": {
        "en": "Career: career@jacos.sch.id",
        "id": "Karier: career@jacos.sch.id",
        "ar": "الوظائف: career@jacos.sch.id"
    },
    "career@jacos.sch.id": {
        "en": "career@jacos.sch.id",
        "id": "career@jacos.sch.id",
        "ar": "career@jacos.sch.id"
    },
    "career@jacos.sch.id / admission@jacos.id": {
        "en": "career@jacos.sch.id / admission@jacos.id",
        "id": "career@jacos.sch.id / admission@jacos.id",
        "ar": "career@jacos.sch.id / admission@jacos.id"
    },
    "Celebrating": {
        "en": "Celebrating",
        "id": "Merayakan",
        "ar": "الاحتفاء بـ"
    },
    "Celebrating Individuality": {
        "en": "Celebrating Individuality",
        "id": "Merayakan Keunikan Individu",
        "ar": "الاحتفاء بالتفرد والتميز"
    },
    "Character & Play Based": {
        "en": "Character & Play Based",
        "id": "Karakter & Berbasis Bermain",
        "ar": "بناء الشخصية والتعلم باللعب"
    },
    "Character & Play Based Learning": {
        "en": "Character & Play Based Learning",
        "id": "Pembelajaran Berbasis Karakter & Bermain",
        "ar": "بناء الشخصية والتعلم القائم على اللعب"
    },
    "Character Community:": {
        "en": "Character Community:",
        "id": "Komunitas Berkarakter:",
        "ar": "مجتمع القيم والشخصية:"
    },
    "Character Education & Play Based Learning": {
        "en": "Character Education & Play Based Learning",
        "id": "Pendidikan Karakter & Pembelajaran Berbasis Bermain",
        "ar": "التربية الأخلاقية والتعلم القائم على اللعب"
    },
    "CHAT US": {
        "en": "CHAT US",
        "id": "HUBUNGI KAMI",
        "ar": "تواصل معنا"
    },
    "Chat via WhatsApp →": {
        "en": "Chat via WhatsApp →",
        "id": "Chat via WhatsApp →",
        "ar": "تواصل عبر واتساب ←"
    },
    "Child's Age *": {
        "en": "Child's Age *",
        "id": "Usia Anak *",
        "ar": "عمر الطفل *"
    },
    "Child's Full Name *": {
        "en": "Child's Full Name *",
        "id": "Nama Lengkap Anak *",
        "ar": "الاسم الكامل للطفل *"
    },
    "Cinder Hollow": {
        "en": "Cinder Hollow",
        "id": "Cinder Hollow",
        "ar": "سيندر هولو (Cinder Hollow)"
    },
    "Class Schedule:": {
        "en": "Class Schedule:",
        "id": "Jadwal Kelas:",
        "ar": "جدول الحصص:"
    },
    "Close": {
        "en": "Close",
        "id": "Tutup",
        "ar": "إغلاق"
    },
    "Close Article": {
        "en": "Close Article",
        "id": "Tutup Artikel",
        "ar": "إغلاق المقال"
    },
    "Coba gunakan kata kunci pencarian atau kategori lainnya.": {
        "en": "Try using a different search keyword or selecting another category.",
        "id": "Coba gunakan kata kunci pencarian atau kategori lainnya.",
        "ar": "جرّب استخدام كلمة بحث أخرى أو اختيار فئة مختلفة."
    },
    "Co-Founder": {
        "en": "Co-Founder",
        "id": "Co-Founder (Pendiri Bersama)",
        "ar": "المؤسس المشارك"
    },
    "Communicating in English, Arabic & Indonesian": {
        "en": "Communicating in English, Arabic & Indonesian",
        "id": "Berkomunikasi dalam Bahasa Inggris, Arab & Indonesia",
        "ar": "التواصل باللغات الإنجليزية والعربية والإندونيسية"
    },
    "Complete Enrolment": {
        "en": "Complete Enrolment",
        "id": "Selesaikan Pendaftaran Ulang",
        "ar": "إتمام التسجيل النهائي"
    },
    "Complete the application and provide the required documents.": {
        "en": "Complete the application and provide the required documents.",
        "id": "Lengkapi formulir pendaftaran dan lampirkan dokumen yang dipersyaratkan.",
        "ar": "أكمل استمارة التقديم وقدّم المستندات المطلوبة."
    },
    "Complete the final requirements to confirm your child's place.": {
        "en": "Complete the final requirements to confirm your child's place.",
        "id": "Selesaikan persyaratan akhir untuk mengonfirmasi kursi putra/putri Anda.",
        "ar": "أكمل المتطلبات النهائية لتأكيد مقعد طفلك."
    },
    "Complete the initial application details below to begin Stage One (Application & Assessment) with our Admissions Team.": {
        "en": "Complete the initial application details below to begin Stage One (Application & Assessment) with our Admissions Team.",
        "id": "Lengkapi rincian pendaftaran awal di bawah ini untuk memulai Tahap Satu (Pendaftaran & Asesmen) bersama Tim Admisi kami.",
        "ar": "أكمل بيانات التقديم الأولية أدناه لبدء المرحلة الأولى (التقديم والتقييم) مع فريق القبول لدينا."
    },
    "Connect with Admissions": {
        "en": "Connect with Admissions",
        "id": "Hubungi Tim Admisi",
        "ar": "تواصل مع قسم القبول"
    },
    "Connecting Islamic teachings with daily worship, adab, and responsible choices.": {
        "en": "Connecting Islamic teachings with daily worship, adab, and responsible choices.",
        "id": "Menghubungkan ajaran Islam dengan ibadah harian, adab, dan pilihan yang bertanggung jawab.",
        "ar": "ربط التعاليم الإسلامية بالعبادات اليومية والآداب والاختيارات المسؤولة."
    },
    "Contact Admissions for Updates": {
        "en": "Contact Admissions for Updates",
        "id": "Hubungi Admisi untuk Info Terbaru",
        "ar": "تواصل مع قسم القبول لآخر المستجدات"
    },
    "Contact us": {
        "en": "Contact us",
        "id": "Hubungi kami",
        "ar": "اتصل بنا"
    },
    "Continuous Training": {
        "en": "Continuous Training",
        "id": "Pelatihan Berkelanjutan",
        "ar": "التدريب المستمر"
    },
    "Core Curriculum": {
        "en": "Core Curriculum",
        "id": "Kurikulum Inti",
        "ar": "المنهج الأساسي"
    },
    "Core Focus:": {
        "en": "Core Focus:",
        "id": "Fokus Utama:",
        "ar": "التركيز الأساسي:"
    },
    "COSMOPOLITE": {
        "en": "COSMOPOLITE",
        "id": "COSMOPOLITE",
        "ar": "كوزموبوليت"
    },
    "Courage & Leadership": {
        "en": "Courage & Leadership",
        "id": "Keberanian & Kepemimpinan",
        "ar": "الشجاعة والقيادة"
    },
    "Creativity & Agility": {
        "en": "Creativity & Agility",
        "id": "Kreativitas & Ketangkasan",
        "ar": "الإبداع والمرونة"
    },
    "Cross grade JACOS House System & Leadership": {
        "en": "Cross grade JACOS House System & Leadership",
        "id": "Sistem Asrama/House Lintas Kelas & Kepemimpinan JACOS",
        "ar": "نظام البيوت الطلابية والقيادة عبر الصفوف في جاكوس"
    },
    "Current": {
        "en": "Current",
        "id": "Daftar",
        "ar": "الحالية"
    },
    "Current Job Openings ()": {
        "en": "Current Job Openings",
        "id": "Lowongan Kerja Saat Ini",
        "ar": "الوظائف الشاغرة الحالية"
    },
    "CURRICULUM": {
        "en": "CURRICULUM",
        "id": "KURIKULUM INTERNASIONAL",
        "ar": "بمنهج دولي معتمد"
    },
    "Daily Campus Updates": {
        "en": "Daily Campus Updates",
        "id": "Kabar Harian Kampus",
        "ar": "التحديثات اليومية للحرم المدرسي"
    },
    "Daily Du'a, short Juz 30 Surahs & Prophetic Adab": {
        "en": "Daily Du'a, short Juz 30 Surahs & Prophetic Adab",
        "id": "Doa Harian, Surah-Surah Pendek Juz 30 & Adab Nabawi",
        "ar": "الأدعية اليومية، قصار سور جزء عمّ، والآداب النبوية"
    },
    "Dari Panggung Global ke Rumah Bangsa": {
        "en": "From the Global Stage to the Nation's Home",
        "id": "Dari Panggung Global ke Rumah Bangsa",
        "ar": "من الساحة العالمية إلى بيت الوطن"
    },
    "Data Diri & Email Konfirmasi": {
        "en": "Personal Details & Confirmation Email",
        "id": "Data Diri & Email Konfirmasi",
        "ar": "البيانات الشخصية والبريد الإلكتروني للتأكيد"
    },
    "Data Privacy:": {
        "en": "Data Privacy:",
        "id": "Privasi Data:",
        "ar": "خصوصية البيانات:"
    },
    "Dedicated Primary wing with Smart Classrooms & Labs": {
        "en": "Dedicated Primary wing with Smart Classrooms & Labs",
        "id": "Gedung Khusus SD dengan Ruang Kelas Pintar & Laboratorium",
        "ar": "جناح مخصص للمرحلة الابتدائية يضم فصولاً ذكية ومختبرات حديثة"
    },
    "Designed as a loving and bullying-free": {
        "en": "Designed as a loving and bullying-free",
        "id": "Dirancang sebagai lingkungan penuh kasih dan bebas perundungan",
        "ar": "صُممت كبيئة محبة وخالية من التنمر بمثابة"
    },
    "Deskripsi Produk": {
        "en": "Product Description",
        "id": "Deskripsi Produk",
        "ar": "وصف المنتج"
    },
    "Developing independence, taking responsibility, and learning to work with others.": {
        "en": "Developing independence, taking responsibility, and learning to work with others.",
        "id": "Mengembangkan kemandirian, memikul tanggung jawab, dan belajar bekerja sama dengan orang lain.",
        "ar": "تنمية الاستقلالية وتحمل المسؤولية وتعلم العمل التعاوني مع الآخرين."
    },
    "di panel Admin Filament, atau atur ulang kata kunci pencarian Anda.": {
        "en": "in the Filament Admin panel, or reset your search keyword.",
        "id": "di panel Admin Filament, atau atur ulang kata kunci pencarian Anda.",
        "ar": "في لوحة تحكم المشرف، أو أعد ضبط كلمة البحث الخاصة بك."
    },
    "Digital Board": {
        "en": "Digital Board",
        "id": "Papan Tulis Digital Interaktif",
        "ar": "اللوحة الرقمية التفاعلية"
    },
    "Digital Experience": {
        "en": "Digital Experience",
        "id": "Pengalaman Digital Anda",
        "ar": "تجربتكم الرقمية"
    },
    "Dirancang khusus untuk menumbuhkan rasa ingin tahu, kemandirian, dan kecintaan anak pada Al-Qur'an sejak usia dini.": {
        "en": "Specially designed to nurture children's curiosity, independence, and love for the Qur'an from an early age.",
        "id": "Dirancang khusus untuk menumbuhkan rasa ingin tahu, kemandirian, dan kecintaan anak pada Al-Qur'an sejak usia dini.",
        "ar": "مصمم خصيصاً لتنمية الفضول المعرفي والاستقلالية وحب القرآن الكريم لدى الطفل منذ الصغر."
    },
    "Discover everyday learning, school activities, and special events that bring our community together.": {
        "en": "Discover everyday learning, school activities, and special events that bring our community together.",
        "id": "Temukan pembelajaran sehari-hari, kegiatan sekolah, dan acara istimewa yang mempererat komunitas kami.",
        "ar": "اكتشف التعلم اليومي والأنشطة المدرسية والفعاليات الخاصة التي تجمع مجتمعنا المدرسي معاً."
    },
    "Discover JACOS in East Jakarta": {
        "en": "Discover JACOS in East Jakarta",
        "id": "Temukan JACOS di Jakarta Timur",
        "ar": "اكتشف مدرسة جاكوس في شرق جاكرتا"
    },
    "Discover joyful learning where Islamic values, character, and curiosity grow together - with English, Arabic, and Indonesian woven into the learning journey.": {
        "en": "Discover joyful learning where Islamic values, character, and curiosity grow together - with English, Arabic, and Indonesian woven into the learning journey.",
        "id": "Temukan pembelajaran menyenangkan di mana nilai-nilai Islam, karakter, dan rasa ingin tahu tumbuh bersama — dengan Bahasa Inggris, Arab, dan Indonesia yang menyatu dalam perjalanan belajar.",
        "ar": "اكتشف التعلم الممتع حيث تنمو القيم الإسلامية والشخصية والفضول المعرفي معاً — مع دمج اللغات الإنجليزية والعربية والإندونيسية في رحلة التعلم اليومية."
    },
    "Diverse co-curricular clubs across arts, sports, Sunnah athletics (archery & swimming), robotics, coding, and public speaking to discover and celebrate every student's unique gift.": {
        "en": "Diverse co-curricular clubs across arts, sports, Sunnah athletics (archery & swimming), robotics, coding, and public speaking to discover and celebrate every student's unique gift.",
        "id": "Beragam klub kokurikuler di bidang seni, olahraga, olahraga Sunnah (memanah & berenang), robotika, coding, dan public speaking untuk menemukan serta mengembangkan bakat unik setiap siswa.",
        "ar": "أندية لا صفية متنوعة تشمل الفنون والرياضة والرياضات السنية (الرماية والسباحة) والروبوتات والبرمجة والخطابة لاكتشاف موهبة كل طالب الفريدة وتنميتها."
    },
    "Does my child need to read the Qur'an fluently and speak English before enrolling?": {
        "en": "Does my child need to read the Qur'an fluently and speak English before enrolling?",
        "id": "Apakah anak saya harus sudah lancar membaca Al-Qur'an dan berbahasa Inggris sebelum mendaftar?",
        "ar": "هل يجب أن يتقن طفلي قراءة القرآن الكريم والتحدث بالإنجليزية قبل التسجيل؟"
    },
    "Download Brochure (PDF)": {
        "en": "Download Brochure (PDF)",
        "id": "Unduh Brosur (PDF)",
        "ar": "تحميل الكتيب التعريفي (PDF)"
    },
    "Download PDF E-Ticket": {
        "en": "Download PDF E-Ticket",
        "id": "Unduh PDF E-Ticket",
        "ar": "تحميل التذكرة الإلكترونية (PDF)"
    },
    "Download School Brochure": {
        "en": "Download School Brochure",
        "id": "Unduh Brosur Sekolah",
        "ar": "تحميل كتيب المدرسة"
    },
    "Dr. Nawar Ariffin": {
        "en": "Dr. Nawar Ariffin",
        "id": "Dr. Nawar Ariffin",
        "ar": "الدكتور نوار عريفين"
    },
    "EARLY CHILDHOOD EDUCATION": {
        "en": "EARLY CHILDHOOD EDUCATION",
        "id": "PENDIDIKAN ANAK USIA DINI",
        "ar": "تعليم الطفولة المبكرة"
    },
    "Early Education Expert": {
        "en": "Early Education Expert",
        "id": "Pakar Pendidikan Anak Usia Dini",
        "ar": "خبراء التعليم المبكر"
    },
    "EDiscover modern learning spaces and green surroundings that support your child's learning, creativity, and wellbeing.": {
        "en": "Discover modern learning spaces and green surroundings that support your child's learning, creativity, and wellbeing.",
        "id": "Temukan ruang belajar modern dan lingkungan hijau asri yang mendukung pembelajaran, kreativitas, dan kesejahteraan putra-putri Anda.",
        "ar": "اكتشف مساحات التعلم الحديثة والبيئة الخضراء التي تدعم تعلم طفلك وإبداعه ورفاهيته."
    },
    "Educating a Resilient Generation": {
        "en": "Educating a Resilient Generation",
        "id": "Mendidik Generasi yang Tangguh",
        "ar": "تعليم جيل مرن وقادر على التحدي"
    },
    "Education Levels": {
        "en": "Education Levels",
        "id": "Jenjang Pendidikan",
        "ar": "المراحل التعليمية"
    },
    "Education Summit": {
        "en": "Education Summit",
        "id": "KTT Pendidikan",
        "ar": "قمة التعليم"
    },
    "Education thrives when school and home walk together. Guided by national parenting experts, JACOS hosts regular": {
        "en": "Education thrives when school and home walk together. Guided by national parenting experts, JACOS hosts regular",
        "id": "Pendidikan berkembang pesat ketika sekolah dan rumah berjalan beriringan. Dipandu oleh pakar parenting nasional, JACOS rutin menyelenggarakan",
        "ar": "يزدهر التعليم عندما تسير المدرسة والمنزل معاً. بتوجيه من خبراء التربية الوطنيين، تنظم جاكوس بانتظام"
    },
    "Educator & Teacher Spotlight": {
        "en": "Educator & Teacher Spotlight",
        "id": "Sorotan Pendidik & Guru",
        "ar": "إنجازات المعلمين والتربويين"
    },
    "Elevator Acces": {
        "en": "Elevator Access",
        "id": "Akses Lift Modern",
        "ar": "مصعد حديث"
    },
    "Elly Risman Musa": {
        "en": "Elly Risman Musa",
        "id": "Elly Risman Musa",
        "ar": "إيلي ريسمان موسى"
    },
    "Email Address *": {
        "en": "Email Address *",
        "id": "Alamat Email *",
        "ar": "البريد الإلكتروني *"
    },
    "Empathy & Kindness": {
        "en": "Empathy & Kindness",
        "id": "Empati & Kebaikan Hati",
        "ar": "التعاطف واللطف"
    },
    "Empowering curious young minds with structured phonics, early numeracy, hands on science discovery, active trilingual conversation, and joyful Tahfiz Al-Qur'an.": {
        "en": "Empowering curious young minds with structured phonics, early numeracy, hands on science discovery, active trilingual conversation, and joyful Tahfiz Al-Qur'an.",
        "id": "Memberdayakan pikiran muda yang penuh rasa ingin tahu dengan fonik terstruktur, numerasi dini, penemuan sains langsung, percakapan aktif tiga bahasa, dan Tahfiz Al-Qur'an yang menyenangkan.",
        "ar": "تمكين العقول الصغيرة الشغوفة من خلال الصوتيات المنظمة، والحساب المبكر، والتجارب العلمية العملية، والمحادثة النشطة بثلاث لغات، وتحفيظ القرآن الكريم بأسلوب ممتع."
    },
    "Empowering future Muslim leaders through rigorous international STEAM academics, Qur'anic Tahfiz, and personalized talent incubation.": {
        "en": "Empowering future Muslim leaders through rigorous international STEAM academics, Qur'anic Tahfiz, and personalized talent incubation.",
        "id": "Memberdayakan calon pemimpin Muslim masa depan melalui akademik STEAM internasional yang unggul, Tahfiz Al-Qur'an, dan inkubasi bakat yang dipersonalisasi.",
        "ar": "تمكين قادة المستقبل المسلمين من خلال مناهج STEAM الدولية المتقدمة، وتحفيظ القرآن الكريم، ورعاية المواهب الفردية."
    },
    "EN": {
        "en": "EN",
        "id": "EN",
        "ar": "EN"
    },
    "English": {
        "en": "English",
        "id": "Bahasa Inggris",
        "ar": "اللغة الإنجليزية"
    },
    "English / Arabic Language Specialist": {
        "en": "English / Arabic Language Specialist",
        "id": "Spesialis Bahasa Inggris / Arab",
        "ar": "أخصائي اللغة الإنجليزية / العربية"
    },
    "English Immersion": {
        "en": "English Immersion",
        "id": "Imersi Bahasa Inggris",
        "ar": "الانغماس في اللغة الإنجليزية"
    },
    "Enquire Admission": {
        "en": "Enquire Admission",
        "id": "Tanya Pendaftaran",
        "ar": "استفسر عن القبول"
    },
    "Enquire Now": {
        "en": "Enquire Now",
        "id": "Hubungi Sekarang",
        "ar": "استفسر الآن"
    },
    "Equip students with future ready STEAM skills and active proficiency in English, Arabic, and Bahasa Indonesia.": {
        "en": "Equip students with future ready STEAM skills and active proficiency in English, Arabic, and Bahasa Indonesia.",
        "id": "Membekali siswa dengan keterampilan STEAM masa depan serta kemahiran aktif dalam Bahasa Inggris, Arab, dan Bahasa Indonesia.",
        "ar": "تزويد الطلاب بمهارات STEAM المستقبلية والكفاءة النشطة في اللغات الإنجليزية والعربية والإندونيسية."
    },
    "E-Ticket akan otomatis dikirimkan ke alamat email di bawah ini.": {
        "en": "Your confirmation E-Ticket will be automatically sent to the email address below.",
        "id": "E-Ticket akan otomatis dikirimkan ke alamat email di bawah ini.",
        "ar": "سيتم إرسال التذكرة الإلكترونية تلقائياً إلى عنوان البريد الإلكتروني أدناه."
    },
    "E-Ticket Telah Dikirim ke": {
        "en": "E-Ticket Has Been Sent to",
        "id": "E-Ticket Telah Dikirim ke",
        "ar": "تم إرسال التذكرة الإلكترونية إلى"
    },
    "Every element of Jakarta Cosmopolite Islamic School is thoughtfully crafted to deliver a world class Islamic educational experience in a safe, joyful, and inspiring environment.": {
        "en": "Every element of Jakarta Cosmopolite Islamic School is thoughtfully crafted to deliver a world class Islamic educational experience in a safe, joyful, and inspiring environment.",
        "id": "Setiap elemen di Jakarta Cosmopolite Islamic School dirancang dengan cermat untuk menghadirkan pengalaman pendidikan Islam berkelas dunia dalam lingkungan yang aman, menyenangkan, dan menginspirasi.",
        "ar": "صُمم كل عنصر في مدرسة جاكرتا كوزموبوليت الإسلامية بعناية لتقديم تجربة تعليمية إسلامية عالمية المستوى في بيئة آمنة ومبهجة وملهمة."
    },
    "Every small step taken today serves as a solid foundation for your child's future leadership and achievements.": {
        "en": "Every small step taken today serves as a solid foundation for your child's future leadership and achievements.",
        "id": "Setiap langkah kecil yang diambil hari ini menjadi fondasi kokoh bagi kepemimpinan dan prestasi masa depan putra-putri Anda.",
        "ar": "كل خطوة صغيرة تُتخذ اليوم تشكل أساساً متيناً لقيادة طفلك وإنجازاته في المستقبل."
    },
    "Excellence": {
        "en": "Excellence",
        "id": "Keunggulan",
        "ar": "التميز"
    },
    "Excellent Extracurricullar Program": {
        "en": "Excellent Extracurricular Program",
        "id": "Program Ekstrakurikuler Unggulan",
        "ar": "برامج أنشطة لا صفية متميزة"
    },
    "Executive Advisor": {
        "en": "Executive Advisor",
        "id": "Penasihat Eksekutif",
        "ar": "المستشار التنفيذي"
    },
    "Expanding the JACOS vision into a full day elementary school integrating Qur'anic scholarship, advanced STEAM laboratories, and international Olympiad mentorship.": {
        "en": "Expanding the JACOS vision into a full day elementary school integrating Qur'anic scholarship, advanced STEAM laboratories, and international Olympiad mentorship.",
        "id": "Memperluas visi JACOS ke jenjang Sekolah Dasar sehari penuh yang memadukan keilmuan Al-Qur'an, laboratorium STEAM modern, dan pembinaan Olimpiade internasional.",
        "ar": "توسيع رؤية جاكوس إلى مدرسة ابتدائية بنظام اليوم الكامل تدمج علوم القرآن الكريم ومختبرات STEAM المتقدمة والإرشاد للأولمبيادات الدولية."
    },
    "Experience Our Programs in Person": {
        "en": "Experience Our Programs in Person",
        "id": "Rasakan Langsung Program Kami",
        "ar": "اختبر برامجنا التعليمية عن قرب"
    },
    "Explore All Profiles": {
        "en": "Explore All Profiles",
        "id": "Jelajahi Semua Profil",
        "ar": "استكشف جميع الملفات"
    },
    "Explore Kindergarten Class": {
        "en": "Explore Kindergarten Class",
        "id": "Jelajahi Kelas TK (Kindergarten)",
        "ar": "استكشف صف رياض الأطفال"
    },
    "Explore Life at JACOS": {
        "en": "Explore Life at JACOS",
        "id": "Jelajahi Kehidupan di JACOS",
        "ar": "استكشف الحياة في جاكوس"
    },
    "Explore our exclusive collection of T-Shirts, Hoodies, Sweaters, Caps, and Stickers. Click any item to purchase directly via our official E-Commerce store.": {
        "en": "Explore our exclusive collection of T-Shirts, Hoodies, Sweaters, Caps, and Stickers. Click any item to purchase directly via our official E-Commerce store.",
        "id": "Jelajahi koleksi eksklusif T-Shirt, Hoodie, Sweater, Topi, dan Stiker kami. Klik produk mana saja untuk membeli langsung melalui toko E-Commerce resmi kami.",
        "ar": "استكشف مجموعتنا الحصرية من القمصان والسترات والقبعات والملصقات. انقر على أي منتج للشراء مباشرةً عبر متجرنا الإلكتروني الرسمي."
    },
    "Explore Preschool Class": {
        "en": "Explore Preschool Class",
        "id": "Jelajahi Kelas Prasekolah",
        "ar": "استكشف صف المرحلة التمهيدية"
    },
    "Explore Programs": {
        "en": "Explore Programs",
        "id": "Jelajahi Program",
        "ar": "استكشف البرامج"
    },
    "Explore teaching, academic support, and administrative career opportunities at Jakarta Cosmopolite Islamic School.": {
        "en": "Explore teaching, academic support, and administrative career opportunities at Jakarta Cosmopolite Islamic School.",
        "id": "Jelajahi peluang karier mengajar, dukungan akademik, dan administrasi di Jakarta Cosmopolite Islamic School.",
        "ar": "استكشف الفرص الوظيفية في التدريس والدعم الأكاديمي والإدارة في مدرسة جاكرتا كوزموبوليت الإسلامية."
    },
    "Explore the learning approach, everyday experiences, and values that shape your child's next chapter.": {
        "en": "Explore the learning approach, everyday experiences, and values that shape your child's next chapter.",
        "id": "Jelajahi pendekatan pembelajaran, pengalaman keseharian, dan nilai-nilai yang membentuk babak baru perjalanan putra-putri Anda.",
        "ar": "استكشف منهجية التعلم والتجارب اليومية والقيم التي تشكل الفصل القادم من حياة طفلك."
    },
    "Explore the steps towards joining our school community.": {
        "en": "Explore the steps towards joining our school community.",
        "id": "Pelajari langkah-langkah untuk bergabung bersama komunitas sekolah kami.",
        "ar": "تعرّف على خطوات الانضمام إلى مجتمعنا المدرسي."
    },
    "Exploring education in the digital age and the complexities of a globally connected world.": {
        "en": "Exploring education in the digital age and the complexities of a globally connected world.",
        "id": "Mengeksplorasi dunia pendidikan di era digital serta dinamika dunia yang saling terhubung secara global.",
        "ar": "استكشاف التعليم في العصر الرقمي وتحديات العالم المترابط عالمياً."
    },
    "FAITH & VALUES": {
        "en": "FAITH & VALUES",
        "id": "IMAN & NILAI ISLAMI",
        "ar": "الإيمان والقيم"
    },
    "Family Consultations": {
        "en": "Family Consultations",
        "id": "Konsultasi Keluarga",
        "ar": "الاستشارات الأسرية"
    },
    "Family Program Enrichment": {
        "en": "Family Program Enrichment",
        "id": "Pengayaan Program Keluarga",
        "ar": "إثراء البرامج الأسرية"
    },
    "Featured Headline •": {
        "en": "Featured Headline •",
        "id": "Berita Utama •",
        "ar": "العنوان الرئيسي •"
    },
    "Fill out the form below or email your full bundle to": {
        "en": "Fill out the form below or email your full bundle to",
        "id": "Isi formulir di bawah ini atau kirimkan berkas lengkap Anda melalui email ke",
        "ar": "املأ الاستمارة أدناه أو أرسل ملفك الكامل عبر البريد الإلكتروني إلى"
    },
    "Fine & gross motor skills, sensory play & trilingual exposure": {
        "en": "Fine & gross motor skills, sensory play & trilingual exposure",
        "id": "Keterampilan motorik halus & kasar, bermain sensorik & pengenalan tiga bahasa",
        "ar": "المهارات الحركية الدقيقة والكبيرة، اللعب الحسي، والتعرض لثلاث لغات"
    },
    "Follow Daily Stories & Reels at JACOS": {
        "en": "Follow Daily Stories & Reels at JACOS",
        "id": "Ikuti Kisah Harian & Reels di JACOS",
        "ar": "تابع القصص والمقاطع اليومية في جاكوس"
    },
    "Follow the assessment arranged by our admissions team.": {
        "en": "Follow the assessment arranged by our admissions team.",
        "id": "Ikuti sesi observasi dan asesmen yang dijadwalkan oleh tim admisi kami.",
        "ar": "شارك في التقييم الذي ينظمه فريق القبول لدينا."
    },
    "Foppy": {
        "en": "Foppy",
        "id": "Foppy",
        "ar": "فوبي (Foppy)"
    },
    "for international science and global discourse,": {
        "en": "for international science and global discourse,",
        "id": "untuk sains internasional dan wacana global,",
        "ar": "للعلوم الدولية والحوار العالمي، و"
    },
    "Foster physical, mental, and social emotional well being through play based discovery and compassionate guidance.": {
        "en": "Foster physical, mental, and social emotional well being through play based discovery and compassionate guidance.",
        "id": "Menumbuhkan kesejahteraan fisik, mental, dan sosial-emosional melalui penemuan berbasis bermain serta bimbingan yang penuh kasih.",
        "ar": "تعزيز الصحة الجسدية والنفسية والاجتماعية والعاطفية من خلال الاستكشاف القائم على اللعب والتوجيه الحاني."
    },
    "Foto • Detail": {
        "en": "Photos • Details",
        "id": "Foto • Detail",
        "ar": "صور • التفاصيل"
    },
    "Founder": {
        "en": "Founder",
        "id": "Pendiri (Founder)",
        "ar": "المؤسس"
    },
    "From Los Angeles to Kuala Lumpur, Prof. Betania's journey in education brings a world-class perspective to our school.": {
        "en": "From Los Angeles to Kuala Lumpur, Prof. Betania's journey in education brings a world-class perspective to our school.",
        "id": "Dari Los Angeles hingga Kuala Lumpur, perjalanan Prof. Betania di dunia pendidikan menghadirkan perspektif kelas dunia ke sekolah kami.",
        "ar": "من لوس أنجلوس إلى كوالالمبور، تضفي رحلة البروفيسورة بيتانيا التعليمية منظوراً عالمي المستوى لمدرستنا."
    },
    "Full Name & Title *": {
        "en": "Full Name & Title *",
        "id": "Nama Lengkap & Gelar *",
        "ar": "الاسم الكامل واللقب العلمي *"
    },
    "Get to know our school community, where Islamic values meet a global learning perspective": {
        "en": "Get to know our school community, where Islamic values meet a global learning perspective",
        "id": "Kenali lebih dekat komunitas sekolah kami, tempat nilai-nilai Islam berpadu dengan perspektif pembelajaran global",
        "ar": "تعرّف على مجتمعنا المدرسي، حيث تلتقي القيم الإسلامية بمنظور التعلم العالمي"
    },
    "Give Them a Strong Start for a Bright Future": {
        "en": "Give Them a Strong Start for a Bright Future",
        "id": "Berikan Mereka Awal yang Kuat untuk Masa Depan Gemilang",
        "ar": "امنحهم بداية قوية لمستقبل مشرق"
    },
    "Giving Birth to a Globally Competitive Islamic Generation": {
        "en": "Giving Birth to a Globally Competitive Islamic Generation",
        "id": "Melahirkan Generasi Islam yang Berdaya Saing Global",
        "ar": "إعداد جيل إسلامي قادر على المنافسة عالمياً"
    },
    "Glee": {
        "en": "Glee",
        "id": "Glee",
        "ar": "جلي (Glee)"
    },
    "Global & Islamic Standard": {
        "en": "Global & Islamic Standard",
        "id": "Standar Global & Islami",
        "ar": "معايير عالمية وإسلامية"
    },
    "Global Communication": {
        "en": "Global Communication",
        "id": "Komunikasi Global",
        "ar": "التواصل العالمي"
    },
    "GLOBAL ELEMENTARY EDUCATION": {
        "en": "GLOBAL ELEMENTARY EDUCATION",
        "id": "PENDIDIKAN DASAR GLOBAL",
        "ar": "التعليم الابتدائي العالمي"
    },
    "Global Learning Perspective": {
        "en": "Global Learning Perspective",
        "id": "Perspektif Pembelajaran Global",
        "ar": "منظور التعلم العالمي"
    },
    "Go to Admissions": {
        "en": "Go to Admissions",
        "id": "Ke Halaman Pendaftaran",
        "ar": "انتقل إلى صفحة القبول"
    },
    "Grades 1 – 6 • Elementary": {
        "en": "Grades 1 – 6 • Elementary",
        "id": "Kelas 1 – 6 • Sekolah Dasar",
        "ar": "الصفوف 1 – 6 • المرحلة الابتدائية"
    },
    "Green Eco-School Garden": {
        "en": "Green Eco-School Garden",
        "id": "Taman Hijau Ramah Lingkungan",
        "ar": "حديقة المدرسة البيئية الخضراء"
    },
    "Growing with Purpose at JACOS Primary": {
        "en": "Growing with Purpose at JACOS Primary",
        "id": "Tumbuh dengan Tujuan Mulia di SD JACOS",
        "ar": "نمو هادف في المرحلة الابتدائية بمدرسة جاكوس"
    },
    "Growing With Us": {
        "en": "Growing With Us",
        "id": "Bertumbuh Bersama Kami",
        "ar": "النمو المهني معنا"
    },
    "Guided by internationally respected scholars, philanthropists, medical specialists, curriculum architects, and parenting psychologists dedicated to nurturing a world class Islamic generation.": {
        "en": "Guided by internationally respected scholars, philanthropists, medical specialists, curriculum architects, and parenting psychologists dedicated to nurturing a world class Islamic generation.",
        "id": "Dibimbing oleh para cendekiawan internasional, filantropis, dokter spesialis, arsitek kurikulum, dan psikolog parenting yang berdedikasi membina generasi Islam berkelas dunia.",
        "ar": "بإشراف نخبة من العلماء الدوليين ورواد العمل الخيري والأطباء المتخصصين وخبراء المناهج وعلماء نفس التربية المكرسين لإعداد جيل إسلامي عالمي المستوى."
    },
    "Hari Batik Nasional": {
        "en": "National Batik Day",
        "id": "Hari Batik Nasional",
        "ar": "اليوم الوطني للباتيك"
    },
    "He believes that optimal child growth physically, mentally, and spiritually can only be achieved through a holistic learning ecosystem.": {
        "en": "He believes that optimal child growth physically, mentally, and spiritually can only be achieved through a holistic learning ecosystem.",
        "id": "Beliau meyakini bahwa tumbuh kembang anak yang optimal secara fisik, mental, dan spiritual hanya dapat dicapai melalui ekosistem pembelajaran yang holistik.",
        "ar": "يؤمن بأن النمو الأمثل للطفل جسدياً وعقلياً وروحياً لا يتحقق إلا من خلال منظومة تعليمية شاملة ومتكاملة."
    },
    "He is a graduate of the University of Malaya and currently a practicing Consultant Paediatric Orthopaedic Surgeon.": {
        "en": "He is a graduate of the University of Malaya and currently a practicing Consultant Paediatric Orthopaedic Surgeon.",
        "id": "Beliau adalah lulusan University of Malaya dan saat ini berpraktik sebagai Dokter Spesialis Bedah Ortopedi Anak Konsultan.",
        "ar": "تخرج في جامعة ملايا ويعمل حالياً استشارياً في جراحة عظام الأطفال."
    },
    "Her teaching experiences across America, Australia, Europe, Africa, and Asia play a pivotal role in designing the curriculum of JACOS.": {
        "en": "Her teaching experiences across America, Australia, Europe, Africa, and Asia play a pivotal role in designing the curriculum of JACOS.",
        "id": "Pengalaman mengajar beliau di Amerika, Australia, Eropa, Afrika, dan Asia memainkan peran penting dalam merancang kurikulum JACOS.",
        "ar": "تؤدي خبراتها التدريسية الواسعة في أمريكا وأستراليا وأوروبا وأفريقيا وآسيا دوراً محورياً في تصميم مناهج جاكوس."
    },
    "highlights on our official social channels.": {
        "en": "highlights on our official social channels.",
        "id": "di kanal media sosial resmi kami.",
        "ar": "عبر قنوات التواصل الاجتماعي الرسمية الخاصة بنا."
    },
    "Hj. Ida Farida, S.E., M.M.": {
        "en": "Hj. Ida Farida, S.E., M.M.",
        "id": "Hj. Ida Farida, S.E., M.M.",
        "ar": "الحاجة إيدا فريدة"
    },
    "Holistic Curriculum & Co-Curricular": {
        "en": "Holistic Curriculum & Co-Curricular",
        "id": "Kurikulum Holistik & Kokurikuler",
        "ar": "المنهج الشامل والأنشطة المرافقة"
    },
    "Holistic STEAM & Trilingual Mastery": {
        "en": "Holistic STEAM & Trilingual Mastery",
        "id": "STEAM Holistik & Penguasaan Tiga Bahasa",
        "ar": "منهج STEAM الشامل وإتقان ثلاث لغات"
    },
    "Home": {
        "en": "Home",
        "id": "Beranda",
        "ar": "الرئيسية"
    },
    "Home Showcase": {
        "en": "Home Showcase",
        "id": "Sorotan Utama",
        "ar": "العرض الرئيسي"
    },
    "Home Synergy": {
        "en": "Home Synergy",
        "id": "Sinergi Rumah & Sekolah",
        "ar": "التكامل مع الأسرة"
    },
    "Homepage": {
        "en": "Homepage",
        "id": "Beranda",
        "ar": "الصفحة الرئيسية"
    },
    "Hoodie": {
        "en": "Hoodie",
        "id": "Hoodie",
        "ar": "هودي (سترة بغطاء رأس)"
    },
    "House System": {
        "en": "House System",
        "id": "Sistem House (Asrama Karakter)",
        "ar": "نظام البيوت الطلابية"
    },
    "How does JACOS integrate the national curriculum with Cambridge and international learning approaches?": {
        "en": "How does JACOS integrate the national curriculum with Cambridge and international learning approaches?",
        "id": "Bagaimana JACOS mengintegrasikan kurikulum nasional dengan pendekatan pembelajaran Cambridge dan internasional?",
        "ar": "كيف تدمج جاكوس المنهج الوطني مع منهج كامبريدج وأساليب التعلم الدولية؟"
    },
    "How We Realize the JACOS Vision Every Day": {
        "en": "How We Realize the JACOS Vision Every Day",
        "id": "Bagaimana Kami Mewujudkan Visi JACOS Setiap Hari",
        "ar": "كيف نحقق رؤية جاكوس في كل يوم"
    },
    "HRD": {
        "en": "HRD",
        "id": "HRD",
        "ar": "الموارد البشرية"
    },
    "Hygienic, Bullying Free & Secure": {
        "en": "Hygienic, Bullying Free & Secure",
        "id": "Higienis, Bebas Perundungan & Aman",
        "ar": "صحية وخالية من التنمر وآمنة"
    },
    "ID": {
        "en": "ID",
        "id": "ID",
        "ar": "ID"
    },
    "Individuality": {
        "en": "Individuality",
        "id": "Keunikan Individu",
        "ar": "التفرد والتميز"
    },
    "Indonesia": {
        "en": "Indonesia",
        "id": "Indonesia",
        "ar": "الإندونيسية"
    },
    "Informasi rasio guru dan siswa dapat ditanyakan langsung kepada tim admisi kami.": {
        "en": "Information regarding the teacher-to-student ratio can be requested directly from our admissions team.",
        "id": "Informasi rasio guru dan siswa dapat ditanyakan langsung kepada tim admisi kami.",
        "ar": "يمكن الاستفسار عن نسبة المعلمين إلى الطلاب مباشرةً من خلال فريق القبول لدينا."
    },
    "Inspiring": {
        "en": "Inspiring",
        "id": "Menginspirasi",
        "ar": "قصص ملهمة من"
    },
    "Inspiring Joyful Learning": {
        "en": "Inspiring Joyful Learning",
        "id": "Menginspirasi Pembelajaran yang Menyenangkan",
        "ar": "إلهام التعلم الممتع"
    },
    "Instagram:": {
        "en": "Instagram:",
        "id": "Instagram:",
        "ar": "إنستغرام:"
    },
    "Instill authentic Islamic faith, Tahfiz Al-Qur'an, and noble daily etiquette across every aspect of learning.": {
        "en": "Instill authentic Islamic faith, Tahfiz Al-Qur'an, and noble daily etiquette across every aspect of learning.",
        "id": "Menanamkan akidah Islam yang autentik, Tahfiz Al-Qur'an, dan adab mulia sehari-hari di setiap aspek pembelajaran.",
        "ar": "غرس العقيدة الإسلامية الصحيحة وتحفيظ القرآن الكريم والآداب اليومية النبيلة في كل جانب من جوانب التعلم."
    },
    "Integrated Curriculum": {
        "en": "Integrated Curriculum",
        "id": "Kurikulum Terpadu",
        "ar": "المنهج المتكامل"
    },
    "Integrated Global STEAM, Coding & Robotics Lab": {
        "en": "Integrated Global STEAM, Coding & Robotics Lab",
        "id": "Laboratorium STEAM Global Terpadu, Coding & Robotika",
        "ar": "مختبر STEAM العالمي المتكامل والبرمجة والروبوتات"
    },
    "International": {
        "en": "International",
        "id": "Internasional",
        "ar": "دولية"
    },
    "International Academic Standards": {
        "en": "International Academic Standards",
        "id": "Standar Akademik Internasional",
        "ar": "المعايير الأكاديمية الدولية"
    },
    "International Curriculum": {
        "en": "International Curriculum",
        "id": "Kurikulum Internasional",
        "ar": "المنهج الدولي"
    },
    "Islamic": {
        "en": "Islamic",
        "id": "Islami",
        "ar": "إسلامية"
    },
    "Islamic & Global Mentorship": {
        "en": "Islamic & Global Mentorship",
        "id": "Bimbingan Islami & Global",
        "ar": "الإرشاد الإسلامي والعالمي"
    },
    "Islamic & Qur'anic Studies": {
        "en": "Islamic & Qur'anic Studies",
        "id": "Studi Islam & Al-Qur'an",
        "ar": "الدراسات الإسلامية والقرآنية"
    },
    "Islamic & STEAM Curriculum": {
        "en": "Islamic & STEAM Curriculum",
        "id": "Kurikulum Islam & STEAM",
        "ar": "منهج الدراسات الإسلامية و STEAM"
    },
    "Islamic Character Building": {
        "en": "Islamic Character Building",
        "id": "Pembentukan Karakter Islami",
        "ar": "بناء الشخصية الإسلامية"
    },
    "Islamic Habit, Daily Du'a & Juz 30 Tahfiz Foundation": {
        "en": "Islamic Habit, Daily Du'a & Juz 30 Tahfiz Foundation",
        "id": "Pembiasaan Islami, Doa Harian & Fondasi Tahfiz Juz 30",
        "ar": "العادات الإسلامية، الأدعية اليومية، وتأسيس تحفيظ جزء عمّ"
    },
    "Islamic Habit:": {
        "en": "Islamic Habit:",
        "id": "Pembiasaan Islami:",
        "ar": "العادات الإسلامية:"
    },
    "Islamic Integrated Curriculum Based on Qur'an & Hadist": {
        "en": "Islamic Integrated Curriculum Based on Qur'an & Hadist",
        "id": "Kurikulum Islam Terpadu Berlandaskan Al-Qur'an & Hadis",
        "ar": "منهج إسلامي متكامل قائم على القرآن الكريم والحديث الشريف"
    },
    "Islamic School": {
        "en": "Islamic School",
        "id": "Islamic School",
        "ar": "الإسلامية"
    },
    "ISLAMIC SCHOOL": {
        "en": "ISLAMIC SCHOOL",
        "id": "ISLAMIC SCHOOL",
        "ar": "الإسلامية"
    },
    "JACOS": {
        "en": "JACOS",
        "id": "JACOS",
        "ar": "جاكوس (JACOS)"
    },
    "JACOS 2026 Identity System:": {
        "en": "JACOS 2026 Identity System:",
        "id": "Sistem Identitas JACOS 2026:",
        "ar": "نظام هوية جاكوس 2026:"
    },
    "JACOS Articles": {
        "en": "JACOS Articles",
        "id": "Artikel JACOS",
        "ar": "مقالات جاكوس"
    },
    "JACOS Education Levels": {
        "en": "JACOS Education Levels",
        "id": "Jenjang Pendidikan JACOS",
        "ar": "المراحل التعليمية في جاكوس"
    },
    "JACOS Green Project (Harvest Day With Little Gardeners)": {
        "en": "JACOS Green Project (Harvest Day With Little Gardeners)",
        "id": "JACOS Green Project (Hari Panen Bersama Pekebun Cilik)",
        "ar": "مشروع جاكوس الأخضر (يوم الحصاد مع البستانيين الصغار)"
    },
    "JACOS Media Center": {
        "en": "JACOS Media Center",
        "id": "Pusat Media JACOS",
        "ar": "المركز الإعلامي لجاكوس"
    },
    "JACOS memadukan standar capaian kurikulum nasional, penguatan literasi & numerasi Cambridge International, serta kurikulum kekhasan adab & nilai-nilai Islam terpadu secara holistik.": {
        "en": "JACOS holistically blends national curriculum standards, Cambridge International literacy & numeracy enrichment, and our signature integrated Islamic adab & values curriculum.",
        "id": "JACOS memadukan standar capaian kurikulum nasional, penguatan literasi & numerasi Cambridge International, serta kurikulum kekhasan adab & nilai-nilai Islam terpadu secara holistik.",
        "ar": "تدمج جاكوس بشكل شامل بين معايير المنهج الوطني، وتعزيز القراءة والكتابة والحساب وفق منهج كامبريدج الدولي، ومنهجنا المميز للآداب والقيم الإسلامية المتكاملة."
    },
    "JACOS Official Merchandise": {
        "en": "JACOS Official Merchandise",
        "id": "Merchandise Resmi JACOS",
        "ar": "المنتجات الرسمية لمدرسة جاكوس"
    },
    "JACOS Official Merchandise Etalase": {
        "en": "JACOS Official Merchandise Showcase",
        "id": "Etalase Merchandise Resmi JACOS",
        "ar": "معرض المنتجات الرسمية لمدرسة جاكوس"
    },
    "JACOS Official Store": {
        "en": "JACOS Official Store",
        "id": "Toko Resmi JACOS",
        "ar": "المتجر الرسمي لجاكوس"
    },
    "JACOS Open House": {
        "en": "JACOS Open House",
        "id": "Open House JACOS",
        "ar": "اليوم المفتوح في جاكوس"
    },
    "JACOS Resmi Diperkenalkan di UI": {
        "en": "JACOS Officially Introduced at Universitas Indonesia",
        "id": "JACOS Resmi Diperkenalkan di UI",
        "ar": "التعريف رسمياً بمدرسة جاكوس في جامعة إندونيسيا"
    },
    "JACOS Spirit & House Guardians": {
        "en": "JACOS Spirit & House Guardians",
        "id": "Semangat JACOS & Penjaga House",
        "ar": "روح جاكوس وحماة البيوت الطلابية"
    },
    "JACOS Stories": {
        "en": "JACOS Stories",
        "id": "Kisah Inspiratif JACOS",
        "ar": "جاكوس الملهمة"
    },
    "JACOS Talent Pool": {
        "en": "JACOS Talent Pool",
        "id": "Talent Pool JACOS",
        "ar": "قاعدة كفاءات جاكوس"
    },
    "jacos.sch.id": {
        "en": "jacos.sch.id",
        "id": "jacos.sch.id",
        "ar": "jacos.sch.id"
    },
    "Jade Grizzly": {
        "en": "Jade Grizzly",
        "id": "Jade Grizzly",
        "ar": "جيد غريزلي (Jade Grizzly)"
    },
    "JAKARTA": {
        "en": "JAKARTA",
        "id": "JAKARTA",
        "ar": "مدرسة جاكرتا"
    },
    "Jakarta Cosmopolite": {
        "en": "Jakarta Cosmopolite",
        "id": "Jakarta Cosmopolite",
        "ar": "مدرسة جاكرتا كوزموبوليت"
    },
    "Jakarta Cosmopolite Islamic School": {
        "en": "Jakarta Cosmopolite Islamic School",
        "id": "Jakarta Cosmopolite Islamic School",
        "ar": "مدرسة جاكرتا كوزموبوليت الإسلامية"
    },
    "Jakarta Cosmopolite Islamic School (JACOS)": {
        "en": "Jakarta Cosmopolite Islamic School (JACOS)",
        "id": "Jakarta Cosmopolite Islamic School (JACOS)",
        "ar": "مدرسة جاكرتا كوزموبوليت الإسلامية (JACOS)"
    },
    "Jakarta Cosmopolite Islamic School is the realization of his vision. He established this school with a humble and sincere mission to provide the best future for our children.": {
        "en": "Jakarta Cosmopolite Islamic School is the realization of his vision. He established this school with a humble and sincere mission to provide the best future for our children.",
        "id": "Jakarta Cosmopolite Islamic School adalah wujud nyata dari visi beliau. Beliau mendirikan sekolah ini dengan misi yang tulus dan rendah hati untuk memberikan masa depan terbaik bagi anak-anak kita.",
        "ar": "تُعد مدرسة جاكرتا كوزموبوليت الإسلامية تجسيداً لرؤيته؛ فقد أسس هذه المدرسة برسالة متواضعة ومخلصة لتوفير أفضل مستقبل لأبنائنا."
    },
    "Jakarta Education Summit 2026": {
        "en": "Jakarta Education Summit 2026",
        "id": "Jakarta Education Summit 2026",
        "ar": "قمة جاكرتا للتعليم 2026"
    },
    "Jakarta Leadership Summit 2026": {
        "en": "Jakarta Leadership Summit 2026",
        "id": "Jakarta Leadership Summit 2026",
        "ar": "قمة جاكرتا للقيادة 2026"
    },
    "Jebee &": {
        "en": "Jebee &",
        "id": "Jebee &",
        "ar": "جيبي و"
    },
    "Jeboo": {
        "en": "Jeboo",
        "id": "Jeboo",
        "ar": "جيبو"
    },
    "JEC Jakarta Education Summit 2026": {
        "en": "JEC Jakarta Education Summit 2026",
        "id": "JEC Jakarta Education Summit 2026",
        "ar": "قمة جاكرتا للتعليم JEC 2026"
    },
    "Jenjang yang Dituju *": {
        "en": "Target Education Level *",
        "id": "Jenjang yang Dituju *",
        "ar": "المرحلة الدراسية المطلوبة *"
    },
    "Jl. Swadaya Raya No.2, Duren Sawit, Jakarta Timur 13440": {
        "en": "Jl. Swadaya Raya No.2, Duren Sawit, East Jakarta 13440",
        "id": "Jl. Swadaya Raya No.2, Duren Sawit, Jakarta Timur 13440",
        "ar": "شارع سوادايا رايا رقم 2، دورين ساويت، شرق جاكرتا 13440"
    },
    "Jl. Swadaya Raya No.2, RT.8/RW.1, Duren Sawit, Kec. Duren Sawit, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13440": {
        "en": "Jl. Swadaya Raya No.2, RT.8/RW.1, Duren Sawit, East Jakarta, DKI Jakarta 13440",
        "id": "Jl. Swadaya Raya No.2, RT.8/RW.1, Duren Sawit, Kec. Duren Sawit, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13440",
        "ar": "شارع سوادايا رايا رقم 2، دورين ساويت، شرق جاكرتا، جاكرتا 13440"
    },
    "Job Openings": {
        "en": "Job Openings",
        "id": "Lowongan Kerja",
        "ar": "الوظائف الشاغرة"
    },
    "Join a \"Day in JACOS\" Trial Class & School Tour": {
        "en": "Join a \"Day in JACOS\" Trial Class & School Tour",
        "id": "Ikuti Kelas Percobaan \"Sehari di JACOS\" & Tur Sekolah",
        "ar": "انضم إلى الحصة التجريبية \"يوم في جاكوس\" وجولة المدرسة"
    },
    "Join the Assessment": {
        "en": "Join the Assessment",
        "id": "Ikuti Observasi & Asesmen",
        "ar": "حضور التقييم والمقابلة"
    },
    "Join the JACOS family and be part of an inspiring learning journey! We are looking for passionate and dedicated educators to join our growing team.": {
        "en": "Join the JACOS family and be part of an inspiring learning journey! We are looking for passionate and dedicated educators to join our growing team.",
        "id": "Bergabunglah bersama keluarga besar JACOS dan jadilah bagian dari perjalanan belajar yang menginspirasi! Kami mencari pendidik yang bersemangat dan berdedikasi untuk tumbuh bersama tim kami.",
        "ar": "انضم إلى عائلة جاكوس وكن جزءاً من رحلة تعليمية ملهمة! نبحث عن معلمين وتربويين شغوفين ومخلصين للانضمام إلى فريقنا المتنامي."
    },
    "Joyful Discovery": {
        "en": "Joyful Discovery",
        "id": "Eksplorasi yang Menyenangkan",
        "ar": "الاستكشاف الممتع"
    },
    "Jumlah Kehadiran": {
        "en": "Number of Attendees",
        "id": "Jumlah Kehadiran",
        "ar": "عدد الحضور"
    },
    "Juz 30 Tahfiz, Iqra/Tilawah & Islamic Leadership": {
        "en": "Juz 30 Tahfiz, Iqra/Tilawah & Islamic Leadership",
        "id": "Tahfiz Juz 30, Iqra/Tilawah & Kepemimpinan Islam",
        "ar": "تحفيظ جزء عمّ، القراءة والتلاوة، والقيادة الإسلامية"
    },
    "Katalog merchandise resmi JACOS akan segera hadir.": {
        "en": "The official JACOS merchandise catalog will be available soon.",
        "id": "Katalog merchandise resmi JACOS akan segera hadir.",
        "ar": "كتالوج المنتجات الرسمية لمدرسة جاكوس سيتوفر قريباً."
    },
    "Kembali ke Halaman News": {
        "en": "Back to News Page",
        "id": "Kembali ke Halaman News",
        "ar": "العودة إلى صفحة الأخبار"
    },
    "Kembali ke Homepage": {
        "en": "Back to Homepage",
        "id": "Kembali ke Homepage",
        "ar": "العودة إلى الصفحة الرئيسية"
    },
    "Key Curriculum & Daily Routine Highlights:": {
        "en": "Key Curriculum & Daily Routine Highlights:",
        "id": "Sorotan Utama Kurikulum & Rutinitas Harian:",
        "ar": "أبرز محاور المنهج والروتين اليومي:"
    },
    "Key Learning Pillars": {
        "en": "Key Learning Pillars",
        "id": "Pilar Utama Pembelajaran",
        "ar": "ركائز التعلم الأساسية"
    },
    "Kiat Efektif Mengembangkan Kemampuan Berbahasa Asing (Bilingual) secara Alami di Rumah": {
        "en": "Effective Tips for Developing Foreign Language Skills Naturally at Home",
        "id": "Kiat Efektif Mengembangkan Kemampuan Berbahasa Asing (Bilingual) secara Alami di Rumah",
        "ar": "نصائح فعّالة لتنمية مهارات اللغات الأجنبية بشكل طبيعي في المنزل"
    },
    "Kindergarten (K1 – K2 | Usia 4 – 6 Tahun)": {
        "en": "Kindergarten (K1 – K2 | Ages 4 – 6 Years)",
        "id": "Kindergarten (K1 – K2 | Usia 4 – 6 Tahun)",
        "ar": "رياض الأطفال (K1 – K2 | الأعمار 4 – 6 سنوات)"
    },
    "Kindergarten (K1 & K2)": {
        "en": "Kindergarten (K1 & K2)",
        "id": "TK / Kindergarten (K1 & K2)",
        "ar": "رياض الأطفال (K1 و K2)"
    },
    "Kindergarten (K1 & K2) Class": {
        "en": "Kindergarten (K1 & K2) Class",
        "id": "Kelas TK / Kindergarten (K1 & K2)",
        "ar": "صف رياض الأطفال (K1 و K2)"
    },
    "Kindergarten Class": {
        "en": "Kindergarten Class",
        "id": "Kelas TK (Kindergarten)",
        "ar": "صف رياض الأطفال"
    },
    "Kindergarten Class • Character & Primary Readiness": {
        "en": "Kindergarten Class • Character & Primary Readiness",
        "id": "Kelas TK • Pembentukan Karakter & Kesiapan Masuk SD",
        "ar": "صف رياض الأطفال • بناء الشخصية والاستعداد للمرحلة الابتدائية"
    },
    "Kindergarten K1 & K2 (4 – 6 Years)": {
        "en": "Kindergarten K1 & K2 (4 – 6 Years)",
        "id": "TK / Kindergarten K1 & K2 (4 – 6 Tahun)",
        "ar": "رياض الأطفال K1 و K2 (4 – 6 سنوات)"
    },
    "Kode Booking": {
        "en": "Booking Code",
        "id": "Kode Booking",
        "ar": "رمز الحجز"
    },
    "Koleksi eksklusif T-Shirt, Hoodie, Sweater, Cap, dan Stickers resmi Jakarta Cosmopolite Islamic School. Klik produk untuk melihat slideshow detail foto.": {
        "en": "Exclusive official collection of T-Shirts, Hoodies, Sweaters, Caps, and Stickers of Jakarta Cosmopolite Islamic School. Click any item to view detailed photo slideshows.",
        "id": "Koleksi eksklusif T-Shirt, Hoodie, Sweater, Cap, dan Stickers resmi Jakarta Cosmopolite Islamic School. Klik produk untuk melihat slideshow detail foto.",
        "ar": "مجموعة حصرية من القمصان والسترات والقبعات والملصقات الرسمية لمدرسة جاكرتا كوزموبوليت الإسلامية. انقر على أي منتج لعرض الصور التفصيلية."
    },
    "Konfirmasi & Kirim E-Ticket ke Email": {
        "en": "Confirm & Send E-Ticket to Email",
        "id": "Konfirmasi & Kirim E-Ticket ke Email",
        "ar": "تأكيد الحجز وإرسال التذكرة الإلكترونية للبريد"
    },
    "Kuota Penuh": {
        "en": "Fully Booked",
        "id": "Kuota Penuh",
        "ar": "اكتمل العدد"
    },
    "Kurikulum Merdeka & Cambridge": {
        "en": "Merdeka & Cambridge Curriculum",
        "id": "Kurikulum Merdeka & Cambridge",
        "ar": "منهج مرديكا ومنهج كامبريدج الدولي"
    },
    "Language is the bridge to the world. JACOS immerses students daily in": {
        "en": "Language is the bridge to the world. JACOS immerses students daily in",
        "id": "Bahasa adalah jembatan menuju dunia. JACOS membiasakan siswa setiap hari dalam",
        "ar": "اللغة هي الجسر نحو العالم؛ لذا تغمر جاكوس طلابها يومياً في"
    },
    "Latest academic forums, national leadership summits, official institutional milestones, and joyful campus stories from JACOS.": {
        "en": "Latest academic forums, national leadership summits, official institutional milestones, and joyful campus stories from JACOS.",
        "id": "Forum akademik terkini, pertemuan kepemimpinan nasional, pencapaian resmi institusi, serta kisah keseharian kampus yang menyenangkan dari JACOS.",
        "ar": "أحدث المنتديات الأكاديمية، وقمم القيادة الوطنية، والإنجازات المؤسسية الرسمية، وقصص الحرم المدرسي المبهجة من جاكوس."
    },
    "Leadership": {
        "en": "Leadership",
        "id": "Kepemimpinan",
        "ar": "القيادة"
    },
    "Leadership & Board of Experts": {
        "en": "Leadership & Board of Experts",
        "id": "Kepemimpinan & Dewan Pakar",
        "ar": "القيادة ومجلس الخبراء"
    },
    "Learn more": {
        "en": "Learn more",
        "id": "Selengkapnya",
        "ar": "اعرف المزيد"
    },
    "Learning": {
        "en": "Learning",
        "id": "Pembelajaran",
        "ar": "التعلم"
    },
    "Led by a scholar from Al-Azhar University & IIUM Malaysia, he embodies the \"Cosmopolite\" spirit of our school.": {
        "en": "Led by a scholar from Al-Azhar University & IIUM Malaysia, he embodies the \"Cosmopolite\" spirit of our school.",
        "id": "Sebagai cendekiawan lulusan Universitas Al-Azhar & IIUM Malaysia, beliau merepresentasikan semangat \"Cosmopolite\" di sekolah kami.",
        "ar": "بصفته عالماً خريج جامعة الأزهر والجامعة الإسلامية العالمية بماليزيا، فإنه يجسد الروح \"العالمية\" لمدرستنا."
    },
    "Led by international curriculum architects, child psychologists, medical advisors, and compassionate educators who nurture each child's cognitive, emotional, and spiritual potential.": {
        "en": "Led by international curriculum architects, child psychologists, medical advisors, and compassionate educators who nurture each child's cognitive, emotional, and spiritual potential.",
        "id": "Dipimpin oleh perancang kurikulum internasional, psikolog anak, penasihat medis, serta pendidik penuh kasih yang membina potensi kognitif, emosional, dan spiritual setiap anak.",
        "ar": "بقيادة خبراء مناهج دوليين وأخصائيين نفسيين للأطفال ومستشارين طبيين ومعلمين مخلصين ينمّون القدرات المعرفية والعاطفية والروحية لكل طفل."
    },
    "lessons—showing students that scientific discovery and Islamic faith go hand in hand.": {
        "en": "lessons—showing students that scientific discovery and Islamic faith go hand in hand.",
        "id": "—menunjukkan kepada siswa bahwa penemuan ilmiah dan keimanan Islam berjalan beriringan.",
        "ar": "—مما يوضح للطلاب أن الاكتشاف العلمي والإيمان الإسلامي يسيران جنباً إلى جنب."
    },
    "Life & Culture at JACOS": {
        "en": "Life & Culture at JACOS",
        "id": "Kehidupan & Budaya di JACOS",
        "ar": "الحياة والثقافة المؤسسية في جاكوس"
    },
    "Loading next 10 profiles...": {
        "en": "Loading next 10 profiles...",
        "id": "Memuat 10 profil berikutnya...",
        "ar": "جاري تحميل 10 ملفات تالية..."
    },
    "Lokasi Acara": {
        "en": "Event Location",
        "id": "Lokasi Acara",
        "ar": "موقع الفعالية"
    },
    "Looking for Student Admissions Instead?": {
        "en": "Looking for Student Admissions Instead?",
        "id": "Mencari Informasi Pendaftaran Siswa Baru?",
        "ar": "هل تبحث عن قبول وتسجيل الطلاب بدلاً من ذلك؟"
    },
    "Maintenance in Progress": {
        "en": "Maintenance in Progress",
        "id": "Pemeliharaan Sedang Berlangsung",
        "ar": "الصيانة جارية حالياً"
    },
    "Mascots & Houses": {
        "en": "Mascots & Houses",
        "id": "Maskot & House",
        "ar": "الشخصيات الرمزية والبيوت الطلابية"
    },
    "Meet Our": {
        "en": "Meet Our",
        "id": "Kenali Para",
        "ar": "تعرّف على"
    },
    "Meet our Academic Director and teachers, explore our play based facilities, and find the ideal class for your child.": {
        "en": "Meet our Academic Director and teachers, explore our play based facilities, and find the ideal class for your child.",
        "id": "Temui Direktur Akademik dan para guru kami, jelajahi fasilitas berbasis bermain kami, serta temukan kelas yang ideal bagi putra-putri Anda.",
        "ar": "التقِ بالمدير الأكاديمي والمعلمين لدينا، واستكشف مرافقنا التعليمية القائمة على اللعب، واختر الصف المثالي لطفلك."
    },
    "Melambangkan keberanian memimpin di garis depan, kepercayaan diri yang kuat, dan semangat membela kebenaran.": {
        "en": "Symbolizing the courage to lead at the forefront, strong self-confidence, and the spirit to uphold truth.",
        "id": "Melambangkan keberanian memimpin di garis depan, kepercayaan diri yang kuat, dan semangat membela kebenaran.",
        "ar": "يرمز إلى الشجاعة في القيادة في الصفوف الأمامية، والثقة القوية بالنفس، وروح الدفاع عن الحق."
    },
    "Melambangkan kecerdikan, kreativitas inovatif, serta kemampuan beradaptasi dan memecahkan masalah dengan cerdas.": {
        "en": "Symbolizing ingenuity, innovative creativity, and the ability to adapt and solve problems intelligently.",
        "id": "Melambangkan kecerdikan, kreativitas inovatif, serta kemampuan beradaptasi dan memecahkan masalah dengan cerdas.",
        "ar": "يرمز إلى الذكاء والإبداع الابتكاري والقدرة على التكيف وحل المشكلات بمهارة."
    },
    "Melambangkan ketangguhan, kepedulian terhadap sesama, serta keteguhan hati dalam menjaga nilai-nilai kebaikan.": {
        "en": "Symbolizing resilience, care for others, and steadfastness in upholding noble values.",
        "id": "Melambangkan ketangguhan, kepedulian terhadap sesama, serta keteguhan hati dalam menjaga nilai-nilai kebaikan.",
        "ar": "يرمز إلى الصمود والاهتمام بالآخرين والثبات في الحفاظ على القيم النبيلة."
    },
    "Melambangkan visi jauh ke depan, ketajaman berpikir kritis, dan semangat terbang tinggi meraih ilmu pengetahuan.": {
        "en": "Symbolizing far-sighted vision, sharp critical thinking, and the spirit to soar high in pursuit of knowledge.",
        "id": "Melambangkan visi jauh ke depan, ketajaman berpikir kritis, dan semangat terbang tinggi meraih ilmu pengetahuan.",
        "ar": "يرمز إلى الرؤية الثاقبة والتفكير النقدي العميق وروح التحليق عالياً في طلب العلم."
    },
    "Memadukan kurikulum akademik berstandar global dengan pembinaan kepemimpinan Islam dan penguasaan teknologi masa depan.": {
        "en": "Integrating a globally standardized academic curriculum with Islamic leadership development and future technology mastery.",
        "id": "Memadukan kurikulum akademik berstandar global dengan pembinaan kepemimpinan Islam dan penguasaan teknologi masa depan.",
        "ar": "دمج المنهج الأكاديمي ذي المعايير العالمية مع إعداد القادة المسلمين وإتقان تقنيات المستقبل."
    },
    "Membangun Fondasi Karakter & Adab Anak Usia SD di Era Digital": {
        "en": "Building a Strong Foundation of Character & Adab for Primary School Children in the Digital Era",
        "id": "Membangun Fondasi Karakter & Adab Anak Usia SD di Era Digital",
        "ar": "بناء أساس الشخصية والأدب لأطفال المرحلة الابتدائية في العصر الرقمي"
    },
    "Mengapa Joyful Learning Menghasilkan Pemahaman Konsep yang Lebih Mendalam?": {
        "en": "Why Does Joyful Learning Produce Deeper Conceptual Understanding?",
        "id": "Mengapa Joyful Learning Menghasilkan Pemahaman Konsep yang Lebih Mendalam?",
        "ar": "لماذا يحقق التعلم الممتع فهماً أعمق للمفاهيم العلمية؟"
    },
    "Mentorship & Care": {
        "en": "Mentorship & Care",
        "id": "Pendampingan & Kepedulian",
        "ar": "الإرشاد والرعاية"
    },
    "Merchandise": {
        "en": "Merchandise",
        "id": "Merchandise",
        "ar": "المتجر الرسمي"
    },
    "Mindful Parenting": {
        "en": "Mindful Parenting",
        "id": "Mindful Parenting",
        "ar": "التربية الواعية"
    },
    "Mindful Parenting & Psychology": {
        "en": "Mindful Parenting & Psychology",
        "id": "Mindful Parenting & Psikologi Anak",
        "ar": "التربية الواعية وعلم النفس"
    },
    "Mindful Parenting Seminars": {
        "en": "Mindful Parenting Seminars",
        "id": "Seminar Mindful Parenting",
        "ar": "ندوات التربية الواعية"
    },
    "Modern Campus:": {
        "en": "Modern Campus:",
        "id": "Kampus Modern:",
        "ar": "حرم مدرسي حديث:"
    },
    "Modern classrooms and open green spaces that support learning, exploration, and everyday wellbeing.": {
        "en": "Modern classrooms and open green spaces that support learning, exploration, and everyday wellbeing.",
        "id": "Ruang kelas modern dan area terbuka hijau yang mendukung pembelajaran, eksplorasi, dan kesejahteraan sehari-hari.",
        "ar": "فصول دراسية حديثة ومساحات خضراء مفتوحة تدعم التعلم والاستكشاف والرفاهية اليومية."
    },
    "Modern Digital Learning Classroom": {
        "en": "Modern Digital Learning Classroom",
        "id": "Ruang Kelas Pembelajaran Digital Modern",
        "ar": "فصل التعلم الرقمي الحديث"
    },
    "Modern Green Campus": {
        "en": "Modern Green Campus",
        "id": "Kampus Hijau Modern",
        "ar": "حرم مدرسي أخضر وحديث"
    },
    "Modern School Campus in the Heart of East Jakarta": {
        "en": "Modern School Campus in the Heart of East Jakarta",
        "id": "Kampus Sekolah Modern di Jantung Jakarta Timur",
        "ar": "حرم مدرسي حديث في قلب شرق جاكرتا"
    },
    "Monday – Friday (07:30 – 12:15 WIB)": {
        "en": "Monday – Friday (07:30 – 12:15 WIB)",
        "id": "Senin – Jumat (07.30 – 12.15 WIB)",
        "ar": "الإثنين – الجمعة (07:30 – 12:15 بتوقيت غرب إندونيسيا)"
    },
    "Monday – Friday (08:00 – 11:00 WIB)": {
        "en": "Monday – Friday (08:00 – 11:00 WIB)",
        "id": "Senin – Jumat (08.00 – 11.00 WIB)",
        "ar": "الإثنين – الجمعة (08:00 – 11:00 بتوقيت غرب إندونيسيا)"
    },
    "Montessori-Inspired Sensory & Motoric Play": {
        "en": "Montessori-Inspired Sensory & Motoric Play",
        "id": "Permainan Sensorik & Motorik Terinspirasi Montessori",
        "ar": "اللعب الحسي والحركي المستوحى من منهج مونتيسوري"
    },
    "MULTILINGUAL EDGE": {
        "en": "MULTILINGUAL EDGE",
        "id": "KEUNGGULAN MULTIBAHASA",
        "ar": "التميز متعدد اللغات"
    },
    "Nama Lengkap Calon Siswa *": {
        "en": "Prospective Student's Full Name *",
        "id": "Nama Lengkap Calon Siswa *",
        "ar": "الاسم الكامل للطالب المتقدم *"
    },
    "Nama Lengkap Orang Tua (Ayah / Bunda) *": {
        "en": "Parent's Full Name (Father / Mother) *",
        "id": "Nama Lengkap Orang Tua (Ayah / Bunda) *",
        "ar": "الاسم الكامل لولي الأمر (الأب / الأم) *"
    },
    "News": {
        "en": "News",
        "id": "Berita",
        "ar": "الأخبار"
    },
    "News &": {
        "en": "News &",
        "id": "Berita &",
        "ar": "الأخبار و"
    },
    "Next →": {
        "en": "Next →",
        "id": "Selanjutnya →",
        "ar": "التالي"
    },
    "No Matching Articles Found": {
        "en": "No Matching Articles Found",
        "id": "Tidak Ada Artikel yang Sesuai",
        "ar": "لم يتم العثور على مقالات مطابقة"
    },
    "No Open Vacancies at the Moment": {
        "en": "No Open Vacancies at the Moment",
        "id": "Belum Ada Lowongan yang Dibuka Saat Ini",
        "ar": "لا توجد وظائف شاغرة في الوقت الحالي"
    },
    "Noble Akhlaq": {
        "en": "Noble Akhlaq",
        "id": "Akhlak Mulia",
        "ar": "الأخلاق الكريمة"
    },
    "Nomor WhatsApp Aktif *": {
        "en": "Active WhatsApp Number *",
        "id": "Nomor WhatsApp Aktif *",
        "ar": "رقم واتساب النشط *"
    },
    "Notes (Optional)": {
        "en": "Notes (Optional)",
        "id": "Catatan Tambahan (Opsional)",
        "ar": "ملاحظات إضافية (اختياري)"
    },
    "Nurturing a globally competitive Islamic generation through progressive stages of learning, world class curriculum integration, and joyful play based discovery.": {
        "en": "Nurturing a globally competitive Islamic generation through progressive stages of learning, world class curriculum integration, and joyful play based discovery.",
        "id": "Membina generasi Islam yang berdaya saing global melalui tahapan pembelajaran progresif, integrasi kurikulum kelas dunia, serta eksplorasi berbasis bermain yang menyenangkan.",
        "ar": "إعداد جيل إسلامي قادر على المنافسة عالمياً من خلال مراحل تعليمية متدرجة، وتكامل المناهج العالمية، والاستكشاف الممتع القائم على اللعب."
    },
    "Nurturing Faith • Building Character • Inspiring Joyful Learning": {
        "en": "Nurturing Faith • Building Character • Inspiring Joyful Learning",
        "id": "Menumbuhkan Iman • Membangun Karakter • Menginspirasi Pembelajaran yang Menyenangkan",
        "ar": "غرس الإيمان • بناء الشخصية • إلهام التعلم الممتع"
    },
    "Nurturing Faith, Adab & Compassion": {
        "en": "Nurturing Faith, Adab & Compassion",
        "id": "Menumbuhkan Iman, Adab & Kasih Sayang",
        "ar": "غرس الإيمان والأدب والرحمة"
    },
    "Nuturing Faith": {
        "en": "Nurturing Faith",
        "id": "Menumbuhkan Iman",
        "ar": "غرس الإيمان"
    },
    "of": {
        "en": "of",
        "id": "dari",
        "ar": "من"
    },
    "Offers?": {
        "en": "Offer?",
        "id": "Tawarkan?",
        "ar": "نقدمه؟"
    },
    "Official Email Desk": {
        "en": "Official Email Desk",
        "id": "Layanan Email Resmi",
        "ar": "مكتب البريد الإلكتروني الرسمي"
    },
    "Official Open House Reservation": {
        "en": "Official Open House Reservation",
        "id": "Reservasi Resmi Open House",
        "ar": "الحجز الرسمي لليوم المفتوح"
    },
    "Official Portal:": {
        "en": "Official Portal:",
        "id": "Portal Resmi:",
        "ar": "البوابة الرسمية:"
    },
    "Official Press & Publications": {
        "en": "Official Press & Publications",
        "id": "Publikasi & Siaran Pers Resmi",
        "ar": "الصحافة والمنشورات الرسمية"
    },
    "Official Price": {
        "en": "Official Price",
        "id": "Harga Resmi",
        "ar": "السعر الرسمي"
    },
    "Official Recruitment Email:": {
        "en": "Official Recruitment Email:",
        "id": "Email Resmi Rekrutmen:",
        "ar": "البريد الرسمي للتوظيف:"
    },
    "Official School Mascots": {
        "en": "Official School Mascots",
        "id": "Maskot Resmi Sekolah",
        "ar": "الشخصيات الرمزية الرسمية للمدرسة"
    },
    "Official School Store": {
        "en": "Official School Store",
        "id": "Toko Resmi Sekolah",
        "ar": "المتجر المدرسي الرسمي"
    },
    "Online School Admission": {
        "en": "Online School Admission",
        "id": "Pendaftaran Sekolah Online",
        "ar": "القبول المدرسي عبر الإنترنت"
    },
    "Open Enrollment": {
        "en": "Open Enrollment",
        "id": "Pendaftaran Dibuka",
        "ar": "التسجيل مفتوح"
    },
    "Open Vacancy": {
        "en": "Open Vacancy",
        "id": "Lowongan Tersedia",
        "ar": "وظيفة شاغرة"
    },
    "or leave your profile below.": {
        "en": "or leave your profile below.",
        "id": "atau isi profil singkat Anda di bawah ini.",
        "ar": "أو اترك بيانات ملفك الشخصي أدناه."
    },
    "Orang": {
        "en": "Person(s)",
        "id": "Orang",
        "ar": "أشخاص"
    },
    "Orang Tua & Siswa": {
        "en": "Parent & Student",
        "id": "Orang Tua & Siswa",
        "ar": "ولي الأمر والطالب"
    },
    "Orang Tua Ananda Athar — Grade 2": {
        "en": "Parent of Athar — Grade 2",
        "id": "Orang Tua Ananda Athar — Kelas 2 SD",
        "ar": "ولي أمر الطالب أثار — الصف الثاني"
    },
    "Orang Tua Ananda Malika — Grade 1": {
        "en": "Parent of Malika — Grade 1",
        "id": "Orang Tua Ananda Malika — Kelas 1 SD",
        "ar": "ولي أمر الطالبة مليكة — الصف الأول"
    },
    "Orang Tua Ananda Rayyan — Grade 3": {
        "en": "Parent of Rayyan — Grade 3",
        "id": "Orang Tua Ananda Rayyan — Kelas 3 SD",
        "ar": "ولي أمر الطالب ريان — الصف الثالث"
    },
    "Orang Tua Kyora Elea - Grade 3": {
        "en": "Parent of Kyora Elea - Grade 3",
        "id": "Orang Tua Kyora Elea - Kelas 3 SD",
        "ar": "ولي أمر الطالبة كيورا إيليا - الصف الثالث"
    },
    "Original Link": {
        "en": "Original Link",
        "id": "Tautan Asli",
        "ar": "الرابط الأصلي"
    },
    "Our curriculum integrates religious education with STEAM subjects, equipping students with the skills necessary for future success. In addition, we also provide extracurricular activities that support the development of students' interests and talents, including arts, sports, and technology.": {
        "en": "Our curriculum integrates religious education with STEAM subjects, equipping students with the skills necessary for future success. In addition, we also provide extracurricular activities that support the development of students' interests and talents, including arts, sports, and technology.",
        "id": "Kurikulum kami memadukan pendidikan agama dengan mata pelajaran STEAM, membekali siswa dengan keterampilan yang dibutuhkan untuk kesuksesan masa depan. Selain itu, kami juga menyediakan kegiatan ekstrakurikuler yang mendukung pengembangan minat dan bakat siswa, meliputi seni, olahraga, dan teknologi.",
        "ar": "يدمج منهجنا التعليم الديني مع مواد STEAM، مما يزود الطلاب بالمهارات اللازمة للنجاح في المستقبل، بالإضافة إلى توفير أنشطة لا صفية تدعم تنمية ميول الطلاب ومواهبهم في الفنون والرياضة والتكنولوجيا."
    },
    "Our Facilities": {
        "en": "Our Facilities",
        "id": "Fasilitas Kami",
        "ar": "مرافقنا المدرسية"
    },
    "Our Mission": {
        "en": "Our Mission",
        "id": "Misi Kami",
        "ar": "رسالتنا"
    },
    "Our Vision": {
        "en": "Our Vision",
        "id": "Visi Kami",
        "ar": "رؤيتنا"
    },
    "Our Visionaries": {
        "en": "Our Visionaries",
        "id": "Para Tokoh Visioner Kami",
        "ar": "قادتنا وأصحاب الرؤية"
    },
    "Outdoor": {
        "en": "Outdoor",
        "id": "Area Terbuka",
        "ar": "المرافق الخارجية"
    },
    "Outstanding Generations": {
        "en": "Outstanding Generations",
        "id": "Generasi Unggul",
        "ar": "الأجيال المتميزة"
    },
    "Panduan praktis menanamkan nilai adab, empati, dan batasan sehat penggunaan teknologi bagi anak sekolah dasar di lingkungan keluarga.": {
        "en": "A practical guide to instilling noble manners (adab), empathy, and healthy screen-time boundaries for primary school children at home.",
        "id": "Panduan praktis menanamkan nilai adab, empati, dan batasan sehat penggunaan teknologi bagi anak sekolah dasar di lingkungan keluarga.",
        "ar": "دليل عملي لغرس قيم الأدب والتعاطف والحدود الصحية لاستخدام التكنولوجيا لأطفال المرحلة الابتدائية داخل الأسرة."
    },
    "Parent / Guardian Name *": {
        "en": "Parent / Guardian Name *",
        "id": "Nama Orang Tua / Wali *",
        "ar": "اسم ولي الأمر *"
    },
    "Parents' Stories & Experiences": {
        "en": "Parents' Stories & Experiences",
        "id": "Kisah & Pengalaman Orang Tua Siswa",
        "ar": "قصص وتجارب أولياء الأمور"
    },
    "Parent-School Synergy": {
        "en": "Parent-School Synergy",
        "id": "Sinergi Orang Tua & Sekolah",
        "ar": "التكامل بين الأسرة والمدرسة"
    },
    "Partner closely with parents through mindful parenting enrichment to build a harmonious foundation at school and home.": {
        "en": "Partner closely with parents through mindful parenting enrichment to build a harmonious foundation at school and home.",
        "id": "Bermitra erat dengan orang tua melalui pengayaan mindful parenting untuk membangun fondasi yang selaras di sekolah dan di rumah.",
        "ar": "الشراكة الوثيقة مع أولياء الأمور من خلال برامج التربية الواعية لبناء أساس متناغم في المدرسة والمنزل."
    },
    "Pertanyaan / Catatan Tambahan (Opsional)": {
        "en": "Questions / Additional Notes (Optional)",
        "id": "Pertanyaan / Catatan Tambahan (Opsional)",
        "ar": "أسئلة أو ملاحظات إضافية (اختياري)"
    },
    "Pilih jadwal sesi Open House dan jumlah kehadiran (1 Orang atau 2 Orang). E-Ticket konfirmasi akan langsung dikirimkan otomatis ke alamat email Anda.": {
        "en": "Select your preferred Open House session and number of attendees (1 Person or 2 People). Your confirmation E-Ticket will be sent automatically to your email address.",
        "id": "Pilih jadwal sesi Open House dan jumlah kehadiran (1 Orang atau 2 Orang). E-Ticket konfirmasi akan langsung dikirimkan otomatis ke alamat email Anda.",
        "ar": "اختر موعد جلسة اليوم المفتوح وعدد الحضور (شخص واحد أو شخصان). سيتم إرسال التذكرة الإلكترونية للتأكيد تلقائياً إلى بريدك الإلكتروني."
    },
    "Pilih kuota kursi kehadiran untuk keluarga Anda.": {
        "en": "Select the attendance seat quota for your family.",
        "id": "Pilih kuota kursi kehadiran untuk keluarga Anda.",
        "ar": "اختر عدد مقاعد الحضور لعائلتك."
    },
    "Pilih Sesi Open House": {
        "en": "Select Open House Session",
        "id": "Pilih Sesi Open House",
        "ar": "اختر جلسة اليوم المفتوح"
    },
    "Play Based Facility": {
        "en": "Play Based Facility",
        "id": "Fasilitas Berbasis Bermain",
        "ar": "مرافق تعليمية قائمة على اللعب"
    },
    "Position Applied For *": {
        "en": "Position Applied For *",
        "id": "Posisi yang Dilamar *",
        "ar": "الوظيفة المتقدم لها *"
    },
    "Preschool & Kindergarten": {
        "en": "Preschool & Kindergarten",
        "id": "Prasekolah & TK",
        "ar": "التمهيدي ورياض الأطفال"
    },
    "Preschool & Kindergarten Teacher": {
        "en": "Preschool & Kindergarten Teacher",
        "id": "Guru Prasekolah & TK",
        "ar": "معلم/ـة المرحلة التمهيدية ورياض الأطفال"
    },
    "Preschool (P1 – P2 | Usia 2.5 – 4 Tahun)": {
        "en": "Preschool (P1 – P2 | Ages 2.5 – 4 Years)",
        "id": "Preschool (P1 – P2 | Usia 2.5 – 4 Tahun)",
        "ar": "المرحلة التمهيدية (P1 – P2 | الأعمار 2.5 – 4 سنوات)"
    },
    "Preschool (P1 & P2)": {
        "en": "Preschool (P1 & P2)",
        "id": "Prasekolah (P1 & P2)",
        "ar": "المرحلة التمهيدية (P1 و P2)"
    },
    "Preschool (P1 & P2) Class": {
        "en": "Preschool (P1 & P2) Class",
        "id": "Kelas Prasekolah (P1 & P2)",
        "ar": "صف المرحلة التمهيدية (P1 و P2)"
    },
    "PRESCHOOL (P1–P2) • KINDERGARTEN (K1–K2)": {
        "en": "PRESCHOOL (P1–P2) • KINDERGARTEN (K1–K2)",
        "id": "PRASEKOLAH (P1–P2) • TK / KINDERGARTEN (K1–K2)",
        "ar": "التمهيدي (P1–P2) • رياض الأطفال (K1–K2)"
    },
    "Preschool Class": {
        "en": "Preschool Class",
        "id": "Kelas Prasekolah",
        "ar": "صف المرحلة التمهيدية"
    },
    "Preschool Class • Early Sensory & Faith Foundation": {
        "en": "Preschool Class • Early Sensory & Faith Foundation",
        "id": "Kelas Prasekolah • Fondasi Sensorik & Keimanan Dini",
        "ar": "صف التمهيدي • التأسيس الحسي والإيماني المبكر"
    },
    "Preschool P1 & P2 (2.5 – 4 Years)": {
        "en": "Preschool P1 & P2 (2.5 – 4 Years)",
        "id": "Prasekolah P1 & P2 (2.5 – 4 Tahun)",
        "ar": "المرحلة التمهيدية P1 و P2 (2.5 – 4 سنوات)"
    },
    "Preview & Join Waiting List": {
        "en": "Preview & Join Waiting List",
        "id": "Pratinjau & Daftar Antrean (Waiting List)",
        "ar": "معاينة والانضمام لقائمة الانتظار"
    },
    "Price": {
        "en": "Price",
        "id": "Harga",
        "ar": "السعر"
    },
    "Primary Excellence Highlights": {
        "en": "Primary Excellence Highlights",
        "id": "Keunggulan Utama Sekolah Dasar (Primary)",
        "ar": "أبرز مميزات المرحلة الابتدائية"
    },
    "PRIMARY GRADES 1 – 6 • CAMBRIDGE & NATIONAL CURRICULUM": {
        "en": "PRIMARY GRADES 1 – 6 • CAMBRIDGE & NATIONAL CURRICULUM",
        "id": "SD KELAS 1 – 6 • KURIKULUM CAMBRIDGE & NASIONAL",
        "ar": "الصفوف الابتدائية 1 – 6 • منهج كامبريدج والمنهج الوطني"
    },
    "PRIMARY ISLAMIC SCHOOL": {
        "en": "PRIMARY ISLAMIC SCHOOL",
        "id": "SEKOLAH DASAR ISLAM",
        "ar": "المدرسة الابتدائية الإسلامية"
    },
    "Primary School": {
        "en": "Primary School",
        "id": "Sekolah Dasar (SD)",
        "ar": "المرحلة الابتدائية"
    },
    "Primary School (Grades 1 – 6)": {
        "en": "Primary School (Grades 1 – 6)",
        "id": "Sekolah Dasar (Kelas 1 – 6)",
        "ar": "المرحلة الابتدائية (الصفوف 1 – 6)"
    },
    "Primary School (Grades 1–6)": {
        "en": "Primary School (Grades 1–6)",
        "id": "Sekolah Dasar (Kelas 1–6)",
        "ar": "المرحلة الابتدائية (الصفوف 1–6)"
    },
    "Primary School (SD Kelas 1 – 6)": {
        "en": "Primary School (Grades 1 – 6)",
        "id": "Primary School (SD Kelas 1 – 6)",
        "ar": "المرحلة الابتدائية (الصفوف 1 – 6)"
    },
    "Primary School Academic Year 2027/2028": {
        "en": "Primary School Academic Year 2027/2028",
        "id": "Sekolah Dasar Tahun Ajaran 2027/2028",
        "ar": "المرحلة الابتدائية للعام الدراسي 2027/2028"
    },
    "Primary Teacher (PGSD)": {
        "en": "Primary Teacher (PGSD)",
        "id": "Guru Kelas SD (PGSD)",
        "ar": "معلم/ـة المرحلة الابتدائية"
    },
    "Produk tidak ditemukan": {
        "en": "No products found",
        "id": "Produk tidak ditemukan",
        "ar": "لم يتم العثور على منتجات"
    },
    "Prof. Madya Dr. Hj. Betania Kartika, M.A.": {
        "en": "Prof. Madya Dr. Hj. Betania Kartika, M.A.",
        "id": "Prof. Madya Dr. Hj. Betania Kartika, M.A.",
        "ar": "الأستاذة المشاركة الدكتورة الحاجة بيتانيا كارتيكا"
    },
    "Profiles": {
        "en": "Profiles",
        "id": "Profil",
        "ar": "ملفات شخصية"
    },
    "Program / Level *": {
        "en": "Program / Level *",
        "id": "Program / Jenjang *",
        "ar": "البرنامج / المرحلة *"
    },
    "Programs": {
        "en": "Programs",
        "id": "Program",
        "ar": "البرامج"
    },
    "Programs for": {
        "en": "Programs for",
        "id": "Program untuk",
        "ar": "برامج لإعداد"
    },
    "Progressive": {
        "en": "Progressive",
        "id": "Progresif",
        "ar": "تقدمية"
    },
    "Psychological Safety": {
        "en": "Psychological Safety",
        "id": "Keamanan Psikologis",
        "ar": "الأمان النفسي"
    },
    "Public Speaking, Entrepreneurship & Global Diplomacy": {
        "en": "Public Speaking, Entrepreneurship & Global Diplomacy",
        "id": "Public Speaking, Kewirausahaan & Diplomasi Global",
        "ar": "الخطابة وريادة الأعمال والدبلوماسية العالمية"
    },
    "Purpose built indoor and outdoor playgrounds, sensory discovery zones, Little Gardeners green spaces, and interactive Smart Classrooms that turn everyday play into meaningful learning.": {
        "en": "Purpose built indoor and outdoor playgrounds, sensory discovery zones, Little Gardeners green spaces, and interactive Smart Classrooms that turn everyday play into meaningful learning.",
        "id": "Area bermain indoor dan outdoor yang dirancang khusus, zona eksplorasi sensorik, ruang hijau Little Gardeners, serta Ruang Kelas Pintar interaktif yang mengubah bermain sehari-hari menjadi pembelajaran bermakna.",
        "ar": "ملاعب داخلية وخارجية مصممة خصيصاً، ومناطق استكشاف حسي، ومساحات خضراء للبستانيين الصغار، وفصول ذكية تفاعلية تحول اللعب اليومي إلى تعلم هادف."
    },
    "Q&A": {
        "en": "Q&A",
        "id": "Tanya Jawab (Q&A)",
        "ar": "الأسئلة الشائعة"
    },
    "Qualifications & Requirements": {
        "en": "Qualifications & Requirements",
        "id": "Kualifikasi & Persyaratan",
        "ar": "المؤهلات والمتطلبات"
    },
    "Qualifications & Requirements:": {
        "en": "Qualifications & Requirements:",
        "id": "Kualifikasi & Persyaratan:",
        "ar": "المؤهلات والمتطلبات:"
    },
    "Quick Candidate Registration & CV Drop": {
        "en": "Quick Candidate Registration & CV Drop",
        "id": "Pendaftaran Cepat Kandidat & Unggah CV",
        "ar": "التسجيل السريع للمرشحين وإرسال السيرة الذاتية"
    },
    "Qur'an & Tahfiz": {
        "en": "Qur'an & Tahfiz",
        "id": "Al-Qur'an & Tahfiz",
        "ar": "القرآن الكريم والتحفيظ"
    },
    "Qur'an / Tahfiz & Islamic Studies Teacher": {
        "en": "Qur'an / Tahfiz & Islamic Studies Teacher",
        "id": "Guru Al-Qur'an / Tahfiz & Studi Islam",
        "ar": "معلم/ـة القرآن الكريم والتحفيظ والدراسات الإسلامية"
    },
    "Qur'an, Sunnah & STEAM": {
        "en": "Qur'an, Sunnah & STEAM",
        "id": "Al-Qur'an, Sunnah & STEAM",
        "ar": "القرآن والسنة وعلوم STEAM"
    },
    "Qur'anic & Sunnah Integration": {
        "en": "Qur'anic & Sunnah Integration",
        "id": "Integrasi Al-Qur'an & Sunnah",
        "ar": "تكامل القرآن الكريم والسنة النبوية"
    },
    "Qur'anic Target:": {
        "en": "Qur'anic Target:",
        "id": "Target Al-Qur'an:",
        "ar": "الهدف القرآني:"
    },
    "Read More »": {
        "en": "Read More »",
        "id": "Baca Selengkapnya »",
        "ar": "اقرأ المزيد «"
    },
    "Reading": {
        "en": "Reading",
        "id": "Area Baca",
        "ar": "القراءة والمكتبة"
    },
    "Ready to Experience JACOS Firsthand?": {
        "en": "Ready to Experience JACOS Firsthand?",
        "id": "Siap Merasakan Langsung Pengalaman Belajar di JACOS?",
        "ar": "هل أنت مستعد لخوض تجربة جاكوس عن قرب؟"
    },
    "Receive the outcome and review the school's policies.": {
        "en": "Receive the outcome and review the school's policies.",
        "id": "Terima hasil observasi dan tinjau kebijakan akademik sekolah.",
        "ar": "استلم النتيجة واطلع على سياسات المدرسة."
    },
    "Receive Your Results": {
        "en": "Receive Your Results",
        "id": "Terima Hasil Asesmen",
        "ar": "استلام نتائج التقييم"
    },
    "Recent Articles": {
        "en": "Recent Articles",
        "id": "Artikel Terbaru",
        "ar": "أحدث المقالات"
    },
    "Recruitment Portal": {
        "en": "Recruitment Portal",
        "id": "Portal Rekrutmen",
        "ar": "بوابة التوظيف"
    },
    "Refresh Status": {
        "en": "Refresh Status",
        "id": "Muat Ulang Status",
        "ar": "تحديث الحالة"
    },
    "Regular workshops on STEAM pedagogy, early childhood psychology, and Qur'anic character education.": {
        "en": "Regular workshops on STEAM pedagogy, early childhood psychology, and Qur'anic character education.",
        "id": "Lokakarya rutin mengenai pedagogi STEAM, psikologi anak usia dini, dan pendidikan karakter berbasis Al-Qur'an.",
        "ar": "ورش عمل دورية حول طرق تدريس STEAM وعلم نفس الطفولة المبكرة والتربية الأخلاقية القرآنية."
    },
    "Reservasi Berhasil Dikonfirmasi": {
        "en": "Reservation Confirmed Successfully",
        "id": "Reservasi Berhasil Dikonfirmasi",
        "ar": "تم تأكيد الحجز بنجاح"
    },
    "Resilience": {
        "en": "Resilience",
        "id": "Ketangguhan Mental",
        "ar": "المرونة النفسية"
    },
    "Resilience & Empathy": {
        "en": "Resilience & Empathy",
        "id": "Ketangguhan & Empati",
        "ar": "الصمود والتعاطف"
    },
    "Riset neurosains pendidikan membuktikan bahwa emosi bahagia dan rasa ingin tahu memicu daya ingat jangka panjang pada anak usia dini.": {
        "en": "Educational neuroscience research proves that joyful emotions and curiosity trigger strong long-term memory retention in young children.",
        "id": "Riset neurosains pendidikan membuktikan bahwa emosi bahagia dan rasa ingin tahu memicu daya ingat jangka panjang pada anak usia dini.",
        "ar": "تثبت أبحاث علم الأعصاب التربوي أن المشاعر الإيجابية والفضول المعرفي يحفزان الذاكرة طويلة المدى لدى الأطفال."
    },
    "Roarie": {
        "en": "Roarie",
        "id": "Roarie",
        "ar": "روري (Roarie)"
    },
    "Robotics, Science & Storytelling": {
        "en": "Robotics, Science & Storytelling",
        "id": "Robotika, Sains & Bercerita (Storytelling)",
        "ar": "الروبوتات والعلوم وسرد القصص"
    },
    "Rp": {
        "en": "Rp",
        "id": "Rp",
        "ar": "روبية"
    },
    "Saat ini belum ada artikel atau berita yang ditambahkan. Informasi dan pembaruan terbaru akan otomatis muncul di sini setelah dipublikasikan oleh Administrator.": {
        "en": "There are currently no articles or news added yet. The latest information and updates will automatically appear here once published by the Administrator.",
        "id": "Saat ini belum ada artikel atau berita yang ditambahkan. Informasi dan pembaruan terbaru akan otomatis muncul di sini setelah dipublikasikan oleh Administrator.",
        "ar": "لا توجد مقالات أو أخبار مضافة حالياً. ستظهر أحدث المعلومات والتحديثات هنا تلقائياً بمجرد نشرها من قبل الإدارة."
    },
    "Saat ini belum ada berita utama (Featured Headline) yang dipublikasikan oleh Administrator.": {
        "en": "There is currently no Featured Headline published by the Administrator.",
        "id": "Saat ini belum ada berita utama (Featured Headline) yang dipublikasikan oleh Administrator.",
        "ar": "لا يوجد حالياً خبر رئيسي منشور من قبل الإدارة."
    },
    "Saat ini belum ada produk merchandise yang dijual. Silakan kembali lagi nanti untuk melihat koleksi terbaru JACOS.": {
        "en": "There are currently no merchandise items available for sale. Please check back soon for the latest JACOS collection.",
        "id": "Saat ini belum ada produk merchandise yang dijual. Silakan kembali lagi nanti untuk melihat koleksi terbaru JACOS.",
        "ar": "لا توجد حالياً منتجات معروضة للبيع. يرجى العودة لاحقاً لمشاهدة أحدث مجموعات جاكوس."
    },
    "Safe \"Second Home\" Campus": {
        "en": "Safe \"Second Home\" Campus",
        "id": "Kampus \"Rumah Kedua\" yang Aman",
        "ar": "حرم مدرسي آمن بمثابة \"البيت الثاني\""
    },
    "Safe, Joyful \"Second Home\" Ecosystem": {
        "en": "Safe, Joyful \"Second Home\" Ecosystem",
        "id": "Ekosistem \"Rumah Kedua\" yang Aman & Menyenangkan",
        "ar": "بيئة \"البيت الثاني\" الآمنة والمبهجة"
    },
    "Scheduled Maintenance": {
        "en": "Scheduled Maintenance",
        "id": "Pemeliharaan Terjadwal",
        "ar": "صيانة مجدولة للنظام"
    },
    "School & Family Synergy": {
        "en": "School & Family Synergy",
        "id": "Sinergi Sekolah & Keluarga",
        "ar": "التكامل بين المدرسة والأسرة"
    },
    "School Counselor / Psychologist": {
        "en": "School Counselor / Psychologist",
        "id": "Konselor Sekolah / Psikolog",
        "ar": "مرشد طلابي / أخصائي نفسي"
    },
    "School Tour": {
        "en": "School Tour",
        "id": "Tur Sekolah",
        "ar": "جولة تعريفية بالمدرسة"
    },
    "See More": {
        "en": "See More",
        "id": "Lihat Semua",
        "ar": "عرض المزيد"
    },
    "Semua Berita & Artikel": {
        "en": "All News & Articles",
        "id": "Semua Berita & Artikel",
        "ar": "جميع الأخبار والمقالات"
    },
    "Sesi & Jadwal": {
        "en": "Session & Schedule",
        "id": "Sesi & Jadwal",
        "ar": "الجلسة والموعد"
    },
    "Setiap karakter mencerminkan nilai keunggulan, keberanian, kebijaksanaan, dan semangat persaudaraan siswa Jakarta Cosmopolite Islamic School.": {
        "en": "Each character reflects the values of excellence, courage, wisdom, and brotherhood of Jakarta Cosmopolite Islamic School students.",
        "id": "Setiap karakter mencerminkan nilai keunggulan, keberanian, kebijaksanaan, dan semangat persaudaraan siswa Jakarta Cosmopolite Islamic School.",
        "ar": "تعكس كل شخصية قيم التميز والشجاعة والحكمة وروح الأخوة لدى طلاب مدرسة جاكرتا كوزموبوليت الإسلامية."
    },
    "Shape the Future": {
        "en": "Shape the Future",
        "id": "Bentuk Masa Depan",
        "ar": "اصنع المستقبل"
    },
    "Sharpen your professional communication in an active English, Arabic, and Bahasa Indonesia academic environment.": {
        "en": "Sharpen your professional communication in an active English, Arabic, and Bahasa Indonesia academic environment.",
        "id": "Asah komunikasi profesional Anda dalam lingkungan akademik aktif berbahasa Inggris, Arab, dan Indonesia.",
        "ar": "طوّر مهارات التواصل المهني لديك في بيئة أكاديمية نشطة باللغات الإنجليزية والعربية والإندونيسية."
    },
    "She personally dedicates her business profits to help those in need, including providing full educational support for \"yatim\" and \"dhuafa\".": {
        "en": "She personally dedicates her business profits to help those in need, including providing full educational support for \"yatim\" and \"dhuafa\".",
        "id": "Beliau secara pribadi mendedikasikan keuntungan usahanya untuk membantu sesama yang membutuhkan, termasuk memberikan beasiswa pendidikan penuh bagi anak yatim dan dhuafa.",
        "ar": "تخصص أرباح أعمالها لدعم المحتاجين، بما في ذلك تقديم منح تعليمية كاملة للأيتام والضعفاء."
    },
    "Showing": {
        "en": "Showing",
        "id": "Menampilkan",
        "ar": "عرض"
    },
    "Silakan hubungi WhatsApp Admisi kami untuk menjadwalkan kunjungan sekolah.": {
        "en": "Please contact our Admissions WhatsApp to schedule a private school visit.",
        "id": "Silakan hubungi WhatsApp Admisi kami untuk menjadwalkan kunjungan sekolah.",
        "ar": "يرجى التواصل عبر واتساب القبول لتحديد موعد لزيارة المدرسة."
    },
    "Silakan tambahkan data prestasi siswa atau guru melalui menu": {
        "en": "Please add student or teacher achievement profiles via the",
        "id": "Silakan tambahkan data prestasi siswa atau guru melalui menu",
        "ar": "يرجى إضافة بيانات إنجازات الطلاب أو المعلمين من خلال قائمة"
    },
    "Simbol utama keceriaan, adab Islami, dan semangat eksplorasi tanpa batas di Jakarta Cosmopolite Islamic School. Jebee & Jeboo menyambut setiap siswa untuk tumbuh menjadi pemimpin dunia yang berakhlak mulia.": {
        "en": "The main symbol of joy, Islamic adab, and boundless exploration at Jakarta Cosmopolite Islamic School. Jebee & Jeboo welcome every student to grow into global leaders of noble character.",
        "id": "Simbol utama keceriaan, adab Islami, dan semangat eksplorasi tanpa batas di Jakarta Cosmopolite Islamic School. Jebee & Jeboo menyambut setiap siswa untuk tumbuh menjadi pemimpin dunia yang berakhlak mulia.",
        "ar": "الرمز الرئيسي للبهجة والأدب الإسلامي وروح الاستكشاف بلا حدود في مدرسة جاكرتا كوزموبوليت الإسلامية. يرحب جيبي وجيبو بكل طالب لينمو قائداً عالمياً ذا أخلاق نبيلة."
    },
    "Smart Classrooms & Green Area": {
        "en": "Smart Classrooms & Green Area",
        "id": "Ruang Kelas Pintar & Area Hijau",
        "ar": "الفصول الذكية والمساحات الخضراء"
    },
    "Social Emotional Intelligence": {
        "en": "Social Emotional Intelligence",
        "id": "Kecerdasan Sosial-Emosional",
        "ar": "الذكاء الاجتماعي والعاطفي"
    },
    "Social-Emotional Intelligence": {
        "en": "Social-Emotional Intelligence",
        "id": "Kecerdasan Sosial-Emosional",
        "ar": "الذكاء الاجتماعي والعاطفي"
    },
    "Social-Emotional Intelligent Development": {
        "en": "Social-Emotional Intelligent Development",
        "id": "Pengembangan Kecerdasan Sosial-Emosional",
        "ar": "تنمية الذكاء الاجتماعي والعاطفي"
    },
    "Spaces to Learn, Create & Explore": {
        "en": "Spaces to Learn, Create & Explore",
        "id": "Ruang untuk Belajar, Berkarya & Bereksplorasi",
        "ar": "مساحات للتعلم والإبداع والاستكشاف"
    },
    "Status: 0 Active Vacancies": {
        "en": "Status: 0 Active Vacancies",
        "id": "Status: 0 Lowongan Aktif",
        "ar": "الحالة: 0 وظائف شاغرة"
    },
    "Stay connected with our daily classroom activities,": {
        "en": "Stay connected with our daily classroom activities,",
        "id": "Tetap terhubung dengan kegiatan kelas harian kami,",
        "ar": "ابقَ على اطلاع بأنشطتنا الصفية اليومية، و"
    },
    "STEAM (Science, Technology, Engineering, Arts, and Mathematics)": {
        "en": "STEAM (Science, Technology, Engineering, Arts, and Mathematics)",
        "id": "STEAM (Sains, Teknologi, Rekayasa, Seni, dan Matematika)",
        "ar": "STEAM (العلوم والتكنولوجيا والهندسة والفنون والرياضيات)"
    },
    "STEAM Integration": {
        "en": "STEAM Integration",
        "id": "Integrasi STEAM",
        "ar": "تكامل علوم STEAM"
    },
    "Stickers": {
        "en": "Stickers",
        "id": "Stiker",
        "ar": "ملصقات"
    },
    "Strom Eagle": {
        "en": "Strom Eagle",
        "id": "Strom Eagle",
        "ar": "ستروم إيغل (Strom Eagle)"
    },
    "Structured Tahfiz Al-Qur'an & Islamic Character Building": {
        "en": "Structured Tahfiz Al-Qur'an & Islamic Character Building",
        "id": "Tahfiz Al-Qur'an Terstruktur & Pembentukan Karakter Islami",
        "ar": "تحفيظ القرآن الكريم المنظم وبناء الشخصية الإسلامية"
    },
    "Student & Educator Hall of Achievements": {
        "en": "Student & Educator Hall of Achievements",
        "id": "Galeri Prestasi Siswa & Pendidik",
        "ar": "سجل إنجازات الطلاب والمعلمين"
    },
    "Student Achievements": {
        "en": "Student Achievements",
        "id": "Prestasi Siswa",
        "ar": "إنجازات الطلاب"
    },
    "Students": {
        "en": "Students",
        "id": "Siswa",
        "ar": "الطلاب"
    },
    "Submit an Application": {
        "en": "Submit an Application",
        "id": "Kirim Lamaran",
        "ar": "تقديم طلب توظيف"
    },
    "Submit Application": {
        "en": "Submit Application",
        "id": "Kirim Pendaftaran",
        "ar": "إرسال الطلب"
    },
    "Submit Application Profile": {
        "en": "Submit Application Profile",
        "id": "Kirim Profil Lamaran",
        "ar": "إرسال ملف التقديم"
    },
    "Submit CV to Talent Pool": {
        "en": "Submit CV to Talent Pool",
        "id": "Kirim CV ke Talent Pool",
        "ar": "إرسال السيرة الذاتية لقاعدة الكفاءات"
    },
    "Submit Your Application": {
        "en": "Submit Your Application",
        "id": "Kirim Formulir Pendaftaran",
        "ar": "تقديم طلب التسجيل"
    },
    "Summary of Qualifications (GPA, TOEFL/TOEIC Score & Experience)": {
        "en": "Summary of Qualifications (GPA, TOEFL/TOEIC Score & Experience)",
        "id": "Ringkasan Kualifikasi (IPK, Skor TOEFL/TOEIC & Pengalaman Mengajar)",
        "ar": "ملخص المؤهلات (المعدل التراكمي، درجة TOEFL/TOEIC والخبرة)"
    },
    "Sweater": {
        "en": "Sweater",
        "id": "Sweater",
        "ar": "سترة صوفية (Sweater)"
    },
    "Swimming Pool": {
        "en": "Swimming Pool",
        "id": "Kolam Renang",
        "ar": "مسبح مدرسي"
    },
    "Tahfidz Program": {
        "en": "Tahfidz Program",
        "id": "Program Tahfidz Al-Qur'an",
        "ar": "برنامج تحفيظ القرآن الكريم"
    },
    "Tailored developmental pathways designed to nurture faith, noble character, trilingual communication, and intellectual curiosity at every stage of your child's growth.": {
        "en": "Tailored developmental pathways designed to nurture faith, noble character, trilingual communication, and intellectual curiosity at every stage of your child's growth.",
        "id": "Jalur perkembangan terarah yang dirancang untuk menumbuhkan keimanan, akhlak mulia, komunikasi tiga bahasa, dan rasa ingin tahu intelektual di setiap tahap tumbuh kembang anak Anda.",
        "ar": "مسارات نمائية مصممة بعناية لغرس الإيمان والأخلاق النبيلة والتواصل بثلاث لغات والفضول المعرفي في كل مرحلة من مراحل نمو طفلك."
    },
    "Take a closer look at our school and learning community.": {
        "en": "Take a closer look at our school and learning community.",
        "id": "Lihat lebih dekat lingkungan sekolah dan komunitas belajar kami.",
        "ar": "ألقِ نظرة عن كثب على مدرستنا ومجتمعنا التعليمي."
    },
    "Talent Pool": {
        "en": "Talent Pool",
        "id": "Talent Pool",
        "ar": "قاعدة الكفاءات"
    },
    "Talents & Enrichment": {
        "en": "Talents & Enrichment",
        "id": "Bakat & Pengayaan",
        "ar": "المواهب والإثراء"
    },
    "Teachers": {
        "en": "Teachers",
        "id": "Guru & Pendidik",
        "ar": "المعلمون"
    },
    "Terdaftar Resmi": {
        "en": "Officially Registered",
        "id": "Terdaftar Resmi",
        "ar": "مسجل رسمياً"
    },
    "Tersedia Kursi": {
        "en": "Seats Available",
        "id": "Tersedia Kursi",
        "ar": "مقاعد متاحة"
    },
    "Thank you for your interest in becoming part of": {
        "en": "Thank you for your interest in becoming part of",
        "id": "Terima kasih atas ketertarikan Anda untuk menjadi bagian dari",
        "ar": "نشكركم على اهتمامكم بأن تكونوا جزءاً من"
    },
    "Thank you! Your profile has been recorded. Please also ensure your full CV, portfolio, and 5-minute teaching demonstration video are emailed to": {
        "en": "Thank you! Your profile has been recorded. Please also ensure your full CV, portfolio, and 5-minute teaching demonstration video are emailed to",
        "id": "Terima kasih! Profil Anda telah tercatat. Pastikan Anda juga mengirimkan CV lengkap, portofolio, dan tautan video demo mengajar 5 menit melalui email ke",
        "ar": "شكراً لك! تم تسجيل ملفك بنجاح. يرجى التأكد أيضاً من إرسال سيرتك الذاتية الكاملة وملف الأعمال وفيديو العرض التدريسي (5 دقائق) عبر البريد الإلكتروني إلى"
    },
    "The JACOS Advantage": {
        "en": "The JACOS Advantage",
        "id": "Keunggulan Utama JACOS",
        "ar": "مميزات مدرسة جاكوس"
    },
    "Thunder Roar": {
        "en": "Thunder Roar",
        "id": "Thunder Roar",
        "ar": "ثاندر رور (Thunder Roar)"
    },
    "TikTok & YouTube:": {
        "en": "TikTok & YouTube:",
        "id": "TikTok & YouTube:",
        "ar": "تيك توك ويوتيوب:"
    },
    "Tim admisi kami akan menjelaskan kesiapan yang dibutuhkan sesuai jenjang. Silakan hubungi kami untuk informasi lengkapnya.": {
        "en": "Our admissions team will guide you on the readiness appropriate for each grade level. Please contact us for complete details.",
        "id": "Tim admisi kami akan menjelaskan kesiapan yang dibutuhkan sesuai jenjang. Silakan hubungi kami untuk informasi lengkapnya.",
        "ar": "سيوضح فريق القبول لدينا مستوى الاستعداد المطلوب لكل مرحلة دراسية. يرجى التواصل معنا للحصول على المعلومات الكاملة."
    },
    "To become a world class Islamic educational institution that nurtures noble character (": {
        "en": "To become a world class Islamic educational institution that nurtures noble character (",
        "id": "Menjadi institusi pendidikan Islam berkelas dunia yang membina kemuliaan karakter (",
        "ar": "أن نكون مؤسسة تعليمية إسلامية عالمية المستوى ترعى مكارم الأخلاق ("
    },
    "to honor national identity.": {
        "en": "to honor national identity.",
        "id": "untuk menjunjung tinggi identitas kebangsaan.",
        "ar": "للاعتزاز بالهوية الوطنية."
    },
    "to understand the Qur'an and Islamic scholarship, and": {
        "en": "to understand the Qur'an and Islamic scholarship, and",
        "id": "untuk memahami Al-Qur'an dan khazanah keilmuan Islam, serta",
        "ar": "لفهم القرآن الكريم والعلوم الإسلامية، و"
    },
    "Top 10 Homepage Spotlight": {
        "en": "Top 10 Homepage Spotlight",
        "id": "10 Sorotan Utama Beranda",
        "ar": "أبرز 10 ملفات في الصفحة الرئيسية"
    },
    "Trial Class & School Tour": {
        "en": "Trial Class & School Tour",
        "id": "Kelas Percobaan & Tur Sekolah",
        "ar": "الحصة التجريبية وجولة المدرسة"
    },
    "Trilingual Daily Communication": {
        "en": "Trilingual Daily Communication",
        "id": "Komunikasi Harian Tiga Bahasa",
        "ar": "التواصل اليومي بثلاث لغات"
    },
    "Trilingual Ecosystem": {
        "en": "Trilingual Ecosystem",
        "id": "Ekosistem Tiga Bahasa",
        "ar": "بيئة تعليمية ثلاثية اللغات"
    },
    "Trilingual Immersion (English, Arabic & Bahasa Indonesia)": {
        "en": "Trilingual Immersion (English, Arabic & Bahasa Indonesia)",
        "id": "Imersi Tiga Bahasa (Inggris, Arab & Bahasa Indonesia)",
        "ar": "الانغماس في ثلاث لغات (الإنجليزية والعربية والإندونيسية)"
    },
    "Trilingual Language Mastery": {
        "en": "Trilingual Language Mastery",
        "id": "Penguasaan Tiga Bahasa",
        "ar": "إتقان ثلاث لغات"
    },
    "Trilingual literacy, Little Scientists STEAM & Primary readiness": {
        "en": "Trilingual literacy, Little Scientists STEAM & Primary readiness",
        "id": "Literasi tiga bahasa, Sains Cilik STEAM & Kesiapan Masuk SD",
        "ar": "القراءة والكتابة بثلاث لغات، برنامج العلماء الصغار STEAM، والاستعداد للابتدائية"
    },
    "Trilingual Mastery": {
        "en": "Trilingual Mastery",
        "id": "Penguasaan Tiga Bahasa",
        "ar": "إتقان ثلاث لغات"
    },
    "True knowledge begins with": {
        "en": "True knowledge begins with",
        "id": "Ilmu yang sejati berawal dari",
        "ar": "العلم الحقيقي يبدأ بـ"
    },
    "Try resetting the search keyword or selecting \"All News\".": {
        "en": "Try resetting the search keyword or selecting \"All News\".",
        "id": "Coba atur ulang kata kunci pencarian atau pilih \"Semua Berita\".",
        "ar": "جرّب إعادة ضبط كلمة البحث أو اختيار \"جميع الأخبار\"."
    },
    "T-Shirt": {
        "en": "T-Shirt",
        "id": "Kaos (T-Shirt)",
        "ar": "قميص (T-Shirt)"
    },
    "Tutup Preview": {
        "en": "Close Preview",
        "id": "Tutup Preview",
        "ar": "إغلاق المعاينة"
    },
    "UI • Florida State Univ": {
        "en": "UI • Florida State Univ",
        "id": "UI • Florida State Univ",
        "ar": "جامعة إندونيسيا • جامعة ولاية فلوريدا"
    },
    "Under Maintenance & System Upgrades": {
        "en": "Under Maintenance & System Upgrades",
        "id": "Dalam Pemeliharaan & Peningkatan Sistem",
        "ar": "تحت الصيانة وتطوير الأنظمة"
    },
    "University of Malaya": {
        "en": "University of Malaya",
        "id": "University of Malaya",
        "ar": "جامعة ملايا"
    },
    "Updated": {
        "en": "Updated",
        "id": "Terbaru",
        "ar": "أحدث"
    },
    "Upload CV & Portfolio (PDF)": {
        "en": "Upload CV & Portfolio (PDF)",
        "id": "Unggah CV & Portofolio (PDF)",
        "ar": "رفع السيرة الذاتية وملف الأعمال (PDF)"
    },
    "View All Active Vacancies ()": {
        "en": "View All Active Vacancies",
        "id": "Lihat Semua Lowongan Aktif",
        "ar": "عرض جميع الوظائف المتاحة"
    },
    "View Details & Apply →": {
        "en": "View Details & Apply →",
        "id": "Lihat Detail & Lamar →",
        "ar": "عرض التفاصيل والتقديم ←"
    },
    "View Full Catalog": {
        "en": "View Full Catalog",
        "id": "Lihat Katalog Lengkap",
        "ar": "عرض الكتالوج الكامل"
    },
    "View on jacos.sch.id": {
        "en": "View on jacos.sch.id",
        "id": "Lihat di jacos.sch.id",
        "ar": "عرض على jacos.sch.id"
    },
    "Vision & Wisdom": {
        "en": "Vision & Wisdom",
        "id": "Visi & Kebijaksanaan",
        "ar": "الرؤية والحكمة"
    },
    "Visionaries": {
        "en": "Visionaries",
        "id": "Tokoh Visioner Kami",
        "ar": "قادتنا وأصحاب الرؤية"
    },
    "Visit @jacos.school": {
        "en": "Visit @jacos.school",
        "id": "Kunjungi @jacos.school",
        "ar": "زيارة حساب @jacos.school"
    },
    "Warm \"Second Home\" Culture": {
        "en": "Warm \"Second Home\" Culture",
        "id": "Budaya \"Rumah Kedua\" yang Hangat",
        "ar": "ثقافة \"البيت الثاني\" الدافئة"
    },
    "We are currently performing routine maintenance on our school website system. Our services will be back to normal shortly. For inquiries regarding new student admissions (": {
        "en": "We are currently performing routine maintenance on our school website system. Our services will be back to normal shortly. For inquiries regarding new student admissions (",
        "id": "Kami saat ini sedang melakukan pemeliharaan rutin pada sistem situs web sekolah kami. Layanan kami akan segera kembali normal. Untuk pertanyaan mengenai pendaftaran siswa baru (",
        "ar": "نقوم حالياً بإجراء صيانة دورية لنظام الموقع الإلكتروني للمدرسة، وستعود خدماتنا إلى طبيعتها قريباً. للاستفسارات المتعلقة بقبول الطلاب الجدد ("
    },
    "We Are Enhancing Your": {
        "en": "We Are Enhancing Your",
        "id": "Kami Sedang Meningkatkan",
        "ar": "نعمل حالياً على تطوير"
    },
    "We believe that a child's success goes far beyond academics. It is deeply rooted in their mental well-being and the support they receive at home.": {
        "en": "We believe that a child's success goes far beyond academics. It is deeply rooted in their mental well-being and the support they receive at home.",
        "id": "Kami meyakini bahwa keberhasilan seorang anak jauh melampaui capaian akademik semata, melainkan berakar kuat pada kesehatan mental dan dukungan penuh kasih di rumah.",
        "ar": "نؤمن بأن نجاح الطفل يتجاوز الجوانب الأكاديمية بكثير؛ فهو متجذر بعمق في صحته النفسية والدعم الذي يتلقاه في المنزل."
    },
    "We offer a variety of educational programs designed to meet the needs of students in the modern era.": {
        "en": "We offer a variety of educational programs designed to meet the needs of students in the modern era.",
        "id": "Kami menawarkan beragam program pendidikan yang dirancang khusus untuk menjawab kebutuhan siswa di era modern.",
        "ar": "نقدم مجموعة متنوعة من البرامج التعليمية المصممة لتلبية احتياجات الطلاب في العصر الحديث."
    },
    "We seamlessly weave Qur'anic values, authentic Sunnah, Tahfiz, and daily Du'a into modern": {
        "en": "We seamlessly weave Qur'anic values, authentic Sunnah, Tahfiz, and daily Du'a into modern",
        "id": "Kami memadukan nilai-nilai Al-Qur'an, Sunnah yang autentik, Tahfiz, dan doa harian secara harmonis ke dalam pembelajaran modern",
        "ar": "ندمج بسلاسة قيم القرآن الكريم والسنة النبوية الصحيحة والتحفيظ والأدعية اليومية في دروس"
    },
    "We value and celebrate the unique potential of every individual at Jakarta Cosmopolite Islamic School. We are a community that embraces our differences and collectively nurtures each other.": {
        "en": "We value and celebrate the unique potential of every individual at Jakarta Cosmopolite Islamic School. We are a community that embraces our differences and collectively nurtures each other.",
        "id": "Kami menghargai dan merayakan potensi unik setiap individu di Jakarta Cosmopolite Islamic School. Kami adalah komunitas yang merangkul keberagaman dan tumbuh bersama saling mendukung.",
        "ar": "نحن نقدر ونحتفي بالإمكانات الفريدة لكل فرد في مدرسة جاكرتا كوزموبوليت الإسلامية؛ فنحن مجتمع يحتضن التنوع ويرعى بعضه بعضاً."
    },
    "Welcome to JACOS": {
        "en": "Welcome to JACOS",
        "id": "Selamat Datang di JACOS",
        "ar": "مرحباً بكم في مدرسة جاكوس"
    },
    "Well Being": {
        "en": "Well Being",
        "id": "Kesejahteraan Emosional",
        "ar": "الرفاهية النفسية"
    },
    "What does the observation and school readiness assessment process involve for new students?": {
        "en": "What does the observation and school readiness assessment process involve for new students?",
        "id": "Apa saja tahapan dalam proses observasi dan asesmen kesiapan sekolah bagi siswa baru?",
        "ar": "ماذا تتضمن عملية الملاحظة وتقييم الاستعداد المدرسي للطلاب الجدد؟"
    },
    "What is the teacher-to-student ratio at JACOS Primary?": {
        "en": "What is the teacher-to-student ratio at JACOS Primary?",
        "id": "Berapa rasio guru dan siswa di SD (Primary) JACOS?",
        "ar": "ما هي نسبة المعلمين إلى الطلاب في المرحلة الابتدائية بمدرسة جاكوس؟"
    },
    "What We": {
        "en": "What We",
        "id": "Apa yang Kami",
        "ar": "ماذا"
    },
    "What We Offers?": {
        "en": "What We Offer?",
        "id": "Apa yang Kami Tawarkan?",
        "ar": "ماذا نقدم؟"
    },
    "WhatsApp Number *": {
        "en": "WhatsApp Number *",
        "id": "Nomor WhatsApp *",
        "ar": "رقم واتساب *"
    },
    "Why Choose JACOS Primary?": {
        "en": "Why Choose JACOS Primary?",
        "id": "Mengapa Memilih SD JACOS?",
        "ar": "لماذا تختار المرحلة الابتدائية في جاكوس؟"
    },
    "Why Educators Love": {
        "en": "Why Educators Love",
        "id": "Mengapa Para Pendidik Senang",
        "ar": "لماذا يحب المعلمون"
    },
    "WITH INTERNATIONAL": {
        "en": "WITH INTERNATIONAL",
        "id": "DENGAN",
        "ar": "ذات معايير"
    },
    "With specialized parenting training from Florida State University, Mrs. Elly ensures that our school remains a safe haven for emotional growth.": {
        "en": "With specialized parenting training from Florida State University, Mrs. Elly ensures that our school remains a safe haven for emotional growth.",
        "id": "Dengan pelatihan parenting khusus dari Florida State University, Ibu Elly memastikan bahwa sekolah kami menjadi tempat berlindung yang aman bagi perkembangan emosional anak.",
        "ar": "بفضل تدريبها المتخصص في التربية الأسرية من جامعة ولاية فلوريدا، تضمن السيدة إيلي أن تظل مدرستنا ملاذاً آمناً للنمو العاطفي والنفسي."
    },
    "With Us": {
        "en": "With Us",
        "id": "Bersama Kami",
        "ar": "معنا"
    },
    "Women Empowerment • Philanthropy": {
        "en": "Women Empowerment • Philanthropy",
        "id": "Pemberdayaan Perempuan • Filantropi",
        "ar": "تمكين المرأة • العمل الخيري"
    },
    "Work directly under the guidance of international curriculum experts, Al-Azhar & IIUM scholars, and national child psychologists.": {
        "en": "Work directly under the guidance of international curriculum experts, Al-Azhar & IIUM scholars, and national child psychologists.",
        "id": "Bekerja langsung di bawah bimbingan pakar kurikulum internasional, cendekiawan Al-Azhar & IIUM, serta psikolog anak nasional.",
        "ar": "العمل مباشرةً تحت إشراف خبراء المناهج الدوليين وعلماء الأزهر والجامعة الإسلامية العالمية بماليزيا وأخصائيي علم نفس الطفل الوطنيين."
    },
    "World Class Islamic Elementary School": {
        "en": "World Class Islamic Elementary School",
        "id": "Sekolah Dasar Islam Berkelas Dunia",
        "ar": "مدرسة ابتدائية إسلامية عالمية المستوى"
    },
    "World Class Islamic School": {
        "en": "World Class Islamic School",
        "id": "Sekolah Islam Berkelas Dunia",
        "ar": "مدرسة إسلامية عالمية المستوى"
    },
    "Your browser does not support the video tag.": {
        "en": "Your browser does not support the video tag.",
        "id": "Peramban Anda tidak mendukung pemutaran video.",
        "ar": "متصفحك لا يدعم تشغيل الفيديو."
    },
    "Your CV, portfolio, and teaching demo video are kept strictly confidential by JACOS HRD.": {
        "en": "Your CV, portfolio, and teaching demo video are kept strictly confidential by JACOS HRD.",
        "id": "CV, portofolio, dan video demo mengajar Anda dijaga kerahasiaannya secara ketat oleh tim HRD JACOS.",
        "ar": "يتم الحفاظ على سرية سيرتك الذاتية وملف أعمالك وفيديو العرض التدريسي بشكل تام من قبل قسم الموارد البشرية في جاكوس."
    },
    "Your Journey to JACOS Primary": {
        "en": "Your Journey to JACOS Primary",
        "id": "Perjalanan Anda Menuju SD JACOS",
        "ar": "رحلتك للالتحاق بالمرحلة الابتدائية في جاكوس"
    },
    "العربية": {
        "en": "العربية",
        "id": "العربية",
        "ar": "العربية"
    },
    "+62 812-xxxx-xxxx": {
        "en": "+62 812-xxxx-xxxx",
        "id": "+62 812-xxxx-xxxx",
        "ar": "+62 812-xxxx-xxxx"
    },
    "0812xxxxxxxx": {
        "en": "0812xxxxxxxx",
        "id": "0812xxxxxxxx",
        "ar": "0812xxxxxxxx"
    },
    "0812-xxxx-xxxx": {
        "en": "0812-xxxx-xxxx",
        "id": "0812-xxxx-xxxx",
        "ar": "0812-xxxx-xxxx"
    },
    "Cari judul berita atau kategori...": {
        "en": "Search news title or category...",
        "id": "Cari judul berita atau kategori...",
        "ar": "ابحث عن عنوان الخبر أو الفئة..."
    },
    "Cari merchandise (T-Shirt, Hoodie, Cap...)": {
        "en": "Search merchandise (T-Shirt, Hoodie, Cap...)",
        "id": "Cari merchandise (T-Shirt, Hoodie, Cap...)",
        "ar": "ابحث في المنتجات (قميص، هودي، قبعة...)"
    },
    "Child's Full Name": {
        "en": "Child's Full Name",
        "id": "Nama Lengkap Anak",
        "ar": "الاسم الكامل للطفل"
    },
    "Contoh: Bunda Sarah / Bapak Pratama": {
        "en": "e.g., Mrs. Sarah / Mr. Pratama",
        "id": "Contoh: Bunda Sarah / Bapak Pratama",
        "ar": "مثال: السيدة سارة / السيد براتاما"
    },
    "e.g., 4 Years Old": {
        "en": "e.g., 4 Years Old",
        "id": "Contoh: 4 Tahun",
        "ar": "مثال: 4 سنوات"
    },
    "e.g., Bapak/Ibu Ahmad": {
        "en": "e.g., Mr./Mrs. Ahmad",
        "id": "Contoh: Bapak/Ibu Ahmad",
        "ar": "مثال: السيد/السيدة أحمد"
    },
    "e.g., S1 PGSD GPA 3.65, 3 years teaching experience, TOEFL ITP 530 / TOEIC 785...": {
        "en": "e.g., B.Ed. Primary Education GPA 3.65, 3 years teaching experience, TOEFL ITP 530 / TOEIC 785...",
        "id": "Contoh: S1 PGSD IPK 3.65, pengalaman mengajar 3 tahun, TOEFL ITP 530 / TOEIC 785...",
        "ar": "مثال: بكالوريوس تربية بمعدل 3.65، خبرة تدريس 3 سنوات، درجة TOEFL 530..."
    },
    "e.g., Siti Rahmah, S.Pd.": {
        "en": "e.g., Siti Rahmah, B.Ed.",
        "id": "Contoh: Siti Rahmah, S.Pd.",
        "ar": "مثال: سيتي رحمة، بكالوريوس تربية"
    },
    "https://drive.google.com/...": {
        "en": "https://drive.google.com/...",
        "id": "https://drive.google.com/...",
        "ar": "https://drive.google.com/..."
    },
    "Nama lengkap anak": {
        "en": "Child's full name",
        "id": "Nama lengkap anak",
        "ar": "الاسم الكامل للطفل"
    },
    "name@email.com": {
        "en": "name@email.com",
        "id": "nama@email.com",
        "ar": "name@email.com"
    },
    "orangtua@email.com": {
        "en": "parent@email.com",
        "id": "orangtua@email.com",
        "ar": "parent@email.com"
    },
    "Pertanyaan yang ingin diajukan saat sesi Open House...": {
        "en": "Questions you would like to ask during the Open House session...",
        "id": "Pertanyaan yang ingin diajukan saat sesi Open House...",
        "ar": "الأسئلة التي تود طرحها خلال جلسة اليوم المفتوح..."
    },
    "Preferred observation schedule...": {
        "en": "Preferred observation schedule...",
        "id": "Jadwal observasi yang diinginkan...",
        "ar": "موعد الملاحظة والتقييم المفضل..."
    },
    "Search JACOS articles...": {
        "en": "Search JACOS articles...",
        "id": "Cari artikel JACOS...",
        "ar": "ابحث في مقالات جاكوس..."
    },
    "Search student or teacher...": {
        "en": "Search student or teacher...",
        "id": "Cari nama siswa atau guru...",
        "ar": "ابحث عن طالب أو معلم..."
    },
    "JACOS Admission 2027": {
        "en": "JACOS Admission 2027",
        "id": "Pendaftaran JACOS 2027",
        "ar": "قبول جاكوس 2027"
    },
    "Status: Admission Closed • Stay Tuned": {
        "en": "Status: Admission Closed • Stay Tuned",
        "id": "Status: Pendaftaran Ditutup • Nantikan Info Selanjutnya",
        "ar": "الحالة: القبول مغلق حالياً • تابعونا"
    },
    "ONLINE SCHOOL ADMISSION 2026/2027": {
        "en": "ONLINE SCHOOL ADMISSION 2026/2027",
        "id": "PENDAFTARAN SEKOLAH ONLINE 2026/2027",
        "ar": "القبول المدرسي عبر الإنترنت 2026/2027"
    },
    "No Open Admissions at the Moment": {
        "en": "No Open Admissions at the Moment",
        "id": "Belum Ada Gelombang Pendaftaran Saat Ini",
        "ar": "لا يوجد قبول مفتوح في الوقت الحالي"
    },
    "Jakarta Cosmopolite Islamic School (JACOS) is currently welcoming new students through our online portal. We offer year-round enrollment, with class placement determined by the student's age and developmental stage. We invite you to follow our streamlined admission procedure to begin your child's journey in nurturing faith, building character, and inspiring joyful learning.": {
        "en": "Jakarta Cosmopolite Islamic School (JACOS) is currently welcoming new students through our online portal. We offer year-round enrollment, with class placement determined by the student's age and developmental stage. We invite you to follow our streamlined admission procedure to begin your child's journey in nurturing faith, building character, and inspiring joyful learning.",
        "id": "Jakarta Cosmopolite Islamic School (JACOS) saat ini menyambut siswa baru melalui portal online kami. Kami menawarkan pendaftaran sepanjang tahun, dengan penempatan kelas yang disesuaikan berdasarkan usia dan tahap perkembangan siswa. Kami mengundang Anda mengikuti prosedur pendaftaran kami untuk memulai perjalanan putra-putri Anda dalam menumbuhkan iman, membangun karakter, dan menginspirasi pembelajaran yang menyenangkan.",
        "ar": "ترحب مدرسة جاكرتا كوزموبوليت الإسلامية (JACOS) حالياً بالطلاب الجدد عبر بوابتنا الإلكترونية. نوفر التسجيل على مدار العام مع تحديد الصف وفقاً لعمر الطالب ومرحلته النمائية. ندعوكم لاتباع إجراءات القبول الميسرة لبدء رحلة طفلكم في غرس الإيمان وبناء الشخصية وإلهام التعلم الممتع."
    },
    "Jakarta Cosmopolite Islamic School (JACOS) sedang tidak membuka pendaftaran siswa baru saat ini. Nantikan informasi dan jadwal pembukaan gelombang pendaftaran berikutnya melalui kanal resmi kami.": {
        "en": "Jakarta Cosmopolite Islamic School (JACOS) is not currently open for new student admissions. Stay tuned for information and schedules regarding our next admission intake through our official channels.",
        "id": "Jakarta Cosmopolite Islamic School (JACOS) sedang tidak membuka pendaftaran siswa baru saat ini. Nantikan informasi dan jadwal pembukaan gelombang pendaftaran berikutnya melalui kanal resmi kami.",
        "ar": "لا تفتح مدرسة جاكرتا كوزموبوليت الإسلامية (JACOS) باب قبول الطلاب الجدد في الوقت الحالي. ترقبوا المعلومات ومواعيد فتح الدفعة القادمة عبر قنواتنا الرسمية."
    },
    "Stage One: Application & Assessment": {
        "en": "Stage One: Application & Assessment",
        "id": "Tahap Satu: Pendaftaran & Asesmen",
        "ar": "المرحلة الأولى: التقديم والتقييم"
    },
    "Complete the online registration form, submit required student documents, and schedule the initial developmental observation and readiness assessment with our Admissions Team.": {
        "en": "Complete the online registration form, submit required student documents, and schedule the initial developmental observation and readiness assessment with our Admissions Team.",
        "id": "Lengkapi formulir pendaftaran online, unggah dokumen siswa yang dipersyaratkan, dan jadwalkan observasi perkembangan awal serta asesmen kesiapan bersama Tim Admisi kami.",
        "ar": "أكمل استمارة التسجيل عبر الإنترنت، وقدّم مستندات الطالب المطلوبة، وحدد موعد الملاحظة النمائية الأولية وتقييم الاستعداد مع فريق القبول لدينا."
    },
    "Stage Two: Assessment Results & Policy Review": {
        "en": "Stage Two: Assessment Results & Policy Review",
        "id": "Tahap Dua: Hasil Asesmen & Tinjauan Kebijakan",
        "ar": "المرحلة الثانية: نتائج التقييم ومراجعة السياسات"
    },
    "Receive the official observation and assessment results, attend the parent-school interview session, and review JACOS academic policies and financial guidelines.": {
        "en": "Receive the official observation and assessment results, attend the parent-school interview session, and review JACOS academic policies and financial guidelines.",
        "id": "Terima hasil resmi observasi dan asesmen, hadiri sesi wawancara orang tua dan sekolah, serta tinjau kebijakan akademik dan panduan administrasi keuangan JACOS.",
        "ar": "استلم نتائج الملاحظة والتقييم الرسمية، واحضر جلسة مقابلة أولياء الأمور، واطلع على السياسات الأكاديمية واللوائح المالية في جاكوس."
    },
    "Stage Three: Final Enrollment & Welcome": {
        "en": "Stage Three: Final Enrollment & Welcome",
        "id": "Tahap Tiga: Daftar Ulang Akhir & Penyambutan Siswa",
        "ar": "المرحلة الثالثة: التسجيل النهائي والترحيب"
    },
    "Complete the final enrollment administration, uniform measurement, and receive the official welcome package for the new academic year at Jakarta Cosmopolite Islamic School.": {
        "en": "Complete the final enrollment administration, uniform measurement, and receive the official welcome package for the new academic year at Jakarta Cosmopolite Islamic School.",
        "id": "Selesaikan administrasi daftar ulang akhir, pengukuran seragam, dan terima paket penyambutan resmi untuk tahun ajaran baru di Jakarta Cosmopolite Islamic School.",
        "ar": "أكمل إجراءات التسجيل النهائي وقياس الزي المدرسي واستلم حقيبة الترحيب الرسمية للعام الدراسي الجديد في مدرسة جاكرتا كوزموبوليت الإسلامية."
    },
    "Belum ada data profil prestasi yang ditambahkan dari Admin.": {
        "en": "No achievement profile data has been added by the Administrator yet.",
        "id": "Belum ada data profil prestasi yang ditambahkan dari Admin.",
        "ar": "لم تتم إضافة بيانات ملفات الإنجاز من قبل الإدارة حتى الآن."
    },
    "Student": {
        "en": "Student",
        "id": "Siswa",
        "ar": "طالب"
    },
    "Teacher": {
        "en": "Teacher",
        "id": "Guru",
        "ar": "معلم"
    },
    "Student Achievement": {
        "en": "Student Achievement",
        "id": "Prestasi Siswa",
        "ar": "إنجاز طلابي"
    },
    "Teacher Achievement": {
        "en": "Teacher Achievement",
        "id": "Prestasi Guru",
        "ar": "إنجاز المعلمين"
    },
    "Top 10 Homepage": {
        "en": "Top 10 Homepage",
        "id": "Top 10 Beranda",
        "ar": "أفضل 10 بالرئيسية"
    },
    "Read Full Story »": {
        "en": "Read Full Story »",
        "id": "Baca Kisah Lengkap »",
        "ar": "اقرأ القصة كاملة «"
    },
    "Copied!": {
        "en": "Copied!",
        "id": "Tersalin!",
        "ar": "تم النسخ!"
    },
    "Copy": {
        "en": "Copy",
        "id": "Salin",
        "ar": "نسخ"
    },
    "Merchandise resmi berkualitas tinggi dari Jakarta Cosmopolite Islamic School (JACOS).": {
        "en": "High-quality official merchandise from Jakarta Cosmopolite Islamic School (JACOS).",
        "id": "Merchandise resmi berkualitas tinggi dari Jakarta Cosmopolite Islamic School (JACOS).",
        "ar": "منتجات رسمية عالية الجودة من مدرسة جاكرتا كوزموبوليت الإسلامية (JACOS)."
    }
};

    function normalizeJacosKey(str) {
        return (str || '')
            .replace(/[\u2018\u2019\u02BC]/g, "'")
            .replace(/[\u201C\u201D]/g, '"')
            .replace(/\s+/g, ' ')
            .trim();
    }

    const JACOS_NORM_DICT = new Map();
    const JACOS_REVERSE_MAP = new Map();

    (function initJacosDictionaries() {
        for (const [rawKey, val] of Object.entries(JACOS_CONTENT_DICT)) {
            const nk = normalizeJacosKey(rawKey);
            if (!nk) continue;
            JACOS_NORM_DICT.set(nk, val);
            if (val.en) JACOS_REVERSE_MAP.set(normalizeJacosKey(val.en), nk);
            if (val.id) JACOS_REVERSE_MAP.set(normalizeJacosKey(val.id), nk);
            if (val.ar) JACOS_REVERSE_MAP.set(normalizeJacosKey(val.ar), nk);
        }
    })();

    function translateJacosDynamicPattern(text, lang) {
        let m;
        // 1. All News (X)
        if ((m = text.match(/^(?:All News|Semua Berita|جميع الأخبار)\s*\((\d+)\)$/i))) {
            const n = m[1];
            return lang === 'id' ? `Semua Berita (${n})` : (lang === 'ar' ? `جميع الأخبار (${n})` : `All News (${n})`);
        }
        // 2. Featured Headline • X
        if ((m = text.match(/^(?:Featured Headline|Berita Utama|العنوان الرئيسي)\s*•\s*(.+)$/i))) {
            const subKey = normalizeJacosKey(m[1]);
            const subEntry = JACOS_NORM_DICT.get(JACOS_REVERSE_MAP.get(subKey) || subKey);
            const subTranslated = (subEntry && subEntry[lang]) ? subEntry[lang] : m[1];
            const prefix = lang === 'id' ? 'Berita Utama' : (lang === 'ar' ? 'العنوان الرئيسي' : 'Featured Headline');
            return `${prefix} • ${subTranslated}`;
        }
        // 3. X Qualifications & Requirements
        if ((m = text.match(/^(\d+)\s+(?:Qualifications & Requirements|Kualifikasi & Persyaratan|مؤهلات ومتطلبات)$/i))) {
            const n = m[1];
            return lang === 'id' ? `${n} Kualifikasi & Persyaratan` : (lang === 'ar' ? `${n} مؤهلات ومتطلبات` : `${n} Qualifications & Requirements`);
        }
        // 4. View All Active Vacancies (X)
        if ((m = text.match(/^(?:View All Active Vacancies|Lihat Semua Lowongan Aktif|عرض جميع الوظائف المتاحة)\s*\((\d+)\)$/i))) {
            const n = m[1];
            return lang === 'id' ? `Lihat Semua Lowongan Aktif (${n})` : (lang === 'ar' ? `عرض جميع الوظائف المتاحة (${n})` : `View All Active Vacancies (${n})`);
        }
        // 5. Current Job Openings (X)
        if ((m = text.match(/^(?:Current Job Openings|Lowongan Kerja Saat Ini|الوظائف الشاغرة الحالية)\s*\((\d+)\)$/i))) {
            const n = m[1];
            return lang === 'id' ? `Lowongan Kerja Saat Ini (${n})` : (lang === 'ar' ? `الوظائف الشاغرة الحالية (${n})` : `Current Job Openings (${n})`);
        }
        // 6. X: 0 Active Vacancies
        if ((m = text.match(/^(.+):\s*0\s*(?:Active Vacancies|Lowongan Aktif|وظائف شاغرة)$/i))) {
            const deptRaw = normalizeJacosKey(m[1]);
            const deptEntry = JACOS_NORM_DICT.get(JACOS_REVERSE_MAP.get(deptRaw) || deptRaw);
            const deptText = (deptEntry && deptEntry[lang]) ? deptEntry[lang] : m[1];
            return lang === 'id' ? `${deptText}: 0 Lowongan Aktif` : (lang === 'ar' ? `${deptText}: 0 وظائف شاغرة` : `${deptText}: 0 Active Vacancies`);
        }
        // 7. X Foto • Detail
        if ((m = text.match(/^(\d+)\s+(?:Foto • Detail|Photos • Details|صور • التفاصيل)$/i))) {
            const n = m[1];
            return lang === 'id' ? `${n} Foto • Detail` : (lang === 'ar' ? `${n} صور • التفاصيل` : `${n} Photos • Details`);
        }
        // 8. Tersedia X Kursi
        if ((m = text.match(/^(?:Tersedia\s+(\d+)\s+Kursi|(\d+)\s+Seats Available|متاح\s+(\d+)\s+مقعداً)$/i))) {
            const n = m[1] || m[2] || m[3];
            return lang === 'id' ? `Tersedia ${n} Kursi` : (lang === 'ar' ? `متاح ${n} مقعداً` : `${n} Seats Available`);
        }
        // 9. E-Ticket Telah Dikirim ke X
        if ((m = text.match(/^(?:E-Ticket Telah Dikirim ke|E-Ticket Has Been Sent to|تم إرسال التذكرة الإلكترونية إلى)\s+(.+)$/i))) {
            const email = m[1];
            return lang === 'id' ? `E-Ticket Telah Dikirim ke ${email}` : (lang === 'ar' ? `تم إرسال التذكرة الإلكترونية إلى ${email}` : `E-Ticket Has Been Sent to ${email}`);
        }
        // 10. Ananda: X
        if ((m = text.match(/^(?:Ananda|Student|الطالب\/ـة):\s*(.+)$/i))) {
            const rest = m[1];
            return lang === 'id' ? `Ananda: ${rest}` : (lang === 'ar' ? `الطالب/ـة: ${rest}` : `Student: ${rest}`);
        }
        return null;
    }

    let jacosIsTranslating = false;

    function applyJacosDomTranslations(lang) {
        if (!document.body || jacosIsTranslating) return;
        jacosIsTranslating = true;

        try {
            // 1. Terjemahkan elemen dengan atribut eksplisit data-i18n
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (JACOS_I18N_KEYS[key] && JACOS_I18N_KEYS[key][lang]) {
                    if (el.textContent !== JACOS_I18N_KEYS[key][lang]) {
                        el.textContent = JACOS_I18N_KEYS[key][lang];
                    }
                }
            });

            // 2. Terjemahkan seluruh Text Node di dalam body tanpa mengubah struktur HTML, class, atau gambar
            const walker = document.createTreeWalker(
                document.body,
                NodeFilter.SHOW_TEXT,
                {
                    acceptNode(node) {
                        const parent = node.parentElement;
                        if (!parent) return NodeFilter.FILTER_REJECT;
                        const tag = parent.tagName;
                        if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'NOSCRIPT' || tag === 'CODE') {
                            return NodeFilter.FILTER_REJECT;
                        }
                        if (parent.closest('#lang-switcher-container')) {
                            return NodeFilter.FILTER_REJECT;
                        }
                        if (parent.hasAttribute('data-i18n')) {
                            return NodeFilter.FILTER_REJECT;
                        }
                        return NodeFilter.FILTER_ACCEPT;
                    }
                }
            );

            let textNode;
            while ((textNode = walker.nextNode())) {
                const raw = textNode.nodeValue || '';
                const norm = normalizeJacosKey(raw);
                if (!norm || norm.length <= 1) continue;

                if (!textNode._jacosOrig || (textNode._jacosLast && norm !== textNode._jacosLast)) {
                    if (JACOS_NORM_DICT.has(norm)) {
                        textNode._jacosOrig = norm;
                    } else if (JACOS_REVERSE_MAP.has(norm)) {
                        textNode._jacosOrig = JACOS_REVERSE_MAP.get(norm);
                    } else {
                        textNode._jacosOrig = norm;
                    }
                }

                const origKey = textNode._jacosOrig;
                const entry = JACOS_NORM_DICT.get(origKey);
                const translated = (entry && entry[lang])
                    ? entry[lang]
                    : translateJacosDynamicPattern(origKey, lang);

                if (translated) {
                    const leadMatch = raw.match(/^\s*/);
                    const trailMatch = raw.match(/\s*$/);
                    const lead = leadMatch ? leadMatch[0] : '';
                    const trail = trailMatch ? trailMatch[0] : '';
                    const nextVal = lead + translated + trail;
                    if (textNode.nodeValue !== nextVal) {
                        textNode.nodeValue = nextVal;
                    }
                    textNode._jacosLast = normalizeJacosKey(translated);
                }
            }

            // 3. Terjemahkan atribut placeholder pada input & textarea
            document.querySelectorAll('input[placeholder], textarea[placeholder]').forEach(el => {
                const currentPh = normalizeJacosKey(el.getAttribute('placeholder'));
                if (!currentPh) return;
                if (!el.hasAttribute('data-orig-placeholder')) {
                    const orig = JACOS_NORM_DICT.has(currentPh)
                        ? currentPh
                        : (JACOS_REVERSE_MAP.get(currentPh) || currentPh);
                    el.setAttribute('data-orig-placeholder', orig);
                }
                const origPh = el.getAttribute('data-orig-placeholder');
                const entry = JACOS_NORM_DICT.get(origPh);
                if (entry && entry[lang]) {
                    if (el.getAttribute('placeholder') !== entry[lang]) {
                        el.setAttribute('placeholder', entry[lang]);
                    }
                }
            });
        } finally {
            jacosIsTranslating = false;
        }
    }

    function setJacosLanguage(lang) {
        if (!['en', 'id', 'ar'].includes(lang)) lang = 'en';
        localStorage.setItem('jacos_lang', lang);

        // Set lang untuk mengaktifkan IBM Plex Sans Arabic saat 'ar', tanpa membalik layout (dir tetap default)
        document.documentElement.setAttribute('lang', lang);
        document.documentElement.removeAttribute('dir');

        // Update tombol bendera & kode bahasa di Navbar
        const flagEl = document.getElementById('current-lang-flag');
        const codeEl = document.getElementById('current-lang-code');
        if (flagEl) flagEl.innerHTML = JACOS_FLAGS[lang];
        if (codeEl) codeEl.textContent = lang.toUpperCase();

        document.querySelectorAll('.lang-option').forEach(btn => {
            btn.classList.toggle('active-lang', btn.getAttribute('data-lang-opt') === lang);
        });

        applyJacosDomTranslations(lang);

        const dropdown = document.getElementById('lang-dropdown-menu');
        if (dropdown) dropdown.classList.add('hidden');
    }

    document.addEventListener('click', function (e) {
        const container = document.getElementById('lang-switcher-container');
        const dropdown = document.getElementById('lang-dropdown-menu');
        if (container && dropdown && !container.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const savedLang = localStorage.getItem('jacos_lang') || 'en';
        setJacosLanguage(savedLang);

        // Pantau perubahan DOM dinamis (seperti modal atau render kartu JS) agar otomatis diterjemahkan
        let mutationTimer = null;
        const observer = new MutationObserver(function () {
            if (jacosIsTranslating) return;
            if (mutationTimer) clearTimeout(mutationTimer);
            mutationTimer = setTimeout(function () {
                const currentLang = localStorage.getItem('jacos_lang') || 'en';
                applyJacosDomTranslations(currentLang);
            }, 40);
        });

        if (document.body) {
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        }
    });
</script>
