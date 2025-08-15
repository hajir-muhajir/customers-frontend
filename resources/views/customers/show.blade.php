@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-4">
        <h2 class="text-lg font-semibold mb-3">{{ isset($customer) ? 'Edit Customer' : 'Create Customer' }}</h2>
        @include('customers._form', ['mode' => isset($customer)?'edit':'create'])
    </div>

    @isset($customer)
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold">Family Members</h3>
            <form method="POST" action="{{ route('families.store', $customer->id) }}" class="flex gap-2 items-end">
                @csrf
                <div>
                    <label class="block text-sm">Relation</label>
                    <input name="relation" class="mt-1 w-full rounded border px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm">Name</label>
                    <input name="name" class="mt-1 w-full rounded border px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm">DOB</label>
                    <input type="date" name="dob" class="mt-1 w-full rounded border px-3 py-2" required>
                </div>
                <button class="px-3 py-2 bg-green-600 text-white rounded">Add</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="px-3 py-2">Relation</th>
                        <th class="px-3 py-2">Name</th>
                        <th class="px-3 py-2">DOB</th>
                        <th class="px-3 py-2 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($familiesRows as $f)
                    <tr class="border-b">
                        <td class="px-3 py-2">
                            <form action="{{ route('families.update', [$customer->id, $f['id']]) }}" method="POST"
                                class="flex gap-2">
                                @csrf @method('PUT')
                                <input name="relation" value="{{ $f['relation'] }}"
                                    class="w-full rounded border px-2 py-1">
                        </td>
                        <td class="px-3 py-2">
                            <input name="name" value="{{ $f['name'] }}" class="w-full rounded border px-2 py-1">
                        </td>
                        <td class="px-3 py-2">
                            <input type="date" name="dob" value="{{ $f['dob'] }}"
                                class="w-full rounded border px-2 py-1">
                        </td>
                        <td class="px-3 py-2 text-right space-x-2">
                            <button class="px-3 py-1 rounded bg-blue-500 text-white">Save</button>
                            </form>
                            <form action="{{ route('families.destroy', [$customer->id, $f['id']]) }}" method="POST"
                                class="inline">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1 rounded bg-red-600 text-white"
                                    onclick="return confirm('Delete this family member?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="px-3 py-4" colspan="4">No family members yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endisset
</div>
@endsection