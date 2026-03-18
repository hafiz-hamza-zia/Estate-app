<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>Property List - {{ config('app.name', 'Estate App') }}</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="{{ asset('makaan/img/favicon.ico') }}" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('makaan/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('makaan/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('makaan/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('makaan/css/style.css') }}" rel="stylesheet">
    <style>
        .filter-active { background-color: var(--primary) !important; color: #fff !important; }
        .page-header-bg {
            background: linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)),
                        url('{{ asset('makaan/img/carousel-1.jpg') }}') center/cover no-repeat;
            padding: 80px 0 60px;
        }
        .property-item img { transition: transform .4s; }
        .property-item:hover img { transform: scale(1.05); }
        .property-item { cursor: pointer; }
    </style>
</head>
<body>
<div class="container-fluid bg-white p-0">

    <!-- Spinner -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width:3rem;height:3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>

    <!-- Navbar -->
    <div class="container-fluid nav-bar bg-transparent">
        <nav class="navbar navbar-expand-lg bg-white navbar-light py-0 px-4">
            <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center text-center">
                <div class="icon p-2 me-2">
                    <img class="img-fluid" src="{{ asset('makaan/img/icon-deal.png') }}" alt="Icon" style="width:30px;height:30px;">
                </div>
                <h1 class="m-0 text-primary">{{ config('app.name', 'Estate App') }}</h1>
            </a>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto">
                    <a href="{{ url('/') }}" class="nav-item nav-link">Home</a>
                    <a href="{{ url('/#about') }}" class="nav-item nav-link">About</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown">Property</a>
                        <div class="dropdown-menu rounded-0 m-0">
                            <a href="{{ route('propertylist') }}" class="dropdown-item active">Property List</a>
                            <a href="{{ url('/#properties') }}" class="dropdown-item">Property Type</a>
                            <a href="{{ url('/#agents') }}" class="dropdown-item">Property Agent</a>
                        </div>
                    </div>
                    <a href="{{ url('/#agents') }}" class="nav-item nav-link">Agents</a>
                    <a href="{{ url('/#contact') }}" class="nav-item nav-link">Contact</a>
                </div>
               @if (Route::has('login'))
    @auth
        {{-- Dashboard button --}}
        <a href="{{ url('/dashboard') }}" class="btn btn-primary px-3 ms-3">
            <i class="fa fa-tachometer-alt me-2"></i>Dashboard
        </a>

        {{-- Logout button --}}
        <form action="{{ route('logout') }}" method="POST" class="d-inline ms-2">
            @csrf
            <button type="submit" class="btn btn-outline-danger px-3">
                <i class="fa fa-sign-out-alt me-2"></i>Logout
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="btn btn-primary px-3 ms-3">
            <i class="fa fa-sign-in-alt me-2"></i>Login
        </a>
    @endauth
@endif
            </div>
        </nav>
    </div>

    <!-- Page Header -->
    <div class="page-header-bg mb-0">
        <div class="container text-center text-white">
            <h1 class="display-4 fw-bold mb-2">Property Listing</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                    <li class="breadcrumb-item text-white active">Property List</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="container-fluid bg-primary py-4 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <form method="GET" action="{{ route('propertylist') }}">
                <div class="row g-2 align-items-center">
                    <div class="col-md-3">
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="form-control border-0 py-3" placeholder="Search by title...">
                    </div>
                    <div class="col-md-2">
                        <select name="type" class="form-select border-0 py-3">
                            <option value="">All Types</option>
                            @foreach(['apartment','villa','house','office','building','townhouse','shop','garage'] as $t)
                                <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>
                                    {{ ucfirst($t) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select border-0 py-3">
                            <option value="">All Status</option>
                            <option value="for_sale" {{ request('status') == 'for_sale' ? 'selected' : '' }}>For Sale</option>
                            <option value="for_rent" {{ request('status') == 'for_rent' ? 'selected' : '' }}>For Rent</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="city" class="form-select border-0 py-3">
                            <option value="">All Cities</option>
                            @foreach($cities as $city)
                                <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                                    {{ $city }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-dark border-0 w-100 py-3">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                    <div class="col-md-1">
                        <a href="{{ route('propertylist') }}" class="btn btn-light border-0 w-100 py-3" title="Reset">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Active Filters -->
    @if(request('type') || request('status') || request('city') || request('search'))
    <div class="container mt-3">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="text-muted me-2">Active filters:</span>
            @if(request('search'))
                <span class="badge bg-primary px-3 py-2">
                    Search: {{ request('search') }}
                    <a href="{{ route('propertylist', array_merge(request()->except('search', 'page'))) }}" class="text-white ms-2">×</a>
                </span>
            @endif
            @if(request('type'))
                <span class="badge bg-primary px-3 py-2">
                    Type: {{ ucfirst(request('type')) }}
                    <a href="{{ route('propertylist', array_merge(request()->except('type', 'page'))) }}" class="text-white ms-2">×</a>
                </span>
            @endif
            @if(request('status'))
                <span class="badge bg-primary px-3 py-2">
                    Status: {{ request('status') == 'for_sale' ? 'For Sale' : 'For Rent' }}
                    <a href="{{ route('propertylist', array_merge(request()->except('status', 'page'))) }}" class="text-white ms-2">×</a>
                </span>
            @endif
            @if(request('city'))
                <span class="badge bg-primary px-3 py-2">
                    City: {{ request('city') }}
                    <a href="{{ route('propertylist', array_merge(request()->except('city', 'page'))) }}" class="text-white ms-2">×</a>
                </span>
            @endif
        </div>
    </div>
    @endif

    <!-- Property Grid -->
    <div class="container-fluid py-5">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 text-muted">
                    Showing <span class="text-primary fw-bold">{{ $properties->firstItem() ?? 0 }}</span>
                    –
                    <span class="text-primary fw-bold">{{ $properties->lastItem() ?? 0 }}</span>
                    of
                    <span class="text-primary fw-bold">{{ $properties->total() }}</span> properties
                </h5>
            </div>

            <div class="row g-4">
                @forelse($properties as $property)
                <div class="col-lg-4 col-md-6 wow fadeInUp">
                    <div class="property-item rounded overflow-hidden shadow-sm">
                        <div class="position-relative overflow-hidden">

                            {{-- ✅ Image click → detail page --}}
                            <a href="{{ route('property.detail', $property->id) }}">
                                @if($property->image)
                                    <img class="img-fluid w-100"
                                         src="{{ asset('storage/'.$property->image) }}"
                                         alt="{{ $property->title }}"
                                         style="height:230px;object-fit:cover;">
                                @else
                                    <img class="img-fluid w-100"
                                         src="{{ asset('makaan/img/property-1.jpg') }}"
                                         alt="{{ $property->title }}"
                                         style="height:230px;object-fit:cover;">
                                @endif
                            </a>

                            <div class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">
                                {{ $property->status == 'for_sale' ? 'For Sale' : 'For Rent' }}
                            </div>
                            <div class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3 text-capitalize">
                                {{ $property->type }}
                            </div>
                        </div>

                        <div class="p-4 pb-0">
                            <h5 class="text-primary mb-3">Rs. {{ number_format($property->price) }}</h5>

                            {{-- ✅ Title click → detail page --}}
                            <a class="d-block h5 mb-2 text-dark text-decoration-none"
                               href="{{ route('property.detail', $property->id) }}">
                                {{ $property->title }}
                            </a>

                            <p class="text-muted mb-3">
                                <i class="fa fa-map-marker-alt text-primary me-2"></i>
                                {{ $property->address }}, {{ $property->city }}
                            </p>
                        </div>

                        <div class="d-flex border-top">
                            <small class="flex-fill text-center border-end py-2">
                                <i class="fa fa-ruler-combined text-primary me-1"></i>
                                {{ $property->area ?? 'N/A' }}
                            </small>
                            <small class="flex-fill text-center border-end py-2">
                                <i class="fa fa-bed text-primary me-1"></i>
                                {{ $property->bedrooms }} Bed
                            </small>
                            <small class="flex-fill text-center py-2">
                                <i class="fa fa-bath text-primary me-1"></i>
                                {{ $property->bathrooms }} Bath
                            </small>
                        </div>

                        {{-- ✅ View Detail Button --}}
                        <div class="p-3 border-top">
                            <a href="{{ route('property.detail', $property->id) }}"
                               class="btn btn-primary w-100 py-2">
                                <i class="fa fa-eye me-2"></i>View Detail
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <i class="fa fa-home fa-4x text-muted mb-3 d-block"></i>
                    <h4 class="text-muted">No Properties Found</h4>
                    <p class="text-muted">Try changing your search filters.</p>
                    <a href="{{ route('propertylist') }}" class="btn btn-primary mt-2">
                        <i class="fa fa-refresh me-2"></i>Show All Properties
                    </a>
                </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($properties->hasPages())
            <div class="d-flex justify-content-center mt-5">
                <nav>
                    <ul class="pagination">
                        @if($properties->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link"><i class="fa fa-chevron-left"></i></span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $properties->previousPageUrl() }}">
                                    <i class="fa fa-chevron-left"></i>
                                </a>
                            </li>
                        @endif
                        @foreach($properties->getUrlRange(1, $properties->lastPage()) as $page => $url)
                            <li class="page-item {{ $page == $properties->currentPage() ? 'active' : '' }}">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endforeach
                        @if($properties->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $properties->nextPageUrl() }}">
                                    <i class="fa fa-chevron-right"></i>
                                </a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link"><i class="fa fa-chevron-right"></i></span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
            @endif

        </div>
    </div>

    <!-- Footer -->
    <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Get In Touch</h5>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>123 Street, New York, USA</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+012 345 67890</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>info@example.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Quick Links</h5>
                    <a class="btn btn-link text-white-50" href="{{ url('/') }}">Home</a>
                    <a class="btn btn-link text-white-50" href="{{ url('/#about') }}">About Us</a>
                    <a class="btn btn-link text-white-50" href="{{ route('propertylist') }}">Property List</a>
                    <a class="btn btn-link text-white-50" href="{{ url('/#contact') }}">Contact Us</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Property Types</h5>
                    @foreach(['apartment','villa','house','office','shop','garage'] as $t)
                        <a class="btn btn-link text-white-50" href="{{ route('propertylist') }}?type={{ $t }}">
                            {{ ucfirst($t) }}
                        </a>
                    @endforeach
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Newsletter</h5>
                    <p>Subscribe to get the latest property updates.</p>
                    <div class="position-relative mx-auto" style="max-width:400px;">
                        <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                        <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="#">{{ config('app.name', 'Estate App') }}</a>, All Right Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="{{ url('/') }}">Home</a>
                            <a href="#">Cookies</a>
                            <a href="#">Help</a>
                            <a href="#">FAQs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('makaan/lib/wow/wow.min.js') }}"></script>
<script src="{{ asset('makaan/lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('makaan/lib/waypoints/waypoints.min.js') }}"></script>
<script src="{{ asset('makaan/lib/owlcarousel/owl.carousel.min.js') }}"></script>
<script src="{{ asset('makaan/js/main.js') }}"></script>
</body>
</html>