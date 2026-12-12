<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Exam10MarksEntry;
use App\Models\Myclass;
use App\Models\MyclassSection;
use App\Models\Studentcr;
use App\Models\Exam06ClassSubject;
use App\Models\Exam05Detail;
use App\Models\Exam01Name;
use App\Models\Exam02Type;
use App\Models\Exam03Part;
use App\Models\Exam04Mode;
use App\Models\Exam08Grade;

class Exam12ExamMarkRegisterComp2 extends Component
{
    public $activeTab = 0;
    public $classes;
    public $examNames;
    public $examTypes;
    public $examParts;
    public $selectedExamNameId = null;
    public $selectedExamTypeId = null;
    public $selectedSubjectId = null;
    public $filteredSubjects = [];
    public $isValidationPassed = false;
    public $showMergedView = false;
    
    // Computed
    public $classSections = [];
    public $examClassSubjects = [];
    public $students;
    public $marksData = [];
    public $mergedExamParts = [];

    protected $listeners = ['refreshComponent' => '$refresh'];

    public function mount()
    {
        $this->students = collect();
        $this->loadData();
    }

    public function loadData()
    {
        $this->classes = Myclass::orderBy('id')->get();
        $this->examNames = Exam01Name::orderBy('id')->get();
        $this->examTypes = Exam02Type::orderBy('name')->get();
        $this->examParts = Exam03Part::orderBy('name')->get();
    }

    public function setActiveTab($index)
    {
        $this->activeTab = $index;
        $this->resetFilters();
        $this->loadClassData();
    }

    public function setSelectedExamName($examNameId)
    {
        $this->selectedExamNameId = $examNameId;
        $this->selectedExamTypeId = null;
        $this->selectedSubjectId = null;
        $this->filteredSubjects = [];
        $this->checkValidation();
        
        if ($examNameId || $this->showMergedView) {
            $this->loadExamClassSubjects();
            $this->loadExamParts();
            $this->loadStudents();
            $this->loadMarksData();
        }
    }

    public function setSelectedExamType($examTypeId)
    {
        $this->selectedExamTypeId = $examTypeId;
        $this->selectedSubjectId = null;
        $this->filteredSubjects = [];
        $this->checkValidation();
        
        if ($examTypeId) {
            $this->loadFilteredSubjects();
            $this->loadExamClassSubjects();
            $this->loadExamParts();
            $this->loadStudents();
            $this->loadMarksData();
        }
    }

    public function updatedShowMergedView($value)
    {
        $this->toggleMergedView($value);
    }

    public function setSelectedSubject($subjectId)
    {
        $this->selectedSubjectId = $subjectId;
        $this->checkValidation();
        
        if ($subjectId) {
            $this->loadExamClassSubjects();
            $this->loadExamParts();
            $this->loadStudents();
            $this->loadMarksData();
        }
    }

    public function toggleMergedView($value)
    {
        $this->showMergedView = $value;
        $this->checkValidation();
        $this->loadExamClassSubjects();
        $this->loadExamParts();
        $this->loadStudents();
        $this->loadMarksData();
    }

    public function resetFilters()
    {
        $this->selectedExamNameId = null;
        $this->selectedExamTypeId = null;
        $this->selectedSubjectId = null;
        $this->filteredSubjects = [];
        $this->examClassSubjects = [];
        $this->examParts = [];
        $this->mergedExamParts = [];
        $this->students = collect();
        $this->marksData = [];
        $this->isValidationPassed = false;
        $this->showMergedView = false;
    }

    public function loadClassData()
    {
        if (!isset($this->classes[$this->activeTab])) {
            return;
        }
        
        $classId = $this->classes[$this->activeTab]->id;
        
        // Load sections for this class
        $this->classSections = MyclassSection::where('myclass_id', $classId)
            ->with('section')
            ->orderBy('section_id')
            ->get();
    }

    public function checkValidation()
    {
        if ($this->showMergedView) {
            $this->isValidationPassed = !empty($this->selectedExamTypeId) &&
                ($this->selectedSubjectId === 'all' || !empty($this->selectedSubjectId));
        } else {
            $this->isValidationPassed = !empty($this->selectedExamNameId) &&
                !empty($this->selectedExamTypeId) &&
                ($this->selectedSubjectId === 'all' || !empty($this->selectedSubjectId));
        }
    }

    public function loadFilteredSubjects()
    {
        if (!$this->selectedExamTypeId || !isset($this->classes[$this->activeTab])) {
            $this->filteredSubjects = [];
            return;
        }

        $classId = $this->classes[$this->activeTab]->id;
        
        $query = Exam06ClassSubject::where('myclass_id', $classId)
            ->with('subject');

        if (!$this->showMergedView) {
            if (!$this->selectedExamNameId) {
                $this->filteredSubjects = [];
                return;
            }
            $query->whereHas('examDetail', function ($q) {
                $q->where('exam_name_id', $this->selectedExamNameId)
                    ->where('exam_type_id', $this->selectedExamTypeId);
            });
        } else {
            $query->whereHas('examDetail', function ($q) {
                $q->where('exam_type_id', $this->selectedExamTypeId);
            });
        }

        $this->filteredSubjects = $query->get()
            ->unique('subject_id')
            ->map(function ($item) {
                return $item->subject;
            })
            ->sortBy('name')
            ->values();
    }

