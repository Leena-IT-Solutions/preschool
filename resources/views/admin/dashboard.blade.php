@extends('admin.layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Stat 1: Total Inquiries -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between group hover:border-brand-green/30 transition-colors duration-200">
            <div class="space-y-1">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Total Inquiries</p>
                <p class="text-3xl font-extrabold text-gray-900">{{ $stats['total_inquiries'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-brand-green/10 text-brand-green flex items-center justify-center">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Stat 2: Pending Inquiries -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between group hover:border-brand-sky/30 transition-colors duration-200">
            <div class="space-y-1">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Pending Inquiries</p>
                <p class="text-3xl font-extrabold text-gray-900">{{ $stats['pending_inquiries'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-brand-sky/10 text-brand-sky flex items-center justify-center">
                <i data-lucide="user-check" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Stat 3: Total Messages -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between group hover:border-brand-orange/30 transition-colors duration-200">
            <div class="space-y-1">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Total Messages</p>
                <p class="text-3xl font-extrabold text-gray-900">{{ $stats['total_messages'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-brand-orange/10 text-brand-orange flex items-center justify-center">
                <i data-lucide="mail" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Stat 4: Unread Messages -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between group hover:border-brand-yellow/30 transition-colors duration-200">
            <div class="space-y-1">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Unread Messages</p>
                <p class="text-3xl font-extrabold text-gray-900">{{ $stats['unread_messages'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-brand-yellow/10 text-brand-yellow-dark flex items-center justify-center">
                <i data-lucide="mail-open" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    <!-- Recent Submissions Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Inquiries -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 flex items-center space-x-2">
                    <i data-lucide="users" class="w-5 h-5 text-brand-green"></i>
                    <span>Recent Admission Inquiries</span>
                </h3>
                <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-semibold text-brand-green hover:text-brand-green-dark">View All</a>
            </div>
            <div class="flex-grow">
                @if($recentInquiries->isEmpty())
                    <div class="p-8 text-center text-gray-500 space-y-2">
                        <i data-lucide="inbox" class="w-10 h-10 mx-auto text-gray-300"></i>
                        <p class="text-sm">No inquiries received yet.</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach($recentInquiries as $inquiry)
                            <div class="p-5 flex justify-between items-start hover:bg-gray-50/30 transition-colors">
                                <div class="space-y-1">
                                    <h4 class="font-bold text-gray-900 text-sm">{{ $inquiry->child_name }}</h4>
                                    <p class="text-xs text-gray-500">
                                        Parent: {{ $inquiry->parent_name }} | Program: {{ $inquiry->program_interested }}
                                    </p>
                                    <p class="text-[10px] text-gray-400">{{ $inquiry->created_at->diffForHumans() }}</p>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                    {{ $inquiry->status === 'pending' ? 'bg-amber-50 text-amber-600 border border-amber-200' : '' }}
                                    {{ $inquiry->status === 'reviewed' ? 'bg-sky-50 text-sky-600 border border-sky-200' : '' }}
                                    {{ $inquiry->status === 'contacted' ? 'bg-green-50 text-green-600 border border-green-200' : '' }}
                                ">
                                    {{ $inquiry->status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Messages -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 flex items-center space-x-2">
                    <i data-lucide="mail" class="w-5 h-5 text-brand-orange"></i>
                    <span>Recent Contact Messages</span>
                </h3>
                <a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold text-brand-orange hover:text-brand-orange-dark">View All</a>
            </div>
            <div class="flex-grow">
                @if($recentMessages->isEmpty())
                    <div class="p-8 text-center text-gray-500 space-y-2">
                        <i data-lucide="inbox" class="w-10 h-10 mx-auto text-gray-300"></i>
                        <p class="text-sm">No messages received yet.</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach($recentMessages as $msg)
                            <div class="p-5 flex justify-between items-start hover:bg-gray-50/30 transition-colors">
                                <div class="space-y-1">
                                    <h4 class="font-bold text-gray-900 text-sm">{{ $msg->name }}</h4>
                                    <p class="text-xs text-gray-600 truncate max-w-xs">{{ $msg->subject ?? 'General Inquiry' }}</p>
                                    <p class="text-[10px] text-gray-400">{{ $msg->created_at->diffForHumans() }}</p>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                    {{ $msg->status === 'unread' ? 'bg-red-50 text-red-600 border border-red-200' : '' }}
                                    {{ $msg->status === 'read' ? 'bg-gray-100 text-gray-600' : '' }}
                                ">
                                    {{ $msg->status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
