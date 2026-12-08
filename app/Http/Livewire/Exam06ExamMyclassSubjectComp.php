<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Myclass;
use App\Models\MyclassSubject;
use App\Models\MyclassSection;
use App\Models\Subject;
use App\Models\Exam01Name;
use App\Models\Exam02Type;
use App\Models\Exam03Part;
use App\Models\Exam05Detail;
use App\Models\Exam06ClassSubject;

class Exam06ExamMyclassSubjectComp extends Component
{
    // Component properties
    public $activeTab = 0;
    public $classes = [];
    public $examStructure = [];
    public $isEditing = false;
    public $classSubjects = [];
    public $selectedMappings = [];

    // Event listeners
    protected $listeners = [
        'refreshComponent' => '$refresh'
    ];

    /**
     * Initialize component
     */
    public function mount()
    {
        $this->loadInitialData();
    }

    /**
     * Load all initial data
     */
    private function loadInitialData()
    {
        $this->loadClasses();

        if (!empty($this->classes)) {
            $this->loadActiveTabData($this->classes[0]['id']);
        }
    }

    /**
     * Load classes from database
     */
    private function loadClasses()
    {
        $this->classes = Myclass::where('is_active', true)
            ->orderBy('order_index')
            ->orderBy('name')
            ->get()
            ->map(function ($c) {
                return [
                    'id' => $c->id,
                    'name' => $c->name,
                    'description' => $c->description,
                    'order_index' => $c->order_index,
                ];
            })
            ->toArray();
    }

    /**
     * Load data for the active tab
     */
    private function loadActiveTabData($classId)
    {
        $this->loadExamStructure($classId);
        $this->loadClassSubjects($classId);
        $this->loadExistingMappings($classId);
    }

    /**
     * Load existing mappings for the checkboxes
     * Key format: "subject_id_exam_detail_id" (no section, underscore instead of dot)
     */
    private function loadExistingMappings($classId)
    {
        $mappings = Exam06ClassSubject::where('myclass_id', $classId)->get();

        $this->selectedMappings = [];

        foreach ($mappings as $mapping) {
            $key = "{$mapping->subject_id}_{$mapping->exam_detail_id}";

            $this->selectedMappings[$key] = [
                'checked' => true,
                'full_marks' => $mapping->full_marks,
                'pass_marks' => $mapping->pass_marks,
                'time_in_minutes' => $mapping->time_in_minutes,
            ];
        }
    }

    /**
     * Get mapping data safely
     * Key format: "subject_id_exam_detail_id" (no section, underscore instead of dot)
     */
    public function getMappingData($subjectId, $examDetailId, $sectionId = 0, $field, $default = null)
    {
        $key = "{$subjectId}_{$examDetailId}";
        return $this->selectedMappings[$key][$field] ?? $default;
    }

    /**
     * Updated handler for selectedMappings - no auto-save, only UI updates
     * Key format: "subject_id_exam_detail_id.field"
     */
    public function updatedSelectedMappings($value, $key)
    {
        // Initialize the array key if it doesn't exist (for new mappings)
        // Key format: "subject_id_exam_detail_id.field"
        $parts = explode('.', $key);
        if (count($parts) >= 2) {
            $baseKey = $parts[0];
            if (!isset($this->selectedMappings[$baseKey])) {
                $this->selectedMappings[$baseKey] = [
                    'checked' => false,
                    'full_marks' => '',
                    'pass_marks' => '',
                    'time_in_minutes' => '',
                ];
            }
        }
    }

    /**
     * Load exam structure for a class
     */
    private function loadExamStructure($classId)
    {
        // Get all exam details for this class
        $examDetails = Exam05Detail::where('myclass_id', $classId)
            ->with(['examName', 'examType', 'examPart', 'myclassSection'])
            ->where('is_active', true)
            ->orderBy('exam_name_id')
            ->orderBy('exam_type_id')
            ->orderBy('exam_part_id')
            ->get();

        // Group by exam_name -> exam_type -> exam_part
        $this->examStructure = $this->groupExamDetails($examDetails);
    }

