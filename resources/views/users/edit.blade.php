<x-app-layout>
<div class="container-scroller">

      @include('partials.sidebar')
 

    <div class="container-fluid page-body-wrapper">
         @include('partials.navbar')

        <div class="main-panel">
            <div class="content-wrapper">

                <div class="page-header flex-wrap mb-4">
                    <div class="header-left">
                        <h3 class="fw-bold mb-0">
                            <i class="mdi mdi-account-edit me-2 text-primary"></i> Edit User
                        </h3>
                    </div>
                    <div class="header-right">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                            <i class="mdi mdi-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title mb-4">Edit User Information</div>

                                @if($errors->any())
                                    <div class="alert alert-danger">
                                        @foreach($errors->all() as $error)
                                            <p class="mb-0"><i class="mdi mdi-alert me-1"></i> {{ $error }}</p>
                                        @endforeach
                                    </div>
                                @endif

                                <form action="{{ route('users.update', $user->id) }}" method="POST">
                                    @csrf @method('PUT')

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Name</label>
                                        <input type="text" name="name"
                                               class="form-control @error('name') is-invalid @enderror"
                                               value="{{ old('name', $user->name) }}"
                                               placeholder="Enter full name">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Email</label>
                                        <input type="email" name="email"
                                               class="form-control @error('email') is-invalid @enderror"
                                               value="{{ old('email', $user->email) }}"
                                               placeholder="Enter email address">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Role</label>
                                        <select name="role" class="form-select @error('role') is-invalid @enderror">
                                            <option value="" disabled>Select Role</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->value }}"
                                                    {{ old('role', $user->role->value) == $role->value ? 'selected' : '' }}>
                                                    {{ ucfirst($role->value) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('role')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            New Password <small class="text-muted">(Leave empty to keep current)</small>
                                        </label>
                                        <input type="password" name="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               placeholder="Enter new password">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">Confirm Password</label>
                                        <input type="password" name="password_confirmation"
                                               class="form-control"
                                               placeholder="Confirm new password">
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="mdi mdi-check me-1"></i> Update User
                                        </button>
                                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                                            <i class="mdi mdi-arrow-left me-1"></i> Cancel
                                        </a>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>

                    {{-- User Info Card --}}
                    <div class="col-md-4 grid-margin">
                        <div class="card">
                            <div class="card-body text-center">
                                <img src="{{ asset('assets/images/faces/face1.jpg') }}"
                                     class="rounded-circle mb-3" width="80" height="80" alt="">
                                <h5 class="fw-bold">{{ $user->name }}</h5>
                                <p class="text-muted">{{ $user->email }}</p>
                                @if($user->role->value == 'admin')
                                    <span class="badge bg-danger px-3 py-2">Admin</span>
                                @elseif($user->role->value == 'agent')
                                    <span class="badge bg-primary px-3 py-2">Agent</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2">User</span>
                                @endif
                                <hr>
                                <small class="text-muted">Joined: {{ $user->created_at->format('d M Y') }}</small>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
            <footer class="footer">
                <div class="d-sm-flex justify-content-center justify-content-sm-between">
                    <span class="text-muted text-center d-block d-sm-inline-block">Copyright &copy; {{ date('Y') }}. All rights reserved.</span>
                </div>
            </footer>
        </div>
    </div>
</div>
<script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('assets/js/off-canvas.js') }}"></script>
<script src="{{ asset('assets/js/misc.js') }}"></script>
<script src="{{ asset('assets/js/settings.js') }}"></script>
<script src="{{ asset('assets/js/hoverable-collapse.js') }}"></script>
</x-app-layout>