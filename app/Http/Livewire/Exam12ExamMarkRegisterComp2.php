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
    public $mergedExamNames = [];
    public $mergedExamNamesWithSubjects = [];
    public $mergedTableRows = [];

    public function mount()
    {
        $this->students = collect();
        $this->examClassSubjects = collect();
        $this->examParts = collect();
        $this->loadData();
    }

    protected $listeners = ['refreshComponent' => '$refresh'];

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

    public function setSelectedExamType($examTypeId)
    {
        $this->selectedExamTypeId = $examTypeId;
        $this->selectedSubjectId = null;
        $this->filteredSubjects = [];
        $this->checkValidation();
        
        if ($examTypeId) {
            $this->loadFilteredSubjects();
            $this->loadExamClassSubjects();
            $this->loadStudents();
            $this->loadMarksData();
            $this->loadExamParts();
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
            $this->loadStudents();
            $this->loadMarksData();
            $this->loadExamParts();
        }
    }

    public function toggleMergedView($value)
    {
        $this->showMergedView = $value;
        $this->checkValidation();
        $this->loadExamClassSubjects();
        $this->loadStudents();
        $this->loadMarksData();
        $this->loadExamParts();
    }

    public function resetFilters()
    {
        $this->selectedExamTypeId = null;
        $this->selectedSubjectId = null;
        $this->filteredSubjects = [];
        $this->examClassSubjects = collect();
        $this->examParts = collect();
        $this->mergedExamParts = [];
        $this->mergedExamNames = [];
        $this->mergedExamNamesWithSubjects = [];
        $this->mergedTableRows = [];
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
        $this->isValidationPassed = !empty($this->selectedExamTypeId) &&
            ($this->selectedSubjectId === 'all' || !empty($this->selectedSubjectId));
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
            
        $query->whereHas('examDetail', function ($q) {
            $q->where('exam_type_id', $this->selectedExamTypeId);
        });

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
            $this->examClassSubjects = collect();
            return;
        }

        $classId = $this->classes[$this->activeTab]->id;

        $query = Exam06ClassSubject::where('myclass_id', $classId)
            ->with(['subject', 'examDetail.examName', 'examDetail.examType', 'examDetail.examPart', 'examDetail.examMode']);
            
        $query->whereHas('examDetail', function ($q) {
            $q->where('exam_type_id', $this->selectedExamTypeId);
        });

        if ($this->selectedSubjectId && $this->selectedSubjectId !== 'all') {
            $query->where('subject_id', $this->selectedSubjectId);
        }

        if ($this->showMergedView) {
            $this->examClassSubjects = $query->get()->values()->sortBy('subject.name');
        } else {
            $this->examClassSubjects = $query->get()->unique('subject_id')->values()->sortBy('subject.name');
        }
    }

    public function loadExamParts()
    {
        if (!$this->selectedExamTypeId || !isset($this->classes[$this->activeTab])) {
            $this->examParts = collect();
            $this->mergedExamParts = [];
            $this->mergedExamNames = [];
            $this->mergedExamNamesWithSubjects = [];
            $this->mergedTableRows = [];
            return;
        }

        $classId = $this->classes[$this->activeTab]->id;

        $query = Exam05Detail::where('myclass_id', $classId)
            ->with(['examName', 'examType', 'examPart', 'examMode', 'examClassSubjects.subject']);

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
            $this->buildMergedTableStructure();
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

    protected function buildMergedTableStructure()
    {
        $this->mergedExamNames = $this->examParts->groupBy('exam_name_id')->map(function ($examNameParts, $examNameId) {
            $examName = $examNameParts->first()->examName->name ?? 'N/A';
            $parts = $examNameParts->groupBy('exam_part_id')->map(function ($examPartGroup, $examPartId) {
                $examPart = $examPartGroup->first();
                return [
                    'exam_part_id' => (int)$examPartId,
                    'exam_part_name' => $examPart->examPart->name ?? 'N/A',
                    'exam_mode_name' => $examPart->examMode->name ?? 'N/A',
                    'exam_detail_id' => $examPart->id,
                ];
            })->sortBy('exam_part_id')->values();

            return [
                'exam_name_id' => (int)$examNameId,
                'exam_name' => $examName,
                'parts' => $parts,
            ];
        })->sortBy('exam_name')->values();

        $examClassSubjectsBySubjectAndDetail = $this->examClassSubjects->groupBy(function ($ecs) {
            return $ecs->subject_id . '_' . $ecs->exam_detail_id;
        });

        $uniqueSubjects = $this->examClassSubjects->unique('subject_id')->values()->sortBy('subject.name');
        
        $this->mergedExamNamesWithSubjects = $this->mergedExamNames->map(function ($examNameGroup) use ($uniqueSubjects, $examClassSubjectsBySubjectAndDetail) {
            $examNameGroup['subjects'] = $uniqueSubjects->map(function ($ecs) use ($examNameGroup, $examClassSubjectsBySubjectAndDetail) {
                $subjectId = $ecs->subject_id;
                $partsWithMarks = [];
                
                foreach ($examNameGroup['parts'] as $part) {
                    $examDetailId = $part['exam_detail_id'];
                    $keySubjectDetail = $subjectId . '_' . $examDetailId;
                    $matchingEcs = $examClassSubjectsBySubjectAndDetail->get($keySubjectDetail);
                    $examClassSubjectId = $matchingEcs ? $matchingEcs->first()->id : 0;
                    
                    $partsWithMarks[] = [
                        'exam_part_id' => $part['exam_part_id'],
                        'exam_part_name' => $part['exam_part_name'],
                        'exam_mode_name' => $part['exam_mode_name'],
                        'exam_detail_id' => $examDetailId,
                        'exam_class_subject_id' => $examClassSubjectId,
                    ];
                }
                
                return [
                    'subject_id' => $subjectId,
                    'subject_name' => $ecs->subject->name ?? 'N/A',
                    'parts' => $partsWithMarks,
                ];
            })->values();
            
            return $examNameGroup;
        });

        $this->mergedTableRows = [];

        foreach ($this->classSections as $classSection) {
            $sectionId = $classSection->id;
            $sectionStudents = $this->getStudentsBySection($sectionId);
            
            foreach ($sectionStudents as $student) {
                $studentId = $student->id;
                
                foreach ($this->mergedExamNamesWithSubjects as $examNameGroup) {
                    foreach ($examNameGroup['parts'] as $part) {
                        $rowData = [
                            'section_id' => $sectionId,
                            'student_id' => $studentId,
                            'student_name' => $student->studentdb ? $student->studentdb->name : 'N/A',
                            'roll_no' => $student->roll_no ?? 'N/A',
                            'section_name' => $classSection->section->name ?? 'N/A',
                            'exam_name_id' => $examNameGroup['exam_name_id'],
                            'exam_name' => $examNameGroup['exam_name'],
                            'exam_part_id' => $part['exam_part_id'],
                            'exam_part_name' => $part['exam_part_name'],
                            'exam_mode_name' => $part['exam_mode_name'],
                            'exam_detail_id' => $part['exam_detail_id'],
                            'subjects' => [],
                        ];

                        foreach ($examNameGroup['subjects'] as $subjectGroup) {
                            $partWithMarks = collect($subjectGroup['parts'])->firstWhere('exam_detail_id', $part['exam_detail_id']);
                            $examClassSubjectId = $partWithMarks ? $partWithMarks['exam_class_subject_id'] : 0;
                            
                            if ($examClassSubjectId === 0) {
                                $rowData['subjects'][$subjectGroup['subject_id']] = [
                                    'subject_name' => $subjectGroup['subject_name'],
                                    'marks' => null,
                                    'is_absent' => false,
                                    'grade' => null,
                                ];
                                continue;
                            }
                            
                            $key = $sectionId . '_' . $studentId . '_' . $examClassSubjectId . '_' . $part['exam_detail_id'];
                            $marksInfo = $this->marksData[$key] ?? ['marks' => null, 'is_absent' => false, 'grade' => null];
                            
                            $rowData['subjects'][$subjectGroup['subject_id']] = [
                                'subject_name' => $subjectGroup['subject_name'],
                                'marks' => $marksInfo['marks'],
                                'is_absent' => $marksInfo['is_absent'],
                                'grade' => $marksInfo['grade'],
                            ];
                        }

                        $this->mergedTableRows[] = $rowData;
                    }
                }
            }
        }
    }

    public function debugMergedView()
    {
        if ($this->showMergedView) {
            $ecs = $this->examClassSubjects instanceof \Illuminate\Support\Collection ? $this->examClassSubjects : collect($this->examClassSubjects);
            $ep = $this->examParts instanceof \Illuminate\Support\Collection ? $this->examParts : collect($this->examParts);
            
            \Log::info('Merged View Debug', [
                'examClassSubjects_count' => $ecs->count(),
                'examParts_count' => $ep->count(),
                'mergedExamParts_count' => count($this->mergedExamParts),
                'mergedExamNames_count' => count($this->mergedExamNames),
                'mergedTableRows_count' => count($this->mergedTableRows),
                'examClassSubjects_subjects' => $ecs->pluck('subject.name')->toArray(),
                'examParts_examNames' => $ep->pluck('examName.name')->unique()->toArray(),
                'examParts_withSubjects' => $ep->map(function($p) {
                    $subs = isset($p->examClassSubjects) && $p->examClassSubjects instanceof \Illuminate\Support\Collection 
                        ? $p->examClassSubjects 
                        : (is_array($p->examClassSubjects) ? collect($p->examClassSubjects) : collect());
                    return [
                        'id' => $p->id,
                        'exam_name' => $p->examName->name ?? 'N/A',
                        'part' => $p->examPart->name ?? 'N/A',
                        'subjects' => $subs->pluck('subject.name')->toArray(),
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

        $studentIds = $this->students->pluck('id')->toArray();
        $sectionIds = $this->students->pluck('myclass_section_id')->unique()->toArray();
        $examDetailIds = $this->examParts->pluck('id')->toArray();
        
        $ecs = $this->examClassSubjects instanceof \Illuminate\Support\Collection ? $this->examClassSubjects : collect($this->examClassSubjects);
        $examClassSubjectIds = $ecs->pluck('id')->toArray();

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
        $examClassSubjects = $this->examClassSubjects instanceof \Illuminate\Support\Collection ? $this->examClassSubjects : collect($this->examClassSubjects);
        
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
                                $ecs = $examClassSubjects->firstWhere('subject_id', $subjectGroup['subject_id']);
                                $examClassSubjectId = $ecs ? $ecs->id : 0;
                                $key = $sectionId . '_' . $studentId . '_' . $examClassSubjectId . '_' . $examPart->id;
                                $marksTable[$sectionId][$studentId][$subjectGroup['subject_id']][$examNameGroup['exam_name_id']][$examPart->id] = $this->marksData[$key] ?? ['marks' => null, 'is_absent' => false, 'grade' => null];
                            }
                        }
                    }
                } else {
                    foreach ($examClassSubjects as $examClassSubject) {
                        $marksTable[$sectionId][$studentId][$examClassSubject->id] = [];
                        foreach ($this->examParts as $examPart) {
                            $key = $sectionId . '_' . $studentId . '_' . $examClassSubject->id . '_' . $examPart->id;
                            $marksTable[$sectionId][$studentId][$examClassSubject->id][$examPart->id] = $this->marksData[$key] ?? ['marks' => null, 'is_absent' => false, 'grade' => null];
                        }
                    }
                }
            }
        }

        $uniqueSubjects = $examClassSubjects->unique('subject_id')->values()->sortBy('subject.name');

        return view('livewire.exam12-exam-mark-register-comp2', [
            'classes' => $this->classes,
            'examNames' => $this->examNames,
            'examTypes' => $this->examTypes,
            'examParts' => $this->examParts,
            'mergedExamParts' => $this->mergedExamParts,
            'mergedExamNames' => $this->mergedExamNames,
            'mergedExamNamesWithSubjects' => $this->mergedExamNamesWithSubjects,
            'mergedTableRows' => $this->mergedTableRows,
            'classSections' => $this->classSections,
            'examClassSubjects' => $examClassSubjects,
            'uniqueSubjects' => $uniqueSubjects,
            'filteredSubjects' => $this->filteredSubjects,
            'studentsBySection' => $studentsBySection,
            'marksTable' => $marksTable,
            'showMergedView' => $this->showMergedView,
        ]);
    }
}