    /**
     * Group exam details into hierarchical structure
     */
    private function groupExamDetails($examDetails)
    {
        $grouped = [];

        foreach ($examDetails as $detail) {
            $examNameId = $detail->exam_name_id;
            $examTypeId = $detail->exam_type_id;
            $examPartId = $detail->exam_part_id;

            // Ensure relationships exist
            $examName = $detail->examName;
            $examType = $detail->examType;
            $examPart = $detail->examPart;

            // Initialize exam name group
            if (!isset($grouped[$examNameId])) {
                $grouped[$examNameId] = [
                    'name' => $examName ? $examName->name : 'Exam ' . $examNameId,
                    'types' => []
                ];
            }

            // Initialize exam type group
            if (!isset($grouped[$examNameId]['types'][$examTypeId])) {
                $grouped[$examNameId]['types'][$examTypeId] = [
                    'name' => $examType ? $examType->name : 'Type ' . $examTypeId,
                    'parts' => []
                ];
            }

            // Initialize exam part group
            if (!isset($grouped[$examNameId]['types'][$examTypeId]['parts'][$examPartId])) {
                $grouped[$examNameId]['types'][$examTypeId]['parts'][$examPartId] = [
                    'name' => $examPart ? $examPart->name : 'Part ' . $examPartId,
                    'details' => []
                ];
            }

            // Add the exam detail as array (not model) to avoid hydration issues
            $grouped[$examNameId]['types'][$examTypeId]['parts'][$examPartId]['details'][] = [
                'id' => $detail->id,
                'exam_name_id' => $detail->exam_name_id,
                'exam_type_id' => $detail->exam_type_id,
                'exam_part_id' => $detail->exam_part_id,
                'myclass_section_id' => $detail->myclass_section_id,
            ];
        }

        return $grouped;
    }

    /**
     * Load class subjects ordered by subject_type descending
     */
    private function loadClassSubjects($classId)
    {
        $this->classSubjects = MyclassSubject::where('myclass_id', $classId)
            ->with(['subject', 'subject.subjectType'])
            ->whereHas('subject')
            ->join('subjects', 'myclass_subjects.subject_id', '=', 'subjects.id')
            ->orderByDesc('subjects.subject_type_id')
            ->orderBy('myclass_subjects.order_index')
            ->select('myclass_subjects.*')
            ->get()
            ->map(function ($cs) {
                return [
                    'id' => $cs->id,
                    'myclass_id' => $cs->myclass_id,
                    'subject_id' => $cs->subject_id,
                    'subject' => $cs->subject ? [
                        'id' => $cs->subject->id,
                        'name' => $cs->subject->name,
                        'subjectType' => $cs->subject->subjectType ? [
                            'id' => $cs->subject->subjectType->id,
                            'name' => $cs->subject->subjectType->name,
                        ] : null,
                    ] : null,
                ];
            })
            ->toArray();
    }

    /**
     * Switch to a different class tab
     */
    public function setActiveTab($index)
    {
        if (!isset($this->classes[$index])) {
            return;
        }

        $this->activeTab = $index;
        $this->loadActiveTabData($this->classes[$index]['id']);
    }

    /**
     * Enable editing mode
     */
    public function startEditing()
    {
        $this->isEditing = true;
        $this->refreshData();
    }

    /**
     * Cancel editing
     */
    public function cancelEditing()
    {
        $this->isEditing = false;
        $this->refreshData();
    }

    private function refreshData()
    {
        $this->loadClasses();
        if (!empty($this->classes) && isset($this->classes[$this->activeTab])) {
            $classId = $this->classes[$this->activeTab]['id'];
            $this->loadActiveTabData($classId);
        }
    }

