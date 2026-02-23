<x-layout>
    <div class="bg-dark text-light d-flex justify-content-center align-items-center vh-100">
        <form action="/register" method="post">
            @csrf
            <div class="mb-3">
                <label for="login-input" class="form-label">Login</label>
                <input
                    name="name"
                    type="text"
                    class="form-control"
                    id="login-input"
                    required
                    value={{ old('name') }}>
                @error('name')
                <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email-input" class="form-label">Email address</label>
                <input
                    name="email"
                    type="email"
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
            <div class="mb-3">
                <label for="password-confirmation-input" class="form-label">Password Confirmation</label>
                <input
                    name="password_confirmation"
                    type="password"
                    class="form-control"
                    id="password-confirmation-input"
                    required
                >
            </div>
            <div class="d-flex flex-column">
                <button type="submit" class="btn btn-primary mb-2">Submit</button>
                <a href="/login" class="btn btn-primary">Login</a>
            </div>
        </form>

    </div>


</x-layout>
