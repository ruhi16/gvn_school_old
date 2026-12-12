<div>
    <div class="bg-white shadow rounded-lg p-6">
        <!-- Filters -->
        <div class="flex flex-col md:flex-row gap-4 mb-6 items-start md:items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-800">Student Class Roll Assignment</h2>

            <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                <div class="flex gap-2">
                    <select wire:model="selectedSession"
                            class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md p-2 border">
                        <option value="">-- Select Session --</option>
                        @foreach($sessions as $session)
                            <option value="{{ $session->id }}">{{ $session->name }}</option>
                        @endforeach
                    </select>

                    <select wire:model="selectedClass"
                            class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md p-2 border">
                        <option value="">-- Select Class --</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>

                    <select wire:model="selectedSection"
                            class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md p-2 border">
                        <option value="">-- Select Section --</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}">{{ $section->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="relative w-full md:w-64">
                    <input type="text"
                           wire:model.debounce.300ms="searchTerm"
                           placeholder="Search students..."
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
        </div>

        @if(session()->has('message'))
            <div class="alert alert-success bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('message') }}
            </div>
        @endif

        @if(session()->has('error'))
            <div class="alert alert-error bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Unassigned Students Section (Newly Admitted) -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-800 mb-2 md:mb-0">
                    Newly Admitted Students (Not Assigned Roll No)
                    <span class="ml-2 px-2 py-1 text-sm bg-blue-100 text-blue-800 rounded-full">{{ $unassignedStudents->count() }}</span>
                </h3>

                <button wire:click="openAssignModal"
                        :disabled="$unassignedStudents->count() == 0 || !$selectedClass || !$selectedSection || !$selectedSession"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-white focus:outline-none focus:ring-2 focus:ring-offset-2
                            {{ ($unassignedStudents->count() == 0 || !$selectedClass || !$selectedSection || !$selectedSession) 
                                ? 'bg-gray-400 cursor-not-allowed' 
                                : 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500' }}">
                        <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                        Assign Roll Numbers
                    </button>
                    
                    @if($unassignedStudents->count() == 0 || !$selectedClass || !$selectedSection || !$selectedSession)
                        <span class="ml-3 text-sm text-gray-500">
                            @if(!$selectedClass || !$selectedSection || !$selectedSession)
                                Select Class, Section & Session to enable
                            @else
                                No unassigned students found
                            @endif
                        </span>
                    @endif
            </div>

            @if(!$selectedClass || !$selectedSection || !$selectedSession)
                <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded mb-4">
                    Please select Session, Class, and Section to view newly admitted students.
                </div>
            @elseif($unassignedStudents->count() > 0)
                <div class="overflow-x-auto bg-white border border-gray-200 rounded-lg shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Father's Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Class</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Section</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Roll No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Admission Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($unassignedStudents as $index => $student)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $student->studentid }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $student->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->fname }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->myclass->name ?? 'N/A' }}</td>
                                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->sections->name ?? 'N/A' }}</td>
                                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->roll_no ?? 'N/A' }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->admDate ? \Carbon\Carbon::parse($student->admDate)->format('d M Y') : '-' }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap">
                                         <button wire:click="openSingleAssignModal({{ $student->id }})"
                                                 class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-green-600 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors">
                                             <svg class="-ml-0.5 mr-1.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                 <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                             </svg>
                                             Assign Roll No
                                         </button>
                                     </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <p class="mt-2 text-lg">No newly admitted students found for this class/section.</p>
                </div>
            @endif
        </div>

        <!-- Assigned Students Section (StudentCR) -->
        <div>
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Students with Roll Numbers (StudentCR)</h3>

            @if(!$selectedSession)
                <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded mb-4">
                    Please select a Session to view students with roll numbers.
                </div>
            @else
                <div class="overflow-x-auto bg-white border border-gray-200 rounded-lg shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Roll No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Father's Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Class</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Section</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Roll No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($assignedStudents as $studentcr)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">{{ $studentcr->roll_no }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $studentcr->studentdb->studentid ?? 'N/A' }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $studentcr->studentdb->name ?? 'N/A' }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $studentcr->studentdb->fname ?? 'N/A' }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $studentcr->myclass->name ?? 'N/A' }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $studentcr->section->name ?? 'N/A' }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $studentcr->roll_no ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            {{ $studentcr->crstatus === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ ucfirst($studentcr->crstatus ?? 'active') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        <p class="mt-2">No students found with roll numbers for this class/section.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($assignedStudents->total() > 0)
                <div class="mt-6 flex flex-col sm:flex-row items-center justify-between">
                    <div class="mb-4 sm:mb-0">
                        Showing {{ $assignedStudents->firstItem() }} to {{ $assignedStudents->lastItem() }} of {{ $assignedStudents->total() }} results
                    </div>
                    <div>
                        {{ $assignedStudents->links() }}
                    </div>
                </div>
                @endif
            @endif
        </div>
    </div>

    <!-- Assign Roll Numbers Modal -->
    @if($showAssignModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape.window="closeAssignModal">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true" wire:click="closeAssignModal">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-bottom transition-all transform bg-white shadow-xl rounded-lg sm:my-8 sm:align-middle sm:max-w-lg" role="dialog" aria-modal="true" aria-labelledby="modal-headline">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-2xl leading-6 font-bold text-gray-900 mb-4" id="modal-headline">
                                    Confirm Roll Number Assignment
                                </h3>
                                <div class="mt-2 text-gray-600">
                                     <p class="mb-4">This will assign roll numbers to <strong>{{ $unassignedStudents->count() }}</strong> newly admitted students for:</p>
                                      <ul class="list-disc list-inside space-y-1">
                                          <li>Class: {{ $classes->where('id', $selectedClass)->first()->name ?? 'N/A' }}</li>
                                          <li>Section: {{ $sections->where('id', $selectedSection)->first()->name ?? 'N/A' }}</li>
                                          <li>Session: {{ $sessions->where('id', $selectedSession)->first()->name ?? 'N/A' }}</li>
                                      </ul>
                                     <div class="mt-4">
                                         <label for="startingRollNo" class="block text-sm font-medium text-gray-700 mb-1">
                                             Starting Roll Number (Optional)
                                         </label>
                                         <input type="number"
                                                wire:model.debounce.300ms="startingRollNo"
                                                id="startingRollNo"
                                                min="1"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                placeholder="Leave empty for auto-sequential">
                                         <p class="mt-2 text-sm text-gray-500">Leave empty to auto-assign from next available number, or enter a specific starting number.</p>
                                     </div>
                                     <p class="mt-4 text-sm text-yellow-600">Roll numbers will be assigned sequentially starting from the specified number (or next available if left empty).</p>
                                 </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button wire:click="assignRollNumbers"
                                :disabled="assigningRollNo"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50">
                            {{ $assigningRollNo ? 'Assigning...' : 'Confirm & Assign' }}
                        </button>
                        <button wire:click="closeAssignModal"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Single Student Assign Roll Number Modal -->
    @if($showSingleAssignModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape.window="closeSingleAssignModal">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true" wire:click="closeSingleAssignModal">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-bottom transition-all transform bg-white shadow-xl rounded-lg sm:my-8 sm:align-middle sm:max-w-lg" role="dialog" aria-modal="true" aria-labelledby="single-modal-headline">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-2xl leading-6 font-bold text-gray-900 mb-4" id="single-modal-headline">
                                    Assign Roll Number
                                </h3>
                                @php
                                    $student = $singleAssignStudentId ? \App\Models\Studentdb::find($singleAssignStudentId) : null;
                                @endphp
                                @if($student)
                                    <div class="mb-4 p-3 bg-gray-50 rounded-lg">
                                        <p class="text-sm text-gray-600"><strong>Student:</strong> {{ $student->name }} ({{ $student->studentid }})</p>
                                        <p class="text-sm text-gray-600"><strong>Class:</strong> {{ $student->myclass->name ?? 'N/A' }}</p>
                                        <p class="text-sm text-gray-600"><strong>Section:</strong> {{ $student->sections->name ?? 'N/A' }}</p>
                                    </div>
                                @endif
                                <div class="mt-2 text-gray-600">
                                    <label for="singleAssignRollNo" class="block text-sm font-medium text-gray-700 mb-1">
                                        Roll Number <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number"
                                           wire:model.debounce.300ms="singleAssignRollNo"
                                           id="singleAssignRollNo"
                                           min="1"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm"
                                           placeholder="Enter unique roll number">
                                    @if($student)
                                        @php
                                            $lastRollNo = \App\Models\Studentcr::where('myclass_id', $student->stclass_id)
                                                ->where('section_id', $student->stsection_id)
                                                ->where('session_id', $selectedSession)
                                                ->max('roll_no');
                                            $nextAuto = ($lastRollNo ?? 0) + 1;
                                        @endphp
                                        <p class="mt-2 text-sm text-gray-500">Next auto roll number: <strong>{{ $nextAuto }}</strong>. Enter a unique value.</p>
                                    @endif
                                    @error('singleAssignRollNo')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button wire:click="assignSingleRollNo"
                                :disabled="singleAssigningRollNo"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50">
                            {{ $singleAssigningRollNo ? 'Assigning...' : 'Assign Roll Number' }}
                        </button>
                        <button wire:click="closeSingleAssignModal"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>