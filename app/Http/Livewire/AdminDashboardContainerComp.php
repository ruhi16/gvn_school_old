<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\School;
use App\Models\Session;
use App\Models\Myclass;
use App\Models\Section;
use App\Models\MyclassSection;
use App\Models\Subject;
use App\Models\SubjectType;
use App\Models\Teacher;
use App\Models\Studentdb;
use App\Models\Studentcr;
use App\Models\User;
use App\Models\Role;
use App\Models\Notice;
use App\Models\FeeParticular;
use App\Models\Exam01Name;
use App\Models\Exam02Type;
use App\Models\Exam03Part;
use App\Models\Exam04Mode;
use App\Models\Exam05Detail;
use App\Models\Exam06ClassSubject;
use App\Models\Exam07AnsscrDist;
use App\Models\Exam08Grade;
use App\Models\Exam09ScheduleRoom;
use App\Models\Exam10MarksEntry;
use App\Models\Exam11QuestionPaper;
use App\Models\SessionEvent;
use App\Models\SessionEventCategory;
use App\Models\SessionEventSchedule;
use App\Models\MyclassSubject;

class AdminDashboardContainerComp extends Component
{
    public $currentComponent = 'dashboard';
    public $sidebarOpen = true;
    public $expandedMenus = [];
    public $expandedSubMenus = [];
    public $menuItems = [];

    public function mount()
    {
        $this->currentComponent = 'dashboard';
        $this->expandedMenus = [];
        $this->buildMenuItems();
    }

