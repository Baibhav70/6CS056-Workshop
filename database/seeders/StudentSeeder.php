<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Sample students, so the student page has several pages to test.
     */
    public function run(): void
    {
        $names = [
            'Aarav Shrestha', 'Sita Gurung', 'Ram Thapa', 'Gita Maharjan',
            'Hari Tamang', 'Anita Rai', 'Bikash Karki', 'Sunita Lama',
            'Prakash Adhikari', 'Rita Bhandari', 'Suman Joshi', 'Nisha Pandey',
            'Kiran Basnet', 'Pooja Shakya', 'John Smith', 'Johnny Bista',
        ];

        foreach ($names as $index => $name) {
            $email = strtolower(str_replace(' ', '.', $name)) . '@example.com';

            // firstOrCreate: running the seeder twice does not duplicate students
            Student::firstOrCreate(
                ['email' => $email],
                [
                    'name'  => $name,
                    'phone' => '98' . str_pad((string) ($index + 1), 8, '0', STR_PAD_LEFT),
                ]
            );
        }
    }
}
