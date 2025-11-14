<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Faculty;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class StaffAndAdminSeeder extends Seeder
{
    /**
     * Seed staff (faculty) and admin users.
     */
    public function run(): void
    {
        // Ensure roles exist
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $registrarRole = Role::firstOrCreate(['name' => 'registrar', 'guard_name' => 'web']);
        $facultyRole = Role::firstOrCreate(['name' => 'faculty', 'guard_name' => 'web']);

        // Ensure departments exist
        $this->createDepartments();

        $departments = Department::all();

        // Create Admin Users
        $this->createAdmins($adminRole);

        // Create Registrar Users
        $this->createRegistrars($registrarRole);

        // Create Faculty Members
        $this->createFaculty($facultyRole, $departments);

        $this->command->info('✓ Staff and Admin seeding completed successfully!');
    }

    /**
     * Create sample departments
     */
    protected function createDepartments(): void
    {
        $departments = [
            ['name' => 'علوم الحاسب', 'code' => 'CS', 'description' => 'قسم علوم الحاسب والبرمجة'],
            ['name' => 'الهندسة', 'code' => 'ENG', 'description' => 'قسم الهندسة'],
            ['name' => 'إدارة الأعمال', 'code' => 'BUS', 'description' => 'قسم إدارة الأعمال'],
            ['name' => 'الرياضيات', 'code' => 'MATH', 'description' => 'قسم الرياضيات'],
        ];

        $created = 0;
        foreach ($departments as $dept) {
            $department = Department::firstOrCreate(
                ['code' => $dept['code']],
                ['name' => $dept['name'], 'description' => $dept['description']]
            );
            if ($department->wasRecentlyCreated) {
                $created++;
            }
        }

        if ($created > 0) {
            $this->command->info("✓ Created {$created} new department(s)");
        } else {
            $this->command->info('✓ All departments already exist');
        }
    }

    /**
     * Create admin users
     */
    protected function createAdmins(Role $adminRole): void
    {
        $admins = [
            [
                'name' => 'أحمد محمد الإداري',
                'email' => 'admin@alnasr.edu',
                'phone' => '+249912345001',
                'gender' => 'male',
                'date_of_birth' => '1980-05-15',
            ],
            [
                'name' => 'فاطمة عبدالله',
                'email' => 'fatima.admin@alnasr.edu',
                'phone' => '+249912345002',
                'gender' => 'female',
                'date_of_birth' => '1982-08-20',
            ],
            [
                'name' => 'عمر حسن',
                'email' => 'omar.admin@alnasr.edu',
                'phone' => '+249912345003',
                'gender' => 'male',
                'date_of_birth' => '1978-12-10',
            ],
        ];

        foreach ($admins as $adminData) {
            $user = User::firstOrCreate(
                ['email' => $adminData['email']],
                [
                    'name' => $adminData['name'],
                    'password' => Hash::make('Admin@123'),
                    'phone' => $adminData['phone'],
                    'address' => 'الخرطوم، السودان',
                    'date_of_birth' => $adminData['date_of_birth'],
                    'gender' => $adminData['gender'],
                ]
            );

            if (!$user->hasRole($adminRole)) {
                $user->assignRole($adminRole);
            }
        }

        $this->command->info('✓ Created 3 admin users (Password: Admin@123)');
        $this->command->info('  - admin@alnasr.edu');
        $this->command->info('  - fatima.admin@alnasr.edu');
        $this->command->info('  - omar.admin@alnasr.edu');
    }

    /**
     * Create registrar users
     */
    protected function createRegistrars(Role $registrarRole): void
    {
        $registrars = [
            [
                'name' => 'محمد أحمد المسجل',
                'email' => 'registrar@alnasr.edu',
                'phone' => '+249912345010',
                'gender' => 'male',
                'date_of_birth' => '1985-03-25',
            ],
            [
                'name' => 'سارة إبراهيم',
                'email' => 'sara.registrar@alnasr.edu',
                'phone' => '+249912345011',
                'gender' => 'female',
                'date_of_birth' => '1987-07-18',
            ],
        ];

        foreach ($registrars as $registrarData) {
            $user = User::firstOrCreate(
                ['email' => $registrarData['email']],
                [
                    'name' => $registrarData['name'],
                    'password' => Hash::make('Registrar@123'),
                    'phone' => $registrarData['phone'],
                    'address' => 'الخرطوم، السودان',
                    'date_of_birth' => $registrarData['date_of_birth'],
                    'gender' => $registrarData['gender'],
                ]
            );

            if (!$user->hasRole($registrarRole)) {
                $user->assignRole($registrarRole);
            }
        }

        $this->command->info('✓ Created 2 registrar users (Password: Registrar@123)');
        $this->command->info('  - registrar@alnasr.edu');
        $this->command->info('  - sara.registrar@alnasr.edu');
    }

    /**
     * Create faculty members
     */
    protected function createFaculty(Role $facultyRole, $departments): void
    {
        $facultyMembers = [
            // Computer Science Faculty
            [
                'name' => 'د. خالد عبدالرحمن',
                'email' => 'khalid.faculty@alnasr.edu',
                'phone' => '+249912345020',
                'gender' => 'male',
                'date_of_birth' => '1975-06-12',
                'department_code' => 'CS',
                'employee_id' => 'FAC2020001',
                'rank' => 'professor',
                'specialization' => 'الذكاء الاصطناعي',
                'hire_date' => '2015-09-01',
                'office_location' => 'مبنى علوم الحاسب - 201',
                'office_hours' => 'الأحد والثلاثاء 10:00-12:00',
            ],
            [
                'name' => 'د. نورة محمد',
                'email' => 'noura.faculty@alnasr.edu',
                'phone' => '+249912345021',
                'gender' => 'female',
                'date_of_birth' => '1980-09-22',
                'department_code' => 'CS',
                'employee_id' => 'FAC2020002',
                'rank' => 'associate_professor',
                'specialization' => 'أمن المعلومات',
                'hire_date' => '2017-09-01',
                'office_location' => 'مبنى علوم الحاسب - 203',
                'office_hours' => 'الاثنين والأربعاء 11:00-13:00',
            ],
            [
                'name' => 'د. عبدالله حسن',
                'email' => 'abdullah.faculty@alnasr.edu',
                'phone' => '+249912345022',
                'gender' => 'male',
                'date_of_birth' => '1983-04-15',
                'department_code' => 'CS',
                'employee_id' => 'FAC2021001',
                'rank' => 'assistant_professor',
                'specialization' => 'هندسة البرمجيات',
                'hire_date' => '2019-09-01',
                'office_location' => 'مبنى علوم الحاسب - 205',
                'office_hours' => 'الأحد والثلاثاء 14:00-16:00',
            ],
            
            // Engineering Faculty
            [
                'name' => 'د. ياسر أحمد',
                'email' => 'yasser.faculty@alnasr.edu',
                'phone' => '+249912345023',
                'gender' => 'male',
                'date_of_birth' => '1977-11-08',
                'department_code' => 'ENG',
                'employee_id' => 'FAC2020003',
                'rank' => 'professor',
                'specialization' => 'الهندسة الكهربائية',
                'hire_date' => '2014-09-01',
                'office_location' => 'مبنى الهندسة - 101',
                'office_hours' => 'الاثنين والأربعاء 09:00-11:00',
            ],
            [
                'name' => 'د. ليلى إبراهيم',
                'email' => 'layla.faculty@alnasr.edu',
                'phone' => '+249912345024',
                'gender' => 'female',
                'date_of_birth' => '1982-02-28',
                'department_code' => 'ENG',
                'employee_id' => 'FAC2021002',
                'rank' => 'associate_professor',
                'specialization' => 'الهندسة الميكانيكية',
                'hire_date' => '2018-09-01',
                'office_location' => 'مبنى الهندسة - 103',
                'office_hours' => 'الأحد والثلاثاء 13:00-15:00',
            ],

            // Business Faculty
            [
                'name' => 'د. طارق محمود',
                'email' => 'tariq.faculty@alnasr.edu',
                'phone' => '+249912345025',
                'gender' => 'male',
                'date_of_birth' => '1979-07-19',
                'department_code' => 'BUS',
                'employee_id' => 'FAC2020004',
                'rank' => 'associate_professor',
                'specialization' => 'إدارة الأعمال الدولية',
                'hire_date' => '2016-09-01',
                'office_location' => 'مبنى إدارة الأعمال - 301',
                'office_hours' => 'الاثنين والأربعاء 10:00-12:00',
            ],
            [
                'name' => 'د. منى عثمان',
                'email' => 'mona.faculty@alnasr.edu',
                'phone' => '+249912345026',
                'gender' => 'female',
                'date_of_birth' => '1984-12-05',
                'department_code' => 'BUS',
                'employee_id' => 'FAC2021003',
                'rank' => 'assistant_professor',
                'specialization' => 'التسويق',
                'hire_date' => '2020-09-01',
                'office_location' => 'مبنى إدارة الأعمال - 303',
                'office_hours' => 'الأحد والثلاثاء 11:00-13:00',
            ],

            // Mathematics Faculty
            [
                'name' => 'د. حسن علي',
                'email' => 'hassan.faculty@alnasr.edu',
                'phone' => '+249912345027',
                'gender' => 'male',
                'date_of_birth' => '1976-03-30',
                'department_code' => 'MATH',
                'employee_id' => 'FAC2020005',
                'rank' => 'professor',
                'specialization' => 'الرياضيات التطبيقية',
                'hire_date' => '2013-09-01',
                'office_location' => 'مبنى الرياضيات - 401',
                'office_hours' => 'الاثنين والأربعاء 14:00-16:00',
            ],
            [
                'name' => 'د. هدى محمد',
                'email' => 'huda.faculty@alnasr.edu',
                'phone' => '+249912345028',
                'gender' => 'female',
                'date_of_birth' => '1985-08-14',
                'department_code' => 'MATH',
                'employee_id' => 'FAC2021004',
                'rank' => 'assistant_professor',
                'specialization' => 'الإحصاء',
                'hire_date' => '2019-09-01',
                'office_location' => 'مبنى الرياضيات - 403',
                'office_hours' => 'الأحد والثلاثاء 09:00-11:00',
            ],

            // Additional Instructors
            [
                'name' => 'أ. سامي عبدالله',
                'email' => 'sami.faculty@alnasr.edu',
                'phone' => '+249912345029',
                'gender' => 'male',
                'date_of_birth' => '1988-05-20',
                'department_code' => 'CS',
                'employee_id' => 'FAC2022001',
                'rank' => 'instructor',
                'specialization' => 'قواعد البيانات',
                'hire_date' => '2021-09-01',
                'office_location' => 'مبنى علوم الحاسب - 207',
                'office_hours' => 'الاثنين والأربعاء 15:00-17:00',
            ],
            [
                'name' => 'أ. رنا حسين',
                'email' => 'rana.faculty@alnasr.edu',
                'phone' => '+249912345030',
                'gender' => 'female',
                'date_of_birth' => '1990-10-11',
                'department_code' => 'ENG',
                'employee_id' => 'FAC2022002',
                'rank' => 'instructor',
                'specialization' => 'الهندسة المدنية',
                'hire_date' => '2022-09-01',
                'office_location' => 'مبنى الهندسة - 105',
                'office_hours' => 'الأحد والثلاثاء 10:00-12:00',
            ],
        ];

        foreach ($facultyMembers as $facultyData) {
            // Create user
            $user = User::firstOrCreate(
                ['email' => $facultyData['email']],
                [
                    'name' => $facultyData['name'],
                    'password' => Hash::make('Faculty@123'),
                    'phone' => $facultyData['phone'],
                    'address' => 'الخرطوم، السودان',
                    'date_of_birth' => $facultyData['date_of_birth'],
                    'gender' => $facultyData['gender'],
                ]
            );

            if (!$user->hasRole($facultyRole)) {
                $user->assignRole($facultyRole);
            }

            // Find department
            $department = $departments->firstWhere('code', $facultyData['department_code']);

            if (!$department) {
                $this->command->warn("Department {$facultyData['department_code']} not found for {$facultyData['name']}");
                continue;
            }

            // Create faculty record
            Faculty::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'department_id' => $department->id,
                    'employee_id' => $facultyData['employee_id'],
                    'rank' => $facultyData['rank'],
                    'specialization' => $facultyData['specialization'],
                    'hire_date' => $facultyData['hire_date'],
                    'office_location' => $facultyData['office_location'],
                    'office_hours' => $facultyData['office_hours'],
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('✓ Created 11 faculty members (Password: Faculty@123)');
        $this->command->info('  Faculty ranks distribution:');
        $this->command->info('    - 3 Professors');
        $this->command->info('    - 4 Associate Professors');
        $this->command->info('    - 2 Assistant Professors');
        $this->command->info('    - 2 Instructors');
    }
}

