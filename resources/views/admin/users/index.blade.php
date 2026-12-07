@extends('layouts.app')

@section('title', 'Users')
@section('page-title', 'Users Management')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-slate-800 text-base" data-i18n="users.heading">Users Directory</h2>
                <p class="text-xs text-slate-500" data-i18n="users.sub">Manage Admin, Operator, and Customer accounts</p>
            </div>
            <a href="{{ route('admin.users.create') }}" data-i18n="users.add_btn" class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-blue-600 hover:bg-blue-700 text-white">
                + Add User
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase">
                        <th class="px-5 py-3" data-i18n="tbl.name">Name</th>
                        <th class="px-5 py-3" data-i18n="tbl.email">Email</th>
                        <th class="px-5 py-3" data-i18n="tbl.role">Role</th>
                        <th class="px-5 py-3 text-right" data-i18n="tbl.actions">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $u)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $u->name }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $u->email }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase bg-slate-100 text-slate-700">{{ $u->role }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.users.edit', $u) }}" class="text-xs font-semibold text-blue-600 hover:underline">Edit</a>
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

