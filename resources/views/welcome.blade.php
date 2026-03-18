<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <title>{{ config('app.name', 'Estate App') }} - Real Estate</title>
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
</head>

<body>
    <div class="container-fluid bg-white p-0">

        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

        <!-- Navbar Start -->
        <div class="container-fluid nav-bar bg-transparent">
            <nav class="navbar navbar-expand-lg bg-white navbar-light py-0 px-4">
                <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center text-center">
                    <div class="icon p-2 me-2">
                        <img class="img-fluid" src="{{ asset('makaan/img/icon-deal.png') }}" alt="Icon" style="width: 30px; height: 30px;">
                    </div>
                    <h1 class="m-0 text-primary">{{ config('app.name', 'Estate App') }}</h1>
                </a>
                <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto">
                        <a href="{{ url('/') }}" class="nav-item nav-link active">Home</a>
                        <a href="#about" class="nav-item nav-link">About</a>

                        {{-- Property Dropdown --}}
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Property</a>
                            <div class="dropdown-menu rounded-0 m-0">
                                <a href="{{ route('propertylist') }}" class="dropdown-item">Property List</a>
                                <a href="#properties" class="dropdown-item">Property Type</a>
                                <a href="#agents" class="dropdown-item">Property Agent</a>
                            </div>
                        </div>

                        <a href="#agents" class="nav-item nav-link">Agents</a>
                        <a href="#contact" class="nav-item nav-link">Contact</a>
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
        <!-- Navbar End -->

        <!-- Header Start -->
        <div class="container-fluid header bg-white p-0">
            <div class="row g-0 align-items-center flex-column-reverse flex-md-row">
                <div class="col-md-6 p-5 mt-lg-5">
                    <h1 class="display-5 animated fadeIn mb-4">Find A <span class="text-primary">Perfect Home</span> To Live With Your Family</h1>
                    <p class="animated fadeIn mb-4 pb-2">Vero elitr justo clita lorem. Ipsum dolor at sed stet sit diam no. Kasd rebum ipsum et diam justo clita et kasd rebum sea elitr.</p>
                    <a href="{{ Route::has('login') ? route('login') : '#' }}" class="btn btn-primary py-3 px-5 me-3 animated fadeIn">Get Started</a>
                </div>
                <div class="col-md-6 animated fadeIn">
                    <div class="owl-carousel header-carousel">
                        <div class="owl-carousel-item">
                            <img class="img-fluid" src="{{ asset('makaan/img/carousel-1.jpg') }}" alt="">
                        </div>
                        <div class="owl-carousel-item">
                            <img class="img-fluid" src="{{ asset('makaan/img/carousel-2.jpg') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Header End -->

        <!-- Search Start -->
        <div class="container-fluid bg-primary mb-5 wow fadeIn" data-wow-delay="0.1s" style="padding: 35px;">
            <div class="container">
                <div class="row g-2">
                    <div class="col-md-10">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <input type="text" class="form-control border-0 py-3" placeholder="Search Keyword">
                            </div>
                            <div class="col-md-4">
                                <select class="form-select border-0 py-3">
                                    <option selected>Property Type</option>
                                    <option value="1">House</option>
                                    <option value="2">Apartment</option>
                                    <option value="3">Shop</option>
                                    <option value="4">Plot</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select class="form-select border-0 py-3">
                                    <option selected>Location</option>
                                    <option value="1">Lahore</option>
                                    <option value="2">Karachi</option>
                                    <option value="3">Islamabad</option>
                                    <option value="4">Peshawar</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-dark border-0 w-100 py-3">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Search End -->

        <!-- Category Start -->
        <div class="container-fluid py-5" id="properties">
            <div class="container">
                <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                    <h1 class="mb-3">Property Types</h1>
                    <p>Eirmod sed ipsum dolor sit rebum labore magna erat. Tempor ut dolore lorem kasd vero ipsum sit eirmod sit. Ipsum diam justo sed rebum vero dolor duo.</p>
                </div>
                <div class="row g-4">
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                        <a class="cat-item d-block bg-light text-center rounded p-3" href="{{ route('propertylist') }}?type=apartment">
                            <div class="rounded p-4">
                                <div class="icon mb-3"><img class="img-fluid" src="{{ asset('makaan/img/icon-apartment.png') }}" alt="Icon"></div>
                                <h6>Apartment</h6><span>123 Properties</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                        <a class="cat-item d-block bg-light text-center rounded p-3" href="{{ route('propertylist') }}?type=villa">
                            <div class="rounded p-4">
                                <div class="icon mb-3"><img class="img-fluid" src="{{ asset('makaan/img/icon-villa.png') }}" alt="Icon"></div>
                                <h6>Villa</h6><span>123 Properties</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                        <a class="cat-item d-block bg-light text-center rounded p-3" href="{{ route('propertylist') }}?type=house">
                            <div class="rounded p-4">
                                <div class="icon mb-3"><img class="img-fluid" src="{{ asset('makaan/img/icon-house.png') }}" alt="Icon"></div>
                                <h6>Home</h6><span>123 Properties</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                        <a class="cat-item d-block bg-light text-center rounded p-3" href="{{ route('propertylist') }}?type=office">
                            <div class="rounded p-4">
                                <div class="icon mb-3"><img class="img-fluid" src="{{ asset('makaan/img/icon-housing.png') }}" alt="Icon"></div>
                                <h6>Office</h6><span>123 Properties</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                        <a class="cat-item d-block bg-light text-center rounded p-3" href="{{ route('propertylist') }}?type=building">
                            <div class="rounded p-4">
                                <div class="icon mb-3"><img class="img-fluid" src="{{ asset('makaan/img/icon-building.png') }}" alt="Icon"></div>
                                <h6>Building</h6><span>123 Properties</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                        <a class="cat-item d-block bg-light text-center rounded p-3" href="{{ route('propertylist') }}?type=townhouse">
                            <div class="rounded p-4">
                                <div class="icon mb-3"><img class="img-fluid" src="{{ asset('makaan/img/icon-neighborhood.png') }}" alt="Icon"></div>
                                <h6>Townhouse</h6><span>123 Properties</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                        <a class="cat-item d-block bg-light text-center rounded p-3" href="{{ route('propertylist') }}?type=shop">
                            <div class="rounded p-4">
                                <div class="icon mb-3"><img class="img-fluid" src="{{ asset('makaan/img/icon-condominium.png') }}" alt="Icon"></div>
                                <h6>Shop</h6><span>123 Properties</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                        <a class="cat-item d-block bg-light text-center rounded p-3" href="{{ route('propertylist') }}?type=garage">
                            <div class="rounded p-4">
                                <div class="icon mb-3"><img class="img-fluid" src="{{ asset('makaan/img/icon-luxury.png') }}" alt="Icon"></div>
                                <h6>Garage</h6><span>123 Properties</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Category End -->

        <!-- About Start -->
        <div class="container-fluid py-5" id="about">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                        <div class="about-img position-relative overflow-hidden p-5 pe-0">
                            <img class="img-fluid w-100" src="{{ asset('makaan/img/about.jpg') }}" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                        <h1 class="mb-4">#1 Place To Find The Perfect Property</h1>
                        <p class="mb-4">Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos. Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo magna dolore erat amet</p>
                        <p><i class="fa fa-check text-primary me-3"></i>Tempor erat elitr rebum at clita</p>
                        <p><i class="fa fa-check text-primary me-3"></i>Aliqu diam amet diam et eos</p>
                        <p><i class="fa fa-check text-primary me-3"></i>Clita duo justo magna dolore erat amet</p>
                        <a class="btn btn-primary py-3 px-5 mt-3" href="">Read More</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->

        <!-- Property List Start -->
        <div class="container-fluid py-5">
            <div class="container">
                <div class="row g-0 gx-5 align-items-end">
                    <div class="col-lg-6">
                        <div class="text-start mx-auto mb-5 wow slideInLeft" data-wow-delay="0.1s">
                            <h1 class="mb-3">Property Listing</h1>
                            <p>Eirmod sed ipsum dolor sit rebum labore magna erat.</p>
                        </div>
                    </div>
                    <div class="col-lg-6 text-start text-lg-end wow slideInRight" data-wow-delay="0.1s">
                        <ul class="nav nav-pills d-inline-flex justify-content-end mb-5">
                            <li class="nav-item me-2">
                                <a class="btn btn-outline-primary active" data-bs-toggle="pill" href="#tab-1">All</a>
                            </li>
                            <li class="nav-item me-2">
                                <a class="btn btn-outline-primary" data-bs-toggle="pill" href="#tab-2">For Sale</a>
                            </li>
                            <li class="nav-item me-0">
                                <a class="btn btn-outline-primary" data-bs-toggle="pill" href="#tab-3">For Rent</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="tab-content">

                    {{-- ALL --}}
                    <div id="tab-1" class="tab-pane fade show p-0 active">
                        <div class="row g-4">
                            @forelse($properties as $property)
                                <div class="col-lg-4 col-md-6 wow fadeInUp">
                                    <div class="property-item rounded overflow-hidden">
                                        <div class="position-relative overflow-hidden">
                                            @if($property->image)
                                                <a href="#"><img class="img-fluid" src="{{ asset('storage/'.$property->image) }}" alt="" style="height:250px; object-fit:cover; width:100%;"></a>
                                            @else
                                                <a href="#"><img class="img-fluid" src="{{ asset('makaan/img/property-1.jpg') }}" alt="" style="height:250px; object-fit:cover; width:100%;"></a>
                                            @endif
                                            <div class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">
                                                {{ $property->status == 'for_sale' ? 'For Sale' : 'For Rent' }}
                                            </div>
                                            <div class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3 text-capitalize">
                                                {{ $property->type }}
                                            </div>
                                        </div>
                                        <div class="p-4 pb-0">
                                            <h5 class="text-primary mb-3">Rs. {{ number_format($property->price) }}</h5>
                                            <a class="d-block h5 mb-2" href="#">{{ $property->title }}</a>
                                            <p><i class="fa fa-map-marker-alt text-primary me-2"></i>{{ $property->address }}, {{ $property->city }}</p>
                                        </div>
                                        <div class="d-flex border-top">
                                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-ruler-combined text-primary me-2"></i>{{ $property->area ?? 'N/A' }}</small>
                                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-bed text-primary me-2"></i>{{ $property->bedrooms }} Bed</small>
                                            <small class="flex-fill text-center py-2"><i class="fa fa-bath text-primary me-2"></i>{{ $property->bathrooms }} Bath</small>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center">
                                    <p class="text-muted">No properties found.</p>
                                </div>
                            @endforelse
                            <div class="col-12 text-center wow fadeInUp">
                                <a class="btn btn-primary py-3 px-5" href="{{ route('propertylist') }}">Browse More Property</a>
                            </div>
                        </div>
                    </div>

                    {{-- FOR SALE --}}
                    <div id="tab-2" class="tab-pane fade p-0">
                        <div class="row g-4">
                            @foreach($properties->where('status','for_sale') as $property)
                                <div class="col-lg-4 col-md-6 wow fadeInUp">
                                    <div class="property-item rounded overflow-hidden">
                                        <div class="position-relative overflow-hidden">
                                            @if($property->image)
                                                <img class="img-fluid w-100" src="{{ asset('storage/'.$property->image) }}" style="height:250px; object-fit:cover;">
                                            @else
                                                <img class="img-fluid w-100" src="{{ asset('makaan/img/property-1.jpg') }}" style="height:250px; object-fit:cover;">
                                            @endif
                                            <div class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">For Sale</div>
                                            <div class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3 text-capitalize">{{ $property->type }}</div>
                                        </div>
                                        <div class="p-4 pb-0">
                                            <h5 class="text-primary mb-3">Rs. {{ number_format($property->price) }}</h5>
                                            <a class="d-block h5 mb-2" href="#">{{ $property->title }}</a>
                                            <p><i class="fa fa-map-marker-alt text-primary me-2"></i>{{ $property->address }}, {{ $property->city }}</p>
                                        </div>
                                        <div class="d-flex border-top">
                                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-ruler-combined text-primary me-2"></i>{{ $property->area ?? 'N/A' }}</small>
                                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-bed text-primary me-2"></i>{{ $property->bedrooms }} Bed</small>
                                            <small class="flex-fill text-center py-2"><i class="fa fa-bath text-primary me-2"></i>{{ $property->bathrooms }} Bath</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <div class="col-12 text-center">
                                <a class="btn btn-primary py-3 px-5" href="{{ route('propertylist') }}?status=for_sale">Browse More</a>
                            </div>
                        </div>
                    </div>

                    {{-- FOR RENT --}}
                    <div id="tab-3" class="tab-pane fade p-0">
                        <div class="row g-4">
                            @foreach($properties->where('status','for_rent') as $property)
                                <div class="col-lg-4 col-md-6 wow fadeInUp">
                                    <div class="property-item rounded overflow-hidden">
                                        <div class="position-relative overflow-hidden">
                                            @if($property->image)
                                                <img class="img-fluid w-100" src="{{ asset('storage/'.$property->image) }}" style="height:250px; object-fit:cover;">
                                            @else
                                                <img class="img-fluid w-100" src="{{ asset('makaan/img/property-2.jpg') }}" style="height:250px; object-fit:cover;">
                                            @endif
                                            <div class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">For Rent</div>
                                            <div class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3 text-capitalize">{{ $property->type }}</div>
                                        </div>
                                        <div class="p-4 pb-0">
                                            <h5 class="text-primary mb-3">Rs. {{ number_format($property->price) }}</h5>
                                            <a class="d-block h5 mb-2" href="#">{{ $property->title }}</a>
                                            <p><i class="fa fa-map-marker-alt text-primary me-2"></i>{{ $property->address }}, {{ $property->city }}</p>
                                        </div>
                                        <div class="d-flex border-top">
                                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-ruler-combined text-primary me-2"></i>{{ $property->area ?? 'N/A' }}</small>
                                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-bed text-primary me-2"></i>{{ $property->bedrooms }} Bed</small>
                                            <small class="flex-fill text-center py-2"><i class="fa fa-bath text-primary me-2"></i>{{ $property->bathrooms }} Bath</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <div class="col-12 text-center">
                                <a class="btn btn-primary py-3 px-5" href="{{ route('propertylist') }}?status=for_rent">Browse More</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- Property List End -->

        <!-- Call to Action Start -->
        <div class="container-fluid py-5" id="contact">
            <div class="container">
                <div class="bg-light rounded p-3">
                    <div class="bg-white rounded p-4" style="border: 1px dashed rgba(0, 185, 142, .3)">
                        <div class="row g-5 align-items-center">
                            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                                <img class="img-fluid rounded w-100" src="{{ asset('makaan/img/call-to-action.jpg') }}" alt="">
                            </div>
                            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                                <div class="mb-4">
                                    <h1 class="mb-3">Contact With Our Certified Agent</h1>
                                    <p>Eirmod sed ipsum dolor sit rebum magna erat. Tempor lorem kasd vero ipsum sit sit diam justo sed vero dolor duo.</p>
                                </div>
                                <a href="" class="btn btn-primary py-3 px-4 me-2"><i class="fa fa-phone-alt me-2"></i>Make A Call</a>
                                <a href="" class="btn btn-dark py-3 px-4"><i class="fa fa-calendar-alt me-2"></i>Get Appoinment</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Call to Action End -->

        <!-- Team Start -->
        <div class="container-fluid py-5" id="agents">
            <div class="container">
                <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                    <h1 class="mb-3">Property Agents</h1>
                    <p>Eirmod sed ipsum dolor sit rebum labore magna erat. Tempor ut dolore lorem kasd vero ipsum sit eirmod sit. Ipsum diam justo sed rebum vero dolor duo.</p>
                </div>
                <div class="row g-4">
                    @foreach([['team-1','0.1s'],['team-2','0.3s'],['team-3','0.5s'],['team-4','0.7s']] as $t)
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="{{ $t[1] }}">
                        <div class="team-item rounded overflow-hidden">
                            <div class="position-relative">
                                <img class="img-fluid" src="{{ asset('makaan/img/'.$t[0].'.jpg') }}" alt="">
                                <div class="position-absolute start-50 top-100 translate-middle d-flex align-items-center">
                                    <a class="btn btn-square mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-square mx-1" href=""><i class="fab fa-twitter"></i></a>
                                    <a class="btn btn-square mx-1" href=""><i class="fab fa-instagram"></i></a>
                                </div>
                            </div>
                            <div class="text-center p-4 mt-3">
                                <h5 class="fw-bold mb-0">Full Name</h5>
                                <small>Designation</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- Team End -->

        <!-- Testimonial Start -->
        <div class="container-fluid py-5">
            <div class="container">
                <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                    <h1 class="mb-3">Our Clients Say!</h1>
                    <p>Eirmod sed ipsum dolor sit rebum labore magna erat. Tempor ut dolore lorem kasd vero ipsum sit eirmod sit. Ipsum diam justo sed rebum vero dolor duo.</p>
                </div>
                <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
                    @foreach([1,2,3] as $i)
                    <div class="testimonial-item bg-light rounded p-3">
                        <div class="bg-white border rounded p-4">
                            <p>Tempor stet labore dolor clita stet diam amet ipsum dolor duo ipsum rebum stet dolor amet diam stet. Est stet ea lorem amet est kasd kasd erat eos</p>
                            <div class="d-flex align-items-center">
                                <img class="img-fluid flex-shrink-0 rounded" src="{{ asset('makaan/img/testimonial-'.$i.'.jpg') }}" style="width: 45px; height: 45px;">
                                <div class="ps-3">
                                    <h6 class="fw-bold mb-1">Client Name</h6>
                                    <small>Profession</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- Testimonial End -->

        <!-- Footer Start -->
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
                        <a class="btn btn-link text-white-50" href="{{ url('/#about') }}">About Us</a>
                        <a class="btn btn-link text-white-50" href="{{ url('/#contact') }}">Contact Us</a>
                        <a class="btn btn-link text-white-50" href="{{ route('propertylist') }}">Property List</a>
                        <a class="btn btn-link text-white-50" href="#">Privacy Policy</a>
                        <a class="btn btn-link text-white-50" href="#">Terms & Condition</a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h5 class="text-white mb-4">Photo Gallery</h5>
                        <div class="row g-2 pt-2">
                            @foreach([1,2,3,4,5,6] as $i)
                            <div class="col-4">
                                <img class="img-fluid rounded bg-light p-1" src="{{ asset('makaan/img/property-'.$i.'.jpg') }}" alt="">
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h5 class="text-white mb-4">Newsletter</h5>
                        <p>Dolor amet sit justo amet elitr clita ipsum elitr est.</p>
                        <div class="position-relative mx-auto" style="max-width: 400px;">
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
                                <a href="#">FQAs</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->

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