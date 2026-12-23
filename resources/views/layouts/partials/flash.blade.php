@if (session('success'))
    <div class="mx-4 lg:mx-8 mt-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800 flex items-start gap-2">
        <x-icon name="check" class="w-5 h-5 shrink-0" />
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="mx-4 lg:mx-8 mt-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 flex items-start gap-2">
        <x-icon name="exclamation" class="w-5 h-5 shrink-0" />
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mx-4 lg:mx-8 mt-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif