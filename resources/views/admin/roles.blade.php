@extends('layouts.app')
@section('title', 'Roles & Permissions')

@section('content')
<div class="space-y-6">
    <div>
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1 text-sm text-indigo-400 hover:text-indigo-300 transition-colors mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Dashboard
        </a>
        <h1 class="text-3xl font-bold text-white">Roles & Permissions</h1>
        <p class="text-gray-400 mt-1">View all system roles and their assigned permissions</p>
    </div>

    {{-- Roles Table --}}
    <div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-800/50 text-gray-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Role Name</th>
                        <th class="px-6 py-4 font-semibold">Permissions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($roles as $role)
                        <tr class="hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold
                                        {{ $role->name === 'admin' ? 'bg-red-900/50 text-red-400' :
                                           ($role->name === 'librarian' ? 'bg-amber-900/50 text-amber-400' : 'bg-indigo-900/50 text-indigo-400') }}">
                                        {{ strtoupper(substr($role->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="font-semibold text-white">{{ ucfirst($role->name) }}</span>
                                        @if($role->display_name)
                                            <p class="text-xs text-gray-500">{{ $role->display_name }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    @forelse($role->permissions as $permission)
                                        <span class="inline-flex items-center px-2.5 py-1 bg-gray-800 text-gray-300 text-xs font-medium rounded-lg border border-gray-700">
                                            {{ $permission->display_name ?? $permission->name }}
                                        </span>
                                    @empty
                                        <span class="text-gray-600 text-xs italic">No permissions assigned</span>
                                    @endforelse
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
