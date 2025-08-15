@php($mode = $mode ?? (isset($customer) ? 'edit' : 'create'))
<form action="{{ $mode==='create' ? route('customers.store') : route('customers.update', $customer->id) }}"
    method="POST" class="space-y-4">
    @csrf
    @if($mode==='edit') @method('PUT') @endif
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium">Name</label>
            <input name="name" value="{{ old('name', $customer->name ?? '') }}"
                class="mt-1 w-full rounded border px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium">Date of Birth</label>
            <input name="dob" type="date" value="{{ old('dob', $customer->dob ?? '') }}"
                class="mt-1 w-full rounded border px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium">Nationality</label>
            <select name="nationality_id" class="mt-1 w-full rounded border px-3 py-2" required>
                <option value="">-- Select --</option>
                @foreach($nationalities as $n)
                <option value="{{ $n->id }}" @selected(old('nationality_id', $customer->nationality_id ??
                    '')==$n->id)>{{ $n->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium">Phone</label>
            <input name="phone_number" value="{{ old('phone_number', $customer->phone_number ?? '') }}"
                class="mt-1 w-full rounded border px-3 py-2" required placeholder="+6281234567890">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium">Email</label>
            <input name="email" type="email" value="{{ old('email', $customer->email ?? '') }}"
                class="mt-1 w-full rounded border px-3 py-2" required>
        </div>
    </div>
    <div class="pt-2">
        <button class="px-4 py-2 bg-blue-500 text-white rounded">{{ $mode==='create' ? 'Create' : 'Save changes'
            }}</button>
    </div>
</form>