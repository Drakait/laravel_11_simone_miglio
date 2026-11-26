<x-layout>
    <div class="container">
        <h1 class="text-center my-5">Accedi</h1>
    </div>

    <x-display-errors />

    <div class="container">
        <div class="row justify-content-center my-5">
            <div class="col-12 col-md-8 col-lg-6">
                <form class="glass-form p-4" action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="password">
                    </div>
                    <button type="submit" class="btn glass-btn">Accedi</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>