    public function loadExamClassSubjects()
    {
        if (!$this->selectedExamTypeId || !isset($this->classes[$this->activeTab])) {
            $this->examClassSubjects = [];
            return;
        }

        $classId = $this->classes[$this->activeTab]->id;

        $query = Exam06ClassSubject::where('myclass_id', $classId)
            ->with(['subject', 'examDetail.examName', 'examDetail.examType', 'examDetail.examPart', 'examDetail.examMode']);

        if (!$this->showMergedView) {
            if (!$this->selectedExamNameId) {
                $this->examClassSubjects = [];
                return;
            }
            $query->whereHas('examDetail', function ($q) {
                $q->where('exam_name_id', $this->selectedExamNameId)
                    ->where('exam_type_id', $this->selectedExamTypeId);
            });
        } else {
            $query->whereHas('examDetail', function ($q) {
                $q->where('exam_type_id', $this->selectedExamTypeId);
            });
        }

        if ($this->selectedSubjectId && $this->selectedSubjectId !== 'all') {
            $query->where('subject_id', $this->selectedSubjectId);
        }

        $this->examClassSubjects = $query->get()->unique('subject_id')->values()->sortBy('subject.name');
    }

    public function loadExamParts()
    {
        if (!$this->selectedExamTypeId || !isset($this->classes[$this->activeTab])) {
            $this->examParts = [];
            $this->mergedExamParts = [];
            return;
        }

        $classId = $this->classes[$this->activeTab]->id;

        $query = Exam05Detail::where('myclass_id', $classId)
            ->with(['examName', 'examType', 'examPart', 'examMode', 'examClassSubjects.subject']);

        if (!$this->showMergedView) {
            if (!$this->selectedExamNameId) {
                $this->examParts = [];
                $this->mergedExamParts = [];
                return;
            }
            $query->where('exam_name_id', $this->selectedExamNameId);
        }

        $query->where('exam_type_id', $this->selectedExamTypeId);

        if (!$this->showMergedView && $this->selectedSubjectId && $this->selectedSubjectId !== 'all') {
            $examDetailIds = Exam06ClassSubject::where('myclass_id', $classId)
                ->where('subject_id', $this->selectedSubjectId)
                ->pluck('exam_detail_id');
            $query->whereIn('id', $examDetailIds);
        }

        $this->examParts = $query->orderBy('exam_name_id')->orderBy('exam_part_id')->get();

        if ($this->showMergedView) {
            $this->mergedExamParts = $this->buildMergedExamParts();
        }
    }

    public function loadStudents()
    {
        $allStudents = collect();
        
        foreach ($this->classSections as $classSection) {
            $students = Studentcr::where('myclass_id', $classSection->myclass_id)
                ->where('section_id', $classSection->section_id)
                ->with(['studentdb', 'myclass', 'section'])
                ->orderBy('roll_no')
                ->get();
            
            foreach ($students as $student) {
                $student->myclass_section_id = $classSection->id;
                $student->section_name = $classSection->section->name ?? 'N/A';
            }
            
            $allStudents = $allStudents->merge($students);
        }
        
        $this->students = $allStudents;
    }

    protected function buildMergedExamParts()
    {
        $subjects = $this->examClassSubjects->keyBy('subject_id');
        
        return $subjects->map(function ($examClassSubject, $subjectId) {
            $subjectName = $examClassSubject->subject->name ?? 'N/A';
            
            $examNameGroups = $this->examParts->groupBy('exam_name_id')->map(function ($examNameParts, $examNameId) use ($subjectId) {
                $examName = $examNameParts->first()->examName->name ?? 'N/A';
                
                $subjectParts = $examNameParts->filter(function ($part) use ($subjectId) {
                    if ($part->examClassSubjects && $part->examClassSubjects->isNotEmpty()) {
                        return $part->examClassSubjects->first()->subject_id == $subjectId;
                    }
                    return false;
                })->sortBy('exam_part_id')->values();

                if ($subjectParts->isEmpty()) {
                    return null;
                }

                return [
                    'exam_name_id' => (int)$examNameId,
                    'exam_name' => $examName,
                    'parts' => $subjectParts,
                ];
            })->filter()->sortBy('exam_name')->values();

            return [
                'subject_id' => (int)$subjectId,
                'subject_name' => $subjectName,
                'exam_names' => $examNameGroups,
            ];
        })->filter(function ($subject) {
            return !$subject['exam_names']->isEmpty();
        })->values();
    }

    public function debugMergedView()
    {
        if ($this->showMergedView) {
            \Log::info('Merged View Debug', [
                'examClassSubjects_count' => $this->examClassSubjects->count(),
                'examParts_count' => $this->examParts->count(),
                'mergedExamParts_count' => $this->mergedExamParts->count(),
                'examClassSubjects_subjects' => $this->examClassSubjects->pluck('subject.name')->toArray(),
                'examParts_examNames' => $this->examParts->pluck('examName.name')->unique()->toArray(),
                'examParts_withSubjects' => $this->examParts->map(function($p) {
                    return [
                        'id' => $p->id,
                        'exam_name' => $p->examName->name ?? 'N/A',
                        'part' => $p->examPart->name ?? 'N/A',
                        'subjects' => $p->examClassSubjects->pluck('subject.name')->toArray(),
                    ];
                })->toArray(),
            ]);
        }
    }

