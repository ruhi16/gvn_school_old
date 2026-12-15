<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Schema;
use App\Models\MyclassSection;
use App\Models\Myclass;
use App\Models\Section;
use App\Models\Studentcr;
use App\Models\Exam05Detail;
use App\Models\Exam01Name;
use App\Models\Exam03Part;
use App\Models\Exam06ClassSubject;
use App\Models\Exam10MarksEntry;
use App\Models\MyclassSubject;
use App\Models\Session;
use PDF;

class Exam12ExamMarkRegisterComp extends Component
{
    public $activeTab = 0;
    public $classes;
    public $sections;
    public $students;
    public $examDetailsGrouped = [];
    public $classSubjects = [];
    public $examClassSubjectMap = [];
    public $allExamDetailIds = [];
    public $marksData = [];
    public $isEditing = false;
    public $selectedSession = '';
    public $sessions = [];

    public function mount()
    {
        $this->loadClasses();
        $this->loadSessions();
        if ($this->classes && $this->classes->count() > 0) {
            $this->loadClassData($this->classes[0]->id);
        }
    }

    public function loadClasses()
    {
        $this->classes = Myclass::orderBy('id')->get();
    }

    public function loadSessions()
    {
        $this->sessions = Session::orderBy('name')->get();
        $this->selectedSession = $this->sessions->last()->id ?? ($this->sessions->first()->id ?? '');
    }

    public function setActiveTab($index)
    {
        $this->activeTab = $index;
        $this->isEditing = false;
        if (isset($this->classes[$index])) {
            $this->loadClassData($this->classes[$index]->id);
        }
    }

    public function updatedSelectedSession()
    {
        $this->isEditing = false;
        if (isset($this->classes[$this->activeTab])) {
            $this->loadClassData($this->classes[$this->activeTab]->id);
        }
    }

    public function loadClassData($classId)
    {
        $this->sections = MyclassSection::where('myclass_id', $classId)
            ->with('section')
            ->orderBy('section_id')
            ->get();

        $this->students = Studentcr::where('myclass_id', $classId)
            ->with(['studentdb', 'section', 'myclassSection'])
            ->orderBy('section_id')
            ->orderBy('roll_no')
            ->get();

        $this->classSubjects = MyclassSubject::where('myclass_id', $classId)
            ->with(['subject.subjectType'])
            ->get()
            ->sortByDesc(fn($ms) => $ms->subject->subject_type_id ?? 0);

        $hasExamDetailSectionColumn = Schema::hasColumn('exam05_details', 'myclass_section_id');

        $this->examDetailsGrouped = [];
        $this->examClassSubjectMap = [];

        foreach ($this->sections as $myclassSection) {
            $sectionId = $myclassSection->id;

            // Exam details are not section-specific - they apply to all sections
            $examDetails = Exam05Detail::where('myclass_id', $classId)
                ->with(['examName', 'examPart', 'examType'])
                ->orderBy('exam_name_id')
                ->orderBy('exam_part_id')
                ->get();

            $sectionGrouped = [];
            foreach ($examDetails as $detail) {
                $sectionGrouped[$detail->exam_name_id][$detail->exam_part_id][] = $detail;
                $this->allExamDetailIds[$detail->id] = $detail->id;
            }
            $this->examDetailsGrouped[$sectionId] = $sectionGrouped;

            $ecsQuery = Exam06ClassSubject::where('myclass_id', $classId)
                ->where(function ($q) use ($sectionId) {
                    $q->where('myclass_section_id', $sectionId)
                        ->orWhereNull('myclass_section_id');
                })
                ->with(['subject', 'examDetail'])
                ->get();

            $sectionMap = [];
            foreach ($ecsQuery as $item) {
                $sectionMap[$item->exam_detail_id][$item->subject_id] = [
                    'id' => $item->id,
                    'full_marks' => $item->full_marks,
                    'pass_marks' => $item->pass_marks,
                ];
            }
            $this->examClassSubjectMap[$sectionId] = $sectionMap;
        }

        $this->loadMarksData($classId);
    }

