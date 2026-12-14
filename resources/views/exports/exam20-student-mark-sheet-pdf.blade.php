<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Mark Sheet - {{ isset($student->studentdb->name) ? $student->studentdb->name : 'Student' }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 15px; }
        th, td { border: 1px solid #ccc; padding: 4px; text-align: center; }
        th { background-color: #f0f0f0; font-weight: bold; }
        .header { text-align: center; margin-bottom: 20px; }
        .school-name { font-size: 16px; font-weight: bold; margin-bottom: 5px; }
        .student-info { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 11px; }
        .student-info div { width: 48%; }
        .student-info label { font-weight: bold; }
        .summative { background-color: #e8f0fe; }
        .formative { background-color: #fff3e0; }
        .summative-header { background-color: #d0e0f8; }
        .formative-header { background-color: #ffe0b2; }
        .exam-name { background-color: #f5f5f5; font-weight: bold; }
        .exam-part { background-color: #fafafa; }
        .absent { color: red; font-weight: bold; }
        .na { color: #999; font-size: 9px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="school-name">{{ isset($school->name) ? $school->name : 'School Name' }}</div>
        <div>Student Mark Sheet xx</div>
    </div>
    
    <div class="student-info">
        <div>
            <label>Name:</label> {{ isset($student->studentdb->name) ? $student->studentdb->name : 'N/A' }}<br>
            <label>Roll No:</label> {{ $student->roll_no }}<br>
            <label>Class:</label> {{ isset($activeClass->name) ? $activeClass->name : 'N/A' }}<br>
            <label>Section:</label> {{ isset($student->section->name) ? $student->section->name : 'N/A' }}
        </div>
        <div style="text-align: right;">
            <label>Admission No:</label> {{ isset($student->studentdb->admission_no) ? $student->studentdb->admission_no : 'N/A' }}<br>
            <label>Session:</label> {{ isset($activeClass->session->name) ? $activeClass->session->name : 'N/A' }}<br>
            <label>Date:</label> {{ now()->format('d M Y') }}
        </div>
    </div>
    
    @php
        $summativeSubjects = $classSubjects->filter(function($ms){ return strtolower(isset($ms->subject->subjectType->name) ? $ms->subject->subjectType->name : '') === 'summative'; });
        $formativeSubjects = $classSubjects->filter(function($ms){ return strtolower(isset($ms->subject->subjectType->name) ? $ms->subject->subjectType->name : '') === 'formative'; });
        $sectionId = isset($studentSectionId) ? $studentSectionId : 0;
    @endphp
    
    <table>
        <thead>
            <tr>
                <th rowspan="2">Exam</th>
                <th rowspan="2">Part</th>
                <th colspan="{{ $summativeSubjects->count() }}" class="summative-header">Summative</th>
                <th colspan="{{ $formativeSubjects->count() }}" class="formative-header">Formative</th>
            </tr>
            <tr>
                @foreach($summativeSubjects as $ms)
                    @php
                        $sectionMap = isset($examClassSubjectMap[$sectionId]) ? $examClassSubjectMap[$sectionId] : [];
                        $firstExamDetailId = !empty($sectionMap) ? array_key_first($sectionMap) : null;
                        $fm = $firstExamDetailId && isset($sectionMap[$firstExamDetailId][$ms->subject_id]) 
                            ? $sectionMap[$firstExamDetailId][$ms->subject_id]['full_marks'] 
                            : '-';
                    @endphp
                    <th class="summative-header">{{ isset($ms->subject->name) ? $ms->subject->name : 'Sub' }}<br><small>FM: {{ $fm }}</small></th>
                @endforeach
                @foreach($formativeSubjects as $ms)
                    @php
                        $sectionMap = isset($examClassSubjectMap[$sectionId]) ? $examClassSubjectMap[$sectionId] : [];
                        $firstExamDetailId = !empty($sectionMap) ? array_key_first($sectionMap) : null;
                        $fm = $firstExamDetailId && isset($sectionMap[$firstExamDetailId][$ms->subject_id]) 
                            ? $sectionMap[$firstExamDetailId][$ms->subject_id]['full_marks'] 
                            : '-';
                    @endphp
                    <th class="formative-header">{{ isset($ms->subject->name) ? $ms->subject->name : 'Sub' }}<br><small>FM: {{ $fm }}</small></th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($examDetailsGrouped as $examNameId => $examParts)
                @php 
                    $firstPartKey = array_key_first($examParts);
                    $firstDetail = $firstPartKey && isset($examParts[$firstPartKey][0]) ? $examParts[$firstPartKey][0] : null;
                    $examName = $firstDetail ? (isset($firstDetail->examName->name) ? $firstDetail->examName->name : 'Exam') : 'Exam';
                    $isFirstExamRow = true;
                    $examRowCount = count($examParts);
                @endphp
                
                @foreach($examParts as $examPartId => $details)
                    @php 
                        $detail = isset($details[0]) ? $details[0] : null; 
                    @endphp
                    <tr>
                        @if($isFirstExamRow)
                            <td rowspan="{{ $examRowCount }}" class="exam-name">{{ $examName }}</td>
                            @php $isFirstExamRow = false; @endphp
                        @endif
                        
                        <td class="exam-part">{{ $detail ? (isset($detail->examPart->name) ? $detail->examPart->name : 'Part') : 'Part' }}</td>
                        
                        @php
                            $summDetail = collect($details)->first(function($d){ return isset($d->exam_type_id) && $d->exam_type_id === 1; });
                        @endphp
                        
                        @foreach($summativeSubjects as $ms)
                            @php
                                $subjectId = $ms->subject_id;
                                $expectedTypeId = 1;
                                $sectionMap = isset($examClassSubjectMap[$sectionId]) ? $examClassSubjectMap[$sectionId] : [];
                                
                                // Primary: section-specific lookup
                                $selectedDetail = collect($details)->first(function($d) use ($expectedTypeId, $subjectId, $sectionMap){
                                    return isset($d->exam_type_id) && $d->exam_type_id === $expectedTypeId
                                        && isset($sectionMap[$d->id][$subjectId]);
                                });
                                $mapping = $selectedDetail ? (isset($sectionMap[$selectedDetail->id][$subjectId]) ? $sectionMap[$selectedDetail->id][$subjectId] : null) : null;
                                $markEntry = $mapping ? (isset($marksData[$mapping['id']]) ? $marksData[$mapping['id']] : null) : null;
                                
                                // FALLBACK 1: if primary found mapping but no marks, try fallback
                                if (!$markEntry && $selectedDetail) {
                                    $fallbackKey = $selectedDetail->id . '_' . $subjectId;
                                    $markEntry = isset($marksByDetailSubject[$fallbackKey]) ? $marksByDetailSubject[$fallbackKey] : null;
                                }
                                
                                // FALLBACK 2: if no section-specific mapping found, find ANY detail of correct type and use its exam_detail_id
                                if (!$markEntry) {
                                    $anyDetail = collect($details)->first(function($d) use ($expectedTypeId) {
                                        return isset($d->exam_type_id) && $d->exam_type_id === $expectedTypeId;
                                    });
                                    if ($anyDetail) {
                                        $fallbackKey = $anyDetail->id . '_' . $subjectId;
                                        $markEntry = isset($marksByDetailSubject[$fallbackKey]) ? $marksByDetailSubject[$fallbackKey] : null;
                                    }
                                }
                                
                                $bgColor = ($mapping || $markEntry) ? 'summative' : 'na';
                            @endphp
                            
                            <td class="{{ $bgColor }}">
                                @if($markEntry)
                                    @if(isset($markEntry['is_absent']) && $markEntry['is_absent'])
                                        <span class="absent">AB</span>
                                    @elseif(isset($markEntry['exam_marks']) && $markEntry['exam_marks'] !== null)
                                        {{ $markEntry['exam_marks'] }} / {{ isset($mapping['full_marks']) ? $mapping['full_marks'] : '-' }}
                                        @if(isset($markEntry['grade_id']) && $markEntry['grade_id'])
                                            @php $grade = \App\Models\Exam08Grade::find($markEntry['grade_id']); @endphp
                                            <br><small>{{ isset($grade->grade) ? $grade->grade : '' }}</small>
                                        @endif
                                    @else
                                        <span class="na">-</span>
                                    @endif
                                @elseif($mapping)
                                    <span class="na">-</span>
                                @else
                                    <span class="na">N/A</span>
                                @endif
                            </td>
                        @endforeach
                        
                        @php
                            $formDetail = collect($details)->first(function($d){ return isset($d->exam_type_id) && $d->exam_type_id === 2; });
                        @endphp
                        
                        @foreach($formativeSubjects as $ms)
                            @php
                                $subjectId = $ms->subject_id;
                                $expectedTypeId = 2;
                                $sectionMap = isset($examClassSubjectMap[$sectionId]) ? $examClassSubjectMap[$sectionId] : [];
                                
                                // Primary: section-specific lookup
                                $selectedDetail = collect($details)->first(function($d) use ($expectedTypeId, $subjectId, $sectionMap){
                                    return isset($d->exam_type_id) && $d->exam_type_id === $expectedTypeId
                                        && isset($sectionMap[$d->id][$subjectId]);
                                });
                                $mapping = $selectedDetail ? (isset($sectionMap[$selectedDetail->id][$subjectId]) ? $sectionMap[$selectedDetail->id][$subjectId] : null) : null;
                                $markEntry = $mapping ? (isset($marksData[$mapping['id']]) ? $marksData[$mapping['id']] : null) : null;
                                
                                // FALLBACK 1: if primary found mapping but no marks, try fallback
                                if (!$markEntry && $selectedDetail) {
                                    $fallbackKey = $selectedDetail->id . '_' . $subjectId;
                                    $markEntry = isset($marksByDetailSubject[$fallbackKey]) ? $marksByDetailSubject[$fallbackKey] : null;
                                }
                                
                                // FALLBACK 2: if no section-specific mapping found, find ANY detail of correct type and use its exam_detail_id
                                if (!$markEntry) {
                                    $anyDetail = collect($details)->first(function($d) use ($expectedTypeId) {
                                        return isset($d->exam_type_id) && $d->exam_type_id === $expectedTypeId;
                                    });
                                    if ($anyDetail) {
                                        $fallbackKey = $anyDetail->id . '_' . $subjectId;
                                        $markEntry = isset($marksByDetailSubject[$fallbackKey]) ? $marksByDetailSubject[$fallbackKey] : null;
                                    }
                                }
                                
                                $bgColor = ($mapping || $markEntry) ? 'formative' : 'na';
                            @endphp
                            <td class="{{ $bgColor }}">
                                @if($markEntry)
                                    @if(isset($markEntry['is_absent']) && $markEntry['is_absent'])
                                        <span class="absent">AB</span>
                                    @elseif(isset($markEntry['exam_marks']) && $markEntry['exam_marks'] !== null)
                                        {{ $markEntry['exam_marks'] }} / {{ isset($mapping['full_marks']) ? $mapping['full_marks'] : '-' }}
                                        @if(isset($markEntry['grade_id']) && $markEntry['grade_id'])
                                            @php $grade = \App\Models\Exam08Grade::find($markEntry['grade_id']); @endphp
                                            <br><small>{{ isset($grade->grade) ? $grade->grade : '' }}</small>
                                        @endif
                                    @else
                                        <span class="na">-</span>
                                    @endif
                                @elseif($mapping)
                                    <span class="na">-</span>
                                @else
                                    <span class="na">N/A</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
    
    <div style="margin-top: 30px;">
        <p><strong>Signature:</strong> _________________________</p>
        <p><strong>Date:</strong> _________________________</p>
    </div>
</body>
</html>