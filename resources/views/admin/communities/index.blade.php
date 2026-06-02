@extends('admin.layouts.app')

@section('title', 'Communities - MalCafe Admin')
@section('page_title', 'Community Membership')

@section('content')
<div class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-stone-200 text-xs uppercase text-slate-500"><tr><th class="py-3">Community</th><th>Leader</th><th>Members</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($communities as $community)
                    <tr>
                        <td class="py-3"><p class="font-medium">{{ $community->community_name }}</p><p class="text-slate-500">{{ $community->description }}</p></td>
                        <td>{{ $community->leader_name }}</td>
                        <td>{{ $community->total_members }}</td>
                        <td><span class="rounded-full bg-stone-100 px-2 py-1 text-xs capitalize">{{ $community->status }}</span></td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <form method="POST" action="{{ route('admin.communities.approve', $community) }}">@csrf @method('PATCH')<button class="rounded-md border border-stone-200 px-3 py-1.5">Approve</button></form>
                                <form method="POST" action="{{ route('admin.communities.reject', $community) }}">@csrf @method('PATCH')<button class="rounded-md border border-stone-200 px-3 py-1.5">Reject</button></form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $communities->links() }}</div>
</div>
@endsection