    public function loadMarksData()
    {
        if (!$this->selectedExamTypeId || $this->students->isEmpty()) {
            $this->marksData = [];
            return;
        }

        if (!$this->showMergedView && !$this->selectedExamNameId) {
            $this->marksData = [];
            return;
        }

        $studentIds = $this->students->pluck('id')->toArray();
        $sectionIds = $this->students->pluck('myclass_section_id')->unique()->toArray();
        $examDetailIds = $this->examParts->pluck('id')->toArray();
        $examClassSubjectIds = $this->examClassSubjects->pluck('id')->toArray();

        $marksEntries = Exam10MarksEntry::whereIn('myclass_section_id', $sectionIds)
            ->whereIn('studentcr_id', $studentIds)
            ->whereIn('exam_class_subject_id', $examClassSubjectIds)
            ->whereIn('exam_detail_id', $examDetailIds)
            ->with('grade')
            ->get();

        $this->marksData = [];
        foreach ($marksEntries as $entry) {
            $key = $entry->myclass_section_id . '_' . $entry->studentcr_id . '_' . $entry->exam_class_subject_id . '_' . $entry->exam_detail_id;
            $this->marksData[$key] = [
                'marks' => $entry->exam_marks == -99 ? null : $entry->exam_marks,
                'is_absent' => $entry->exam_marks == -99 || $entry->is_absent,
                'grade' => $entry->grade ? $entry->grade->name : null,
            ];
        }
    }

    public function getMarks($myclassSectionId, $studentId, $examClassSubjectId, $examDetailId)
    {
        $key = $myclassSectionId . '_' . $studentId . '_' . $examClassSubjectId . '_' . $examDetailId;
        return $this->marksData[$key] ?? ['marks' => null, 'is_absent' => false, 'grade' => null];
    }

    public function getStudentsBySection($sectionId)
    {
        return $this->students->where('myclass_section_id', $sectionId)->values();
    }

    public function render()
    {
        $this->debugMergedView();
        $studentsBySection = [];
        foreach ($this->classSections as $classSection) {
            $studentsBySection[$classSection->id] = $this->getStudentsBySection($classSection->id);
        }

        $marksTable = [];
        foreach ($this->classSections as $classSection) {
            $sectionId = $classSection->id;
            $marksTable[$sectionId] = [];
            $sectionStudents = $this->getStudentsBySection($sectionId);
            foreach ($sectionStudents as $student) {
                $studentId = $student->id;
                $marksTable[$sectionId][$studentId] = [];
                if ($this->showMergedView) {
                    foreach ($this->mergedExamParts as $subjectGroup) {
                        $marksTable[$sectionId][$studentId][$subjectGroup['subject_id']] = [];
                        foreach ($subjectGroup['exam_names'] as $examNameGroup) {
                            $marksTable[$sectionId][$studentId][$subjectGroup['subject_id']][$examNameGroup['exam_name_id']] = [];
                            foreach ($examNameGroup['parts'] as $examPart) {
                                $ecs = $this->examClassSubjects->firstWhere('subject_id', $subjectGroup['subject_id']);
                                $examClassSubjectId = $ecs ? $ecs->id : 0;
                                $key = $sectionId . '_' . $studentId . '_' . $examClassSubjectId . '_' . $examPart->id;
                                $marksTable[$sectionId][$studentId][$subjectGroup['subject_id']][$examNameGroup['exam_name_id']][$examPart->id] = $this->marksData[$key] ?? ['marks' => null, 'is_absent' => false, 'grade' => null];
                            }
                        }
                    }
                } else {
                    foreach ($this->examClassSubjects as $examClassSubject) {
                        $marksTable[$sectionId][$studentId][$examClassSubject->id] = [];
                        foreach ($this->examParts as $examPart) {
                            $key = $sectionId . '_' . $studentId . '_' . $examClassSubject->id . '_' . $examPart->id;
                            $marksTable[$sectionId][$studentId][$examClassSubject->id][$examPart->id] = $this->marksData[$key] ?? ['marks' => null, 'is_absent' => false, 'grade' => null];
                        }
                    }
                }
            }
        }

        return view('livewire.exam12-exam-mark-register-comp2', [
            'classes' => $this->classes,
            'examNames' => $this->examNames,
            'examTypes' => $this->examTypes,
            'examParts' => $this->examParts,
            'mergedExamParts' => $this->mergedExamParts,
            'classSections' => $this->classSections,
            'examClassSubjects' => $this->examClassSubjects,
            'filteredSubjects' => $this->filteredSubjects,
            'studentsBySection' => $studentsBySection,
            'marksTable' => $marksTable,
            'showMergedView' => $this->showMergedView,
            'selectedExamNameId' => $this->selectedExamNameId,
        ]);
    }
}