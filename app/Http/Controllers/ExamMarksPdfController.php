<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\School;

use App\Models\MyclassSection;
use App\Models\Myclass;
use App\Models\Section;
use App\Models\Studentcr;
use App\Models\Exam05Detail;
use App\Models\Exam01Name;
use App\Models\Exam03Part;
use App\Models\Exam02Type;
use App\Models\Exam06ClassSubject;
use App\Models\Exam10MarksEntry;
use App\Models\MyclassSubject;
use PDF;

class ExamMarksPdfController extends Controller
{
    public function downloadMarksPdf($classId)
    {
        $activeClass = Myclass::find($classId);

        if (!$activeClass) {
            return redirect()->back()->with('error', 'Class not found.');
        }

        // 1. Load Sections for this class
        $sections = MyclassSection::where('myclass_id', $classId)
            ->with('section')
            ->orderBy('section_id')
            ->get();

        // 2. Load Students for this class
        $students = Studentcr::where('myclass_id', $classId)
            ->with(['studentdb', 'section'])
            ->orderBy('section_id')
            ->orderBy('roll_no')
            ->get();

        // 3. Load Subjects for this class
        $classSubjects = MyclassSubject::where('myclass_id', $classId)
            ->with(['subject.subjectType'])
            ->get()
            ->sortByDesc(function ($ms) {
                return $ms->subject->subject_type_id ?? 0;
            });

        // 4. Load Exam Details
        $examDetails = Exam05Detail::where('myclass_id', $classId)
            ->with(['examName', 'examPart', 'examType'])
            ->orderBy('exam_name_id')
            ->orderBy('exam_part_id')
            ->get();

        // Group exam details
        $examDetailsGrouped = [];
        foreach ($examDetails as $detail) {
            $examDetailsGrouped[$detail->exam_name_id][$detail->exam_part_id][] = $detail;
        }

        // 5. Load Exam Class Subjects (The mapping/pivot)
        $ecs = Exam06ClassSubject::where('myclass_id', $classId)->get();
        $examClassSubjectMap = [];
        foreach ($ecs as $item) {
            $examClassSubjectMap[$item->exam_detail_id][$item->subject_id] = [
                'id' => $item->id,
                'full_marks' => $item->full_marks,
                'pass_marks' => $item->pass_marks
            ];
        }

        // 6. Load Marks
        $marksData = [];
        $sectionIds = $sections->pluck('id');

        $marksEntries = Exam10MarksEntry::whereIn('myclass_section_id', $sectionIds)
            ->get();

        foreach ($marksEntries as $entry) {
            $key = $entry->studentcr_id . '_' . $entry->exam_class_subject_id;
            $marksData[$key] = [
                'exam_marks' => $entry->exam_marks,
                'is_absent' => $entry->is_absent,
            ];
        }

        $data = [
            'activeClass' => $activeClass,
            'sections' => $sections,
            'students' => $students,
            'examDetailsGrouped' => $examDetailsGrouped,
            'classSubjects' => $classSubjects,
            'examClassSubjectMap' => $examClassSubjectMap,
            'marksData' => $marksData,
        ];

        $pdf = \PDF::loadView('exports.exam12-exam-marks-register-pdf', $data, [], [
            'orientation' => 'L'
        ]);

        return $pdf->stream('MarkRegister-' . \Illuminate\Support\Str::slug($activeClass->name) . '.pdf');
    }

