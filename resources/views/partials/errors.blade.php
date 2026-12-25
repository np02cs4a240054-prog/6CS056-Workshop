@if($errors->any())
    <div class="mb-4 rounded-md border border-red-300 bg-red-50 px-4 py-3 text-red-700">

        <h3 class="mb-2 font-semibold">
            Please fix the following errors:
        </h3>

        <ul class="list-disc pl-5 text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
@endif
