<section class="mt-4">

    <h4 class="text-danger mb-3">Profile Information</h4>

    <p class="text-muted">
        Update your account's profile information and email address.
    </p>

    <!-- Email Verification Form -->
    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <!-- Profile Update Form -->
    <form method="POST" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('PATCH')

        <!-- Name -->
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $user->name) }}"
                   required>

            @error('name')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $user->email) }}"
                   required>

            @error('email')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-warning">
                        Your email address is unverified.
                    </p>

                    <button form="send-verification"
                            class="btn btn-sm btn-outline-primary">
                        Re-send Verification Email
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <div class="alert alert-success mt-2">
                            A new verification link has been sent to your email address.
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-danger">
            Save Changes
        </button>

        @if (session('status') === 'profile-updated')
            <div class="alert alert-success mt-3">
                Profile updated successfully.
            </div>
        @endif

    </form>

</section>