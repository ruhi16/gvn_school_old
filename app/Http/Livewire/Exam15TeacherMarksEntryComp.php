<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Teacher;
use App\Models\Exam07AnsscrDist;
use App\Models\Myclass;
use App\Models\MyclassSection;
use App\Models\Exam01Name;
use App\Models\Exam02Type;
use App\Models\Exam03Part;
use App\Models\Subject;

class Exam15TeacherMarksEntryComp extends Component
{
    public $selectedTeacherId = null;
    public $teachers;
    public $answerScripts = [];
    
    // Properties for individual view
    public $showIndividualView = false;
    public $individualExamClassSubjectId = null;
    public $individualExamDetailId = null;
    public $individualMyclassSectionId = null;
    public $individualMyclassSubjectId = null;

    public function mount()
    {
        $this->loadTeachers();
    }

    public function loadTeachers()
    {
        $this->teachers = Teacher::where('id', '>', 5)
            ->with('user')
            ->orderBy('id')
            ->get();
    }

    public function updatedSelectedTeacherId($teacherId)
    {
        $this->loadAnswerScripts($teacherId);
    }

    public function loadAnswerScripts($teacherId)
    {
        if (!$teacherId) {
            $this->answerScripts = [];
            return;
        }

        $this->answerScripts = Exam07AnsscrDist::where('teacher_id', $teacherId)
            ->with([
                'myclassSection.myclass',
                'myclassSection.section',
                'examDetail.examName',
                'examDetail.examType',
                'examDetail.examPart',
                'examDetail.examMode',
                'examClassSubject.subject',
                'examClassSubject.examDetail'
            ])
            ->get()
            ->map(function ($item) {
                $examDetail = $item->examDetail;
                $examClassSubject = $item->examClassSubject;
                
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'myclass_section_id' => $item->myclass_section_id,
                    'exam_class_subject_id' => $item->exam_class_subject_id,
                    'exam_detail_id' => $item->exam_detail_id,
                    'teacher_id' => $item->teacher_id,
                    'order_index' => $item->order_index,
                    'is_optional' => $item->is_optional,
                    'session_id' => $item->session_id,
                    'school_id' => $item->school_id,
                    'user_id' => $item->user_id,
                    'approved_by' => $item->approved_by,
                    'is_active' => $item->is_active,
                    'is_finalized' => $item->is_finalized,
                    'status' => $item->status,
                    'remarks' => $item->remarks,
                    'marks_entry_url' => route('marksEntryOld', [
                        'exam_detail_id' => $item->exam_detail_id,
                        'myclass_section_id' => $item->myclass_section_id,
                        'myclass_subject_id' => $item->exam_class_subject_id
                    ]),
                    'exam_detail' => $examDetail ? [
                        'id' => $examDetail->id,
                        'exam_name_id' => $examDetail->exam_name_id,
                        'exam_type_id' => $examDetail->exam_type_id,
                        'exam_part_id' => $examDetail->exam_part_id,
                        'exam_mode_id' => $examDetail->exam_mode_id,
                        'examName' => $examDetail->examName ? ['id' => $examDetail->examName->id, 'name' => $examDetail->examName->name] : null,
                        'examType' => $examDetail->examType ? ['id' => $examDetail->examType->id, 'name' => $examDetail->examType->name] : null,
                        'examPart' => $examDetail->examPart ? ['id' => $examDetail->examPart->id, 'name' => $examDetail->examPart->name] : null,
                        'examMode' => $examDetail->examMode ? ['id' => $examDetail->examMode->id, 'name' => $examDetail->examMode->name] : null,
                    ] : null,
                    'myclassSection' => $item->myclassSection ? [
                        'id' => $item->myclassSection->id,
                        'myclass_id' => $item->myclassSection->myclass_id,
                        'section' => $item->myclassSection->section ? ['id' => $item->myclassSection->section->id, 'name' => $item->myclassSection->section->name] : null,
                        'myclass' => $item->myclassSection->myclass ? ['id' => $item->myclassSection->myclass->id, 'name' => $item->myclassSection->myclass->name] : null,
                    ] : null,
                    'examClassSubject' => $examClassSubject ? [
                        'id' => $examClassSubject->id,
                        'subject_id' => $examClassSubject->subject_id,
                        'exam_detail_id' => $examClassSubject->exam_detail_id,
                        'subject' => $examClassSubject->subject ? ['id' => $examClassSubject->subject->id, 'name' => $examClassSubject->subject->name] : null,
                    ] : null,
                ];
            })
            ->toArray();
    }

    // Method to handle opening individual view
    public function openIndividualView($examClassSubjectId, $examDetailId, $myclassSectionId, $myclassSubjectId)
    {
        $this->individualExamClassSubjectId = $examClassSubjectId;
        $this->individualExamDetailId = $examDetailId;
        $this->individualMyclassSectionId = $myclassSectionId;
        $this->individualMyclassSubjectId = $myclassSubjectId;
        $this->showIndividualView = true;
    }

    // Method to close individual view
    public function closeIndividualView()
    {
        $this->showIndividualView = false;
        $this->individualExamClassSubjectId = null;
        $this->individualExamDetailId = null;
        $this->individualMyclassSectionId = null;
        $this->individualMyclassSubjectId = null;
    }

    public function render()
    {
        return view('livewire.exam15-teacher-marks-entry-comp', [
            'teachers' => $this->teachers,
            'answerScripts' => $this->answerScripts,
            'showIndividualView' => $this->showIndividualView,
            'individualExamClassSubjectId' => $this->individualExamClassSubjectId,
            'individualExamDetailId' => $this->individualExamDetailId,
            'individualMyclassSectionId' => $this->individualMyclassSectionId,
            'individualMyclassSubjectId' => $this->individualMyclassSubjectId
        ]);
    }
}