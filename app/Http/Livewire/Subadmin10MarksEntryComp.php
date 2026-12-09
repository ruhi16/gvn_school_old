<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Exam07AnsscrDist;
use Illuminate\Support\Facades\Auth;

class Subadmin10MarksEntryComp extends Component
{
    public $teacherId;

    public function mount($teacherId = null)
    {
        $this->teacherId = $teacherId ?? Auth::user()->teacher_id;
    }

    public function render()
    {
        $groupedDistributions = collect();

        if ($this->teacherId) {
            $distributions = Exam07AnsscrDist::where('teacher_id', $this->teacherId)
                ->with([
                    'examClassSubject.examDetail.examName',
                    'examClassSubject.examDetail.examType',
                    'examClassSubject.examDetail.examPart',
                    'examClassSubject.examDetail.examMode',
                    'examClassSubject.subject',
                    'examClassSubject.myclass',
                    'myclassSection.section',
                    'myclassSection.myclass'
                ])
                ->get()
                ->map(function ($item) {
                    $examDetail = $item->examDetail;
                    $examClassSubject = $item->examClassSubject;
                    $myclassSection = $item->myclassSection;
                    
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
                        'myclassSection' => $myclassSection ? [
                            'id' => $myclassSection->id,
                            'myclass_id' => $myclassSection->myclass_id,
                            'section' => $myclassSection->section ? ['id' => $myclassSection->section->id, 'name' => $myclassSection->section->name] : null,
                            'myclass' => $myclassSection->myclass ? ['id' => $myclassSection->myclass->id, 'name' => $myclassSection->myclass->name] : null,
                        ] : null,
                        'examClassSubject' => $examClassSubject ? [
                            'id' => $examClassSubject->id,
                            'subject_id' => $examClassSubject->subject_id,
                            'exam_detail_id' => $examClassSubject->exam_detail_id,
                            'subject' => $examClassSubject->subject ? ['id' => $examClassSubject->subject->id, 'name' => $examClassSubject->subject->name] : null,
                            'myclass' => $examClassSubject->myclass ? ['id' => $examClassSubject->myclass->id, 'name' => $examClassSubject->myclass->name] : null,
                            'examDetail' => $examClassSubject->examDetail ? [
                                'id' => $examClassSubject->examDetail->id,
                                'examName' => $examClassSubject->examDetail->examName ? ['id' => $examClassSubject->examDetail->examName->id, 'name' => $examClassSubject->examDetail->examName->name] : null,
                                'examType' => $examClassSubject->examDetail->examType ? ['id' => $examClassSubject->examDetail->examType->id, 'name' => $examClassSubject->examDetail->examType->name] : null,
                                'examPart' => $examClassSubject->examDetail->examPart ? ['id' => $examClassSubject->examDetail->examPart->id, 'name' => $examClassSubject->examDetail->examPart->name] : null,
                                'examMode' => $examClassSubject->examDetail->examMode ? ['id' => $examClassSubject->examDetail->examMode->id, 'name' => $examClassSubject->examDetail->examMode->name] : null,
                            ] : null,
                        ] : null,
                    ];
                });
            
            $groupedDistributions = $distributions
                ->sortBy(function ($item) {
                    return ($item['examClassSubject']['examDetail']['examName']['name'] ?? '') .
                        ($item['examClassSubject']['examDetail']['examPart']['name'] ?? '');
                })
                ->groupBy(function ($item) {
                    return $item['examClassSubject']['examDetail']['examType']['name'] ?? 'Unknown Type';
                });
        }

        return view('livewire.subadmin10-marks-entry-comp', [
            'groupedDistributions' => $groupedDistributions
        ]);
    }
}
