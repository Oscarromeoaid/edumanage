<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Filiere;
use App\Models\SchoolClass;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TuitionPayment;
use Illuminate\Database\Seeder;

class SchoolSetupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TuitionPayment::query()->delete();
        Subject::query()->delete();
        Enrollment::query()->delete();
        SchoolClass::query()->delete();
        Student::query()->delete();
        Teacher::query()->delete();
        Filiere::query()->delete();
        SchoolYear::query()->delete();

        $previousYear = SchoolYear::create([
            'name' => '2024-2025',
            'start_date' => '2024-09-16',
            'end_date' => '2025-07-15',
            'status' => 'closed',
            'is_current' => false,
        ]);

        $currentYear = SchoolYear::create([
            'name' => '2025-2026',
            'start_date' => '2025-09-15',
            'end_date' => '2026-07-14',
            'status' => 'active',
            'is_current' => true,
        ]);

        $sciences = Filiere::create([
            'name' => 'Sciences experimentales',
            'code' => 'SCI',
            'description' => 'Parcours scientifique pour les classes du second cycle.',
            'is_active' => true,
        ]);

        $commerciale = Filiere::create([
            'name' => 'Sciences commerciales',
            'code' => 'COM',
            'description' => 'Parcours de gestion, economie et commerce.',
            'is_active' => true,
        ]);

        $teachers = collect([
            ['first_name' => 'Koffi', 'last_name' => 'Mensah', 'email' => 'koffi.mensah@edumanage.test', 'phone' => '90100001', 'specialty' => 'Mathematiques', 'hire_date' => '2023-09-01'],
            ['first_name' => 'Aminata', 'last_name' => 'Diallo', 'email' => 'aminata.diallo@edumanage.test', 'phone' => '90100002', 'specialty' => 'Francais', 'hire_date' => '2022-09-01'],
            ['first_name' => 'Kodjo', 'last_name' => 'Agbo', 'email' => 'kodjo.agbo@edumanage.test', 'phone' => '90100003', 'specialty' => 'SVT', 'hire_date' => '2021-09-01'],
            ['first_name' => 'Mireille', 'last_name' => 'Bawa', 'email' => 'mireille.bawa@edumanage.test', 'phone' => '90100004', 'specialty' => 'Comptabilite', 'hire_date' => '2024-09-01'],
        ])->map(fn (array $teacher) => Teacher::create($teacher + ['status' => 'active']));

        $classes = collect([
            [
                'school_year_id' => $currentYear->id,
                'filiere_id' => null,
                'name' => '6e A',
                'level' => 'College',
                'room' => 'B12',
                'capacity' => 45,
            ],
            [
                'school_year_id' => $currentYear->id,
                'filiere_id' => $sciences->id,
                'name' => 'Terminale D',
                'level' => 'Lycee',
                'room' => 'L04',
                'capacity' => 38,
            ],
            [
                'school_year_id' => $currentYear->id,
                'filiere_id' => $commerciale->id,
                'name' => '1ere G2',
                'level' => 'Lycee',
                'room' => 'L08',
                'capacity' => 36,
            ],
        ])->map(fn (array $classroom) => SchoolClass::create($classroom));

        $students = collect([
            ['matricule' => 'EDU-25001', 'first_name' => 'Nadia', 'last_name' => 'Tete', 'gender' => 'F', 'birth_date' => '2012-04-11', 'admission_date' => '2025-09-10', 'guardian_name' => 'Komlan Tete', 'guardian_phone' => '92000001', 'address' => 'Agoe', 'status' => 'active'],
            ['matricule' => 'EDU-25002', 'first_name' => 'Prince', 'last_name' => 'Adjaho', 'gender' => 'M', 'birth_date' => '2012-11-03', 'admission_date' => '2025-09-10', 'guardian_name' => 'Afi Adjaho', 'guardian_phone' => '92000002', 'address' => 'Hedzranawoe', 'status' => 'active'],
            ['matricule' => 'EDU-25003', 'first_name' => 'Ruth', 'last_name' => 'Kponton', 'gender' => 'F', 'birth_date' => '2008-08-13', 'admission_date' => '2025-09-08', 'guardian_name' => 'Kokou Kponton', 'guardian_phone' => '92000003', 'address' => 'Baguida', 'status' => 'active'],
            ['matricule' => 'EDU-25004', 'first_name' => 'Joachim', 'last_name' => 'Afiavi', 'gender' => 'M', 'birth_date' => '2008-06-24', 'admission_date' => '2025-09-08', 'guardian_name' => 'Ama Afiavi', 'guardian_phone' => '92000004', 'address' => 'Kegue', 'status' => 'active'],
            ['matricule' => 'EDU-25005', 'first_name' => 'Maeva', 'last_name' => 'Tawali', 'gender' => 'F', 'birth_date' => '2009-01-06', 'admission_date' => '2025-09-12', 'guardian_name' => 'Yves Tawali', 'guardian_phone' => '92000005', 'address' => 'Adidogome', 'status' => 'active'],
            ['matricule' => 'EDU-25006', 'first_name' => 'Donald', 'last_name' => 'Soglo', 'gender' => 'M', 'birth_date' => '2009-03-29', 'admission_date' => '2025-09-12', 'guardian_name' => 'Clarisse Soglo', 'guardian_phone' => '92000006', 'address' => 'Tokoin', 'status' => 'active'],
        ])->map(fn (array $student) => Student::create($student));

        $enrollments = collect([
            ['registration_number' => 'INS-25001', 'student_id' => $students[0]->id, 'school_class_id' => $classes[0]->id, 'school_year_id' => $currentYear->id, 'enrolled_at' => '2025-09-10', 'status' => 'active', 'tuition_amount' => 180000, 'scholarship_amount' => 0],
            ['registration_number' => 'INS-25002', 'student_id' => $students[1]->id, 'school_class_id' => $classes[0]->id, 'school_year_id' => $currentYear->id, 'enrolled_at' => '2025-09-10', 'status' => 'active', 'tuition_amount' => 180000, 'scholarship_amount' => 15000],
            ['registration_number' => 'INS-25003', 'student_id' => $students[2]->id, 'school_class_id' => $classes[1]->id, 'school_year_id' => $currentYear->id, 'enrolled_at' => '2025-09-08', 'status' => 'active', 'tuition_amount' => 250000, 'scholarship_amount' => 0],
            ['registration_number' => 'INS-25004', 'student_id' => $students[3]->id, 'school_class_id' => $classes[1]->id, 'school_year_id' => $currentYear->id, 'enrolled_at' => '2025-09-08', 'status' => 'active', 'tuition_amount' => 250000, 'scholarship_amount' => 20000],
            ['registration_number' => 'INS-25005', 'student_id' => $students[4]->id, 'school_class_id' => $classes[2]->id, 'school_year_id' => $currentYear->id, 'enrolled_at' => '2025-09-12', 'status' => 'active', 'tuition_amount' => 240000, 'scholarship_amount' => 10000],
            ['registration_number' => 'INS-25006', 'student_id' => $students[5]->id, 'school_class_id' => $classes[2]->id, 'school_year_id' => $currentYear->id, 'enrolled_at' => '2025-09-12', 'status' => 'active', 'tuition_amount' => 240000, 'scholarship_amount' => 0],
        ])->map(fn (array $enrollment) => Enrollment::create($enrollment));

        foreach ([
            ['school_class_id' => $classes[0]->id, 'teacher_id' => $teachers[1]->id, 'name' => 'Francais', 'code' => 'FRA-6A', 'coefficient' => 3],
            ['school_class_id' => $classes[0]->id, 'teacher_id' => $teachers[0]->id, 'name' => 'Mathematiques', 'code' => 'MAT-6A', 'coefficient' => 4],
            ['school_class_id' => $classes[1]->id, 'teacher_id' => $teachers[0]->id, 'name' => 'Mathematiques', 'code' => 'MAT-TD', 'coefficient' => 5],
            ['school_class_id' => $classes[1]->id, 'teacher_id' => $teachers[2]->id, 'name' => 'SVT', 'code' => 'SVT-TD', 'coefficient' => 5],
            ['school_class_id' => $classes[2]->id, 'teacher_id' => $teachers[3]->id, 'name' => 'Comptabilite', 'code' => 'COM-G2', 'coefficient' => 6],
        ] as $subject) {
            Subject::create($subject);
        }

        foreach ([
            ['enrollment_id' => $enrollments[0]->id, 'amount' => 60000, 'paid_at' => '2025-09-12', 'method' => 'cash', 'status' => 'validated', 'reference' => 'PAY-001', 'notes' => 'Premier versement'],
            ['enrollment_id' => $enrollments[2]->id, 'amount' => 120000, 'paid_at' => '2025-09-15', 'method' => 'mobile_money', 'status' => 'validated', 'reference' => 'PAY-002', 'notes' => 'Versement Mobile Money'],
            ['enrollment_id' => $enrollments[4]->id, 'amount' => 80000, 'paid_at' => '2025-09-16', 'method' => 'cash', 'status' => 'validated', 'reference' => 'PAY-003', 'notes' => null],
            ['enrollment_id' => $enrollments[5]->id, 'amount' => 50000, 'paid_at' => '2025-09-18', 'method' => 'bank', 'status' => 'pending', 'reference' => 'PAY-004', 'notes' => 'En attente de confirmation'],
        ] as $payment) {
            TuitionPayment::create($payment);
        }
    }
}
