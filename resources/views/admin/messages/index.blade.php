@extends('admin.layouts.admin')

@section('title', 'Contact Messages')
@section('page_title', 'Contact Messages')

@section('content')
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        
        <!-- Table Header -->
        <div class="px-6 py-5 border-b border-gray-200 bg-gray-50/50 flex justify-between items-center">
            <h3 class="font-bold text-gray-900 flex items-center space-x-2">
                <i data-lucide="mail" class="w-5 h-5 text-brand-orange"></i>
                <span>All Contact Messages ({{ $messages->total() }})</span>
            </h3>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            @if($messages->isEmpty())
                <div class="p-12 text-center text-gray-500 space-y-3">
                    <i data-lucide="inbox" class="w-12 h-12 mx-auto text-gray-300"></i>
                    <p class="text-sm font-semibold">No messages received yet.</p>
                </div>
            @else
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Date</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Sender</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Subject & Message</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm text-gray-600 bg-white">
                        @foreach($messages as $msg)
                            <tr class="hover:bg-gray-50/20 transition-colors">
                                <!-- Date -->
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-400">
                                    {{ $msg->created_at->format('M d, Y') }}
                                    <span class="block text-[10px] text-gray-400/80">{{ $msg->created_at->format('h:i A') }}</span>
                                </td>
                                <!-- Sender -->
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ $msg->name }}</div>
                                    <div class="text-xs text-gray-500 space-y-0.5 mt-0.5">
                                        <p class="flex items-center space-x-1"><i data-lucide="mail" class="w-3 h-3 text-gray-400"></i> <span class="break-all">{{ $msg->email }}</span></p>
                                        @if($msg->phone)
                                            <p class="flex items-center space-x-1"><i data-lucide="phone" class="w-3 h-3 text-gray-400"></i> <span>{{ $msg->phone }}</span></p>
                                        @endif
                                    </div>
                                </td>
                                <!-- Message -->
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900 text-sm">{{ $msg->subject ?? 'General Inquiry' }}</div>
                                    <p class="text-xs text-gray-500 mt-1 max-w-md break-words whitespace-pre-line">{{ $msg->message }}</p>
                                </td>
                                <!-- Status -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <form action="{{ route('admin.messages.status', $msg) }}" method="POST" class="inline-block">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" 
                                                class="px-2.5 py-1 rounded-full text-xs font-bold border outline-none cursor-pointer
                                                    {{ $msg->status === 'unread' ? 'bg-red-50 text-red-600 border-red-200' : '' }}
                                                    {{ $msg->status === 'read' ? 'bg-gray-100 text-gray-600 border-gray-200' : '' }}
                                                ">
                                            <option value="unread" {{ $msg->status === 'unread' ? 'selected' : '' }}>Unread</option>
                                            <option value="read" {{ $msg->status === 'read' ? 'selected' : '' }}>Read</option>
                                        </select>
                                    </form>
                                </td>
                                <!-- Actions -->
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <!-- Delete Form -->
                                    <form action="{{ route('admin.messages.delete', $msg) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this message?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Delete Message">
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
        @if($messages->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50/50">
                {{ $messages->links() }}
            </div>
        @endif

    </div>
@endsection
