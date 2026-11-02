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