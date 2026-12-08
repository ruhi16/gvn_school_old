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
    }

    public function assignRollNumbers()
    {
        $this->assigningRollNo = true;

        try {
            $studentsToAssign = $this->getUnassignedStudents();
            $count = 0;
            $selectedSession = $this->selectedSession;
            $schoolId = auth()->user()->school_id ?? 1;

            DB::transaction(function () use ($studentsToAssign, &$count, $selectedSession, $schoolId) {
                foreach ($studentsToAssign as $student) {
                    $lastRollNo = Studentcr::where('myclass_id', $student->stclass_id)
                        ->where('section_id', $student->stsection_id)
                        ->where('session_id', $selectedSession)
                        ->max('roll_no');

                    $nextRollNo = ($lastRollNo ?? 0) + 1;

                    Studentcr::create([
                        'studentdb_id' => $student->id,
                        'session_id' => $selectedSession,
                        'myclass_id' => $student->stclass_id,
                        'section_id' => $student->stsection_id,
                        'roll_no' => $nextRollNo,
                        'crstatus' => 'active',
                        'school_id' => $schoolId,
                    ]);

                    $count++;
                }
            });

            session()->flash('message', "Successfully assigned roll numbers to {$count} students.");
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