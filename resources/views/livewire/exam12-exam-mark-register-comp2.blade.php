<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Exam Marks Register</h1>
        <p class="text-gray-600 mt-2">View exam marks for students by class and section.</p>
    </div>

    <!-- Status Messages -->
    @if(session()->has('message'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
            {{ session('message') }}
        </div>
    @endif

    @if(session()->has('error'))
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-md">
            {{ session('error') }}
        </div>
    @endif

    <!-- Class Tabs -->
    <div class="mb-6 border-b border-gray-200">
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
    </div>

    @if(isset($classes[$activeTab]))
        @php
            $activeClass = $classes[$activeTab];
        @endphp

        <!-- Exam Filters -->
        <div class="mb-6 bg-gray-50 p-4 rounded-lg border @if($isValidationPassed) border-green-200 @else border-red-200 @endif">
            <div class="flex space-x-4">
                <div class="flex-1">
                    @php
                        $examTypeBorderClass = !$selectedExamTypeId ? 'border-red-300' : 'border-green-300';
                    @endphp
                    <label class="block text-sm font-medium text-gray-700 mb-1">Exam Type <span class="text-red-500">*</span></label>
                    <select 
                        wire:model="selectedExamTypeId"
                        wire:change="setSelectedExamType($event.target.value)"
                        class="w-full px-3 py-2 border {{ $examTypeBorderClass }} rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    >
                        <option value="">-- Select Exam Type --</option>
                        @foreach($examTypes as $examType)
                            <option value="{{ $examType->id }}">{{ $examType->name }}</option>
                        @endforeach
                    </select>
                </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Subject @if($selectedExamTypeId && !$selectedSubjectId)<span class="text-red-500">*</span>@endif</label>
                <select 
                    wire:model="selectedSubjectId"
                    wire:change="setSelectedSubject($event.target.value)"
                    class="w-full px-3 py-2 border @if($selectedExamTypeId && !$selectedSubjectId) border-red-300 @else border-@if($selectedSubjectId) green-300 @else gray-300 @endif @endif rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @if(!$selectedExamTypeId) opacity-50 cursor-not-allowed @endif"
                    @if(!$selectedExamTypeId) disabled @endif
                >
                    <option value="">-- Select Subject --</option>
                    <option value="all">-- All Subjects --</option>
                    @foreach($filteredSubjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1 flex items-end">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" wire:model="showMergedView" wire:change="toggleMergedView($event.target.checked)" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <span class="text-sm font-medium text-gray-700">Show All Exam Names (Merged)</span>
                </label>
            </div>
            </div>

            @php
                $validationTextClass = !$selectedExamTypeId ? 'text-red-600' : 'text-yellow-600';
            @endphp
            @if(!$isValidationPassed)
                <div class="mt-2 text-sm {{ $validationTextClass }}">
                    @if(!$selectedExamTypeId)
                        <svg class="inline-block w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        Please select an exam type to enable subject selection.
                    @elseif(!$selectedSubjectId)
                        <svg class="inline-block w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        Please select a subject to view marks register.
                    @endif
                </div>
            @else
                <div class="mt-2 text-sm text-green-600">
                    <svg class="inline-block w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    Selection valid. Displaying marks register below.
                </div>
            @endif
        </div>

        <!-- Marks Register -->
        @if($isValidationPassed)
            @if(count($classSections) > 0 && count($examClassSubjects) > 0 && count($examParts) > 0)
                <div class="space-y-8">
                    @foreach($classSections as $classSection)
                        <div class="border border-gray-200 rounded-lg">
                            <div class="bg-gray-50 px-6 py-3 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">Section: {{ $classSection->section->name ?? 'N/A' }}</h3>
                            </div>
                            
                            <div class="overflow-x-auto">
                                @php
                                    $sectionStudents = $studentsBySection[$classSection->id] ?? collect();
                                @endphp

@if(count($sectionStudents) > 0)
                                    @if($showMergedView && !empty($mergedTableRows) && !empty($mergedExamNamesWithSubjects))
                                        <!-- Merged View: Subjects arranged by ExamName -> Part -->
                                        <table class="min-w-full divide-y divide-gray-200">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-0 bg-gray-50 z-20 border-r border-gray-200">
                                                        Student
                                                    </th>
                                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-48 bg-gray-50 z-20 border-r border-gray-200">
                                                        Roll No
                                                    </th>
                                                    @foreach($mergedExamNamesWithSubjects as $examNameGroup)
                                                        @php
                                                            $totalCols = count($examNameGroup['parts']) * count($examNameGroup['subjects']);
                                                        @endphp
                                                        <th colspan="{{ $totalCols }}" class="px-3 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider bg-blue-100 border border-gray-200">
                                                            {{ $examNameGroup['exam_name'] ?? 'N/A' }}
                                                        </th>
                                                    @endforeach
                                                </tr>
                                                <tr>
                                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-0 bg-gray-50 z-20 border-r border-gray-200 border-t"></th>
                                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-48 bg-gray-50 z-20 border-r border-gray-200 border-t"></th>
                                                    @foreach($mergedExamNamesWithSubjects as $examNameGroup)
                                                        @foreach($examNameGroup['parts'] as $part)
                                                            @php $subjectCount = count($examNameGroup['subjects']); @endphp
                                                            <th colspan="{{ $subjectCount }}" class="px-3 py-1 text-center text-xs font-medium text-gray-500 uppercase tracking-wider bg-blue-50 border border-gray-200 border-t">
                                                                {{ $part['exam_part_name'] }} ({{ $part['exam_mode_name'] }})
                                                            </th>
                                                        @endforeach
                                                    @endforeach
                                                </tr>
                                                <tr>
                                                    <th class="px-4 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-0 bg-gray-50 z-20 border-r border-gray-200 border-t"></th>
                                                    <th class="px-4 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-48 bg-gray-50 z-20 border-r border-gray-200 border-t"></th>
                                                    @foreach($mergedExamNamesWithSubjects as $examNameGroup)
                                                        @foreach($examNameGroup['parts'] as $part)
                                                            @foreach($examNameGroup['subjects'] as $subjectGroup)
                                                                <th class="px-3 py-1 text-center text-xs font-medium text-gray-500 uppercase tracking-wider bg-blue-50 border border-gray-200 min-w-[80px] border-t">
                                                                    {{ $subjectGroup['subject_name'] ?? 'N/A' }}
                                                                </th>
                                                            @endforeach
                                                        @endforeach
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                @php
                                                    $currentStudentId = null;
                                                @endphp
                                                @foreach($mergedTableRows as $row)
                                                    @if($row['student_id'] != $currentStudentId)
                                                        @php
                                                            $currentStudentId = $row['student_id'];
                                                        @endphp
                                                    @endif
                                                    <tr class="hover:bg-gray-50">
                                                        <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900 sticky left-0 bg-white z-10 border-r border-gray-200">
                                                            @if($loop->first || $mergedTableRows[$loop->index - 1]['student_id'] != $row['student_id'])
                                                                <div class="flex items-center">
                                                                    <div class="flex-shrink-0 h-8 w-8 bg-blue-100 rounded-full flex items-center justify-center">
                                                                        <span class="text-blue-800 font-medium text-sm">{{ $row['roll_no'] ?? 'N/A' }}</span>
                                                                    </div>
                                                                    <div class="ml-3">
                                                                        <div class="font-medium text-gray-900">{{ $row['student_name'] }}</div>
                                                                    </div>
                                                                </div>
                                                            @else
                                                                <div class="h-8"></div>
                                                            @endif
                                                        </td>
                                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-600 sticky left-48 bg-white z-10 border-r border-gray-200">
                                                            @if($loop->first || $mergedTableRows[$loop->index - 1]['student_id'] != $row['student_id'])
                                                                {{ $row['roll_no'] ?? 'N/A' }}
                                                            @else
                                                                --
                                                            @endif
                                                        </td>
                                                        @foreach($mergedExamNamesWithSubjects as $examNameGroup)
                                                            @foreach($examNameGroup['parts'] as $part)
                                                                @foreach($examNameGroup['subjects'] as $subjectGroup)
                                                                    @php
                                                                        $subjectId = $subjectGroup['subject_id'];
                                                                        $subjectData = $row['subjects'][$subjectId] ?? ['marks' => null, 'is_absent' => false, 'grade' => null];
                                                                    @endphp
                                                                    <td class="px-3 py-2 text-center text-sm border border-gray-200">
                                                                        @if($subjectData['is_absent'])
                                                                            <span class="text-red-600 font-medium">AB</span>
                                                                        @elseif($subjectData['marks'] !== null)
                                                                            <span class="text-gray-900 font-medium">{{ $subjectData['marks'] }}</span>
                                                                            @if($subjectData['grade'])
                                                                                <br><span class="text-xs text-green-600 font-medium">{{ $subjectData['grade'] }}</span>
                                                                            @endif
                                                                        @else
                                                                            <span class="text-gray-400 text-xs">--</span>
                                                                        @endif
                                                                    </td>
                                                                @endforeach
                                                            @endforeach
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <!-- Normal View: Original table structure -->
                                        <table class="min-w-full divide-y divide-gray-200">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-0 bg-gray-50 z-10 border-r border-gray-200">
                                                        Student
                                                    </th>
                                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-48 bg-gray-50 z-10 border-r border-gray-200">
                                                        Roll No
                                                    </th>
                                                    @foreach($examClassSubjects as $examClassSubject)
                                                        @foreach($examParts as $examPart)
                                                            <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider bg-blue-50 border border-gray-200 min-w-[80px]">
                                                                {{ $examClassSubject->subject ? $examClassSubject->subject->name : 'N/A' }}<br>
                                                                <span class="text-[10px] text-gray-600">{{ $examPart->examPart ? $examPart->examPart->name : 'N/A' }}</span>
                                                                <span class="text-[10px] text-gray-600">({{ $examPart->examMode ? $examPart->examMode->name : 'N/A' }})</span>
                                                            </th>
                                                        @endforeach
                                                    @endforeach
                                                </tr>
                                            </thead>

                                            <tbody class="bg-white divide-y divide-gray-200">
                                                @foreach($sectionStudents as $student)
                                                    <tr class="hover:bg-gray-50">
                                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 sticky left-0 bg-white z-10 border-r border-gray-200">
                                                            <div class="flex items-center">
                                                                <div class="flex-shrink-0 h-8 w-8 bg-blue-100 rounded-full flex items-center justify-center">
                                                                    <span class="text-blue-800 font-medium text-sm">{{ $student->roll_no ?? 'N/A' }}</span>
                                                                </div>
                                                                <div class="ml-3">
                                                                    <div class="font-medium text-gray-900">{{ $student->studentdb ? $student->studentdb->name : 'N/A' }}</div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                         <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 sticky left-48 bg-white z-10 border-r border-gray-200">
                                                            {{ $student->roll_no ?? 'N/A' }}
                                                        </td>
                                                        @foreach($examClassSubjects as $examClassSubject)
                                                            @foreach($examParts as $examPart)
                                                                @php
                                                                    $marksInfo = $marksTable[$student->myclass_section_id][$student->id][$examClassSubject->id][$examPart->id] ?? ['marks' => null, 'is_absent' => false, 'grade' => null];
                                                                @endphp
                                                                <td class="px-3 py-2 text-center text-sm border border-gray-200">
                                                                    @if($marksInfo['is_absent'])
                                                                        <span class="text-red-600 font-medium">AB</span>
                                                                    @elseif($marksInfo['marks'] !== null)
                                                                        <span class="text-gray-900 font-medium">{{ $marksInfo['marks'] }}</span>
                                                                        @if($marksInfo['grade'])
                                                                            <br><span class="text-xs text-green-600 font-medium">{{ $marksInfo['grade'] }}</span>
                                                                        @endif
                                                                    @else
                                                                        <span class="text-gray-400 text-xs">--</span>
                                                                    @endif
                                                                </td>
                                                            @endforeach
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                @else
                                    <div class="text-center py-12">
                                        <div class="text-gray-400 mb-4">
                                            <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            </svg>
                                        </div>
                                        <h3 class="text-lg font-medium text-gray-900 mb-1">No Students Found</h3>
                                        <p class="text-gray-500">No students are enrolled in this section.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @elseif(count($classSections) == 0)
                <div class="text-center py-12">
                    <div class="text-gray-400 mb-4">
                        <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">No Sections Found</h3>
                    <p class="text-gray-500">No sections are configured for this class.</p>
                </div>
            @elseif(count($examClassSubjects) == 0)
                <div class="text-center py-12">
                    <div class="text-gray-400 mb-4">
                        <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">No Exam Class Subjects Found</h3>
                    <p class="text-gray-500">No exam class subjects are configured for the selected filters.</p>
                </div>
            @elseif(count($examParts) == 0)
                <div class="text-center py-12">
                    <div class="text-gray-400 mb-4">
                        <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">No Exam Parts Found</h3>
                    <p class="text-gray-500">No exam parts are configured for the selected exam name and type.</p>
                </div>
            @endif
        @else
            <div class="text-center py-12 bg-white rounded-lg shadow border border-gray-200">
                <div class="text-gray-400 mb-4">
                    <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-1">Select Filters to View Marks Register</h3>
                <p class="text-gray-500">Please select Exam Name, Exam Type, and Subject to display the marks register.</p>
            </div>
        @endif
    @else
        <div class="text-center py-12">
            <h3 class="text-lg font-medium text-gray-900 mb-1">No Classes Found</h3>
            <p class="text-gray-500">Please configure classes in the system first.</p>
        </div>
    @endif

    <!-- Footer Info -->
    <div class="mt-6 text-sm text-gray-500 text-center">
        @if($isValidationPassed)
            Showing marks register for {{ count($classSections) }} section(s), {{ count($examClassSubjects) }} subject(s)
            @if($showMergedView)
                , {{ count($mergedExamNames) }} exam(s) with {{ $mergedExamNames->sum(fn($e) => count($e['parts'] ?? [])) }} part(s) (Merged View)
            @else
                , {{ count($examParts) }} exam part(s)
            @endif
        @else
            Configure filters above to view the marks register
        @endif
    </div>
</div>