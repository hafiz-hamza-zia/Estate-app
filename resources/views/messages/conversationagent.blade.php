<x-app-layout>
<div class="container-scroller">

    @include('partials.sidebar')

    <div class="container-fluid page-body-wrapper">

        @include('partials.navbar')

        <div class="main-panel">
            <div class="content-wrapper">

                {{-- Header --}}
                <div class="page-header flex-wrap mb-4">
                    <div class="header-left">
                        <h3 class="fw-bold mb-0">
                            <i class="mdi mdi-message-text me-2 text-primary"></i>
                            Chat with: <span class="text-primary">{{ $user->name }}</span>
                        </h3>
                        <p class="text-muted mb-0">
                            <i class="mdi mdi-email-outline me-1"></i>{{ $user->email }}
                        </p>
                    </div>
                    <div class="header-right">
                        <a href="{{ route('messages.index') }}" class="btn btn-outline-secondary me-2">
                            <i class="mdi mdi-arrow-left me-1"></i> All Messages
                        </a>
                        <a href="{{ route('property.detail', $property->id) }}"
                           class="btn btn-outline-info" target="_blank">
                            <i class="mdi mdi-eye me-1"></i> View Property
                        </a>
                    </div>
                </div>

                <div class="row">

                    {{-- Left — Chat --}}
                    <div class="col-lg-8 grid-margin">

                        {{-- Success --}}
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="mdi mdi-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="card">
                            <div class="card-header bg-primary text-white d-flex align-items-center py-3">
                                <img src="{{ asset('assets/images/faces/face1.jpg') }}"
                                     class="rounded-circle me-2" width="35" height="35" alt="">
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $user->name }}</h6>
                                    <small>User</small>
                                </div>
                            </div>

                            {{-- Chat Messages --}}
                            <div class="card-body p-3"
                                 id="chatBox"
                                 style="height:420px; overflow-y:auto; background:#f8f9fa;">

                                @forelse($messages as $msg)

                                    {{-- Original Message --}}
                                    @php $isMine = $msg->sender_id == auth()->id(); @endphp

                                    <div class="d-flex {{ $isMine ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                                        @if(!$isMine)
                                            <img src="{{ asset('assets/images/faces/face1.jpg') }}"
                                                 class="rounded-circle me-2 align-self-end"
                                                 width="32" height="32" alt="">
                                        @endif
                                        <div style="max-width:65%;">
                                            @if(!$isMine)
                                                <small class="text-muted fw-semibold d-block mb-1">
                                                    {{ $msg->sender->name }}
                                                </small>
                                            @endif
                                            <div class="px-3 py-2 rounded-3"
                                                 style="{{ $isMine
                                                    ? 'background:#4B49AC; color:white; border-radius:18px 18px 4px 18px !important;'
                                                    : 'background:white; color:#333; border:1px solid #e0e0e0; border-radius:18px 18px 18px 4px !important;' }}">
                                                {{ $msg->message }}
                                            </div>
                                            <small class="text-muted d-block mt-1 {{ $isMine ? 'text-end' : '' }}">
                                                {{ $msg->created_at->format('d M, h:i A') }}
                                            </small>
                                        </div>
                                        @if($isMine)
                                            <img src="{{ asset('assets/images/faces/face1.jpg') }}"
                                                 class="rounded-circle ms-2 align-self-end"
                                                 width="32" height="32" alt="">
                                        @endif
                                    </div>

                                    {{-- Replies --}}
                                    @foreach($msg->replies as $reply)
                                        @php $isMyReply = $reply->sender_id == auth()->id(); @endphp
                                        <div class="d-flex {{ $isMyReply ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                                            @if(!$isMyReply)
                                                <img src="{{ asset('assets/images/faces/face1.jpg') }}"
                                                     class="rounded-circle me-2 align-self-end"
                                                     width="32" height="32" alt="">
                                            @endif
                                            <div style="max-width:65%;">
                                                @if(!$isMyReply)
                                                    <small class="text-muted fw-semibold d-block mb-1">
                                                        {{ $reply->sender->name }}
                                                    </small>
                                                @endif
                                                <div class="px-3 py-2 rounded-3"
                                                     style="{{ $isMyReply
                                                        ? 'background:#4B49AC; color:white; border-radius:18px 18px 4px 18px !important;'
                                                        : 'background:white; color:#333; border:1px solid #e0e0e0; border-radius:18px 18px 18px 4px !important;' }}">
                                                    {{ $reply->message }}
                                                </div>
                                                <small class="text-muted d-block mt-1 {{ $isMyReply ? 'text-end' : '' }}">
                                                    {{ $reply->created_at->format('d M, h:i A') }}
                                                </small>
                                            </div>
                                            @if($isMyReply)
                                                <img src="{{ asset('assets/images/faces/face1.jpg') }}"
                                                     class="rounded-circle ms-2 align-self-end"
                                                     width="32" height="32" alt="">
                                            @endif
                                        </div>
                                    @endforeach

                                @empty
                                    <div class="text-center py-5">
                                        <i class="mdi mdi-message-text-outline mdi-36px text-muted d-block mb-2"></i>
                                        <p class="text-muted">No messages yet.</p>
                                    </div>
                                @endforelse
                            </div>

                            {{-- Reply Input --}}
                            <div class="card-footer bg-white border-top p-3">
                                <form action="{{ route('message.reply', [$property->id, $user->id]) }}"
                                      method="POST">
                                    @csrf
                                    <div class="d-flex gap-2">
                                        <input type="text"
                                               name="message"
                                               class="form-control @error('message') is-invalid @enderror"
                                               placeholder="Type your reply..."
                                               required autocomplete="off">
                                        <button type="submit" class="btn btn-primary px-4">
                                            <i class="mdi mdi-send"></i>
                                        </button>
                                    </div>
                                    @error('message')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Right — Property Info --}}
                    <div class="col-lg-4 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3 text-primary">
                                    <i class="mdi mdi-home-city me-1"></i> Property Info
                                </h6>

                                @if($property->image)
                                    <img src="{{ asset('storage/'.$property->image) }}"
                                         class="img-fluid rounded mb-3 w-100"
                                         style="height:160px; object-fit:cover;" alt="">
                                @else
                                    <img src="{{ asset('makaan/img/property-1.jpg') }}"
                                         class="img-fluid rounded mb-3 w-100"
                                         style="height:160px; object-fit:cover;" alt="">
                                @endif

                                <h6 class="fw-bold text-primary mb-1">{{ $property->title }}</h6>
                                <p class="text-muted small mb-2">
                                    <i class="mdi mdi-map-marker me-1"></i>
                                    {{ $property->address }}, {{ $property->city }}
                                </p>

                                <div class="d-flex gap-2 flex-wrap mb-3">
                                    <span class="badge bg-primary">Rs. {{ number_format($property->price) }}</span>
                                    <span class="badge bg-secondary text-capitalize">{{ $property->type }}</span>
                                    <span class="badge {{ $property->status == 'for_sale' ? 'bg-success' : 'bg-info' }}">
                                        {{ $property->status == 'for_sale' ? 'For Sale' : 'For Rent' }}
                                    </span>
                                </div>

                                <div class="row g-2 text-center">
                                    <div class="col-4 border rounded py-2">
                                        <i class="mdi mdi-bed text-primary d-block"></i>
                                        <small>{{ $property->bedrooms }} Bed</small>
                                    </div>
                                    <div class="col-4 border rounded py-2">
                                        <i class="mdi mdi-shower text-primary d-block"></i>
                                        <small>{{ $property->bathrooms }} Bath</small>
                                    </div>
                                    <div class="col-4 border rounded py-2">
                                        <i class="mdi mdi-ruler text-primary d-block"></i>
                                        <small>{{ $property->area ?? 'N/A' }}</small>
                                    </div>
                                </div>

                                <hr>

                                {{-- User Info --}}
                                <h6 class="fw-bold mb-2 text-primary">
                                    <i class="mdi mdi-account me-1"></i> Inquired By
                                </h6>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ asset('assets/images/faces/face1.jpg') }}"
                                         class="rounded-circle" width="40" height="40" alt="">
                                    <div>
                                        <h6 class="fw-bold mb-0">{{ $user->name }}</h6>
                                        <small class="text-muted">{{ $user->email }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
            <footer class="footer">
                <div class="d-sm-flex justify-content-center justify-content-sm-between">
                    <span class="text-muted text-center d-block d-sm-inline-block">
                        Copyright &copy; {{ date('Y') }}. All rights reserved.
                    </span>
                </div>
            </footer>
        </div>
    </div>
</div>

<script>
    // Auto scroll to bottom
    window.onload = function() {
        var chatBox = document.getElementById('chatBox');
        if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
    }
</script>
</x-app-layout>