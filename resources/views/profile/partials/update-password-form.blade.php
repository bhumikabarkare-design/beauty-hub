<section class="mt-4">

    <h4 class="text-danger mb-3">Update Password</h4>

    <p class="text-muted">
        Ensure your account is using a long, random password to stay secure.
    </p>

    <form method="POST" action="{{ route('password.update') }}" class="mt-4">
        @csrf
        @method('PUT')

        <!-- Current Password -->
        <div class="mb-3">
            <label for="current_password" class="form-label">Current Password</label>
            <input type="password" 
                   name="current_password" 
                   class="form-control" 
                   required>

            @error('current_password', 'updatePassword')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        <!-- New Password -->
        <div class="mb-3">
            <label for="password" class="form-label">New Password</label>
            <input type="password" 
                   name="password" 
                   class="form-control" 
                   required>

            @error('password', 'updatePassword')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input type="password" 
                   name="password_confirmation" 
                   class="form-control" 
                   required>

            @error('password_confirmation', 'updatePassword')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-danger">
            Save Changes
        </button>

        @if (session('status') === 'password-updated')
            <div class="alert alert-success mt-3">
                Password updated successfully.
            </div>
        @endif

    </form>

</section>