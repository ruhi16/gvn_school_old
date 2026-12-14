<div class="container mx-auto px-4 py-6">
    <div class="mb-4">
        <h1 class="text-xl font-semibold text-gray-800">Student Mark Sheet</h1>
        <p class="text-gray-600 mt-1 text-xs">Compact view of marks with grades</p>
    </div>

    <!-- Debug info -->
    <div class="mb-4 p-2 bg-gray-100 text-xs text-gray-700">
        Debug: activeTab={{ $activeTab }}, classes count={{ $classes->count() }}, sections count={{ $sections->count() }}, students count={{ $students->count() }}, selectedSection={{ $selectedSectionId }}, selectedStudent={{ $selectedStudentId }}, marksMap count={{ count($marksMap) }}, ecsMap keys={{ $examClassSubjectMap ? implode(',', array_keys($examClassSubjectMap)) : 'empty' }}
    </div>

    <div class="mb-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <nav class="flex space-x-8" aria-label="Tabs">
                @foreach($classes as $index => $class)
                    <button
                        wire:click="setActiveTab({{ $index }})"
                        class="py-4 px-1 border-b-2 font-medium text-sm @if($activeTab === $index) border-blue-500 text-blue-600 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif"
                    >
                        {{ $class->name }}
                    </button>
                @endforeach
            </nav>
            <button 
                wire:click="$refresh"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
                Refresh
            </button>
        </div>
    </div>

    @php
        $classesArray = $classes->values()->all();
        $hasActiveClass = isset($classesArray[$activeTab]);
        $activeClass = $hasActiveClass ? $classesArray[$activeTab] : null;
    @endphp

        @if($hasActiveClass && $activeClass)
        @php
            $classSections = $this->getClassSections($activeClass->id);
            $examDetailsGrouped = $this->getExamDetailsForClass($activeClass->id);
            $groupedClassSubjects = $this->getClassSubjectsGroupedByType($activeClass->id);
            $summativeType = $subjectTypes->firstWhere('name', 'Summative');
            $formativeType = $subjectTypes->firstWhere('name', 'Formative');
            $summativeExamType = $examTypes->firstWhere('name', 'Summative');
            // Use selected section, or student's myclass_section_id, or fallback to 0
            $sectionId = $selectedSectionId;
            if (!$sectionId && $selectedStudentId) {
                $stu = $students->firstWhere('id', $selectedStudentId);
                $sectionId = $stu->myclass_section_id ?? 0;
            }
            $sectionId = $sectionId ?? 0;
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
            <div class="bg-white rounded border p-3">
                <h3 class="text-sm font-semibold text-gray-800 mb-2">School</h3>
                <div class="text-xs text-gray-700 space-y-1">
                    <div><span class="font-medium">Name:</span> {{ $school->name ?? 'N/A' }}</div>
                    <div><span class="font-medium">Address:</span> {{ $school->address ?? 'N/A' }}</div>
                    <div><span class="font-medium">Phone:</span> {{ $school->phone ?? 'N/A' }}</div>
                </div>
            </div>
            <div class="bg-white rounded border p-3">
                <h3 class="text-sm font-semibold text-gray-800 mb-2">Session</h3>
                <div class="text-xs text-gray-700 space-y-1">
                    <div><span class="font-medium">Name:</span> {{ $session->name ?? 'N/A' }}</div>
                    <div><span class="font-medium">Year:</span> {{ $session->year ?? 'N/A' }}</div>
                    <div><span class="font-medium">Status:</span> {{ $session->status ?? 'N/A' }}</div>
                </div>
            </div>
            <div class="bg-white rounded border p-3">
                <h3 class="text-sm font-semibold text-gray-800 mb-2">Student Selection</h3>
                <div class="space-y-2">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Section</label>
                        <select 
                            wire:model="selectedSectionId"
                            wire:change="setSelectedSection($event.target.value)"
                            class="w-full px-2 py-1 text-xs border border-gray-300 rounded-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        >
                            <option value="">-- Select Section --</option>
                            @foreach($classSections as $sec)
                                <option value="{{ $sec->id }}">{{ $sec->section ? $sec->section->name : 'N/A' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Student</label>
                        <select 
                            wire:model="selectedStudentId"
                            wire:change="setSelectedStudent($event.target.value)"
                            class="w-full px-2 py-1 text-xs border border-gray-300 rounded-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        >
                            <option value="">-- Select Student --</option>
                            @foreach($students as $stu)
                                <option value="{{ $stu->id }}">{{ $stu->studentdb ? $stu->studentdb->name : 'N/A' }} (Roll: {{ $stu->roll_no ?? 'N/A' }})</option>
                            @endforeach
                        </select>
                    </div>
                    @if($selectedStudentId)
                        @php
                            $curStudent = $students->firstWhere('id', $selectedStudentId);
                        @endphp
                        <div class="text-xs text-gray-700 space-y-1">
                            <div><span class="font-medium">Name:</span> {{ $curStudent->studentdb ? $curStudent->studentdb->name : 'N/A' }}</div>
                            <div><span class="font-medium">Roll:</span> {{ $curStudent->roll_no ?? 'N/A' }}</div>
                            <div><span class="font-medium">Class:</span> {{ $curStudent->myclass ? $curStudent->myclass->name : $activeClass->name }}</div>
                            <div><span class="font-medium">Section:</span> {{ $curStudent->section->name ?? (($sec = $classSections->firstWhere('id', $selectedSectionId)) && $sec->section ? $sec->section->name : 'N/A') }}</div>
                        </div>
                    @endif
                </div>
                <div class="mt-3">
                    @if($selectedStudentId)
                        <a href="{{ route('exam.exam20-student-mark-sheet-pdf', ['studentId' => $selectedStudentId]) }}" target="_blank"
                           class="inline-block px-3 py-1.5 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-xs">
                            Download PDF
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Summative Table -->
        @if($summativeType && ($groupedClassSubjects[$summativeType->id ?? ''] ?? collect())->count() > 0)
            @php
                $summativeSubjects = $groupedClassSubjects[$summativeType->id ?? ''] ?? collect();
                $examDetailsByType = $this->getExamDetailsBySubjectType($activeClass->id, $summativeType->id ?? 0);
                
                $examStructure = [];
                foreach($examDetailsByType as $examNameId => $detailsByType) {
                    $examName = $examNames->firstWhere('id', $examNameId);
                    foreach($detailsByType->groupBy('exam_type_id') as $examTypeId => $typeDetails) {
                        $examType = $examTypes->firstWhere('id', $examTypeId);
                        if($examType && strtolower($examType->name) === 'summative') {
                            foreach($typeDetails->groupBy('exam_part_id') as $examPartId => $partDetails) {
                                $examStructure[$examNameId][$examPartId] = $partDetails->first();
                            }
                        }
                    }
                }

                $examNameColspans = [];
                foreach($examStructure as $examNameId => $parts) {
                    $examNameColspans[$examNameId] = count($parts);
                }
            @endphp

            <div class="bg-white rounded border overflow-hidden mb-6">
                <div class="bg-gray-50 px-4 py-2 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-sm font-medium text-gray-900">Summative Subjects</h3>
                    <div class="text-xs text-gray-500">Class: {{ $activeClass->name }}</div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left font-medium text-gray-600 uppercase tracking-wider sticky left-0 bg-gray-50 z-10" rowspan="3">Subject</th>
                                @foreach($examNameColspans as $examNameId => $colspan)
                                    @php $examName = $examNames->firstWhere('id', $examNameId); @endphp
                                    <th colspan="{{ $colspan + 1 }}" class="px-3 py-2 text-center font-medium text-gray-600 uppercase tracking-wider bg-blue-50 border border-gray-200">
                                        {{ $examName ? $examName->name : 'N/A' }}
                                    </th>
                                @endforeach
                                <th class="px-3 py-2 text-center font-medium text-gray-600 uppercase tracking-wider bg-yellow-50 border border-gray-200" rowspan="3">Overall Total</th>
                                <th class="px-3 py-2 text-center font-medium text-gray-600 uppercase tracking-wider bg-yellow-50 border border-gray-200" rowspan="3">Grade</th>
                            </tr>
                            <tr>
                                @foreach($examNameColspans as $examNameId => $colspan)
                                    <th colspan="{{ $colspan }}" class="px-2 py-1 text-center font-medium text-blue-700 bg-blue-100 border border-gray-200">Summative</th>
                                    <th class="px-2 py-1 text-center font-semibold text-gray-700 bg-gray-100 border border-gray-200">Total</th>
                                @endforeach
                            </tr>
                            <tr>
                                @foreach($examStructure as $examNameId => $parts)
                                    @foreach($parts as $examPartId => $detail)
                                        @php 
                                            $examPartObj = $examParts->firstWhere('id', $examPartId); 
                                            $detailObj = $detail; // Exam05Detail object or null
                                        @endphp
                                        <th class="px-2 py-1 text-center font-medium text-purple-700 bg-purple-50 border border-gray-200">
                                            <div class="text-[10px] text-gray-500">{{ $examPartObj ? $examPartObj->name : 'N/A' }}</div>
                                            <div class="text-[10px] text-gray-500">{{ $detailObj && $detailObj->examMode ? $detailObj->examMode->name : 'Mode' }}</div>
                                        </th>
                                    @endforeach
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($summativeSubjects as $classSubject)
                                @php
                                    $subjectTotalMarks = 0;
                                    $subjectTotalFull = 0;
                                    $examNameTotals = [];
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2 whitespace-nowrap font-medium text-gray-900 sticky left-0 bg-white z-10 border-r border-gray-200">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8 bg-blue-100 rounded-full flex items-center justify-center">
                                                <span class="text-blue-800 font-medium text-xs">{{ substr($classSubject->subject->name ?? 'N/A', 0, 1) }}</span>
                                            </div>
                                            <div class="ml-2">
                                                <div class="font-medium text-gray-900 text-sm">{{ $classSubject->subject->name ?? 'N/A' }}</div>
                                                <div class="text-gray-500 text-[10px]">{{ $classSubject->subject->code ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    @foreach($examStructure as $examNameId => $parts)
                                        @php $examNameTotalMarks = 0; $examNameTotalFull = 0; @endphp
                                        @foreach($parts as $examPartId => $detail)
                                            @php
                                                if (!$detail) continue;
                                                $entry = $this->getMarkEntry($classSubject->subject_id, $detail->id, $sectionId);
                                                $val = $entry['marks'] ?? null;
                                                $isAbsent = $entry['is_absent'] ?? false;
                                                $gradeId = $entry['grade_id'] ?? null;
                                                $gradeObj = $gradeId ? ($this->gradesMap[$gradeId] ?? null) : null;
                                                $fm = $this->getFullMarks($classSubject->subject_id, $detail->id, $sectionId);
                                                if(!$isAbsent && !is_null($val) && !is_null($fm)){
                                                    $subjectTotalMarks += (int)$val;
                                                    $subjectTotalFull += (int)$fm;
                                                    $examNameTotalMarks += (int)$val;
                                                    $examNameTotalFull += (int)$fm;
                                                }
                                            @endphp
                                            <td class="px-2 py-2 whitespace-nowrap text-center border border-gray-200 bg-white">
                                                @if($selectedStudentId)
                                                    @if(!is_null($val))
                                                        @if($val == -99 || $isAbsent)
                                                            <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 rounded font-semibold">AB</span>
                                                        @else
                                                            <div class="flex flex-col items-center space-y-1">
                                                                <span class="inline-block px-2 py-1 bg-green-50 text-green-700 rounded font-semibold">{{ intval($val) }}</span>
                                                                <span class="text-[10px] text-gray-500">{{ $gradeObj->grade ?? '' }}</span>
                                                                <span class="text-[10px] text-gray-400">FM: {{ $fm ?? '-' }}</span>
                                                            </div>
                                                        @endif
                                                    @else
                                                        <span class="text-[10px] text-gray-300">-</span>
                                                    @endif
                                                @else
                                                    <span class="text-[10px] text-gray-400">Select student</span>
                                                @endif
                                            </td>
                                        @endforeach
                                        @php $examNameTotals[$examNameId] = ['marks' => $examNameTotalMarks, 'full' => $examNameTotalFull]; @endphp
                                        <td class="px-2 py-2 whitespace-nowrap text-center border border-gray-300 bg-gray-50 font-semibold text-gray-700">
                                            @if($selectedStudentId)
                                                @if($examNameTotalFull > 0)
                                                    {{ $examNameTotalMarks }} / {{ $examNameTotalFull }} <span class="text-[10px] text-gray-500">({{ round(($examNameTotalMarks / $examNameTotalFull) * 100, 2) }}%)</span>
                                                @else
                                                    <span class="text-[10px] text-gray-300">-</span>
                                                @endif
                                            @else
                                                <span class="text-[10px] text-gray-400">Select student</span>
                                            @endif
                                        </td>
                                    @endforeach
                                    <td class="px-3 py-2 whitespace-nowrap text-center border border-gray-300 bg-yellow-50 font-bold text-gray-800">
                                        @if($selectedStudentId)
                                            @if($subjectTotalFull > 0)
                                                {{ $subjectTotalMarks }} / {{ $subjectTotalFull }} <span class="text-[10px] text-gray-500">({{ round(($subjectTotalMarks / $subjectTotalFull) * 100, 2) }}%)</span>
                                            @else
                                                <span class="text-[10px] text-gray-300">-</span>
                                            @endif
                                        @else
                                            <span class="text-[10px] text-gray-400">Select student</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap text-center border border-gray-300 bg-yellow-50 font-bold text-gray-800">
                                        @if($selectedStudentId)
                                            @php
                                                $overallPercent = $subjectTotalFull > 0 ? round(($subjectTotalMarks / $subjectTotalFull) * 100, 2) : null;
$overallGrade = ($summativeExamType && !is_null($overallPercent)) ? $this->computeGradeByPercent($overallPercent, $summativeExamType->id ?? 0) : '';
                                            @endphp
                                            {{ $overallGrade }}
                                        @else
                                            <span class="text-[10px] text-gray-400">Select student</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- Formative Table -->
        @if($formativeType && ($groupedClassSubjects[$formativeType->id ?? ''] ?? collect())->count() > 0)
            @php
                $formativeSubjects = $groupedClassSubjects[$formativeType->id ?? ''] ?? collect();
                $examDetailsByType = $this->getExamDetailsBySubjectType($activeClass->id, $formativeType->id ?? 0);
                
                $examStructure = [];
                foreach($examDetailsByType as $examNameId => $detailsByType) {
                    $examName = $examNames->firstWhere('id', $examNameId);
                    foreach($detailsByType->groupBy('exam_type_id') as $examTypeId => $typeDetails) {
                        $examType = $examTypes->firstWhere('id', $examTypeId);
                        if($examType && strtolower($examType->name) === 'formative') {
                            foreach($typeDetails->groupBy('exam_part_id') as $examPartId => $partDetails) {
                                $examStructure[$examNameId][$examPartId] = $partDetails->first();
                            }
                        }
                    }
                }

                $examNameColspans = [];
                foreach($examStructure as $examNameId => $parts) {
                    $examNameColspans[$examNameId] = count($parts);
                }
            @endphp

            <div class="bg-white rounded border overflow-hidden mb-6">
                <div class="bg-gray-50 px-4 py-2 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-sm font-medium text-gray-900">Formative Subjects</h3>
                    <div class="text-xs text-gray-500">Class: {{ $activeClass->name }}</div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left font-medium text-gray-600 uppercase tracking-wider sticky left-0 bg-gray-50 z-10" rowspan="3">Subject</th>
                                @foreach($examNameColspans as $examNameId => $colspan)
                                    @php $examName = $examNames->firstWhere('id', $examNameId); @endphp
                                    <th colspan="{{ $colspan }}" class="px-3 py-2 text-center font-medium text-gray-600 uppercase tracking-wider bg-yellow-50 border border-gray-200">
                                        {{ $examName ? $examName->name : 'N/A' }}
                                    </th>
                                @endforeach
                            </tr>
                            <tr>
                                @foreach($examNameColspans as $examNameId => $colspan)
                                    <th colspan="{{ $colspan }}" class="px-2 py-1 text-center font-medium text-yellow-700 bg-yellow-100 border border-gray-200">Formative</th>
                                @endforeach
                            </tr>
                            <tr>
                                @foreach($examStructure as $examNameId => $parts)
                                    @foreach($parts as $examPartId => $detail)
                                        @php 
                                            $examPartObj = $examParts->firstWhere('id', $examPartId); 
                                            $detailObj = $detail;
                                        @endphp
                                        <th class="px-2 py-1 text-center font-medium text-purple-700 bg-purple-50 border border-gray-200">
                                            <div class="text-[10px] text-gray-500">{{ $examPartObj ? $examPartObj->name : 'N/A' }}</div>
                                            <div class="text-[10px] text-gray-500">{{ $detailObj && $detailObj->examMode ? $detailObj->examMode->name : 'Mode' }}</div>
                                        </th>
                                    @endforeach
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($formativeSubjects as $classSubject)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2 whitespace-nowrap font-medium text-gray-900 sticky left-0 bg-white z-10 border-r border-gray-200">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8 bg-yellow-100 rounded-full flex items-center justify-center">
                                                <span class="text-yellow-800 font-medium text-xs">{{ substr($classSubject->subject->name ?? 'N/A', 0, 1) }}</span>
                                            </div>
                                            <div class="ml-2">
                                                <div class="font-medium text-gray-900 text-sm">{{ $classSubject->subject->name ?? 'N/A' }}</div>
                                                <div class="text-gray-500 text-[10px]">{{ $classSubject->subject->code ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    @foreach($examStructure as $examNameId => $parts)
                                        @foreach($parts as $examPartId => $detail)
                                            @php
                                                if (!$detail) continue;
                                                $entry = $this->getMarkEntry($classSubject->subject_id, $detail->id, $sectionId);
                                                $val = $entry['marks'] ?? null;
                                                $isAbsent = $entry['is_absent'] ?? false;
                                                $gradeId = $entry['grade_id'] ?? null;
                                                $gradeObj = $gradeId ? ($this->gradesMap[$gradeId] ?? null) : null;
                                                $fm = $this->getFullMarks($classSubject->subject_id, $detail->id, $sectionId);
                                            @endphp
                                            <td class="px-2 py-2 whitespace-nowrap text-center border border-gray-200 bg-white">
                                                @if($selectedStudentId)
                                                    @if(!is_null($val))
                                                        @if($val == -99 || $isAbsent)
                                                            <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 rounded font-semibold">AB</span>
                                                        @else
                                                            <div class="flex flex-col items-center space-y-1">
                                                                <span class="inline-block px-2 py-1 bg-yellow-50 text-yellow-700 rounded font-semibold">{{ intval($val) }}</span>
                                                                <span class="text-[10px] text-gray-500">{{ $gradeObj->grade ?? '' }}</span>
                                                                <span class="text-[10px] text-gray-400">FM: {{ $fm ?? '-' }}</span>
                                                            </div>
                                                        @endif
                                                    @else
                                                        <span class="text-[10px] text-gray-300">-</span>
                                                    @endif
                                                @else
                                                    <span class="text-[10px] text-gray-400">Select student</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if($selectedStudentId && $hasActiveClass)
            <div class="bg-white rounded border overflow-hidden mb-6">
                <div class="px-4 py-2 border-b text-sm font-medium text-gray-800">Student Mark Sheet</div>
                <div class="px-4 py-2 text-xs text-gray-700">
                    <div class="font-semibold">{{ $school->name ?? '' }}</div>
                    <div>Class: {{ $activeClass->name ?? 'N/A' }}</div>
                    @php $stuRow = $students->firstWhere('id', $selectedStudentId); @endphp
                    <div>Name: {{ optional($stuRow->studentdb)->name ?? 'N/A' }}</div>
                    <div>Roll: {{ $stuRow->roll_no ?? 'N/A' }}</div>
                    <div>Section: {{ optional($stuRow->section)->name ?? 'N/A' }}</div>
                </div>
                @php
                    $examDetailsByName = $examDetailsGrouped;
                @endphp
                <div class="overflow-x-auto">
                    <table class="min-w-full text-xs border border-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left border border-gray-300">Subject</th>
                                @foreach($examDetailsByName as $examNameId => $detailsCollection)
                                    @php
                                        $examName = $examNames->firstWhere('id', $examNameId);
                                        $colspan = $detailsCollection->groupBy('exam_part_id')->count();
                                    @endphp
                                    <th colspan="{{ $colspan }}" class="px-3 py-2 text-center border border-gray-300">
                                        {{ $examName->name ?? 'Exam' }}
                                    </th>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="px-3 py-2 text-left border border-gray-300">-</th>
                                @foreach($examDetailsByName as $examNameId => $detailsCollection)
                                    @foreach($detailsCollection->groupBy('exam_part_id') as $examPartId => $partDetails)
                                        @php
                                            $examPartObj = $examParts->firstWhere('id', $examPartId);
                                            $firstDetail = $partDetails->first();
                                        @endphp
                                        <th class="px-2 py-1 text-center border border-gray-300">
                                            <div class="text-[10px] text-gray-600">{{ $examPartObj ? $examPartObj->name : 'Part' }}</div>
                                            <div class="text-[10px] text-gray-500">{{ optional($firstDetail->examMode)->name ?? 'Mode' }}</div>
                                        </th>
                                    @endforeach
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $classSubjects = collect($groupedClassSubjects)->flatten(1);
                            @endphp
                            @foreach($classSubjects as $ms)
                                <tr>
                                    <td class="px-3 py-2 text-left border border-gray-300">
                                        <div>{{ optional($ms->subject)->name ?? 'Subject' }}</div>
                                        <div class="text-[10px] text-gray-500">{{ optional($ms->subject)->code }}</div>
                                    </td>
                                    @foreach($examDetailsByName as $examNameId => $detailsCollection)
                                        @foreach($detailsCollection->groupBy('exam_part_id') as $examPartId => $partDetails)
                                            @php
                                                $selectedDetail = $partDetails->first(function($d){
                                                    return optional($d->examType)->name === 'Summative';
                                                }) ?? $partDetails->first();
                                                $mapping = $selectedDetail ? ($examClassSubjectMap[$sectionId][$selectedDetail->id ?? 0][$ms->subject_id] ?? null) : null;
                                                $entry = $mapping ? ($marksMap[$mapping['id'] ?? 0] ?? null) : null;
                                            @endphp
                                            <td class="px-3 py-2 text-center border border-gray-300">
                                                @if($mapping)
                                                    @if(isset($entry['is_absent']) && $entry['is_absent'])
                                                        <span class="text-red-600 font-semibold">AB</span>
                                                    @elseif(isset($entry['marks']) && $entry['marks'] !== null)
                                                        <span class="font-semibold">{{ $entry['marks'] }}</span>
                                                        <div class="text-[10px] text-gray-500">FM: {{ $mapping['full_marks'] ?? '-' }}</div>
                                                    @else
                                                        <span class="text-gray-400">-</span>
                                                    @endif
                                                    <div class="text-[10px] text-gray-400">ECS: {{ $mapping['id'] }}</div>
                                                @else
                                                    <span class="text-gray-400">N/A</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-2 text-[10px] text-gray-500">
                    This marksheet is system generated and valid without signature.
                </div>
            </div>
        @endif

        @php
            $overallMarks = 0; $overallFull = 0;
            if(isset($summativeType) && $summativeType && isset($activeClass)){
                $classSubjectsSummative = $groupedClassSubjects[$summativeType->id ?? ''] ?? collect();
                $examDetailsSummative = $this->getExamDetailsBySubjectType($activeClass->id ?? 0, $summativeType->id ?? 0);
                foreach($classSubjectsSummative as $classSubject){
                    foreach($examDetailsSummative as $examNameId => $examDetailsByType){
                        foreach($examDetailsByType->groupBy('exam_type_id') as $examTypeId => $typeDetails){
                foreach($typeDetails->groupBy('exam_part_id') as $examPartId => $partDetails){
                    $examDetail = $partDetails->first();
                    if (!$examDetail) continue;
                    $entry = ($selectedStudentId) ? $this->getMarkEntry($classSubject->subject_id, $examDetail->id, $sectionId) : null;
                    $val = $entry['marks'] ?? null;
                    $isAbsent = $entry['is_absent'] ?? false;
                    $fm = $this->getFullMarks($classSubject->subject_id, $examDetail->id, $sectionId);
                    if(!$isAbsent && !is_null($val) && !is_null($fm)){
                        $overallMarks += (int)$val;
                        $overallFull += (int)$fm;
                    }
                }
                        }
                    }
                }
            }
            $overallPercent = $overallFull > 0 ? round(($overallMarks / $overallFull) * 100, 2) : null;
            $overallGrade = ($summativeExamType && !is_null($overallPercent)) ? $this->computeGradeByPercent($overallPercent, $summativeExamType->id ?? 0) : '';
        @endphp
        <div class="mt-6 bg-white rounded border">
            <div class="px-4 py-2 border-b text-sm font-medium text-gray-800">Overall Result & Promotion</div>
            <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-gray-700">
                <div class="border rounded p-3">
                    <div class="font-semibold mb-2">Overall Result</div>
                    <div>Marks: {{ $overallMarks }} / {{ $overallFull }}</div>
                    <div>Percent: {{ $overallPercent ?? 0 }}%</div>
                    <div>Grade: {{ $overallGrade }}</div>
                </div>
                <div class="border rounded p-3">
                    <div class="font-semibold mb-2">Promotional Declaration</div>
                    <div>Declaration: ________________________________</div>
                </div>
                <div class="border rounded p-3">
                    <div class="font-semibold mb-2">Next Class Details</div>
                    <div>Class: __________________ Section: ____________</div>
                </div>
                <div class="border rounded p-3">
                    <div class="font-semibold mb-2">Other Remarks</div>
                    <div>______________________________________________</div>
                </div>
            </div>
            <div class="px-4 py-3 border-t grid grid-cols-1 md:grid-cols-3 gap-4 text-xs text-gray-700">
                <div class="flex flex-col items-center">
                    <div class="w-full text-center">Student Signature</div>
                    <div class="mt-6 w-40 border-b border-gray-300"></div>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-full text-center">Class Teacher Signature</div>
                    <div class="mt-6 w-40 border-b border-gray-300"></div>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-full text-center">Guardian Signature</div>
                    <div class="mt-6 w-40 border-b border-gray-300"></div>
                </div>
            </div>
        </div>
        <div class="mt-6 bg-white rounded border">
            <div class="px-4 py-2 border-b text-sm font-medium text-gray-800">Declaration & Rules</div>
            <table class="w-full text-xs">
                <tbody>
                    <tr>
                        <td class="px-4 py-2 border text-gray-700">1. AB indicates absence in the corresponding exam part.</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border text-gray-700">2. Grades are calculated as per the exam type's grade scheme.</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border text-gray-700">3. This marksheet is system generated and valid without signature.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endif
</div>