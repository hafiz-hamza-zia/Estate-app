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
                            <i class="mdi mdi-plus-circle me-2 text-primary"></i> Add New Room
                        </h3>
                    </div>
                    <div class="header-right">
                        <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">
                            <i class="mdi mdi-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        @foreach($errors->all() as $error)
                            <p class="mb-0"><i class="mdi mdi-alert me-1"></i> {{ $error }}</p>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-7 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title mb-4">Room Details</div>
                                <form action="{{ route('rooms.store') }}" method="POST">
                                    @csrf

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Select Property</label>
                                        <select name="property_id" class="form-select @error('property_id') is-invalid @enderror">
                                            <option value="">-- Select Property --</option>
                                            @foreach($properties as $property)
                                                <option value="{{ $property->id }}"
                                                    {{ old('property_id') == $property->id ? 'selected' : '' }}>
                                                    {{ $property->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('property_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Room Type</label>
                                        <select name="room_type" class="form-select @error('room_type') is-invalid @enderror">
                                            <option value="">-- Select Room Type --</option>
                                            <option value="bedroom"  {{ old('room_type')=='bedroom'  ? 'selected':'' }}>Bedroom</option>
                                            <option value="bathroom" {{ old('room_type')=='bathroom' ? 'selected':'' }}>Bathroom</option>
                                            <option value="kitchen"  {{ old('room_type')=='kitchen'  ? 'selected':'' }}>Kitchen</option>
                                            <option value="lounge"   {{ old('room_type')=='lounge'   ? 'selected':'' }}>Lounge</option>
                                            <option value="other"    {{ old('room_type')=='other'    ? 'selected':'' }}>Other</option>
                                        </select>
                                        @error('room_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Room Size</label>
                                            <input type="text" name="room_size" class="form-control"
                                                   value="{{ old('room_size') }}"
                                                   placeholder="e.g. 200 sqft">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Floor Number</label>
                                            <input type="number" name="floor_number" class="form-control"
                                                   value="{{ old('floor_number', 0) }}" min="0">
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">Description</label>
                                        <textarea name="description" rows="3" class="form-control"
                                                  placeholder="Room description...">{{ old('description') }}</textarea>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="mdi mdi-check me-1"></i> Save Room
                                        </button>
                                        <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">
                                            <i class="mdi mdi-arrow-left me-1"></i> Cancel
                                        </a>
                                    </div>
                                </form>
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