    public function loadMarksData($classId)
    {
        $this->marksData = [];

        $students = Studentcr::where('myclass_id', $classId)
            ->with('section')
            ->get();

        $studentSectionMap = [];
        foreach ($students as $student) {
            $myclassSection = MyclassSection::where('myclass_id', $classId)
                ->where('section_id', $student->section_id)
                ->first();
            if ($myclassSection) {
                $studentSectionMap[$student->id] = $myclassSection->id;
            }
        }

        $loadSessionId = $this->selectedSession;
        if (!$loadSessionId) {
            $latestSession = Session::orderBy('id', 'desc')->first();
            $loadSessionId = $latestSession ? $latestSession->id : 1;
        }

        // Get all exam details for this class to get the exam_detail_ids
        // Exam details are not section-specific - they apply to all sections
        $examDetails = Exam05Detail::where('myclass_id', $classId)->get();

        // Get all exam_class_subject_ids for this class
        $ecsIds = Exam06ClassSubject::where('myclass_id', $classId)->pluck('id')->toArray();

        $sectionIds = array_values($studentSectionMap);

        // Load marks entries for students in this class
        // Section-specific marks are handled through myclass_section_id in the marks_entries table
        $marksEntries = Exam10MarksEntry::whereHas('studentcr', function ($q) use ($classId) {
            $q->where('myclass_id', $classId);
        })
            ->where(function ($q) use ($loadSessionId) {
                $q->where('session_id', $loadSessionId)
                    ->orWhereNull('session_id');
            })
            ->get();

        foreach ($marksEntries as $entry) {
            $key = $entry->studentcr_id . '_' . $entry->exam_class_subject_id;
            $this->marksData[$key] = [
                'exam_marks' => $entry->exam_marks,
                'is_absent' => $entry->is_absent,
            ];
        }
    }

    public function updateMarks()
    {
        $this->isEditing = true;
    }

    public function cancelEdit()
    {
        $this->isEditing = false;
        if (isset($this->classes[$this->activeTab])) {
            $this->loadClassData($this->classes[$this->activeTab]->id);
        }
    }

    public function saveMarks()
    {
        $savedCount = 0;
        $errorCount = 0;

        foreach ($this->marksData as $key => $data) {
            $parts = explode('_', $key);
            if (count($parts) !== 2) continue;

            $studentId = $parts[0];
            $examClassSubjectId = $parts[1];

            if (!isset($data['is_absent'])) $data['is_absent'] = false;

            if ($data['exam_marks'] === null && !$data['is_absent']) continue;
            if ($data['exam_marks'] === '') $data['exam_marks'] = null;

            try {
                $ecs = Exam06ClassSubject::find($examClassSubjectId);
                if (!$ecs) continue;

                $student = $this->students->where('id', $studentId)->first();
                if (!$student) continue;

                $myclassSection = $this->sections->where('section_id', $student->section_id)->first();
                if (!$myclassSection) continue;

                $saveSessionId = $this->selectedSession;
                if (!$saveSessionId) {
                    $latestSession = Session::orderBy('id', 'desc')->first();
                    $saveSessionId = $latestSession ? $latestSession->id : 1;
                }

                Exam10MarksEntry::updateOrCreate(
                    [
                        'myclass_section_id' => $myclassSection->id,
                        'exam_detail_id' => $ecs->exam_detail_id,
                        'studentcr_id' => $studentId,
                        'exam_class_subject_id' => $ecs->id,
                    ],
                    [
                        'exam_marks' => $data['is_absent'] ? null : $data['exam_marks'],
                        'is_absent' => $data['is_absent'],
                        'session_id' => $saveSessionId,
                        'user_id' => auth()->id() ?? 1,
                        'is_active' => true,
                        'status' => 'active',
                    ]
                );
                $savedCount++;
            } catch (\Exception $e) {
                $errorCount++;
            }
        }

        if ($savedCount > 0) {
            session()->flash('message', "{$savedCount} marks saved successfully.");
        }

        $this->isEditing = false;

        if (isset($this->classes[$this->activeTab])) {
            $this->loadClassData($this->classes[$this->activeTab]->id);
        }
    }

    public function generatePdf()
    {
        $activeClass = isset($this->classes[$this->activeTab]) ? $this->classes[$this->activeTab] : null;

        if (!$activeClass) {
            session()->flash('error', 'No class selected for PDF generation.');
            return;
        }

        $data = [
            'activeClass' => $activeClass,
            'sections' => $this->sections,
            'students' => $this->students,
            'examDetailsGrouped' => $this->examDetailsGrouped,
            'classSubjects' => $this->classSubjects,
            'examClassSubjectMap' => $this->examClassSubjectMap,
            'marksData' => $this->marksData,
        ];

        $pdf = PDF::loadView('exports.exam12-pdf', $data, [], ['orientation' => 'L']);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'exam-marks-' . \Illuminate\Support\Str::slug($activeClass->name) . '.pdf');
    }

    public function render()
    {
        return view('livewire.exam12-exam-mark-register-comp', [
            'activeClass' => isset($this->classes[$this->activeTab]) ? $this->classes[$this->activeTab] : null,
            'allExamDetailIds' => $this->allExamDetailIds,
        ]);
    }
}
