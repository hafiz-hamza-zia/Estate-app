<x-app-layout>
<div class="container-scroller">

    {{-- ===== SIDEBAR ===== --}}
    @include('partials.sidebar')

    <div class="container-fluid page-body-wrapper">

        {{-- ===== NAVBAR ===== --}}
          @include('partials.navbar')
        {{-- Navbar End --}}

        <div class="main-panel">
            <div class="content-wrapper pb-0">

                {{-- Page Header --}}
                <div class="page-header flex-wrap">
                    <div class="header-left">
                        <h3 class="fw-bold mb-0">
                            Welcome, {{ auth()->user()->name }}!
                            <span class="badge bg-primary ms-2 text-capitalize">{{ auth()->user()->role->value }}</span>
                        </h3>
                    </div>
                    <div class="header-right d-flex flex-wrap mt-2 mt-sm-0">
                        <div class="d-flex align-items-center">
                            <a href="#"><p class="m-0 pe-3">Dashboard</p></a>
                        </div>
                    </div>
                </div>

                {{-- Stats Cards --}}
                <div class="row mt-4">
                    @if(auth()->user()->isAdmin())
                    <div class="col-sm-3 stretch-card grid-margin">
                        <div class="card">
                            <div class="card-body text-center py-4">
                                <i class="mdi mdi-account-multiple mdi-36px text-primary mb-2 d-block"></i>
                                <h3 class="fw-bold text-primary">{{ \App\Models\User::count() }}</h3>
                                <p class="text-muted mb-0">Total Users</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="col-sm-3 stretch-card grid-margin">
                        <div class="card">
                            <div class="card-body text-center py-4">
                                <i class="mdi mdi-home-city mdi-36px text-success mb-2 d-block"></i>
                                <h3 class="fw-bold text-success">
                                    @if(auth()->user()->isAgent())
                                        {{ \App\Models\Property::where('user_id', auth()->id())->count() }}
                                    @else
                                        {{ \App\Models\Property::count() }}
                                    @endif
                                </h3>
                                <p class="text-muted mb-0">
                                    {{ auth()->user()->isAgent() ? 'My Properties' : 'Total Properties' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-3 stretch-card grid-margin">
                        <div class="card">
                            <div class="card-body text-center py-4">
                                <i class="mdi mdi-tag mdi-36px text-warning mb-2 d-block"></i>
                                <h3 class="fw-bold text-warning">
                                    @if(auth()->user()->isAgent())
                                        {{ \App\Models\Property::where('user_id', auth()->id())->where('status','for_sale')->count() }}
                                    @else
                                        {{ \App\Models\Property::where('status','for_sale')->count() }}
                                    @endif
                                </h3>
                                <p class="text-muted mb-0">For Sale</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-3 stretch-card grid-margin">
                        <div class="card">
                            <div class="card-body text-center py-4">
                                <i class="mdi mdi-key mdi-36px text-info mb-2 d-block"></i>
                                <h3 class="fw-bold text-info">
                                    @if(auth()->user()->isAgent())
                                        {{ \App\Models\Property::where('user_id', auth()->id())->where('status','for_rent')->count() }}
                                    @else
                                        {{ \App\Models\Property::where('status','for_rent')->count() }}
                                    @endif
                                </h3>
                                <p class="text-muted mb-0">For Rent</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Charts Row --}}
                <div class="row">
                    <div class="col-xl-9 stretch-card grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between flex-wrap">
                                    <div>
                                        <div class="card-title mb-0">Sales Revenue</div>
                                        <h3 class="fw-bold mb-0">$32,409</h3>
                                    </div>
                                    <div>
                                        <div class="d-flex flex-wrap pt-2 justify-content-between sales-header-right">
                                            <div class="d-flex me-5">
                                                <button type="button" class="btn btn-social-icon btn-outline-sales">
                                                    <i class="mdi mdi-inbox-arrow-down"></i>
                                                </button>
                                                <div class="ps-2">
                                                    <h4 class="mb-0 fw-semibold head-count">$8,217</h4>
                                                    <span class="font-10 fw-semibold text-muted">TOTAL SALES</span>
                                                </div>
                                            </div>
                                            <div class="d-flex me-3 mt-2 mt-sm-0">
                                                <button type="button" class="btn btn-social-icon btn-outline-sales profit">
                                                    <i class="mdi mdi-cash text-info"></i>
                                                </button>
                                                <div class="ps-2">
                                                    <h4 class="mb-0 fw-semibold head-count">2,804</h4>
                                                    <span class="font-10 fw-semibold text-muted">TOTAL PROFIT</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-muted font-13 mt-2 mt-sm-0">Your sales monitoring dashboard template.</p>
                                <div class="flot-chart-wrapper">
                                    <div id="flotChart" class="flot-chart">
                                        <canvas class="flot-base"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 stretch-card grid-margin">
                        <div class="card card-img">
                            <div class="card-body d-flex align-items-center">
                                <div class="text-white">
                                    <h1 class="font-20 fw-semibold mb-0">Get premium</h1>
                                    <h1 class="font-20 fw-semibold">account!</h1>
                                    <p>to optimize your selling Product</p>
                                    <p class="font-10 fw-semibold">Enjoy the advantage of premium.</p>
                                    <button class="btn bg-white text-dark font-12">Get Premium</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Property Cards Row --}}
                <div class="row">
                    <div class="col-sm-4 stretch-card grid-margin">
                        <div class="card">
                            <div class="card-body p-0">
                                <img class="img-fluid w-100" src="{{ asset('assets/images/dashboard/img_1.jpg') }}" alt="">
                            </div>
                            <div class="card-body px-3 text-dark">
                                <div class="d-flex justify-content-between">
                                    <p class="text-muted font-13 mb-0">ENTIRE APARTMENT</p>
                                    <i class="mdi mdi-heart-outline"></i>
                                </div>
                                <h5 class="fw-semibold">Cosy Studio flat in London</h5>
                                <div class="d-flex justify-content-between fw-semibold">
                                    <p class="mb-0"><i class="mdi mdi-star star-color pe-1"></i>4.60 (35)</p>
                                    <p class="mb-0">$5,267/night</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 stretch-card grid-margin">
                        <div class="card">
                            <div class="card-body p-0">
                                <img class="img-fluid w-100" src="{{ asset('assets/images/dashboard/img_2.jpg') }}" alt="">
                            </div>
                            <div class="card-body px-3 text-dark">
                                <div class="d-flex justify-content-between">
                                    <p class="text-muted font-13 mb-0">ENTIRE APARTMENT</p>
                                    <i class="mdi mdi-heart-outline"></i>
                                </div>
                                <h5 class="fw-semibold">Victoria Bedsit Studio Ensuite</h5>
                                <div class="d-flex justify-content-between fw-semibold">
                                    <p class="mb-0"><i class="mdi mdi-star star-color pe-1"></i>4.83 (12)</p>
                                    <p class="mb-0">$6,144/night</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 stretch-card grid-margin">
                        <div class="card">
                            <div class="card-body p-0">
                                <img class="img-fluid w-100" src="{{ asset('assets/images/dashboard/img_3.jpg') }}" alt="">
                            </div>
                            <div class="card-body px-3 text-dark">
                                <div class="d-flex justify-content-between">
                                    <p class="text-muted font-13 mb-0">ENTIRE APARTMENT</p>
                                    <i class="mdi mdi-heart-outline"></i>
                                </div>
                                <h5 class="fw-semibold">Fabulous Huge Room</h5>
                                <div class="d-flex justify-content-between fw-semibold">
                                    <p class="mb-0"><i class="mdi mdi-star star-color pe-1"></i>3.83 (15)</p>
                                    <p class="mb-0">$5,267/night</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            {{-- content-wrapper ends --}}

            <footer class="footer">
                <div class="d-sm-flex justify-content-center justify-content-sm-between">
                    <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">
                        Copyright &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                    </span>
                </div>
            </footer>
        </div>
        {{-- main-panel ends --}}

    </div>
    {{-- page-body-wrapper ends --}}
</div>
{{-- container-scroller --}}

{{-- Scripts --}}
<script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('assets/vendors/chart.js/chart.umd.js') }}"></script>
<script src="{{ asset('assets/vendors/flot/jquery.flot.js') }}"></script>
<script src="{{ asset('assets/vendors/flot/jquery.flot.resize.js') }}"></script>
<script src="{{ asset('assets/vendors/flot/jquery.flot.categories.js') }}"></script>
<script src="{{ asset('assets/vendors/flot/jquery.flot.fillbetween.js') }}"></script>
<script src="{{ asset('assets/vendors/flot/jquery.flot.stack.js') }}"></script>
<script src="{{ asset('assets/js/jquery.cookie.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/js/off-canvas.js') }}"></script>
<script src="{{ asset('assets/js/misc.js') }}"></script>
<script src="{{ asset('assets/js/settings.js') }}"></script>
<script src="{{ asset('assets/js/todolist.js') }}"></script>
<script src="{{ asset('assets/js/hoverable-collapse.js') }}"></script>
<script src="{{ asset('assets/js/dashboard.js') }}"></script>

</x-app-layout>