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
                            <i class="mdi mdi-account-multiple me-2 text-primary"></i> Users Management
                        </h3>
                        <p class="text-muted mb-0">Manage all users</p>
                    </div>
                    <div class="header-right">
                        <a href="{{ route('users.create') }}" class="btn btn-primary btn-icon-text">
                            <i class="mdi mdi-plus-circle me-1"></i> Add New User
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="mdi mdi-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="row">
                    <div class="col-12 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title mb-3">All Users</div>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Role</th>
                                                <th>Created At</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($users as $user)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ asset('assets/images/faces/face1.jpg') }}"
                                                             class="rounded-circle me-2" width="35" height="35" alt="">
                                                        {{ $user->name }}
                                                    </div>
                                                </td>
                                                <td>{{ $user->email }}</td>
                                                <td>
                                                    @if($user->role->value == 'admin')
                                                        <span class="badge bg-danger">Admin</span>
                                                    @elseif($user->role->value == 'agent')
                                                        <span class="badge bg-primary">Agent</span>
                                                    @else
                                                        <span class="badge bg-secondary">User</span>
                                                    @endif
                                                </td>
                                                <td>{{ $user->created_at->format('d M Y') }}</td>
                                                <td>
                                                    <a href="{{ route('users.edit', $user->id) }}"
                                                       class="btn btn-sm btn-outline-primary me-1">
                                                        <i class="mdi mdi-pencil"></i> Edit
                                                    </a>
                                                    <form action="{{ route('users.destroy', $user->id) }}"
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('Are you sure?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="mdi mdi-delete"></i> Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-4">
                                                    <i class="mdi mdi-account mdi-48px d-block mb-2"></i>
                                                    No users found.
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-3">{{ $users->links() }}</div>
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