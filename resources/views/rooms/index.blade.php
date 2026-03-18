<x-app-layout>
<div class="container-scroller">

    @include('partials.sidebar')


    <div class="container-fluid page-body-wrapper">

        {{-- Navbar --}}
        @include('partials.navbar')
        {{-- Navbar End --}}

        <div class="main-panel">
            <div class="content-wrapper">

                <div class="page-header flex-wrap mb-4">
                    <div class="header-left">
                        <h3 class="fw-bold mb-0">
                            <i class="mdi mdi-home-outline me-2 text-primary"></i> Rooms
                        </h3>
                        <p class="text-muted mb-0">
                            @if(auth()->user()->isUser())
                                Browse all rooms
                            @else
                                Manage all rooms
                            @endif
                        </p>
                    </div>
                    @if(auth()->user()->isAdmin() || auth()->user()->isAgent())
                    <div class="header-right">
                        <a href="{{ route('rooms.create') }}" class="btn btn-primary btn-icon-text">
                            <i class="mdi mdi-plus-circle me-1"></i> Add Room
                        </a>
                    </div>
                    @endif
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
                                <div class="card-title mb-3">All Rooms</div>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Property</th>
                                                <th>Room Type</th>
                                                <th>Room Size</th>
                                                <th>Floor</th>
                                                <th>Description</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($rooms as $room)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <a href="{{ route('properties.show', $room->property_id) }}"
                                                       class="text-primary fw-semibold">
                                                        {{ $room->property->title ?? 'N/A' }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info text-capitalize">
                                                        {{ $room->room_type }}
                                                    </span>
                                                </td>
                                                <td>{{ $room->room_size ?? '-' }}</td>
                                                <td>Floor {{ $room->floor_number }}</td>
                                                <td>{{ Str::limit($room->description, 40) ?? '-' }}</td>
                                                <td>
                                                    @if(auth()->user()->isAdmin() || (auth()->user()->isAgent() && $room->property->user_id == auth()->id()))
                                                    <a href="{{ route('rooms.edit', $room->id) }}"
                                                       class="btn btn-sm btn-outline-primary me-1">
                                                        <i class="mdi mdi-pencil"></i> Edit
                                                    </a>
                                                    <form action="{{ route('rooms.destroy', $room->id) }}"
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('Delete this room?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="mdi mdi-delete"></i> Delete
                                                        </button>
                                                    </form>
                                                    @else
                                                    <span class="text-muted small">View Only</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-4">
                                                    <i class="mdi mdi-home mdi-48px d-block mb-2"></i>
                                                    No rooms found.
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-3">{{ $rooms->links() }}</div>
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