<x-layout>
    <div class="bg-dark text-light d-flex justify-content-center align-items-center vh-100">
        <form action="/login" method="post">
            @csrf
            <div class="mb-3">
                <label for="email-input" class="form-label">Email</label>
                <input
                    name="email"
                    type="text"
                    class="form-control"
                    id="email-input"
                    required
                    value={{ old('email') }}>
                @error('email')
                <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password-input" class="form-label">Password</label>
                <input
                    name="password"
                    type="password"
                    class="form-control"
                    id="password-input"
                    required>
                @error('password')
                <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="d-flex flex-column">
                <button type="submit" class="btn btn-primary mb-2">Submit</button>
                <a href="/register" class="btn btn-primary">Register</a>
            </div>
        </form>

    </div>
</x-layout>
