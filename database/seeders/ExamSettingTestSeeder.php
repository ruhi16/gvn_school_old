<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Myclass;
use App\Models\SubjectType;
use App\Models\Subject;
use App\Models\Exam01Name;
use App\Models\Exam02Type;
use App\Models\Exam05Detail;
use App\Models\MyclassSubject;

class ExamSettingTestSeeder extends Seeder
{
    public function run()
    {
        // Create Classes
        $class1 = Myclass::firstOrCreate([
            'name' => 'KG-A',
            'description' => 'First Class',
            'order_index' => 1,
            'is_active' => true
        ]);

        $class2 = Myclass::firstOrCreate([
            'name' => 'KG-B',
            'description' => 'Second Class',
            'order_index' => 2,
            'is_active' => true
        ]);

        $class3 = Myclass::firstOrCreate([
            'name' => 'ONE',
            'description' => 'Second Class',
            'order_index' => 3,
            'is_active' => true
        ]);

        $class4 = Myclass::firstOrCreate([
            'name' => 'TWO',
            'description' => 'Second Class',
            'order_index' => 4,
            'is_active' => true
        ]);

        $class5 = Myclass::firstOrCreate([
            'name' => 'THREE',
            'description' => 'Second Class',
            'order_index' => 5,
            'is_active' => true
        ]);

        $class6 = Myclass::firstOrCreate([
            'name' => 'FOUR',
            'description' => 'Second Class',
            'order_index' => 6,
            'is_active' => true
        ]);


        $section1 = \App\Models\Section::firstOrCreate([
            'name' => 'A',
            'description' => 'Section A',
            'order_index' => 1,
            'is_active' => true
        ]);


        $section2 = \App\Models\Section::firstOrCreate([
            'name' => 'B',
            'description' => 'Section B',
            'order_index' => 2,
            'is_active' => true
        ]);




        // Create Subject Types
        $writtenType = SubjectType::firstOrCreate([
            'name' => 'Written',
            'description' => 'Written subjects',
            'order_index' => 1,
            'is_active' => true
        ]);

        $practicalType = SubjectType::firstOrCreate([
            'name' => 'Oral',
            'description' => 'Oral subjects',
            'order_index' => 2,
            'is_active' => true
        ]);

        // Create Subjects
        $bengali = Subject::firstOrCreate([
            'name' => 'Bengali',
            'subject_type_id' => $writtenType->id,
            'is_active' => true
        ], [
            'description' => 'English subject'
        ]);

        $english = Subject::firstOrCreate([
            'name' => 'English',
            'subject_type_id' => $writtenType->id,
            'is_active' => true
        ], [
            'description' => 'English subject'
        ]);

        $math = Subject::firstOrCreate([
            'name' => 'Mathematics',
            'subject_type_id' => $writtenType->id,
            'is_active' => true
        ], [
            'description' => 'Mathematics subject'
        ]);

        $genKnow = Subject::firstOrCreate([
            'name' => 'General Knowledge',
            'subject_type_id' => $writtenType->id,
            'is_active' => true
        ], [
            'description' => 'General Knowledge subject'
        ]);

        $threeIn1 = Subject::firstOrCreate([
            'name' => 'Three in One',
            'subject_type_id' => $writtenType->id,
            'is_active' => true
        ], [
            'description' => 'Three in One subject'
        ]);

        $env = Subject::firstOrCreate([
            'name' => 'Environment',
            'subject_type_id' => $writtenType->id,
            'is_active' => true
        ], [
            'description' => 'Environment subject'
        ]);

        $hist = Subject::firstOrCreate([
            'name' => 'History',
            'subject_type_id' => $writtenType->id,
            'is_active' => true
        ], [
            'description' => 'History subject'
        ]);

        $comp = Subject::firstOrCreate([
            'name' => 'Computer',
            'subject_type_id' => $writtenType->id,
            'is_active' => true
        ], [
            'description' => 'Computer subject'
        ]);

        $phyEdn = Subject::firstOrCreate([
            'name' => 'Physical Education',
            'subject_type_id' => $practicalType->id,
            'is_active' => true
        ], [
            'description' => 'Physical Education subject'
        ]);

        $drawing = Subject::firstOrCreate([
            'name' => 'Drawing',
            'subject_type_id' => $practicalType->id,
            'is_active' => true
        ], [
            'description' => 'Drawing subject'
        ]);




        // Create Exam Names
        $firstTerm = Exam01Name::firstOrCreate([
            'name' => 'First Term Exam',
            'description' => 'First terminal examination',
            'order_index' => 1,
            'is_active' => true
        ]);

        $midTerm = Exam01Name::firstOrCreate([
            'name' => 'Mid Term Exam',
            'description' => 'Mid terminal examination',
            'order_index' => 2,
            'is_active' => true
        ]);

        $thirdTerm = Exam01Name::firstOrCreate([
            'name' => 'Third Term Exam',
            'description' => 'Third terminal examination',
            'order_index' => 3,
            'is_active' => true
        ]);

        // Create Exam Types
        $written = Exam02Type::firstOrCreate([
            'name' => 'Summative',
            'description' => 'Summative examination',
            'order_index' => 1,
            'is_active' => true
        ]);

        $practical = Exam02Type::firstOrCreate([
            'name' => 'Formative',
            'description' => 'Formative examination',
            'order_index' => 2,
            'is_active' => true
        ]);

        // Create Exam Parts
        $part1 = \App\Models\Exam03Part::firstOrCreate([
            'name' => 'P1',
            'description' => 'First part of exam',
            'order_index' => 1,
            'is_active' => true
        ]);

        $part2 = \App\Models\Exam03Part::firstOrCreate([
            'name' => 'P2',
            'description' => 'Second part of exam',
            'order_index' => 2,
            'is_active' => true
        ]);

        // Create Exam Modes
        $writtenMode = \App\Models\Exam04Mode::firstOrCreate([
            'name' => 'Written',
            'description' => 'Written exam mode',
            'order_index' => 1,
            'is_active' => true
        ]);

        $oralMode = \App\Models\Exam04Mode::firstOrCreate([
            'name' => 'Oral',
            'description' => 'Oral exam mode',
            'order_index' => 2,
            'is_active' => true
        ]);

        // Create Class-Subject relationships
        // MyclassSubject::firstOrCreate([
        //     'myclass_id' => $class1->id,
        //     'subject_id' => $english->id,
        // ], [
        //     'name' => 'Class 1 - English',
        //     'description' => 'English subject for Class 1',
        //     'is_active' => true
        // ]);

        // MyclassSubject::firstOrCreate([
        //     'myclass_id' => $class1->id,
        //     'subject_id' => $math->id,
        // ], [
        //     'name' => 'Class 1 - Mathematics',
        //     'description' => 'Mathematics subject for Class 1',
        //     'is_active' => true
        // ]);

        // MyclassSubject::firstOrCreate([
        //     'myclass_id' => $class1->id,
        //     'subject_id' => $science->id,
        // ], [
        //     'name' => 'Class 1 - Science',
        //     'description' => 'Science subject for Class 1',
        //     'is_active' => true
        // ]);

        // MyclassSubject::firstOrCreate([
        //     'myclass_id' => $class1->id,
        //     'subject_id' => $music->id,
        // ], [
        //     'name' => 'Class 1 - Music',
        //     'description' => 'Music subject for Class 1',
        //     'is_active' => true
        // ]);

        // // Create Exam Details for Class 1
        // Exam05Detail::firstOrCreate([
        //     'name' => 'First Term Written - Class 1',
        //     'description' => 'First terminal written exam for class 1',
        //     'myclass_id' => $class1->id,
        //     'exam_name_id' => $firstTerm->id,
        //     'exam_type_id' => $written->id,
        //     'exam_part_id' => $part1->id,  // Add exam part
        //     'exam_mode_id' => $writtenMode->id,  // Add exam mode
        //     'order_index' => 1,
        //     'is_active' => true
        // ]);

        // Exam05Detail::firstOrCreate([
        //     'name' => 'First Term Practical - Class 1',
        //     'description' => 'First terminal practical exam for class 1',
        //     'myclass_id' => $class1->id,
        //     'exam_name_id' => $firstTerm->id,
        //     'exam_type_id' => $practical->id,
        //     'exam_part_id' => $part2->id,  // Add exam part
        //     'exam_mode_id' => $oralMode->id,  // Add exam mode
        //     'order_index' => 2,
        //     'is_active' => true
        // ]);

        // Exam05Detail::firstOrCreate([
        //     'name' => 'Mid Term Written - Class 1',
        //     'description' => 'Mid terminal written exam for class 1',
        //     'myclass_id' => $class1->id,
        //     'exam_name_id' => $midTerm->id,
        //     'exam_type_id' => $written->id,
        //     'exam_part_id' => $part1->id,  // Add exam part
        //     'exam_mode_id' => $writtenMode->id,  // Add exam mode
        //     'order_index' => 3,
        //     'is_active' => true
        // ]);

        echo "Exam setting test data created successfully!\n";
    }

    // php artisan db:seed --class=ExamSettingTestSeeder
}