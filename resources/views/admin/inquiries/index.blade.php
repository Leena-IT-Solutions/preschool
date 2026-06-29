@extends('admin.layouts.admin')

@section('title', 'Admission Inquiries')
@section('page_title', 'Admission Inquiries')

@section('content')
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        
        <!-- Table Header -->
        <div class="px-6 py-5 border-b border-gray-200 bg-gray-50/50 flex justify-between items-center">
            <h3 class="font-bold text-gray-900 flex items-center space-x-2">
                <i data-lucide="users" class="w-5 h-5 text-brand-green"></i>
                <span>All Admission Inquiries ({{ $inquiries->total() }})</span>
            </h3>
            <a href="{{ route('admin.inquiries.download-pdf', request()->query()) }}" target="_blank"
               class="inline-flex items-center space-x-2 px-4 py-2 bg-brand-green hover:bg-brand-green-dark text-white font-bold text-xs rounded-xl shadow-sm transition-all duration-200 cursor-pointer">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Download PDF</span>
            </a>
        </div>

        <!-- Filters -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <form action="{{ route('admin.inquiries.index') }}" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    <!-- Search Text -->
                    <div class="space-y-1">
                        <label for="search" class="block text-xs font-bold text-gray-700">Search</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" 
                               placeholder="Name, email, phone..." 
                               class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-1 focus:ring-brand-green focus:border-brand-green outline-none bg-white">
                    </div>

                    <!-- Program -->
                    <div class="space-y-1">
                        <label for="program" class="block text-xs font-bold text-gray-700">Program</label>
                        <select name="program" id="program" 
                                class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-1 focus:ring-brand-green focus:border-brand-green outline-none bg-white">
                            <option value="">All Programs</option>
                            <option value="Toddler Group" {{ request('program') === 'Toddler Group' ? 'selected' : '' }}>Toddler Group</option>
                            <option value="Nursery" {{ request('program') === 'Nursery' ? 'selected' : '' }}>Nursery</option>
                            <option value="LKG" {{ request('program') === 'LKG' ? 'selected' : '' }}>LKG</option>
                            <option value="UKG" {{ request('program') === 'UKG' ? 'selected' : '' }}>UKG</option>
                        </select>
                    </div>

                    <!-- Academic Year -->
                    <div class="space-y-1">
                        <label for="academic_year" class="block text-xs font-bold text-gray-700">Academic Year</label>
                        <select name="academic_year" id="academic_year" 
                                class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-1 focus:ring-brand-green focus:border-brand-green outline-none bg-white">
                            <option value="">All Years</option>
                            <option value="2026-2027" {{ request('academic_year') === '2026-2027' ? 'selected' : '' }}>2026 - 2027</option>
                            <option value="2027-2028" {{ request('academic_year') === '2027-2028' ? 'selected' : '' }}>2027 - 2028</option>
                            <option value="2028-2029" {{ request('academic_year') === '2028-2029' ? 'selected' : '' }}>2028 - 2029</option>
                        </select>
                    </div>

                    <!-- Inquiry Status -->
                    <div class="space-y-1">
                        <label for="status" class="block text-xs font-bold text-gray-700">Inquiry Status</label>
                        <select name="status" id="status" 
                                class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-1 focus:ring-brand-green focus:border-brand-green outline-none bg-white">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="reviewed" {{ request('status') === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                            <option value="contacted" {{ request('status') === 'contacted' ? 'selected' : '' }}>Contacted</option>
                        </select>
                    </div>

                    <!-- Admission Status -->
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-gray-700">Admission Status</label>
                        <select name="admission" id="admission" 
                                class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-1 focus:ring-brand-green focus:border-brand-green outline-none bg-white">
                            <option value="">All Admissions</option>
                            <option value="selected" {{ request('admission') === 'selected' ? 'selected' : '' }}>Selected</option>
                            <option value="rejected" {{ request('admission') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="pending" {{ request('admission') === 'pending' ? 'selected' : '' }}>Pending/None</option>
                        </select>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('admin.inquiries.index') }}" 
                           class="inline-flex items-center justify-center space-x-1 px-4 py-2 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-bold text-xs rounded-xl shadow-sm transition-all duration-200 cursor-pointer w-1/2 h-[38px]">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            <span>Reset</span>
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center justify-center space-x-1 px-4 py-2 bg-brand-green hover:bg-brand-green-dark text-white font-bold text-xs rounded-xl shadow-sm transition-all duration-200 cursor-pointer w-1/2 h-[38px]">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                            <span>Search</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            @if($inquiries->isEmpty())
                <div class="p-12 text-center text-gray-500 space-y-3">
                    <i data-lucide="inbox" class="w-12 h-12 mx-auto text-gray-300"></i>
                    <p class="text-sm font-semibold">No inquiries received yet.</p>
                </div>
            @else
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">#</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Date</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Child Details</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Parent Details</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Program</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Admission</th>
                            <th scope="col" class="px-6 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm text-gray-600 bg-white">
                        @foreach($inquiries as $inquiry)
                            <tr class="hover:bg-gray-50/20 transition-colors">
                                <!-- Serial Number -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-950">
                                    {{ ($inquiries->currentPage() - 1) * $inquiries->perPage() + $loop->iteration }}
                                </td>
                                <!-- Date -->
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-400">
                                    {{ $inquiry->created_at->format('M d, Y') }}
                                    <span class="block text-[10px] text-gray-400/80">{{ $inquiry->created_at->format('h:i A') }}</span>
                                </td>
                                <!-- Child -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-gray-900">{{ $inquiry->child_name }}</div>
                                    <div class="text-xs text-gray-500">DOB: {{ $inquiry->child_dob->format('M d, Y') }}</div>
                                </td>
                                <!-- Parent -->
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900 text-xs sm:text-sm">{{ $inquiry->parent_name }}</div>
                                    <div class="text-xs text-gray-500 space-y-0.5">
                                        <p class="flex items-center space-x-1"><i data-lucide="phone" class="w-3 h-3 text-gray-400"></i> <span>{{ $inquiry->phone }}</span></p>
                                        <p class="flex items-center space-x-1"><i data-lucide="mail" class="w-3 h-3 text-gray-400"></i> <span class="break-all">{{ $inquiry->email }}</span></p>
                                    </div>
                                </td>
                                <!-- Program -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-brand-sky/10 text-brand-sky-dark">
                                        {{ $inquiry->program_interested }}
                                    </span>
                                    @if($inquiry->academic_year)
                                        <span class="block text-xs text-gray-500 mt-1 font-semibold">AY: {{ $inquiry->academic_year }}</span>
                                    @endif
                                </td>
                                <!-- Status -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <form action="{{ route('admin.inquiries.status', $inquiry) }}" method="POST" class="inline-block">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" 
                                                class="px-2.5 py-1 rounded-full text-xs font-bold border outline-none cursor-pointer
                                                    {{ $inquiry->status === 'pending' ? 'bg-amber-50 text-amber-600 border-amber-200' : '' }}
                                                    {{ $inquiry->status === 'reviewed' ? 'bg-sky-50 text-sky-600 border-sky-200' : '' }}
                                                    {{ $inquiry->status === 'contacted' ? 'bg-green-50 text-green-600 border-green-200' : '' }}
                                                ">
                                            <option value="pending" {{ $inquiry->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="reviewed" {{ $inquiry->status === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                            <option value="contacted" {{ $inquiry->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                        </select>
                                    </form>
                                </td>
                                <!-- Admission -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-2">
                                        <!-- Select Button -->
                                        <form action="{{ route('admin.inquiries.toggle-select', $inquiry) }}" method="POST" class="inline-block">
                                            @csrf
                                            <button type="submit" 
                                                    class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-xs font-bold border transition-all duration-200 cursor-pointer
                                                        {{ $inquiry->is_selected 
                                                            ? 'bg-brand-green text-white border-transparent hover:bg-brand-green-dark shadow-sm' 
                                                            : 'bg-white text-gray-400 border-gray-200 hover:text-brand-green hover:bg-brand-green/5 hover:border-brand-green/30' 
                                                        }}">
                                                <i data-lucide="{{ $inquiry->is_selected ? 'check-circle' : 'circle' }}" class="w-3 h-3"></i>
                                                <span>Selected</span>
                                            </button>
                                        </form>

                                        <!-- Reject Button -->
                                        <form action="{{ route('admin.inquiries.toggle-reject', $inquiry) }}" method="POST" class="inline-block">
                                            @csrf
                                            <button type="submit" 
                                                    class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-xs font-bold border transition-all duration-200 cursor-pointer
                                                        {{ $inquiry->is_rejected 
                                                            ? 'bg-brand-red text-white border-transparent hover:bg-brand-red-dark shadow-sm' 
                                                            : 'bg-white text-gray-400 border-gray-200 hover:text-brand-red hover:bg-brand-red-light hover:border-brand-red-light' 
                                                        }}">
                                                <i data-lucide="{{ $inquiry->is_rejected ? 'x-circle' : 'circle' }}" class="w-3 h-3"></i>
                                                <span>Rejected</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <!-- Actions -->
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <!-- View Message Modal Trigger -->
                                    @if($inquiry->message)
                                        <details class="inline-block text-left relative group">
                                            <summary class="list-none outline-none cursor-pointer p-1.5 text-gray-400 hover:text-brand-sky hover:bg-gray-100 rounded-lg">
                                                <i data-lucide="message-square" class="w-4 h-4"></i>
                                            </summary>
                                            <div class="absolute right-0 bottom-full mb-2 w-64 bg-gray-900 text-white text-xs rounded-xl p-4 shadow-xl z-20 pointer-events-none">
                                                <p class="font-bold border-b border-gray-800 pb-1.5 mb-1.5">Parent's Message</p>
                                                <p class="leading-relaxed font-normal">{{ $inquiry->message }}</p>
                                            </div>
                                        </details>
                                    @endif
 
                                    <!-- Delete Form -->
                                    <form action="{{ route('admin.inquiries.delete', $inquiry) }}" method="POST" class="inline-block ml-1" onsubmit="return confirm('Are you sure you want to delete this inquiry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Delete Inquiry">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <!-- Pagination -->
        @if($inquiries->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50/50">
                {{ $inquiries->links() }}
            </div>
        @endif

    </div>
@endsection
