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
                            <i class="mdi mdi-office-building me-2 text-primary"></i> {{ $property->title }}
                        </h3>
                    </div>
                    <div class="header-right">
                        <a href="{{ route('properties.edit', $property->id) }}" class="btn btn-primary me-2">
                            <i class="mdi mdi-pencil me-1"></i> Edit
                        </a>
                        <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary">
                            <i class="mdi mdi-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>

                <div class="row">
                    {{-- Property Details --}}
                    <div class="col-md-8 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                @if($property->image)
                                    <img src="{{ asset('storage/'.$property->image) }}"
                                         class="img-fluid rounded mb-4 w-100"
                                         style="max-height:300px; object-fit:cover;" alt="">
                                @endif
                                <div class="card-title mb-3">Property Details</div>
                                <div class="row">
                                    <div class="col-sm-6 mb-3">
                                        <p class="text-muted mb-1">Title</p>
                                        <h6 class="fw-semibold">{{ $property->title }}</h6>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <p class="text-muted mb-1">Type</p>
                                        <span class="badge bg-secondary text-capitalize">{{ $property->type }}</span>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <p class="text-muted mb-1">Status</p>
                                        @if($property->status == 'for_sale')
                                            <span class="badge bg-success">For Sale</span>
                                        @else
                                            <span class="badge bg-info">For Rent</span>
                                        @endif
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <p class="text-muted mb-1">Price</p>
                                        <h6 class="fw-semibold text-primary">Rs. {{ number_format($property->price) }}</h6>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <p class="text-muted mb-1">City</p>
                                        <h6 class="fw-semibold">{{ $property->city }}</h6>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <p class="text-muted mb-1">Address</p>
                                        <h6 class="fw-semibold">{{ $property->address }}</h6>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <p class="text-muted mb-1">Area</p>
                                        <h6 class="fw-semibold">{{ $property->area ?? 'N/A' }}</h6>
                                    </div>
                                    <div class="col-sm-3 mb-3">
                                        <p class="text-muted mb-1">Bedrooms</p>
                                        <h6 class="fw-semibold"><i class="mdi mdi-bed me-1"></i>{{ $property->bedrooms }}</h6>
                                    </div>
                                    <div class="col-sm-3 mb-3">
                                        <p class="text-muted mb-1">Bathrooms</p>
                                        <h6 class="fw-semibold"><i class="mdi mdi-shower me-1"></i>{{ $property->bathrooms }}</h6>
                                    </div>
                                    @if($property->description)
                                    <div class="col-12 mb-3">
                                        <p class="text-muted mb-1">Description</p>
                                        <p>{{ $property->description }}</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Rooms List --}}
                    <div class="col-md-4 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-3">
                                    <div class="card-title mb-0">Rooms ({{ $rooms->count() }})</div>
                                    <a href="{{ route('rooms.create') }}" class="btn btn-sm btn-primary">
                                        <i class="mdi mdi-plus"></i> Add Room
                                    </a>
                                </div>
                                @forelse($rooms as $room)
                                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                    <div>
                                        <span class="badge bg-info text-capitalize me-2">{{ $room->room_type }}</span>
                                        <small class="text-muted">Floor {{ $room->floor_number }}</small>
                                        @if($room->room_size)
                                            <small class="text-muted d-block">{{ $room->room_size }}</small>
                                        @endif
                                    </div>
                                    <div>
                                        <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                            <i class="mdi mdi-pencil"></i>
                                        </a>
                                        <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Delete room?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                @empty
                                <p class="text-muted text-center py-3">No rooms added yet.</p>
                                @endforelse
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