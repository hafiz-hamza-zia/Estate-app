<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ $property->title }} - {{ config('app.name', 'Estate App') }}</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="{{ asset('makaan/img/favicon.ico') }}" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('makaan/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('makaan/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('makaan/css/style.css') }}" rel="stylesheet">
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
                    <a href="{{ route('propertylist') }}" class="nav-item nav-link active">Properties</a>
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
    <div class="container-fluid page-header mb-5 p-0"
         style="background: linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
                url('{{ $property->image ? asset('storage/'.$property->image) : asset('makaan/img/carousel-1.jpg') }}')
                center/cover no-repeat; padding: 80px 0 60px;">
        <div class="container text-center text-white">
            <h1 class="display-5 fw-bold mb-2">{{ $property->title }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('propertylist') }}" class="text-white">Properties</a></li>
                    <li class="breadcrumb-item text-white active">{{ $property->title }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Property Detail -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-5">

                {{-- Left — Property Details --}}
                <div class="col-lg-8">

                    {{-- Main Image --}}
                    @if($property->image)
                        <img src="{{ asset('storage/'.$property->image) }}"
                             class="img-fluid rounded mb-4 w-100"
                             style="max-height:450px; object-fit:cover;" alt="{{ $property->title }}">
                    @else
                        <img src="{{ asset('makaan/img/property-1.jpg') }}"
                             class="img-fluid rounded mb-4 w-100"
                             style="max-height:450px; object-fit:cover;" alt="{{ $property->title }}">
                    @endif

                    {{-- Price + Badges --}}
                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                        <h2 class="text-primary fw-bold mb-0">Rs. {{ number_format($property->price) }}</h2>
                        <div>
                            @if($property->status == 'for_sale')
                                <span class="badge bg-success px-3 py-2 me-2">For Sale</span>
                            @else
                                <span class="badge bg-info px-3 py-2 me-2">For Rent</span>
                            @endif
                            <span class="badge bg-secondary px-3 py-2 text-capitalize">{{ $property->type }}</span>
                        </div>
                    </div>

                    {{-- Details --}}
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-4 text-primary">
                                <i class="fa fa-info-circle me-2"></i>Property Details
                            </h5>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <p class="text-muted mb-1">Title</p>
                                    <h6 class="fw-semibold">{{ $property->title }}</h6>
                                </div>
                                <div class="col-sm-6">
                                    <p class="text-muted mb-1">Type</p>
                                    <h6 class="fw-semibold text-capitalize">{{ $property->type }}</h6>
                                </div>
                                <div class="col-sm-6">
                                    <p class="text-muted mb-1">City</p>
                                    <h6 class="fw-semibold">
                                        <i class="fa fa-map-marker-alt text-primary me-2"></i>{{ $property->city }}
                                    </h6>
                                </div>
                                <div class="col-sm-6">
                                    <p class="text-muted mb-1">Address</p>
                                    <h6 class="fw-semibold">{{ $property->address }}</h6>
                                </div>
                                <div class="col-sm-4">
                                    <p class="text-muted mb-1">Area</p>
                                    <h6 class="fw-semibold">
                                        <i class="fa fa-ruler-combined text-primary me-2"></i>{{ $property->area ?? 'N/A' }}
                                    </h6>
                                </div>
                                <div class="col-sm-4">
                                    <p class="text-muted mb-1">Bedrooms</p>
                                    <h6 class="fw-semibold">
                                        <i class="fa fa-bed text-primary me-2"></i>{{ $property->bedrooms }} Bed
                                    </h6>
                                </div>
                                <div class="col-sm-4">
                                    <p class="text-muted mb-1">Bathrooms</p>
                                    <h6 class="fw-semibold">
                                        <i class="fa fa-bath text-primary me-2"></i>{{ $property->bathrooms }} Bath
                                    </h6>
                                </div>
                                @if($property->description)
                                <div class="col-12">
                                    <p class="text-muted mb-1">Description</p>
                                    <p>{{ $property->description }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Rooms Section --}}
                    @if($property->rooms->count() > 0)
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-4 text-primary">
                                <i class="fa fa-door-open me-2"></i>Rooms ({{ $property->rooms->count() }})
                            </h5>
                            <div class="row g-3">
                                @foreach($property->rooms as $room)
                                <div class="col-sm-6 col-md-4">
                                    <div class="border rounded p-3 text-center">
                                        <i class="fa fa-bed text-primary fa-2x mb-2"></i>
                                        <h6 class="fw-semibold text-capitalize mb-1">{{ $room->room_type }}</h6>
                                        @if($room->room_size)
                                            <small class="text-muted">{{ $room->room_size }}</small><br>
                                        @endif
                                        @if($room->floor_number !== null)
                                            <small class="text-muted">Floor {{ $room->floor_number }}</small>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                </div>

                {{-- Right — Agent Info + Contact --}}
                <div class="col-lg-4">

                    {{-- Agent Info Card --}}
                    <div class="card mb-4">
                        <div class="card-body text-center">
                            <h5 class="fw-bold mb-3 text-primary">
                                <i class="fa fa-user-tie me-2"></i>Property Agent
                            </h5>
                            <img src="{{ asset('makaan/img/team-1.jpg') }}"
                                 class="rounded-circle mb-3"
                                 width="80" height="80"
                                 style="object-fit:cover;" alt="Agent">
                            <h5 class="fw-bold mb-1">{{ $property->user->name ?? 'N/A' }}</h5>
                            <p class="text-muted mb-3">
                                <i class="fa fa-envelope me-2 text-primary"></i>
                                {{ $property->user->email ?? 'N/A' }}
                            </p>
                            <span class="badge bg-primary px-3 py-2">Agent</span>
                        </div>
                    </div>

                    {{-- Contact Agent --}}
                    <div class="card">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3 text-primary">
                                <i class="fa fa-comment me-2"></i>Contact Agent
                            </h5>

                            @if(session('success'))
                                <div class="alert alert-success">
                                    <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                                </div>
                            @endif

                            @auth
                                {{-- Logged in → Chat button --}}
                                <p class="text-muted small mb-3">
                                    <i class="fa fa-info-circle me-1"></i>
                                    Property: <strong>{{ $property->title }}</strong>
                                </p>
                                <a href="{{ route('conversation', [$property->id, auth()->id()]) }}"
                                   class="btn btn-primary w-100 py-2">
                                    <i class="fa fa-comments me-2"></i>Chat with Agent
                                </a>
                            @else
                                {{-- Not logged in → Login button --}}
                                <div class="text-center py-3">
                                    <i class="fa fa-lock fa-3x text-muted mb-3 d-block"></i>
                                    <p class="text-muted mb-3">Login karein agent se contact karne ke liye!</p>
                                    <a href="{{ route('login') }}" class="btn btn-primary w-100 py-2 mb-2">
                                        <i class="fa fa-sign-in-alt me-2"></i>Login to Contact Agent
                                    </a>
                                    <p class="text-muted mt-2 small">
                                        Account nahi hai?
                                        <a href="{{ route('register') }}" class="text-primary">Register</a>
                                    </p>
                                </div>
                            @endauth
                        </div>
                    </div>

                    {{-- Back Button --}}
                    <div class="mt-3">
                        <a href="{{ route('propertylist') }}" class="btn btn-outline-primary w-100 py-2">
                            <i class="fa fa-arrow-left me-2"></i>Back to Properties
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <h5 class="text-white mb-4">Get In Touch</h5>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>123 Street, New York, USA</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+012 345 67890</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>info@example.com</p>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5 class="text-white mb-4">Quick Links</h5>
                    <a class="btn btn-link text-white-50" href="{{ url('/') }}">Home</a>
                    <a class="btn btn-link text-white-50" href="{{ route('propertylist') }}">Properties</a>
                    <a class="btn btn-link text-white-50" href="{{ url('/#about') }}">About Us</a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5 class="text-white mb-4">Newsletter</h5>
                    <p>Subscribe to get latest property updates.</p>
                    <div class="position-relative">
                        <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                        <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row py-3">
                    <div class="col-md-6 text-center text-md-start">
                        &copy; <a class="border-bottom" href="#">{{ config('app.name', 'Estate App') }}</a>, All Right Reserved.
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
<script src="{{ asset('makaan/js/main.js') }}"></script>
</body>
</html>