<x-app-layout>
<div class="container-scroller">
 @include('partials.sidebar')

    {{-- Sidebar --}}
  

    <div class="container-fluid page-body-wrapper">
        {{-- Navbar --}}
       @include('partials.navbar')

        <div class="main-panel">
            <div class="content-wrapper">

                {{-- Header --}}
                <div class="page-header flex-wrap mb-4">
                    <div class="header-left">
                        <h3 class="fw-bold mb-0">
                            <i class="mdi mdi-office-building me-2 text-primary"></i> Properties
                        </h3>
                        <p class="text-muted mb-0">
                            @if(auth()->user()->isUser())
                                Browse all properties
                            @else
                                Manage all properties
                            @endif
                        </p>
                    </div>
                    {{-- Sirf Admin + Agent ko Add button --}}
                    @if(auth()->user()->isAdmin() || auth()->user()->isAgent())
                    <div class="header-right">
                        <a href="{{ route('properties.create') }}" class="btn btn-primary btn-icon-text">
                            <i class="mdi mdi-plus-circle me-1"></i> Add Property
                        </a>
                    </div>
                    @endif
                </div>

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="mdi mdi-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Stats Cards --}}
                <div class="row mb-4">
                    <div class="col-sm-4">
                        <div class="card text-center py-3">
                            <div class="card-body">
                                <h2 class="fw-bold text-primary">{{ $properties->total() }}</h2>
                                <p class="text-muted mb-0">Total Properties</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card text-center py-3">
                            <div class="card-body">
                                <h2 class="fw-bold text-success">{{ $properties->where('status','for_sale')->count() }}</h2>
                                <p class="text-muted mb-0">For Sale</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card text-center py-3">
                            <div class="card-body">
                                <h2 class="fw-bold text-info">{{ $properties->where('status','for_rent')->count() }}</h2>
                                <p class="text-muted mb-0">For Rent</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Properties Table --}}
                <div class="row">
                    <div class="col-12 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title mb-3">All Properties</div>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Image</th>
                                                <th>Title</th>
                                                <th>Type</th>
                                                <th>Status</th>
                                                <th>Price</th>
                                                <th>City</th>
                                                <th>Rooms</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($properties as $property)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    @if($property->image)
                                                        <img src="{{ asset('storage/'.$property->image) }}"
                                                             width="50" height="50"
                                                             class="rounded" style="object-fit:cover;" alt="">
                                                    @else
                                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                             style="width:50px;height:50px;">
                                                            <i class="mdi mdi-image text-muted"></i>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="fw-semibold">{{ $property->title }}</td>
                                                <td>
                                                    <span class="badge bg-secondary text-capitalize">
                                                        {{ $property->type }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($property->status == 'for_sale')
                                                        <span class="badge bg-success">For Sale</span>
                                                    @else
                                                        <span class="badge bg-info">For Rent</span>
                                                    @endif
                                                </td>
                                                <td class="fw-semibold">Rs. {{ number_format($property->price) }}</td>
                                                <td>{{ $property->city }}</td>
                                                <td>
                                                    <span class="badge bg-primary">
                                                        {{ $property->rooms->count() }} Rooms
                                                    </span>
                                                </td>
                                                <td>
                                                    {{-- View - sab dekh sakte hain --}}
                                                    <a href="{{ route('properties.show', $property->id) }}"
                                                       class="btn btn-sm btn-outline-info me-1">
                                                        <i class="mdi mdi-eye"></i>
                                                    </a>

                                                    {{-- Edit/Delete - sirf Admin + Agent (apni property) --}}
                                                    @if(auth()->user()->isAdmin() || (auth()->user()->isAgent() && $property->user_id == auth()->id()))
                                                    <a href="{{ route('properties.edit', $property->id) }}"
                                                       class="btn btn-sm btn-outline-primary me-1">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('properties.destroy', $property->id) }}"
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('Delete this property?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="mdi mdi-delete"></i>
                                                        </button>
                                                    </form>
                                                    @endif
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="9" class="text-center text-muted py-4">
                                                    <i class="mdi mdi-office-building mdi-48px d-block mb-2"></i>
                                                    No properties found.
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-3">{{ $properties->links() }}</div>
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