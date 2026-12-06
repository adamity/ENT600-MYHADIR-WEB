@if (session('status'))
    <div role="alert" class="alert alert-success">{{ session('status') }}</div>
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
