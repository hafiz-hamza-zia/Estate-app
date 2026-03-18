<x-app-layout>
<div class="container-scroller">

   @include('partials.sidebar')

    <div class="container-fluid page-body-wrapper">
          @include('partials.navbar')

        <div class="main-panel">
            <div class="content-wrapper">

                <div class="page-header mb-4">
                    <h3 class="fw-bold mb-0">
                        <i class="mdi mdi-pencil me-2 text-primary"></i> Edit Property
                    </h3>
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
                                <div class="card-title mb-4">Edit Property Details</div>
                                <form action="{{ route('properties.update', $property->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf @method('PUT')

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Title</label>
                                        <input type="text" name="title"
                                               class="form-control @error('title') is-invalid @enderror"
                                               value="{{ old('title', $property->title) }}">
                                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Type</label>
                                            <select name="type" class="form-select @error('type') is-invalid @enderror">
                                                <option value="house" {{ $property->type=='house'?'selected':'' }}>House</option>
                                                <option value="apartment" {{ $property->type=='apartment'?'selected':'' }}>Apartment</option>
                                                <option value="shop" {{ $property->type=='shop'?'selected':'' }}>Shop</option>
                                                <option value="plot" {{ $property->type=='plot'?'selected':'' }}>Plot</option>
                                            </select>
                                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Status</label>
                                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                                <option value="for_sale" {{ $property->status=='for_sale'?'selected':'' }}>For Sale</option>
                                                <option value="for_rent" {{ $property->status=='for_rent'?'selected':'' }}>For Rent</option>
                                            </select>
                                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Price (Rs.)</label>
                                            <input type="number" name="price"
                                                   class="form-control @error('price') is-invalid @enderror"
                                                   value="{{ old('price', $property->price) }}">
                                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Area</label>
                                            <input type="text" name="area" class="form-control"
                                                   value="{{ old('area', $property->area) }}">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">City</label>
                                            <input type="text" name="city"
                                                   class="form-control @error('city') is-invalid @enderror"
                                                   value="{{ old('city', $property->city) }}">
                                            @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Address</label>
                                            <input type="text" name="address"
                                                   class="form-control @error('address') is-invalid @enderror"
                                                   value="{{ old('address', $property->address) }}">
                                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Bedrooms</label>
                                            <input type="number" name="bedrooms" class="form-control"
                                                   value="{{ old('bedrooms', $property->bedrooms) }}" min="0">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Bathrooms</label>
                                            <input type="number" name="bathrooms" class="form-control"
                                                   value="{{ old('bathrooms', $property->bathrooms) }}" min="0">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Description</label>
                                        <textarea name="description" rows="4" class="form-control">{{ old('description', $property->description) }}</textarea>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">Property Image</label>
                                        @if($property->image)
                                            <div class="mb-2">
                                                <img src="{{ asset('storage/'.$property->image) }}"
                                                     width="100" class="rounded" alt="Current Image">
                                                <small class="text-muted d-block">Current image</small>
                                            </div>
                                        @endif
                                        <input type="file" name="image" class="form-control" accept="image/*">
                                        <small class="text-muted">Leave empty to keep current image</small>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="mdi mdi-check me-1"></i> Update Property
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