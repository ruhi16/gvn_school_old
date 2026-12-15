<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Myclass;
use App\Models\MyclassSection;
use App\Models\MyclassSubject;
use App\Models\Subject;
use App\Models\SubjectType;
use App\Models\Studentcr;
use App\Models\Exam05Detail;
use App\Models\Exam01Name;
use App\Models\Exam02Type;
use App\Models\Exam03Part;
use App\Models\Exam06ClassSubject;
use App\Models\Exam10MarksEntry;
use App\Models\Session;
use App\Models\School;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class Exam12ExamMarkRegisterComp3 extends Component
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
    public $sessions;
    public $schools;
    public $users;
    public $subjectTypes;
    public $examNames;
    public $examTypes;
    public $examParts;
    public $selectedExamNameId = null;
    public $selectedExamTypeId = null;
    public $selectedSubjectId = null;
    public $filteredSubjects = [];
    public $isValidationPassed = false;

    protected $listeners = ['refreshComponent' => '$refresh'];

    public function mount()
    {
        $this->loadData();
        $this->checkValidation();
    }

    public function loadData()
    {
        $this->classes = Myclass::orderBy('id')->get();
        $this->sections = MyclassSection::with(['section', 'myclass'])->orderBy('myclass_id')->get();
        $this->subjectTypes = SubjectType::orderBy('name')->get();
        $this->examNames = Exam01Name::orderBy('id')->get();
        $this->examTypes = Exam02Type::orderBy('name')->get();
        $this->examParts = Exam03Part::orderBy('name')->get();
        $this->sessions = Session::orderBy('name')->get();
        $this->schools = School::orderBy('name')->get();
        $this->users = User::orderBy('name')->get();

        $this->selectedSession = $this->sessions->last()->id ?? ($this->sessions->first()->id ?? '');

        if ($this->classes && $this->classes->count() > 0) {
            $this->loadClassData($this->classes[0]->id);
        }
    }

    public function initializeFormData()
    {
        $this->loadMarksData($this->classes[$this->activeTab]->id ?? 0);
    }

    public function setActiveTab($index)
    {
        $this->activeTab = $index;
        $this->isEditing = false;
        $this->selectedExamNameId = null;
        $this->selectedExamTypeId = null;
        $this->selectedSubjectId = null;
        $this->filteredSubjects = [];
        if (isset($this->classes[$index])) {
            $this->loadClassData($this->classes[$index]->id);
        }
        $this->checkValidation();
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
        $this->allExamDetailIds = [];

        foreach ($this->sections as $myclassSection) {
            $sectionId = $myclassSection->id;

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

        $this->initializeFormData();
    }

    public function updatedSelectedSession()
    {
        $this->isEditing = false;
        if (isset($this->classes[$this->activeTab])) {
            $this->loadClassData($this->classes[$this->activeTab]->id);
        }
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

        $examDetails = Exam05Detail::where('myclass_id', $classId)->get();
        $ecsIds = Exam06ClassSubject::where('myclass_id', $classId)->pluck('id')->toArray();
        $sectionIds = array_values($studentSectionMap);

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

    public function setSelectedExamName($examNameId)
    {
        $this->selectedExamNameId = $examNameId;
        $this->selectedExamTypeId = null;
        $this->selectedSubjectId = null;
        $this->filteredSubjects = [];
        $this->checkValidation();
    }

    public function setSelectedExamType($examTypeId)
    {
        $this->selectedExamTypeId = $examTypeId;
        $this->selectedSubjectId = null;

        if ($this->selectedExamNameId && $this->selectedExamTypeId && isset($this->classes[$this->activeTab])) {
            $classId = $this->classes[$this->activeTab]->id;

            $this->filteredSubjects = Exam06ClassSubject::where('myclass_id', $classId)
                ->whereHas('examDetail', function ($q) {
                    $q->where('exam_name_id', $this->selectedExamNameId)
                        ->where('exam_type_id', $this->selectedExamTypeId);
                })
                ->with('subject')
                ->get()
                ->unique('subject_id')
                ->map(function ($item) {
                    return $item->subject;
                })
                ->sortBy('name')
                ->values();
        } else {
            $this->filteredSubjects = [];
        }

        $this->checkValidation();
    }

    public function setSelectedSubject($subjectId)
    {
        $this->selectedSubjectId = $subjectId;
        $this->checkValidation();
    }

    public function checkValidation()
    {
        $this->isValidationPassed = !empty($this->selectedExamNameId) &&
            !empty($this->selectedExamTypeId) &&
            ($this->selectedSubjectId === 'all' || !empty($this->selectedSubjectId));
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

        $pdf = \PDF::loadView('exports.exam12-pdf', $data, [], ['orientation' => 'L']);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'exam-marks-' . \Illuminate\Support\Str::slug($activeClass->name) . '.pdf');
    }

    public function render()
    {
        return view('livewire.exam12-exam-mark-register-comp3', [
            'classes' => $this->classes,
            'sections' => $this->sections,
            'students' => $this->students,
            'examDetailsGrouped' => $this->examDetailsGrouped,
            'classSubjects' => $this->classSubjects,
            'examClassSubjectMap' => $this->examClassSubjectMap,
            'allExamDetailIds' => $this->allExamDetailIds,
            'marksData' => $this->marksData,
            'sessions' => $this->sessions,
            'schools' => $this->schools,
            'users' => $this->users,
            'subjectTypes' => $this->subjectTypes,
            'examNames' => $this->examNames,
            'examTypes' => $this->examTypes,
            'examParts' => $this->examParts,
            'selectedExamNameId' => $this->selectedExamNameId,
            'selectedExamTypeId' => $this->selectedExamTypeId,
            'selectedSubjectId' => $this->selectedSubjectId,
            'filteredSubjects' => $this->filteredSubjects,
            'isValidationPassed' => $this->isValidationPassed,
            'activeClass' => isset($this->classes[$this->activeTab]) ? $this->classes[$this->activeTab] : null,
        ]);
    }
}