<x-app-layout>
<div class="container-scroller">

    {{-- Sidebar --}}
    @include('partials.sidebar')

    <div class="container-fluid page-body-wrapper">
        {{-- Navbar --}}
          @include('partials.navbar')

        <div class="main-panel">
            <div class="content-wrapper">

                <div class="page-header mb-4">
                    <div class="header-left">
                        <h3 class="fw-bold mb-0">
                            <i class="mdi mdi-plus-circle me-2 text-primary"></i> Add New Property
                        </h3>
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
                    <div class="col-md-8 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title mb-4">Property Details</div>
                                <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Title</label>
                                        <input type="text" name="title"
                                               class="form-control @error('title') is-invalid @enderror"
                                               value="{{ old('title') }}"
                                               placeholder="e.g. Luxury Villa in Lahore">
                                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Type</label>
                                            <select name="type" class="form-select @error('type') is-invalid @enderror">
                                                <option value="">-- Select Type --</option>
                                                <option value="house" {{ old('type')=='house'?'selected':'' }}>House</option>
                                                <option value="apartment" {{ old('type')=='apartment'?'selected':'' }}>Apartment</option>
                                                <option value="shop" {{ old('type')=='shop'?'selected':'' }}>Shop</option>
                                                <option value="plot" {{ old('type')=='plot'?'selected':'' }}>Plot</option>
                                            </select>
                                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Status</label>
                                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                                <option value="">-- Select Status --</option>
                                                <option value="for_sale" {{ old('status')=='for_sale'?'selected':'' }}>For Sale</option>
                                                <option value="for_rent" {{ old('status')=='for_rent'?'selected':'' }}>For Rent</option>
                                            </select>
                                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Price (Rs.)</label>
                                            <input type="number" name="price"
                                                   class="form-control @error('price') is-invalid @enderror"
                                                   value="{{ old('price') }}"
                                                   placeholder="e.g. 5000000">
                                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Area</label>
                                            <input type="text" name="area"
                                                   class="form-control"
                                                   value="{{ old('area') }}"
                                                   placeholder="e.g. 5 Marla / 1000 sqft">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">City</label>
                                            <input type="text" name="city"
                                                   class="form-control @error('city') is-invalid @enderror"
                                                   value="{{ old('city') }}"
                                                   placeholder="e.g. Lahore">
                                            @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Address</label>
                                            <input type="text" name="address"
                                                   class="form-control @error('address') is-invalid @enderror"
                                                   value="{{ old('address') }}"
                                                   placeholder="e.g. DHA Phase 5">
                                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Bedrooms</label>
                                            <input type="number" name="bedrooms"
                                                   class="form-control"
                                                   value="{{ old('bedrooms', 0) }}"
                                                   min="0">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Bathrooms</label>
                                            <input type="number" name="bathrooms"
                                                   class="form-control"
                                                   value="{{ old('bathrooms', 0) }}"
                                                   min="0">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Description</label>
                                        <textarea name="description" rows="4"
                                                  class="form-control"
                                                  placeholder="Property description...">{{ old('description') }}</textarea>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">Property Image</label>
                                        <input type="file" name="image" class="form-control" accept="image/*">
                                        <small class="text-muted">JPG, PNG max 2MB</small>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="mdi mdi-check me-1"></i> Save Property
                                        </button>
                                        <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary">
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