    public function downloadStudentMarksheetPdf($studentId)
    {
        $student = Studentcr::with(['studentdb', 'myclass', 'section', 'myclassSection'])->find($studentId);
        if (!$student) {
            return redirect()->back()->with('error', 'Student not found.');
        }
        $classId = $student->myclass_id;
        $activeClass = Myclass::find($classId);
        $school = School::orderBy('id')->first();
        $sections = MyclassSection::where('myclass_id', $classId)
            ->with('section')
            ->orderBy('section_id')
            ->get();
        $classSubjects = MyclassSubject::where('myclass_id', $classId)
            ->with(['subject.subjectType'])
            ->get()
            ->sortByDesc(function ($ms) {
                return $ms->subject->subject_type_id ?? 0;
            });
        $examDetails = Exam05Detail::where('myclass_id', $classId)
            ->with(['examName', 'examPart', 'examType', 'examMode'])
            ->orderBy('exam_name_id')
            ->orderBy('exam_part_id')
            ->get();
        $examDetailsGrouped = [];
        foreach ($examDetails as $detail) {
            $examDetailsGrouped[$detail->exam_name_id][$detail->exam_part_id][] = $detail;
        }

        // Determine myclass_section_id exactly like component:
        // 1. If student has myclass_section_id, use it
        // 2. Else if student has section_id, find MyclassSection by section_id
        // 3. Else fallback to 0
        $studentSectionId = $student->myclass_section_id;
        if (!$studentSectionId && $student->section_id) {
            $myclassSection = MyclassSection::where('myclass_id', $classId)
                ->where('section_id', $student->section_id)
                ->first();
            $studentSectionId = $myclassSection ? $myclassSection->id : 0;
        }
        $studentSectionId = $studentSectionId ?? 0;

        // Build examClassSubjectMap EXACTLY like component: [sectionId][examDetailId][subjectId]
        $ecs = Exam06ClassSubject::where('myclass_id', $classId)->get();
        $examClassSubjectMap = [];
        foreach ($ecs as $item) {
            $sectionId = $item->myclass_section_id ?? 0;
            $examClassSubjectMap[$sectionId][$item->exam_detail_id][$item->subject_id] = [
                'id' => $item->id,
                'full_marks' => $item->full_marks,
                'pass_marks' => $item->pass_marks
            ];
        }

        // Get ALL marks for this student (no section filter - component uses OR NULL logic)
        $allEntries = Exam10MarksEntry::where('studentcr_id', $studentId)
            ->with('grade')
            ->get();

        // Build marksData indexed by exam_class_subject_id (EXACTLY like component's marksMap)
        $marksData = [];
        foreach ($allEntries as $entry) {
            $marksData[$entry->exam_class_subject_id] = [
                'exam_marks' => $entry->exam_marks,
                'is_absent' => $entry->exam_marks == -99 || $entry->is_absent,
                'grade_id' => $entry->grade_id,
            ];
        }

        // Build fallback index by exam_detail_id + subject_id for cross-section marks
        $marksByDetailSubject = [];
        $referencedEcsIds = array_keys($marksData);
        if (!empty($referencedEcsIds)) {
            $referencedEcs = Exam06ClassSubject::whereIn('id', $referencedEcsIds)
                ->get(['id', 'exam_detail_id', 'subject_id'])
                ->keyBy('id');

            foreach ($referencedEcs as $ecs) {
                $key = $ecs->exam_detail_id . '_' . $ecs->subject_id;
                if (!isset($marksByDetailSubject[$key])) {
                    $marksByDetailSubject[$key] = $marksData[$ecs->id];
                }
            }
        }

        $data = [
            'school' => $school,
            'activeClass' => $activeClass,
            'student' => $student,
            'studentSectionId' => $studentSectionId,
            'examDetailsGrouped' => $examDetailsGrouped,
            'classSubjects' => $classSubjects,
            'examClassSubjectMap' => $examClassSubjectMap,
            'marksData' => $marksData,
            'marksByDetailSubject' => $marksByDetailSubject,
        ];
        $pdf = \PDF::loadView('exports.exam20-student-mark-sheet-pdf', $data);
        return $pdf->stream('StudentMarkSheet-' . \Illuminate\Support\Str::slug($student->studentdb->name ?? 'student') . '.pdf');
    }

