<?php

// database/seeders/EmployeeSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = [
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john.doe@company.com',
                'phone' => '+1 (555) 123-4567',
                'department' => 'IT',
                'position' => 'Software Developer',
                'salary' => 75000.00,
                'hire_date' => '2022-01-15',
                'address' => '123 Main St, City, State 12345',
                'status' => 'active',
                'is_active' => true,
            ],
            [
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => 'jane.smith@company.com',
                'phone' => '+1 (555) 987-6543',
                'department' => 'HR',
                'position' => 'HR Manager',
                'salary' => 85000.00,
                'hire_date' => '2021-03-10',
                'address' => '456 Oak Ave, City, State 12345',
                'status' => 'active',
                'is_active' => true,
            ],
            [
                'first_name' => 'Mike',
                'last_name' => 'Johnson',
                'email' => 'mike.johnson@company.com',
                'phone' => '+1 (555) 456-7890',
                'department' => 'Finance',
                'position' => 'Accountant',
                'salary' => 65000.00,
                'hire_date' => '2023-02-01',
                'address' => '789 Pine St, City, State 12345',
                'status' => 'on_leave',
                'is_active' => true,
            ],
        ];

        foreach ($employees as $employeeData) {
            Employee::create($employeeData);
        }
    }
}