@extends('layouts.app')
@section('content')
<div class="bg-white rounded-lg shadow p-4">
    <form method="get" class="flex gap-2 mb-4">
        <input type="text" name="q" value="{{ $q }}" placeholder="Search name/email/phone"
            class="w-full rounded border px-3 py-2">
        <button class="px-4 py-2 rounded bg-blue-500 text-white">Search</button>
    </form>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="px-3 py-2">Name</th>
                    <th class="px-3 py-2">DOB</th>
                    <th class="px-3 py-2">Phone</th>
                    <th class="px-3 py-2">Email</th>
                    <th class="px-3 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $r)
                <tr class="border-b">
                    <td class="px-3 py-2">{{ $r['name'] }}</td>
                    <td class="px-3 py-2">{{ $r['dob'] }}</td>
                    <td class="px-3 py-2">{{ $r['phone_number'] }}</td>
                    <td class="px-3 py-2">{{ $r['email'] }}</td>
                    <td class="px-3 py-2 text-right">
                        <a class="px-3 py-1 border rounded" href="{{ route('customers.show', $r['id']) }}">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td class="px-3 py-4" colspan="6">No data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :meta="$meta" />
</div>
@endsection