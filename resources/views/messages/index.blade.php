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
                            <i class="mdi mdi-message-text me-2 text-primary"></i> Messages
                        </h3>
                        <p class="text-muted mb-0">Property inquiries from users</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title mb-3">
                                    All Conversations
                                    @if(count($conversations) > 0)
                                        <span class="badge bg-primary ms-2">{{ count($conversations) }}</span>
                                    @endif
                                </div>

                                @forelse($conversations as $conv)
                                @php $msg = $conv->last_message; @endphp
                                @if($msg)
                                <div class="border rounded p-4 mb-3"
                                     style="{{ !$msg->is_read ? 'background:#f0f4ff; border-color:#4B49AC !important;' : '' }}">
                                    <div class="row g-3 align-items-center">

                                        {{-- Property --}}
                                        <div class="col-md-4">
                                            <div class="d-flex align-items-center gap-2">
                                                @if($msg->property && $msg->property->image)
                                                    <img src="{{ asset('storage/'.$msg->property->image) }}"
                                                         class="rounded" width="55" height="55"
                                                         style="object-fit:cover;" alt="">
                                                @else
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                         style="width:55px;height:55px;">
                                                        <i class="mdi mdi-home-city text-primary mdi-24px"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <p class="text-muted small mb-0">Property</p>
                                                    <h6 class="fw-bold mb-1 text-primary">
                                                        {{ $msg->property->title ?? 'N/A' }}
                                                    </h6>
                                                    @if($msg->property)
                                                    <div class="d-flex gap-1">
                                                        <span class="badge bg-secondary" style="font-size:10px;">
                                                            {{ $msg->property->type }}
                                                        </span>
                                                        <span class="badge {{ $msg->property->status == 'for_sale' ? 'bg-success' : 'bg-info' }}" style="font-size:10px;">
                                                            {{ $msg->property->status == 'for_sale' ? 'For Sale' : 'For Rent' }}
                                                        </span>
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        {{-- User + Last Message --}}
                                        <div class="col-md-5">
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <img src="{{ asset('assets/images/faces/face1.jpg') }}"
                                                     class="rounded-circle" width="35" height="35" alt="">
                                                <div>
                                                    <h6 class="fw-bold mb-0">
                                                        {{ $msg->sender->name }}
                                                        @if(!$msg->is_read)
                                                            <span class="badge bg-danger ms-1">New</span>
                                                        @endif
                                                    </h6>
                                                    <small class="text-muted">{{ $msg->sender->email }}</small>
                                                </div>
                                            </div>
                                            <p class="mb-1 text-muted small">
                                                <i class="mdi mdi-message-text me-1"></i>
                                                {{ Str::limit($msg->message, 60) }}
                                            </p>
                                            <small class="text-muted">
                                                <i class="mdi mdi-clock-outline me-1"></i>
                                                {{ $msg->created_at->diffForHumans() }}
                                            </small>
                                        </div>

                                        {{-- Actions --}}
                                        <div class="col-md-3 d-flex flex-column gap-2">
                                            <a href="{{ route('conversation', [$msg->property_id, $msg->sender_id]) }}"
                                               class="btn btn-primary btn-sm">
                                                <i class="mdi mdi-message-reply me-1"></i> Open Chat
                                            </a>
                                            @if($msg->property)
                                            <a href="{{ route('property.detail', $msg->property_id) }}"
                                               class="btn btn-outline-info btn-sm" target="_blank">
                                                <i class="mdi mdi-eye me-1"></i> View Property
                                            </a>
                                            @endif
                                        </div>

                                    </div>
                                </div>
                                @endif
                                @empty
                                <div class="text-center py-5">
                                    <i class="mdi mdi-message-text-outline mdi-48px text-muted d-block mb-3"></i>
                                    <h5 class="text-muted">No conversations yet</h5>
                                    <p class="text-muted">When users contact you about properties, conversations will appear here.</p>
                                </div>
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
</x-app-layout>