<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exam Marks Register - {{ $activeClass->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 8px; margin: 10px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 2px; text-align: center; }
        th { background-color: #f0f0f0; font-weight: bold; }
        .section-header { background-color: #e0e0e0; font-weight: bold; text-align: left; padding: 4px; }
        .student-name { text-align: left; font-weight: bold; }
        .summative { background-color: #e8f0fe; }
        .formative { background-color: #fff3e0; }
        .summative-header { background-color: #d0e0f8; }
        .formative-header { background-color: #ffe0b2; }
        .exam-name { background-color: #f5f5f5; font-weight: bold; }
        .exam-part { background-color: #fafafa; }
        .absent { color: red; font-weight: bold; }
        .na { color: #999; font-size: 7px; }
        .total { font-weight: bold; }
    </style>
</head>
<body>
    <h2 style="text-align: center; margin-bottom: 5px;">Exam Marks Register</h2>
    <h3 style="text-align: center; margin-bottom: 10px;">{{ $activeClass->name }}</h3>
    
    @if($sections->count() > 0)
        @foreach($sections as $section)
            @php
                $sectionStudents = $students->where('section_id', $section->section_id);
                if ($sectionStudents->isEmpty()) continue;
                
                $totalExamRows = 0;
                foreach($examDetailsGrouped as $examNameId => $examParts) {
                    $totalExamRows += count($examParts);
                }
                
                $summativeSubjects = $classSubjects->filter(function($ms){ return strtolower($ms->subject->subjectType->name ?? '') === 'summative'; });
                $formativeSubjects = $classSubjects->filter(function($ms){ return strtolower($ms->subject->subjectType->name ?? '') === 'formative'; });
            @endphp

            <div class="section-header">Section: {{ $section->section->name ?? 'N/A' }}</div>
            
            <table>
                <thead>
                    <tr>
                        <th class="student-name" rowspan="2">Student</th>
                        <th rowspan="2">Exam</th>
                        <th rowspan="2">Part</th>
                        <th colspan="{{ $summativeSubjects->count() + 1 }}" class="summative-header">Summative</th>
                        <th colspan="{{ $formativeSubjects->count() + 1 }}" class="formative-header">Formative</th>
                    </tr>
                    <tr>
                        <th class="summative-header">Detail ID</th>
                        @foreach($summativeSubjects as $ms)
                            <th class="summative-header">{{ $ms->subject->name ?? 'Sub' }}</th>
                        @endforeach
                        <th class="formative-header">Detail ID</th>
                        @foreach($formativeSubjects as $ms)
                            <th class="formative-header">{{ $ms->subject->name ?? 'Sub' }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($sectionStudents as $student)
                        @php $isFirstStudentRow = true; @endphp
                        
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
                                    <!-- Student Column -->
                                    @if($isFirstStudentRow)
                                        <td rowspan="{{ $totalExamRows }}" class="student-name">
                                            {{ $student->studentdb->name ?? 'N/A' }}<br>
                                            <span style="font-weight: normal;">Roll: {{ $student->roll_no }}</span>
                                        </td>
                                        @php $isFirstStudentRow = false; @endphp
                                    @endif
                                    
                                    <!-- Exam Name Column -->
                                    @if($isFirstExamRow)
                                        <td rowspan="{{ $examRowCount }}" class="exam-name">{{ $examName }}</td>
                                        @php $isFirstExamRow = false; @endphp
                                    @endif
                                    
                                    <!-- Exam Part Column -->
                                    <td class="exam-part">{{ $detail->examPart->name ?? 'Part' }}</td>
                                    
                                    @php
                                        $summDetail = collect($details)->first(function($d){ return ($d->exam_type_id ?? null) === 1; });
                                        $summMarksSum = null;
                                        if ($summDetail) {
                                            $ecsMap = $examClassSubjectMap[$summDetail->id] ?? [];
                                            $total = 0;
                                            $hasAny = false;
                                            foreach ($ecsMap as $subId => $map) {
                                                $key = $student->id . '_' . $map['id'];
                                                $entry = $marksData[$key] ?? null;
                                                if ($entry && !($entry['is_absent'] ?? false) && isset($entry['exam_marks'])) {
                                                    $total += $entry['exam_marks'];
                                                    $hasAny = true;
                                                }
                                            }
                                            $summMarksSum = $hasAny ? $total : null;
                                        }
                                    @endphp
                                    <td class="summative">{{ $summDetail->id ?? '-' }}<br><span style="font-size: 7px;">{{ $summMarksSum !== null ? $summMarksSum : '-' }}</span></td>
                                    
                                    <!-- Summative Marks -->
                                    @foreach($summativeSubjects as $ms)
                                        @php
                                            $subjectId = $ms->subject_id;
                                            $expectedTypeId = 1;
                                            $selectedDetail = collect($details)->first(function($d) use ($expectedTypeId, $subjectId, $examClassSubjectMap){
                                                return ($d->exam_type_id ?? null) === $expectedTypeId
                                                    && isset($examClassSubjectMap[$d->id][$subjectId]);
                                            });
                                            $mapping = $selectedDetail ? ($examClassSubjectMap[$selectedDetail->id][$subjectId] ?? null) : null;
                                            $key = $mapping ? ($student->id . '_' . $mapping['id']) : null;
                                            $markEntry = $key ? ($marksData[$key] ?? null) : null;
                                            $bgColor = $mapping ? 'summative' : 'na';
                                        @endphp
                                        
                                        <td class="{{ $bgColor }}">
                                            @if($mapping)
                                                @if(isset($markEntry['is_absent']) && $markEntry['is_absent'])
                                                    <span class="absent">AB</span>
                                                @elseif(isset($markEntry['exam_marks']) && $markEntry['exam_marks'] !== null)
                                                    {{ $markEntry['exam_marks'] }}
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
                                    
                                    <!-- Formative Marks -->
                                    @foreach($formativeSubjects as $ms)
                                        @php
                                            $subjectId = $ms->subject_id;
                                            $expectedTypeId = 2;
                                            $selectedDetail = collect($details)->first(function($d) use ($expectedTypeId, $subjectId, $examClassSubjectMap){
                                                return ($d->exam_type_id ?? null) === $expectedTypeId
                                                    && isset($examClassSubjectMap[$d->id][$subjectId]);
                                            });
                                            $mapping = $selectedDetail ? ($examClassSubjectMap[$selectedDetail->id][$subjectId] ?? null) : null;
                                            $key = $mapping ? ($student->id . '_' . $mapping['id']) : null;
                                            $markEntry = $key ? ($marksData[$key] ?? null) : null;
                                            $bgColor = $mapping ? 'formative' : 'na';
                                        @endphp
                                        <td class="{{ $bgColor }}">
                                            @if($mapping)
                                                @if(isset($markEntry['is_absent']) && $markEntry['is_absent'])
                                                    <span class="absent">AB</span>
                                                @elseif(isset($markEntry['exam_marks']) && $markEntry['exam_marks'] !== null)
                                                    {{ $markEntry['exam_marks'] }}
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
                    @endforeach
                </tbody>
            </table>
            
            <br>
        @endforeach
    @else
        <p style="text-align: center;">No sections found for this class.</p>
    @endif
</body>
</html>