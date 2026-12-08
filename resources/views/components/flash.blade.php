@if (session('status'))
    <div role="status" class="alert border-base-content/10 bg-base-100">
        <span class="size-2.5 rounded-xs bg-success"></span>
        <span>{{ session('status') }}</span>
    </div>
@endif

@if (session('error'))
    <div role="alert" class="alert alert-error">{{ session('error') }}</div>
@endif

@if ($errors->any())
    <div role="alert" class="alert alert-error">
        <ul class="list-disc ps-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
