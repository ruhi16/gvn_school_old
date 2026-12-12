<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Studentdb;
use App\Models\Studentcr;
use App\Models\Myclass;
use App\Models\Section;
use App\Models\Session;
use Illuminate\Support\Facades\DB;

class StudentCrComponent extends Component
{
    use WithPagination;

    public $selectedClass = '';
    public $selectedSection = '';
    public $selectedSession = '';
    public $searchTerm = '';
    public $perPage = 20;
    public $showAssignModal = false;
    public $assigningRollNo = false;
    public $startingRollNo = 1;
    public $showSingleAssignModal = false;
    public $singleAssignStudentId = null;
    public $singleAssignRollNo = 1;
    public $singleAssigningRollNo = false;

    protected $queryString = [
        'selectedClass' => ['except' => ''],
        'selectedSection' => ['except' => ''],
        'selectedSession' => ['except' => ''],
        'searchTerm' => ['except' => ''],
    ];

    public function mount()
    {
        $this->selectedSession = Session::latest()->first()->id ?? '';
    }

    public function updatedSelectedClass()
    {
        $this->selectedSection = '';
        $this->resetPage();
    }

    public function updatedSelectedSection()
    {
        $this->resetPage();
    }

    public function updatedSelectedSession()
    {
        $this->resetPage();
    }

    public function updatedSearchTerm()
    {
        $this->resetPage();
    }

    public function openAssignModal()
    {
        $this->showAssignModal = true;
    }

    public function closeAssignModal()
    {
        $this->showAssignModal = false;
        $this->startingRollNo = 1;
    }

    public function openSingleAssignModal($studentId)
    {
        $this->singleAssignStudentId = $studentId;
        $student = Studentdb::find($studentId);
        if ($student) {
            $lastRollNo = Studentcr::where('myclass_id', $student->stclass_id)
                ->where('section_id', $student->stsection_id)
                ->where('session_id', $this->selectedSession)
                ->max('roll_no');
            $this->singleAssignRollNo = ($lastRollNo ?? 0) + 1;
        }
        $this->showSingleAssignModal = true;
    }

    public function closeSingleAssignModal()
    {
        $this->showSingleAssignModal = false;
        $this->singleAssignStudentId = null;
        $this->singleAssignRollNo = 1;
        $this->singleAssigningRollNo = false;
    }

    public function assignSingleRollNo()
    {
        $this->singleAssigningRollNo = true;

        try {
            $student = Studentdb::findOrFail($this->singleAssignStudentId);
            $selectedSession = $this->selectedSession;
            $schoolId = auth()->user()->school_id ?? 1;
            $requestedRollNo = (int) $this->singleAssignRollNo;

            // Check if roll number already exists for this class/section/session
            $exists = Studentcr::where('myclass_id', $student->stclass_id)
                ->where('section_id', $student->stsection_id)
                ->where('session_id', $selectedSession)
                ->where('roll_no', $requestedRollNo)
                ->exists();

            if ($exists) {
                session()->flash('error', "Roll number {$requestedRollNo} already exists for this class/section/session.");
                $this->singleAssigningRollNo = false;
                return;
            }

            // Check if student already has a roll number for this session
            $existingCr = Studentcr::where('studentdb_id', $student->id)
                ->where('session_id', $selectedSession)
                ->first();

            if ($existingCr) {
                $existingCr->update([
                    'myclass_id' => $student->stclass_id,
                    'section_id' => $student->stsection_id,
                    'roll_no' => $requestedRollNo,
                ]);
                session()->flash('message', "Roll number updated to {$requestedRollNo} for {$student->name} ({$student->studentid}).");
            } else {
                Studentcr::create([
                    'studentdb_id' => $student->id,
                    'session_id' => $selectedSession,
                    'myclass_id' => $student->stclass_id,
                    'section_id' => $student->stsection_id,
                    'roll_no' => $requestedRollNo,
                    'crstatus' => 'active',
                    'school_id' => $schoolId,
                ]);
                session()->flash('message', "Roll number {$requestedRollNo} assigned to {$student->name} ({$student->studentid}).");
            }

            $this->closeSingleAssignModal();
        } catch (\Exception $e) {
            session()->flash('error', 'Error assigning roll number: ' . $e->getMessage());
        } finally {
            $this->singleAssigningRollNo = false;
        }
    }

    public function assignRollNumbers()
    {
        $this->assigningRollNo = true;

        try {
            $studentsToAssign = $this->getUnassignedStudents();
            $count = 0;
            $selectedSession = $this->selectedSession;
            $schoolId = auth()->user()->school_id ?? 1;
            $startRollNo = (int) $this->startingRollNo;

            DB::transaction(function () use ($studentsToAssign, &$count, $selectedSession, $schoolId, $startRollNo) {
                $currentRollNo = $startRollNo;
                foreach ($studentsToAssign as $student) {
                    $lastRollNo = Studentcr::where('myclass_id', $student->stclass_id)
                        ->where('section_id', $student->stsection_id)
                        ->where('session_id', $selectedSession)
                        ->max('roll_no');

                    $nextRollNo = max(($lastRollNo ?? 0) + 1, $currentRollNo);

                    Studentcr::create([
                        'studentdb_id' => $student->id,
                        'session_id' => $selectedSession,
                        'myclass_id' => $student->stclass_id,
                        'section_id' => $student->stsection_id,
                        'roll_no' => $nextRollNo,
                        'crstatus' => 'active',
                        'school_id' => $schoolId,
                    ]);

                    $currentRollNo = $nextRollNo + 1;
                    $count++;
                }
            });

            session()->flash('message', "Successfully assigned roll numbers to {$count} students starting from {$startRollNo}.");
            $this->closeAssignModal();
        } catch (\Exception $e) {
            session()->flash('error', 'Error assigning roll numbers: ' . $e->getMessage());
        } finally {
            $this->assigningRollNo = false;
        }
    }

    private function getUnassignedStudents()
    {
        $query = Studentdb::whereDoesntHave('studentcrs', function ($q) {
            $q->where('session_id', $this->selectedSession);
        });

        if ($this->selectedClass) {
            $query->where('stclass_id', $this->selectedClass);
        }

        if ($this->selectedSection) {
            $query->where('stsection_id', $this->selectedSection);
        }

        if ($this->searchTerm) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('studentid', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('fname', 'like', '%' . $this->searchTerm . '%');
            });
        }

        return $query->with(['myclass', 'sections'])->get();
    }

    private function getAssignedStudents()
    {
        $query = Studentcr::with(['studentdb', 'myclass', 'section'])
            ->where('session_id', $this->selectedSession);

        if ($this->selectedClass) {
            $query->where('myclass_id', $this->selectedClass);
        }

        if ($this->selectedSection) {
            $query->where('section_id', $this->selectedSection);
        }

        if ($this->searchTerm) {
            $query->whereHas('studentdb', function ($q) {
                $q->where('name', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('studentid', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('fname', 'like', '%' . $this->searchTerm . '%');
            });
        }

        return $query->orderBy('myclass_id')->orderBy('roll_no')->paginate($this->perPage);
    }

    public function render()
    {
        $unassignedStudents = $this->getUnassignedStudents();
        $assignedStudents = $this->getAssignedStudents();
        $classes = Myclass::orderBy('order_index')->get();
        $sections = Section::orderBy('order_index')->get();
        $sessions = Session::orderBy('id', 'desc')->get();

        return view('livewire.student-cr-component', [
            'unassignedStudents' => $unassignedStudents,
            'assignedStudents' => $assignedStudents,
            'classes' => $classes,
            'sections' => $sections,
            'sessions' => $sessions,
        ]);
    }
}