    protected function buildMenuItems()
    {
        $this->menuItems = [
            [
                'name' => 'Dashboard',
                'component' => 'dashboard',
                'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                'submenu' => [],
                'model' => null,
            ],
            [
                'name' => 'User Management',
                'component' => 'users',
                'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
                'submenu' => [
                    ['name' => 'All Users', 'component' => 'users.all', 'model' => User::class],
                    ['name' => 'Roles & Permissions', 'component' => 'users.roles', 'model' => Role::class],
                ],
                'model' => User::class,
            ],
            [
                'name' => 'Basic Setup',
                'component' => 'basic',
                'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
                'submenu' => [
                    ['name' => 'Schools', 'component' => 'basic.school', 'model' => School::class],
                    ['name' => 'Sessions', 'component' => 'basic.session', 'model' => Session::class],
                    ['name' => 'Classes', 'component' => 'basic.class', 'model' => Myclass::class],
                    ['name' => 'Sections', 'component' => 'basic.section', 'model' => Section::class],
                    ['name' => 'Class-Sections', 'component' => 'basic.class_section', 'model' => MyclassSection::class],
                    ['name' => 'Subjects', 'component' => 'basic.subject', 'model' => Subject::class],
                    ['name' => 'Subject Types', 'component' => 'basic.subject_type', 'model' => SubjectType::class],
                    ['name' => 'Teachers', 'component' => 'basic.teacher', 'model' => Teacher::class],
                    ['name' => 'Class-Subjects', 'component' => 'basic.class_subject', 'model' => MyclassSubject::class],
                ],
                'model' => School::class,
            ],
            [
                'name' => 'Student Management',
                'component' => 'student',
                'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
                'submenu' => [
                    ['name' => 'Student DB', 'component' => 'student.students_db', 'model' => Studentdb::class],
                    ['name' => 'Student CR', 'component' => 'student.students_cr', 'model' => Studentcr::class],
                    ['name' => 'Fee Particulars', 'component' => 'student.fee_particulars', 'model' => FeeParticular::class],
                ],
                'model' => Studentdb::class,
            ],
            [
                'name' => 'Exam Settings',
                'component' => 'exam_settings',
                'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                'submenu' => [
                    ['name' => 'Exam Names', 'component' => 'exam.exam_name', 'model' => Exam01Name::class],
                    ['name' => 'Exam Types', 'component' => 'exam.exam_type', 'model' => Exam02Type::class],
                    ['name' => 'Exam Parts', 'component' => 'exam.exam_part', 'model' => Exam03Part::class],
                    ['name' => 'Exam Modes', 'component' => 'exam.exam_mode', 'model' => Exam04Mode::class],
                    ['name' => 'Exam Details', 'component' => 'exam.detail', 'model' => Exam05Detail::class],
                    ['name' => 'Class-Subjects', 'component' => 'exam.exam_class_subject', 'model' => Exam06ClassSubject::class],
                    ['name' => 'Answer Script Distribution', 'component' => 'exam.anscr_distribution', 'model' => Exam07AnsscrDist::class],
                    ['name' => 'Grades', 'component' => 'exam.grades', 'model' => Exam08Grade::class],
                    ['name' => 'Schedule Rooms', 'component' => 'exam.exam_schedule', 'model' => Exam09ScheduleRoom::class],
                    ['name' => 'Exam Settings', 'component' => 'exam.exam_settings', 'model' => null],
                ],
                'model' => Exam01Name::class,
            ],
            [
                'name' => 'Marks Entry',
                'component' => 'marks_entry',
                'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                'submenu' => [
                    ['name' => 'Marks Entry', 'component' => 'marks_entry.marks_entry', 'model' => Exam10MarksEntry::class],
                    ['name' => 'Mark Register', 'component' => 'marks_entry.mark_register', 'model' => null],
                    ['name' => 'Teacher Marks Entry', 'component' => 'marks_entry.teacher_marks_entry', 'model' => null],
                    ['name' => 'Student Mark Sheet', 'component' => 'marks_entry.student_mark_sheet', 'model' => null],
                    ['name' => 'Class Mark Sheet', 'component' => 'marks_entry.class_mark_sheet', 'model' => null],
                    ['name' => 'Class Rank', 'component' => 'marks_entry.class_rank', 'model' => null],
                    ['name' => 'Question Papers', 'component' => 'marks_entry.question_papers', 'model' => Exam11QuestionPaper::class],
                ],
                'model' => Exam10MarksEntry::class,
            ],
            [
                'name' => 'Events & Notices',
                'component' => 'events',
                'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                'submenu' => [
                    ['name' => 'Notices', 'component' => 'events.notices', 'model' => Notice::class],
                    ['name' => 'Event Categories', 'component' => 'events.categories', 'model' => SessionEventCategory::class],
                    ['name' => 'Events', 'component' => 'events.events', 'model' => SessionEvent::class],
                    ['name' => 'Event Schedules', 'component' => 'events.schedules', 'model' => SessionEventSchedule::class],
                ],
                'model' => Notice::class,
            ],
            [
                'name' => 'Migrations',
                'component' => 'migrations',
                'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15',
                'submenu' => $this->getMigrationMenuItems(),
                'model' => null,
            ],
        ];
    }

    protected function getMigrationMenuItems()
    {
        $migrations = [
            'Users & Roles' => [
                'create_users_table',
                'create_roles_table',
                'create_password_resets_table',
                'create_personal_access_tokens_table',
            ],
            'School & Session' => [
                'create_schools_table',
                'create_sessions_table',
                'add_code_column_to_schools_table',
            ],
            'Academic Structure' => [
                'create_myclasses_table',
                'create_sections_table',
                'create_myclass_sections_table',
                'create_subjects_table',
                'create_subject_types_table',
                'create_myclass_subjects_table',
                'create_subject_teacher_table',
            ],
            'Teachers & Students' => [
                'create_teachers_table',
                'create_studentdbs_table',
                'create_studentcrs_table',
                'create_fee_particulars_table',
            ],
            'Examination' => [
                'create_exam01_names_table',
                'create_exam02_types_table',
                'create_exam03_parts_table',
                'create_exam04_modes_table',
                'create_exam05_details_table',
                'create_exam06_class_subjects_table',
                'create_exam07_ansscr_dists_table',
                'create_exam08_grades_table',
                'create_exam09_schedule_rooms_table',
                'create_exam10_marks_entries_table',
                'create_exam11_question_papers_table',
            ],
            'Events & Notices' => [
                'create_notices_table',
                'create_session_event_categories_table',
                'create_session_events_table',
                'create_session_event_schedules_table',
            ],
            'System' => [
                'create_failed_jobs_table',
                'add_status_to_users_table',
                'add_myclass_section_id_to_exam05_details_table',
            ],
        ];

        $items = [];
        foreach ($migrations as $category => $migrationFiles) {
            $subItems = [];
            foreach ($migrationFiles as $migration) {
                $name = $this->formatMigrationName($migration);
                $subItems[] = [
                    'name' => $name,
                    'component' => 'migration.' . strtolower(str_replace(' ', '_', $name)),
                    'model' => null,
                ];
            }
            $items[] = [
                'name' => $category,
                'component' => 'migration.' . strtolower(str_replace(' ', '_', $category)),
                'icon' => '',
                'submenu' => $subItems,
                'model' => null,
            ];
        }
        return $items;
    }

    protected function formatMigrationName($migration)
    {
        $name = preg_replace('/^\d{4}_\d{2}_\d{2}_\d{6}_/', '', $migration);
        $name = str_replace('_', ' ', $name);
        $name = ucwords($name);
        $name = str_replace('Table', '', $name);
        return trim($name);
    }

    public function switchComponent($component)
    {
        $this->currentComponent = $component;
    }

    public function toggleMenu($index)
    {
        if (in_array($index, $this->expandedMenus)) {
            $this->expandedMenus = array_diff($this->expandedMenus, [$index]);
        } else {
            $this->expandedMenus[] = $index;
        }
    }

    public function toggleSidebar()
    {
        $this->sidebarOpen = !$this->sidebarOpen;
        if (!$this->sidebarOpen) {
            $this->expandedMenus = [];
            $this->expandedSubMenus = [];
        }
    }

    public function toggleSubMenu($menuIndex, $subIndex)
    {
        $key = $menuIndex . '.' . $subIndex;
        if (in_array($key, $this->expandedSubMenus)) {
            $this->expandedSubMenus = array_diff($this->expandedSubMenus, [$key]);
        } else {
            $this->expandedSubMenus[] = $key;
        }
    }

    public function render()
    {
        return view('livewire.admin-dashboard-container-comp');
    }
}