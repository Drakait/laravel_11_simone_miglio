@if ($errors->any())
    <div class="container mt-4">
        <div class="glass-error p-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif