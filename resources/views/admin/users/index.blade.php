@extends('layouts.admin')

@section('title', 'Users - ShopAdmin')
@section('page-title', 'Users')
@section('breadcrumb', 'Users Management')

@section('content')
<div class="bg-white/5 rounded-xl border border-white/5 overflow-hidden">
    <div class="p-5 border-b border-white/5">
        <h3 class="font-semibold">All Users</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full admin-table">
            <thead class="bg-white/5 text-left text-xs text-gray-500">
                <tr>
                    <th class="px-5 py-3">User</th>
                    <th class="px-5 py-3">Email</th>
                    <th class="px-5 py-3">Role</th>
                    <th class="px-5 py-3">Joined</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($users as $user)
                <tr>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-r from-[#6c5ce7] to-[#a29bfe] flex items-center justify-center text-white font-bold text-sm">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span>{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-gray-400">{{ $user->email }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $user->is_admin ? 'bg-purple-400/10 text-purple-400' : 'bg-blue-400/10 text-blue-400' }}">
                            {{ $user->is_admin ? 'Admin' : 'User' }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-gray-400">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="p-1.5 rounded-lg hover:bg-white/5 text-gray-400 hover:text-white transition">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if(!$user->is_admin)
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg hover:bg-red-500/10 text-gray-400 hover:text-red-400 transition">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-gray-500">No users found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(isset($users) && method_exists($users, 'links'))
    <div class="p-5 border-t border-white/5">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection