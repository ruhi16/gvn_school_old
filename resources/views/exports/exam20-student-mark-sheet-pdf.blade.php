<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Mark Sheet - {{ $student->studentdb->name ?? 'Student' }}</title>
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
        <div class="school-name">{{ $school->name ?? 'School Name' }}</div>
        <div>Student Mark Sheet</div>
    </div>
    
    <div class="student-info">
        <div>
            <label>Name:</label> {{ $student->studentdb->name ?? 'N/A' }}<br>
            <label>Roll No:</label> {{ $student->roll_no }}<br>
            <label>Class:</label> {{ $activeClass->name ?? 'N/A' }}<br>
            <label>Section:</label> {{ $student->section->name ?? 'N/A' }}
        </div>
        <div style="text-align: right;">
            <label>Admission No:</label> {{ $student->studentdb->admission_no ?? 'N/A' }}<br>
            <label>Session:</label> {{ $activeClass->session->name ?? 'N/A' }}<br>
            <label>Date:</label> {{ now()->format('d M Y') }}
        </div>
    </div>
    
    @php
        $summativeSubjects = $classSubjects->filter(function($ms){ return strtolower($ms->subject->subjectType->name ?? '') === 'summative'; });
        $formativeSubjects = $classSubjects->filter(function($ms){ return strtolower($ms->subject->subjectType->name ?? '') === 'formative'; });
    @endphp
    
    <table>
        <thead>
            <tr>
                <th rowspan="2">Exam</th>
                <th rowspan="2">Part</th>
                <th colspan="{{ $summativeSubjects->count() + 1 }}" class="summative-header">Summative</th>
                <th colspan="{{ $formativeSubjects->count() + 1 }}" class="formative-header">Formative</th>
            </tr>
            <tr>
                <th class="summative-header">Detail ID</th>
                @foreach($summativeSubjects as $ms)
                    <th class="summative-header">{{ $ms->subject->name ?? 'Sub' }}<br><small>FM: {{ $examClassSubjectMap[array_key_first($examClassSubjectMap)][$ms->subject_id]['full_marks'] ?? '-' }}</small></th>
                @endforeach
                <th class="formative-header">Detail ID</th>
                @foreach($formativeSubjects as $ms)
                    <th class="formative-header">{{ $ms->subject->name ?? 'Sub' }}<br><small>FM: {{ $examClassSubjectMap[array_key_first($examClassSubjectMap)][$ms->subject_id]['full_marks'] ?? '-' }}</small></th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($examDetailsGrouped as $examNameId => $examParts)
                @php 
                    $examName = $examParts[array_key_first($examParts)][0]->examName->name ?? 'Exam';
                    $isFirstExamRow = true;
                    $examRowCount = count($examParts);
                @endphp
                
                @foreach($examParts as $examPartId => $details)
                    @php 
                        $detail = $details[0]; 
                    @endphp
                    <tr>
                        @if($isFirstExamRow)
                            <td rowspan="{{ $examRowCount }}" class="exam-name">{{ $examName }}</td>
                            @php $isFirstExamRow = false; @endphp
                        @endif
                        
                        <td class="exam-part">{{ $detail->examPart->name ?? 'Part' }}</td>
                        
                        @php
                            $summDetail = collect($details)->first(function($d){ return ($d->exam_type_id ?? null) === 1; });
                        @endphp
                        <td class="summative">{{ $summDetail->id ?? '-' }}</td>
                        
                        @foreach($summativeSubjects as $ms)
                            @php
                                $subjectId = $ms->subject_id;
                                $expectedTypeId = 1;
                                $selectedDetail = collect($details)->first(function($d) use ($expectedTypeId, $subjectId, $examClassSubjectMap){
                                    return ($d->exam_type_id ?? null) === $expectedTypeId
                                        && isset($examClassSubjectMap[$d->id][$subjectId]);
                                });
                                $mapping = $selectedDetail ? ($examClassSubjectMap[$selectedDetail->id][$subjectId] ?? null) : null;
                                $markEntry = $mapping ? ($marksData[$mapping['id']] ?? null) : null;
                                $bgColor = $mapping ? 'summative' : 'na';
                            @endphp
                            
                            <td class="{{ $bgColor }}">
                                @if($mapping)
                                    @if(isset($markEntry['is_absent']) && $markEntry['is_absent'])
                                        <span class="absent">AB</span>
                                    @elseif(isset($markEntry['exam_marks']) && $markEntry['exam_marks'] !== null)
                                        {{ $markEntry['exam_marks'] }} / {{ $mapping['full_marks'] ?? '-' }}
                                    @else
                                        <span class="na">-</span>
                                    @endif
                                @else
                                    <span class="na">N/A</span>
                                @endif
                            </td>
                        @endforeach
                        
                        @php
                            $formDetail = collect($details)->first(function($d){ return ($d->exam_type_id ?? null) === 2; });
                        @endphp
                        <td class="formative">{{ $formDetail->id ?? '-' }}</td>
                        
                        @foreach($formativeSubjects as $ms)
                            @php
                                $subjectId = $ms->subject_id;
                                $expectedTypeId = 2;
                                $selectedDetail = collect($details)->first(function($d) use ($expectedTypeId, $subjectId, $examClassSubjectMap){
                                    return ($d->exam_type_id ?? null) === $expectedTypeId
                                        && isset($examClassSubjectMap[$d->id][$subjectId]);
                                });
                                $mapping = $selectedDetail ? ($examClassSubjectMap[$selectedDetail->id][$subjectId] ?? null) : null;
                                $markEntry = $mapping ? ($marksData[$mapping['id']] ?? null) : null;
                                $bgColor = $mapping ? 'formative' : 'na';
                            @endphp
                            <td class="{{ $bgColor }}">
                                @if($mapping)
                                    @if(isset($markEntry['is_absent']) && $markEntry['is_absent'])
                                        <span class="absent">AB</span>
                                    @elseif(isset($markEntry['exam_marks']) && $markEntry['exam_marks'] !== null)
                                        {{ $markEntry['exam_marks'] }} / {{ $mapping['full_marks'] ?? '-' }}
                                    @else
                                        <span class="na">-</span>
                                    @endif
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