@if (session('success'))
    <div class="alert alert-success" data-reveal>
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger" data-reveal>
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" data-reveal>
        <strong>Periksa kembali input Anda.</strong>
        <ul class="error-list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