    public function downloadExam12Comp2Pdf($classId, $examTypeId, $subjectId = 'all')
    {
        $activeClass = Myclass::find($classId);
        if (!$activeClass) {
            return redirect()->back()->with('error', 'Class not found.');
        }

        $examType = Exam02Type::find($examTypeId);
        if (!$examType) {
            return redirect()->back()->with('error', 'Exam type not found.');
        }

        // 1. Load Sections for this class
        $sections = MyclassSection::where('myclass_id', $classId)
            ->with('section')
            ->orderBy('section_id')
            ->get();

        // 2. Load Students for this class (grouped by section like in component)
        $studentsBySection = [];
        $allStudentIds = [];
        $allSectionIds = [];
        foreach ($sections as $classSection) {
            $students = Studentcr::where('myclass_id', $classSection->myclass_id)
                ->where('section_id', $classSection->section_id)
                ->with(['studentdb', 'myclass', 'section'])
                ->orderBy('roll_no')
                ->get();
            
            foreach ($students as $student) {
                $student->myclass_section_id = $classSection->id;
                $student->section_name = $classSection->section->name ?? 'N/A';
                $allStudentIds[] = $student->id;
                $allSectionIds[] = $classSection->id;
            }
            $studentsBySection[$classSection->id] = $students;
        }

        // 3. Load Exam Class Subjects for this exam type (and subject if not 'all')
        // Match component exactly: unique by subject_id
        $examClassSubjectsQuery = Exam06ClassSubject::where('myclass_id', $classId)
            ->with(['subject', 'examDetail.examName', 'examDetail.examType', 'examDetail.examPart', 'examDetail.examMode']);
        
        $examClassSubjectsQuery->whereHas('examDetail', function ($q) use ($examTypeId) {
            $q->where('exam_type_id', $examTypeId);
        });

        if ($subjectId !== 'all') {
            $examClassSubjectsQuery->where('subject_id', $subjectId);
        }

        $examClassSubjects = $examClassSubjectsQuery->get()
            ->unique('subject_id')
            ->values()
            ->sortBy('subject.name');

        // 4. Load Exam Details (Parts) for this exam type
        $examDetailsQuery = Exam05Detail::where('myclass_id', $classId)
            ->with(['examName', 'examType', 'examPart', 'examMode', 'examClassSubjects.subject']);
        
        $examDetailsQuery->where('exam_type_id', $examTypeId);

        if ($subjectId !== 'all') {
            $examDetailIdsForSubject = Exam06ClassSubject::where('myclass_id', $classId)
                ->where('subject_id', $subjectId)
                ->pluck('exam_detail_id');
            $examDetailsQuery->whereIn('id', $examDetailIdsForSubject);
        }

        $examParts = $examDetailsQuery->orderBy('exam_name_id')->orderBy('exam_part_id')->get();
        
        // Build exam names for this type (same as component)
        $examNamesForType = $examParts->groupBy('exam_name_id')->map(function ($parts, $examNameId) {
            return [
                'exam_name_id' => (int)$examNameId,
                'exam_name' => $parts->first()->examName->name ?? 'N/A',
                'parts' => $parts->sortBy('exam_part_id')->values()
            ];
        })->sortBy('exam_name')->values();

        // Build subject parts structure - include parts from ALL exam names
        // Each subject gets only Part 1 and Part 2 per exam name (first 2 parts sorted by exam_part_id)
        $subjectParts = [];
        
        foreach ($examClassSubjects as $examClassSubject) {
            $subjectId = $examClassSubject->id; // This is Exam06ClassSubject.id
            $subjectName = $examClassSubject->subject->name ?? 'N/A';
            $partsForSubject = [];
            
            // Get parts for this subject from ALL exam names
            foreach ($examNamesForType as $examNameGroup) {
                $partsForExamName = [];
                foreach ($examNameGroup['parts'] as $examPart) {
                    $hasSubject = $examPart->examClassSubjects->contains('subject_id', $examClassSubject->subject_id);
                    if ($hasSubject) {
                        $partsForExamName[] = [
                            'exam_part_id' => $examPart->id, // This is Exam05Detail.id
                            'part_name' => $examPart->examPart->name ?? 'N/A',
                            'mode_name' => $examPart->examMode->name ?? 'N/A',
                            'exam_name_id' => $examNameGroup['exam_name_id'],
                            'exam_name' => $examNameGroup['exam_name'],
                        ];
                    }
                }
                // Only take first 2 parts (Part 1 and Part 2) per exam name
                $partsForSubject = array_merge($partsForSubject, array_slice($partsForExamName, 0, 2));
            }
            
            // DEBUG: Log parts found for this subject
            \Log::info('PDF DEBUG subjectParts for ' . $subjectName, [
                'subject_id' => $subjectId,
                'parts_count' => count($partsForSubject),
                'parts' => $partsForSubject,
            ]);
            
            if (!empty($partsForSubject)) {
                $subjectParts[] = [
                    'subject_id' => $subjectId, // Exam06ClassSubject.id
                    'subject_name' => $subjectName,
                    'parts' => $partsForSubject,
                ];
            }
        }

        // 5. Load Marks Data - use ALL examClassSubjectIds for this exam type (not unique by subject_id)
        // because marks are stored per exam_detail_id
        $marksData = [];
        if (!empty($allStudentIds) && !empty($allSectionIds)) {
            $examDetailIds = $examParts->pluck('id')->toArray(); // Exam05Detail IDs
            
            // Get ALL exam_class_subject_ids for this exam type
            $examClassSubjectIds = Exam06ClassSubject::where('myclass_id', $classId)
                ->whereHas('examDetail', function ($q) use ($examTypeId) {
                    $q->where('exam_type_id', $examTypeId);
                })
                ->when($subjectId !== 'all', function ($q) use ($subjectId) {
                    $q->where('subject_id', $subjectId);
                })
                ->pluck('id')
                ->toArray();

            $marksEntries = Exam10MarksEntry::whereIn('myclass_section_id', $allSectionIds)
                ->whereIn('studentcr_id', $allStudentIds)
                ->whereIn('exam_class_subject_id', $examClassSubjectIds)
                ->whereIn('exam_detail_id', $examDetailIds)
                ->with('grade')
                ->get();

            foreach ($marksEntries as $entry) {
                $key = $entry->myclass_section_id . '_' . $entry->studentcr_id . '_' . $entry->exam_class_subject_id . '_' . $entry->exam_detail_id;
                $marksData[$key] = [
                    'marks' => $entry->exam_marks == -99 ? null : $entry->exam_marks,
                    'is_absent' => $entry->exam_marks == -99 || $entry->is_absent,
                    'grade' => $entry->grade ? $entry->grade->name : null,
                ];
            }
        }

        // 6. Get subject name for filename
        $subjectName = 'all';
        if ($subjectId !== 'all') {
            $subject = \App\Models\Subject::find($subjectId);
            $subjectName = $subject ? $subject->name : 'subject-' . $subjectId;
        }

        $data = [
            'activeClass' => $activeClass,
            'examType' => $examType,
            'subjectId' => $subjectId,
            'subjectName' => $subjectName,
            'sections' => $sections,
            'studentsBySection' => $studentsBySection,
            'subjectParts' => $subjectParts,
            'examNamesForType' => $examNamesForType,
            'marksData' => $marksData,
        ];

        $pdf = \PDF::loadView('exports.exam12-exam-mark-register-comp2-pdf', $data, [], [
            'orientation' => 'L'
        ]);

        return $pdf->stream('MarkRegister-' . \Illuminate\Support\Str::slug($activeClass->name) . '-' . $examType->name . '-' . \Illuminate\Support\Str::slug($subjectName) . '.pdf');
    }
}
