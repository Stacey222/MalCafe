@extends('admin.layouts.app')

@section('title', 'Users - MalCafe Admin')
@section('page_title', 'Users & Roles')

@section('content')
<form method="POST" action="{{ route('admin.roles.store') }}" class="mb-6 rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    @csrf
    <div class="flex flex-wrap gap-3">
        <input name="name" class="rounded-md border-stone-300" placeholder="Role name" required>
        <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Add role</button>
    </div>
</form>
<div class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-stone-200 text-xs uppercase text-slate-500"><tr><th class="py-3">User</th><th>Current role</th><th class="text-right">Assign</th></tr></thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($users as $user)
                    <tr>
                        <td class="py-3"><p class="font-medium">{{ $user->name }}</p><p class="text-slate-500">{{ $user->email }}</p></td>
                        <td>{{ $user->role?->name ?? '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.users.assign-role', $user) }}" class="flex justify-end gap-2">@csrf @method('PATCH')
                                <select name="role_id" class="rounded-md border-stone-300 text-sm"><option value="">No role</option>@foreach($roles as $role)<option value="{{ $role->id }}" @selected($user->role_id === $role->id)>{{ $role->name }}</option>@endforeach</select>
                                <button class="rounded-md border border-stone-200 px-3 text-sm">Save</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $users->links() }}</div>
</div>
@endsection
