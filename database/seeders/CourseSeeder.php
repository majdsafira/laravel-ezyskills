<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Schema;

class CourseSeeder extends Seeder
{
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        
        DB::table('course_user')->truncate();
        Course::truncate();
        
        Schema::enableForeignKeyConstraints();

        $teacher = User::where('email', 'teacher@easyskills.com')->first();
        
        if (!$teacher) {
            $teacher = User::create([
                'name' => 'Test Teacher',
                'email' => 'teacher@easyskills.com',
                'password' => bcrypt('12345678'),
                'role' => 'teacher',
            ]);
        }

        $images = [
            'images/courses/1d40b3c06878b484498c49a35c522fd009a37775.png',
            'images/courses/2135b9c9ab57a65e6ebd04e859949106f426b47e.png',
            'images/courses/4095d50c6dfd7b0fa140985d5767b1fa113e1440 (1).png',
            'images/courses/430fb98991f2cb89a5f99056685d2f4a4c483aec.png',
            'images/courses/6134f6c1707208123ab0ee557e75e2f03a2f6443.png',
            'images/courses/7d27cf426e478e1cf1925cf5d90712eddfd3ff9f.png',
        ];

        $courses = [
            [
                'title' => 'Angular JS',
                'description' => 'A JavaScript-based open-source front-end web framework for developing single-page applications.',
                'image' => $images[0],
            ],
            [
                'title' => 'AWS',
                'description' => 'AWS Coaching and Certification helps you build and validate your skills so you can get more out of the cloud.',
                'image' => $images[1],
            ],
            [
                'title' => 'Vue JS',
                'description' => 'An open-source model-view-viewmodel front end JavaScript framework for building user interfaces & single-page applications.',
                'image' => $images[2],
            ],
            [
                'title' => 'Power BI',
                'description' => 'An interactive data visualization software developed by Microsoft with primary focus on business intelligence.',
                'image' => $images[3],
            ],
            [
                'title' => 'Python',
                'description' => 'Python is an interpreted high-level general-purpose programming language.',
                'image' => $images[4],
            ],
            [
                'title' => 'React JS',
                'description' => 'React is a free and open-source front-end JavaScript library for building user interfaces based on UI components.',
                'image' => $images[5],
            ],
            [
                'title' => 'Software Testing',
                'description' => 'The process of evaluating and verifying that a software product or application does what it is supposed to do.',
                'image' => $images[0],
            ],
            [
                'title' => 'Core UI',
                'description' => 'Learn the fastest way to build a modern dashboard for any platforms, browser, or device.',
                'image' => $images[1],
            ],
        ];

        foreach ($courses as $courseData) {
            Course::create([
                'title' => $courseData['title'],
                'description' => $courseData['description'],
                'image' => $courseData['image'],
                'teacher_id' => $teacher->id,
                'status' => 'opened',
            ]);
        }
    }
}
