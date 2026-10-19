<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\IndividualityProfile;
use App\Models\Program;
use App\Models\News;
use App\Models\Vacancy;
use App\Models\AdmissionSetting;
use App\Models\Applicant;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. SEED HOMEPAGE: CELEBRATING INDIVIDUALITY (STUDENT & TEACHER)
        $profiles = [
            [
                'name' => 'Aisyah Humaira',
                'role_type' => 'Student',
                'tag' => '14/08/2026',
                'shape' => 'square',
                'grade' => 'Kindergarten K2 • Little Gardener',
                'image' => 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=700&q=80',
                'story' => 'Aisyah discovered her love for nature and environmental stewardship during the JACOS Green Project Harvest Day, leading her classmates in caring for organic plants.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Rayyan Al-Fatih',
                'role_type' => 'Student',
                'tag' => '18/09/2026',
                'shape' => 'portrait',
                'grade' => 'Primary Grade 4 • STEAM Science Gold',
                'image' => 'https://images.unsplash.com/photo-1544717302-de2939b7ef71?auto=format&fit=crop&w=700&q=80',
                'story' => 'Guided by JACOS\'s STEAM laboratory, Rayyan represented Indonesia in the Junior Mathematics & Science Olympiad while completing Juz 29.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Maryam Azzahra',
                'role_type' => 'Student',
                'tag' => 'Tahfiz Al-Qur\'an 2026',
                'shape' => 'square',
                'grade' => 'Primary Grade 3 • Young Hafizhah',
                'image' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=700&q=80',
                'story' => 'Through joyful, melody-based Tahfiz mentoring, Maryam blossomed from a shy listener into a confident reciter of Juz 30 and daily Prophetic Du\'a.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Zayd & House Team',
                'role_type' => 'Student',
                'tag' => 'JACOS House Cup (JHC)',
                'shape' => 'portrait',
                'grade' => 'Primary School • Leadership & Adab',
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=700&q=80',
                'story' => 'Our cross-grade House System celebrates collaboration, sportsmanship, and noble Akhlaq—empowering older students to mentor younger peers like brothers and sisters.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Ustadzah Khansa & Team',
                'role_type' => 'Teacher',
                'tag' => '2025 – 2026',
                'shape' => 'square',
                'grade' => 'Trilingual Educator • Creative Pedagogy Award',
                'image' => 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=700&q=80',
                'story' => 'Fluent in English, Arabic, and Bahasa Indonesia, our dedicated teachers inspire students during morning assembly with interactive stories of Islamic civilization.',
                'sort_order' => 5,
            ],
        ];
        foreach ($profiles as $p) {
            IndividualityProfile::create($p);
        }

        // 2. SEED PROGRAMS: JACOS EDUCATION LEVELS
        Program::create([
            'title' => 'Preschool (P1 & P2)',
            'subtitle' => 'Preschool Class • Early Sensory & Faith Foundation',
            'age_badge' => 'Ages 2.5 – 4 Years',
            'status_badge' => 'Open Enrollment',
            'category_label' => 'Preschool Class',
            'description' => 'A warm, secure "second home" where young learners take their first joyful steps into social interaction, sensory discovery, motor coordination, and loving Islamic habits.',
            'schedule' => 'Monday – Friday (08:00 – 11:00 WIB)',
            'highlights' => [
                ['label' => 'Islamic Habit', 'value' => 'Daily Du\'a, short Juz 30 Surahs & Prophetic Adab'],
                ['label' => 'Core Focus', 'value' => 'Fine & gross motor skills, sensory play & trilingual exposure'],
            ],
            'image' => 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=900&q=85',
            'is_featured_dark' => false,
            'sort_order' => 1,
        ]);

        Program::create([
            'title' => 'Kindergarten (K1 & K2)',
            'subtitle' => 'Kindergarten Class • Character & Primary Readiness',
            'age_badge' => 'Ages 4 – 6 Years',
            'status_badge' => 'Open Enrollment',
            'category_label' => 'Kindergarten Class',
            'description' => 'Empowering curious young minds with structured phonics, early numeracy, hands on science discovery, active trilingual conversation, and joyful Tahfiz Al-Qur\'an.',
            'schedule' => 'Monday – Friday (07:30 – 12:15 WIB)',
            'highlights' => [
                ['label' => 'Qur\'anic Target', 'value' => 'Juz 30 Tahfiz, Iqra/Tilawah & Islamic Leadership'],
                ['label' => 'Core Focus', 'value' => 'Trilingual literacy, Little Scientists STEAM & Primary readiness'],
            ],
            'image' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=900&q=85',
            'is_featured_dark' => false,
            'sort_order' => 2,
        ]);

        Program::create([
            'title' => 'Primary School Academic Year 2027/2028',
            'subtitle' => 'World Class Islamic Elementary School',
            'age_badge' => 'Ages 6 – 12 Years (Grades 1–6)',
            'status_badge' => 'Academic Year 2027/2028',
            'category_label' => 'Grades 1 – 6 • Elementary',
            'description' => 'Expanding the JACOS vision into a full day elementary school integrating Qur\'anic scholarship, advanced STEAM laboratories, and international Olympiad mentorship.',
            'schedule' => 'Full Day Elementary Program',
            'highlights' => [
                ['label' => 'Character Community', 'value' => 'Cross grade JACOS House System & Leadership'],
                ['label' => 'Modern Campus', 'value' => 'Dedicated Primary wing with Smart Classrooms & Labs'],
            ],
            'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=900&q=85',
            'is_featured_dark' => true,
            'sort_order' => 3,
        ]);

        // 3. SEED NEWS: UPDATED JACOS ARTICLES
        News::create([
            'title' => 'Jakarta Education Summit 2026 Perkuat Komitmen Indonesia sebagai Pusat Ilmu Pengetahuan, Pendidikan Karakter dan Sains Global',
            'category' => 'summit',
            'badge' => 'Education Summit',
            'published_at' => '2026-02-21',
            'location' => 'UI Salemba Campus',
            'is_featured' => true,
            'image' => 'https://jacos.sch.id/wp-content/uploads/2026/02/DSC9686-1536x864.jpg',
            'excerpt' => 'Komitmen untuk memperkuat posisi Indonesia sebagai pusat ilmu pengetahuan, pendidikan karakter dan sains global ditegaskan dalam Jakarta Education Summit 2026 di Kampus UI Salemba.',
            'body' => '<p><strong>Jacos.id –</strong> Komitmen untuk memperkuat posisi Indonesia sebagai pusat ilmu pengetahuan, pendidikan karakter dan sains global ditegaskan dalam Jakarta Education Summit 2026 yang diselenggarakan pada 15 Februari 2026 di Kampus Universitas Indonesia (UI) Salemba.</p>',
            'external_url' => 'https://jacos.sch.id/jakarta-education-summit-2026-perkuat-komitmen-indonesia-sebagai-pusat-ilmu-pengetahuan-pendidikan-karakter-dan-sains-global/',
        ]);

        News::create([
            'title' => 'JACOS Resmi Diperkenalkan di UI, Siap Cetak Generasi Berkarakter Global',
            'category' => 'summit',
            'badge' => 'Grand Introduction',
            'published_at' => '2026-02-21',
            'location' => 'UI Salemba Campus',
            'is_featured' => false,
            'image' => 'https://jacos.sch.id/wp-content/uploads/2026/02/Screenshot_2026-02-15_10-30-41-1024x576.jpg',
            'excerpt' => 'Mengusung tagline “Nurturing Faith, Building Character, Inspiring Joyful Learning”, JACOS resmi diperkenalkan di Kampus UI Salemba untuk mengembangkan model pendidikan holistik.',
            'body' => '<p><strong>Jacos.id –</strong> JACOS mengusung tagline “Nurturing Faith, Building Character, Inspiring Joyful Learning”, yang mencerminkan integrasi nilai akhlak, sains, dan pengalaman belajar yang menyenangkan.</p>',
            'external_url' => 'https://jacos.sch.id/jacos-resmi-diperkenalkan-di-ui-siap-cetak-generasi-berkarakter-global/',
        ]);

        // 4. SEED CAREER: WE'RE HIRING PRIMARY TEACHER!
        Vacancy::create([
            'title' => 'We’re Hiring Primary Teacher!',
            'department' => 'primary',
            'department_label' => 'Primary School Department',
            'location' => 'Duren Sawit, East Jakarta',
            'intro_description' => 'Jakarta Cosmopolite Islamic School (JACOS) is looking for passionate and dedicated educators to join our growing team.',
            'requirements' => [
                'Bachelor’s degree in Primary Education (PGSD).',
                'Minimum GPA of 3.25.',
                'At least 2 years of teaching experience.',
                'English proficiency certificate (minimum TOEFL 500 or TOEIC 750).',
                'Teaching portfolio.',
                'A short teaching demonstration video (approximately 5 minutes), conducted entirely in English, showcasing your teaching skills and instructional delivery.',
            ],
            'recruitment_email' => 'career@jacos.sch.id',
            'is_active' => true,
        ]);

        // 5. SEED ADMISSION PAGE SETTINGS & STAGES
        AdmissionSetting::create([
            'eyebrow' => 'JACOS Admission 2027',
            'heading' => 'ONLINE SCHOOL ADMISSION 2026/2027',
            'description' => 'Jakarta Cosmopolite Islamic School (JACOS) is currently welcoming new students through our online portal. We offer year-round enrollment, with class placement determined by the student’s age and developmental stage. We invite you to follow our streamlined admission procedure to begin your child’s journey in nurturing faith, building character, and inspiring joyful learning.',
            'apply_url' => 'https://jacos.sch.id/connect/',
            'contact_whatsapp' => '6282140000477',
            'stages' => [
                [
                    'number' => '01',
                    'title' => 'Stage One: Application & Assessment',
                    'description' => 'Complete the online registration form and submit the required initial documents through our admission portal. Once registered, our Admissions Team will schedule a school observation, student developmental readiness assessment, and parent interview.',
                ],
                [
                    'number' => '02',
                    'title' => 'Stage Two: Assessment Results & Policy Review',
                    'description' => 'Parents receive the official assessment feedback and class placement recommendation based on the student’s age and developmental stage, followed by a review of JACOS academic policies, school regulations, and tuition guidelines.',
                ],
                [
                    'number' => '03',
                    'title' => 'Stage Three: Final Enrollment & Welcome',
                    'description' => 'Finalize the enrollment administration, uniform fitting, and student orientation schedule. Welcome to the Jakarta Cosmopolite Islamic School (JACOS) family!',
                ],
            ],
            'brochure_file' => null,
        ]);
    }
}