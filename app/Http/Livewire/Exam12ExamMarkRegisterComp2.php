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
    public $selectedSectionId = null;
    public $filteredSubjects = [];
    public $isValidationPassed = false;
    public $showMergedView = true;
    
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

    public function setSelectedSection($sectionId)
    {
        $this->selectedSectionId = $sectionId ? (int)$sectionId : null;
        $this->loadStudents();
        $this->loadMarksData();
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
            // Skip sections not matching the selected section (if any)
            if ($this->selectedSectionId && $this->selectedSectionId != $classSection->id) {
                continue;
            }
            
            $students = Studentcr::where('myclass_id', $classSection->myclass_id)
                ->where('section_id', $classSection->section_id)
                ->with(['studentdb', 'myclass', 'section'])
                ->orderBy('roll_no')
                ->get();
            
            foreach ($students as $student) {
                $student->myclass_section_id = $classSection->id;
                $student->section_name = $classSection->section ? $classSection->section->name : 'N/A';
            }
            
            $allStudents = $allStudents->merge($students);
        }
        
        $this->students = $allStudents;
    }

    protected function buildMergedExamParts()
    {
        $subjects = $this->examClassSubjects->keyBy('subject_id');
        
        return $subjects->map(function ($examClassSubject, $subjectId) {
            $subjectName = $examClassSubject->subject ? $examClassSubject->subject->name : 'N/A';
            
            $examNameGroups = $this->examParts->groupBy('exam_name_id')->map(function ($examNameParts, $examNameId) use ($subjectId) {
                $firstPart = $examNameParts->first();
                $examName = $firstPart && $firstPart->examName ? $firstPart->examName->name : 'N/A';
                
                $subjectParts = $examNameParts->filter(function ($part) use ($subjectId) {
                    if ($part->examClassSubjects && $part->examClassSubjects->isNotEmpty()) {
                        // Check if ANY examClassSubject for this part matches the subject_id
                        return $part->examClassSubjects->contains('subject_id', $subjectId);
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
            $firstPart = $examNameParts->first();
            $examName = $firstPart && $firstPart->examName ? $firstPart->examName->name : 'N/A';
            $parts = $examNameParts->groupBy('exam_part_id')->map(function ($examPartGroup, $examPartId) {
                $examPart = $examPartGroup->first();
                return [
                    'exam_part_id' => (int)$examPartId,
                    'exam_part_name' => $examPart && $examPart->examPart ? $examPart->examPart->name : 'N/A',
                    'exam_mode_name' => $examPart && $examPart->examMode ? $examPart->examMode->name : 'N/A',
                    'exam_detail_id' => $examPart ? $examPart->id : 0,
                ];
            })->sortBy('exam_part_id')->values();

            return [
                'exam_name_id' => (int)$examNameId,
                'exam_name' => $examName,
                'parts' => $parts,
            ];
        })->sortBy('exam_name')->values();

        // Group exam class subjects by subject_id, exam_detail_id AND myclass_section_id
        $examClassSubjectsBySubjectDetailSection = $this->examClassSubjects->groupBy(function ($ecs) {
            return $ecs->subject_id . '_' . $ecs->exam_detail_id . '_' . ($ecs->myclass_section_id ?? 0);
        });

        $uniqueSubjects = $this->examClassSubjects->unique('subject_id')->values()->sortBy('subject.name');
        
        $this->mergedExamNamesWithSubjects = $this->mergedExamNames->map(function ($examNameGroup) use ($uniqueSubjects, $examClassSubjectsBySubjectDetailSection) {
            $examNameGroup['subjects'] = $uniqueSubjects->map(function ($ecs) use ($examNameGroup, $examClassSubjectsBySubjectDetailSection) {
                $subjectId = $ecs->subject_id;
                $partsWithMarks = [];
                
                foreach ($examNameGroup['parts'] as $part) {
                    $examDetailId = $part['exam_detail_id'];
                    // We'll look up the section-specific ID later when building rows
                    // For now, store the key without section, we'll resolve per section
                    $partsWithMarks[] = [
                        'exam_part_id' => $part['exam_part_id'],
                        'exam_part_name' => $part['exam_part_name'],
                        'exam_mode_name' => $part['exam_mode_name'],
                        'exam_detail_id' => $examDetailId,
                        'subject_detail_key' => $subjectId . '_' . $examDetailId,
                    ];
                }
                
                return [
                    'subject_id' => $subjectId,
                    'subject_name' => $ecs->subject ? $ecs->subject->name : 'N/A',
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
                            'section_name' => $classSection->section ? $classSection->section->name : 'N/A',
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
                            
                            if (!$partWithMarks) {
                                $rowData['subjects'][$subjectGroup['subject_id']] = [
                                    'subject_name' => $subjectGroup['subject_name'],
                                    'marks' => null,
                                    'is_absent' => false,
                                    'grade' => null,
                                ];
                                continue;
                            }
                            
                            // Look up exam_class_subject_id: first try section-specific, then global (0), then any
                            $subjectDetailKey = $partWithMarks['subject_detail_key'] . '_' . $sectionId;
                            $matchingEcs = $examClassSubjectsBySubjectDetailSection->get($subjectDetailKey);
                            
                            if (!$matchingEcs) {
                                // Fallback to global (myclass_section_id = 0 or NULL)
                                $globalKey = $partWithMarks['subject_detail_key'] . '_0';
                                $matchingEcs = $examClassSubjectsBySubjectDetailSection->get($globalKey);
                            }
                            
                            if (!$matchingEcs) {
                                // Final fallback: first match regardless of section
                                $fallbackKey = $partWithMarks['subject_detail_key'];
                                // Search through all keys that start with subjectId_examDetailId
                                foreach ($examClassSubjectsBySubjectDetailSection as $key => $ecsGroup) {
                                    if (str_starts_with($key, $fallbackKey . '_')) {
                                        $matchingEcs = $ecsGroup;
                                        break;
                                    }
                                }
                            }
                            
                            $examClassSubjectId = $matchingEcs ? $matchingEcs->first()->id : 0;
                            
                            if ($examClassSubjectId === 0) {
                                $rowData['subjects'][$subjectGroup['subject_id']] = [
                                    'subject_name' => $subjectGroup['subject_name'],
                                    'marks' => null,
                                    'is_absent' => false,
                                    'grade' => null,
                                ];
                                continue;
                            }
                            
                            // IMPORTANT: Use the subject's actual exam_detail_id for marks lookup
                            $key = $sectionId . '_' . $studentId . '_' . $examClassSubjectId . '_' . $partWithMarks['exam_detail_id'];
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
        // Debug method - can be enabled when needed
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
        
        // Filter sections based on selectedSectionId
        $displaySections = $this->selectedSectionId 
            ? $this->classSections->where('id', $this->selectedSectionId)->values()
            : $this->classSections;
        
        $studentsBySection = [];
        foreach ($displaySections as $classSection) {
            $studentsBySection[$classSection->id] = $this->getStudentsBySection($classSection->id);
        }

        // Group exam class subjects by subject_id, exam_detail_id AND myclass_section_id for marksTable
        $examClassSubjectsBySubjectDetailSection = $examClassSubjects->groupBy(function ($ecs) {
            return $ecs->subject_id . '_' . $ecs->exam_detail_id . '_' . ($ecs->myclass_section_id ?? 0);
        });

        $marksTable = [];
        foreach ($displaySections as $classSection) {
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
                                // Look up exam_class_subject_id: section-specific -> global (0) -> any match
                                $subjectDetailKey = $subjectGroup['subject_id'] . '_' . $examPart->id . '_' . $sectionId;
                                $matchingEcs = $examClassSubjectsBySubjectDetailSection->get($subjectDetailKey);
                                
                                if (!$matchingEcs) {
                                    // Fallback to global (myclass_section_id = 0 or NULL)
                                    $globalKey = $subjectGroup['subject_id'] . '_' . $examPart->id . '_0';
                                    $matchingEcs = $examClassSubjectsBySubjectDetailSection->get($globalKey);
                                }
                                
                                if (!$matchingEcs) {
                                    // Final fallback: first match regardless of section
                                    $fallbackPrefix = $subjectGroup['subject_id'] . '_' . $examPart->id . '_';
                                    foreach ($examClassSubjectsBySubjectDetailSection as $key => $ecsGroup) {
                                        if (str_starts_with($key, $fallbackPrefix)) {
                                            $matchingEcs = $ecsGroup;
                                            break;
                                        }
                                    }
                                }
                                
                                $examClassSubjectId = $matchingEcs ? $matchingEcs->first()->id : 0;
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
            'displaySections' => $displaySections,
            'examClassSubjects' => $examClassSubjects,
            'uniqueSubjects' => $uniqueSubjects,
            'filteredSubjects' => $this->filteredSubjects,
            'studentsBySection' => $studentsBySection,
            'marksTable' => $marksTable,
            'showMergedView' => $this->showMergedView,
            'selectedSectionId' => $this->selectedSectionId,
        ]);
    }
}