    /**
     * Save changes for all classes
     */
    public function saveChanges()
    {
        if (!isset($this->classes[$this->activeTab])) {
            session()->flash('error', 'No active class selected.');
            return;
        }

        $this->saveClassData($this->classes[$this->activeTab]['id']);
    }

    /**
     * Save changes for a specific class only
     */
    public function saveClassData($classId)
    {
        if (!$classId) {
            session()->flash('error', 'Invalid class selected.');
            return;
        }

        try {
            \Log::info('Saving class data', ['classId' => $classId, 'selectedMappings' => $this->selectedMappings]);

            foreach ($this->selectedMappings as $key => $data) {
                $parts = explode('_', $key);
                if (count($parts) < 2) {
                    continue;
                }

                $subjectId = $parts[0];
                $examDetailId = $parts[1];

                $isSelected = isset($data['checked']) && $data['checked'];

                \Log::info('Processing mapping', ['key' => $key, 'isSelected' => $isSelected, 'data' => $data]);

                if ($isSelected) {
                    $examDetail = Exam05Detail::find($examDetailId);
                    $subject = Subject::find($subjectId);
                    if ($examDetail && $subject) {
                        $fullMarks = !empty($data['full_marks']) ? (int)$data['full_marks'] : null;
                        $passMarks = !empty($data['pass_marks']) ? (int)$data['pass_marks'] : null;
                        $timeMinutes = !empty($data['time_in_minutes']) ? (int)$data['time_in_minutes'] : null;

                        Exam06ClassSubject::updateOrCreate(
                            [
                                'myclass_id' => $classId,
                                'subject_id' => $subjectId,
                                'exam_detail_id' => $examDetailId,
                            ],
                            [
                                'name' => $subject->name . ' - ' . $examDetail->name,
                                'description' => 'Mapping for ' . $subject->name,
                                'exam_name_id' => $examDetail->exam_name_id,
                                'exam_type_id' => $examDetail->exam_type_id,
                                'exam_part_id' => $examDetail->exam_part_id,
                                'full_marks' => $fullMarks,
                                'pass_marks' => $passMarks,
                                'time_in_minutes' => $timeMinutes,
                                'is_active' => true,
                                'user_id' => auth()->id(),
                            ]
                        );
                        \Log::info('Saved mapping', ['subjectId' => $subjectId, 'examDetailId' => $examDetailId]);
                    }
                } else {
                    Exam06ClassSubject::where('myclass_id', $classId)
                        ->where('subject_id', $subjectId)
                        ->where('exam_detail_id', $examDetailId)
                        ->delete();
                    \Log::info('Deleted mapping', ['subjectId' => $subjectId, 'examDetailId' => $examDetailId]);
                }
            }

            // Get class name for the message
            $className = Myclass::find($classId)->name ?? 'Unknown Class';

            session()->flash('message', "Class data saved successfully for: {$className}");
            $this->isEditing = false;

            // Refresh data to ensure consistency
            $this->loadActiveTabData($classId);
        } catch (\Exception $e) {
            \Log::error('Save failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            session()->flash('error', 'Failed to save class data: ' . $e->getMessage());
        }
    }

    /**
     * Render the component
     */
    public function render()
    {
        // Ensure classes are loaded
        if (empty($this->classes)) {
            $this->loadClasses();
        }

        // Ensure active tab data is loaded if classes exist
        if (!empty($this->classes) && isset($this->classes[$this->activeTab])) {
            $classId = $this->classes[$this->activeTab]['id'];

            // Reload if structure or subjects are missing (handles hydration issues)
            if (empty($this->examStructure) || empty($this->classSubjects)) {
                $this->loadActiveTabData($classId);
            }
        }

        return view('livewire.exam06-exam-myclass-subject-comp', [
            'classes' => $this->classes,
            'examStructure' => $this->examStructure,
            'classSubjects' => $this->classSubjects,
            'activeTab' => $this->activeTab,
            'isEditing' => $this->isEditing
        ]);
    }
}