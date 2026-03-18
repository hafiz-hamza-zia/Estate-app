<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>Chat - {{ $property->title }}</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="{{ asset('makaan/img/favicon.ico') }}" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('makaan/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('makaan/css/style.css') }}" rel="stylesheet">
    <style>
        .chat-box {
            height: 420px;
            overflow-y: auto;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 0;
        }
        .bubble-mine {
            background: var(--primary);
            color: white;
            border-radius: 18px 18px 4px 18px;
            padding: 10px 16px;
            display: inline-block;
            max-width: 100%;
        }
        .bubble-other {
            background: white;
            color: #333;
            border: 1px solid #e0e0e0;
            border-radius: 18px 18px 18px 4px;
            padding: 10px 16px;
            display: inline-block;
            max-width: 100%;
        }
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

    <!-- Navbar — NO dashboard link -->
    <div class="container-fluid nav-bar bg-transparent">
        <nav class="navbar navbar-expand-lg bg-white navbar-light py-0 px-4">
            <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center text-center">
                <div class="icon p-2 me-2">
                    <img class="img-fluid" src="{{ asset('makaan/img/icon-deal.png') }}" alt="Icon" style="width:30px;height:30px;">
                </div>
                <h1 class="m-0 text-primary">{{ config('app.name', 'Estate App') }}</h1>
            </a>
            <div class="collapse navbar-collapse">
                <div class="navbar-nav ms-auto">
                    <a href="{{ route('propertylist') }}" class="nav-item nav-link">Properties</a>
                    <a href="{{ route('property.detail', $property->id) }}" class="nav-item nav-link">
                        {{ $property->title }}
                    </a>
                </div>
            </div>
        </nav>
    </div>

    <!-- Chat Section -->
    <div class="container py-5">
        <div class="row g-4" style="max-width:900px; margin:0 auto;">

            {{-- Left — Chat --}}
            <div class="col-lg-8">

                {{-- Agent Info Header --}}
                <div class="card mb-3">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ asset('makaan/img/team-1.jpg') }}"
                                 class="rounded-circle" width="45" height="45"
                                 style="object-fit:cover;" alt="">
                            <div>
                                <h6 class="fw-bold mb-0">
                                    Chatting with: <span class="text-primary">{{ $property->user->name }}</span>
                                </h6>
                                <small class="text-muted">Agent • {{ $property->user->email }}</small>
                            </div>
                            <span class="badge bg-primary ms-auto">Agent</span>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Chat Box --}}
                <div class="card">
                    <div class="card-header bg-primary text-white py-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="fa fa-comments me-2"></i>
                            {{ $property->title }}
                        </h6>
                    </div>

                    <div class="chat-box" id="chatBox">
                        @forelse($messages as $msg)

                            {{-- Original Message --}}
                            @php $isMine = $msg->sender_id == auth()->id(); @endphp

                            <div class="d-flex {{ $isMine ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                                @if(!$isMine)
                                    <img src="{{ asset('makaan/img/team-1.jpg') }}"
                                         class="rounded-circle me-2 align-self-end"
                                         width="32" height="32"
                                         style="object-fit:cover;" alt="">
                                @endif
                                <div style="max-width:65%;">
                                    @if(!$isMine)
                                        <small class="text-muted fw-semibold d-block mb-1">
                                            {{ $msg->sender->name }} (Agent)
                                        </small>
                                    @endif
                                    <div class="{{ $isMine ? 'bubble-mine' : 'bubble-other' }}">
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
                                        <img src="{{ asset('makaan/img/team-1.jpg') }}"
                                             class="rounded-circle me-2 align-self-end"
                                             width="32" height="32"
                                             style="object-fit:cover;" alt="">
                                    @endif
                                    <div style="max-width:65%;">
                                        @if(!$isMyReply)
                                            <small class="text-muted fw-semibold d-block mb-1">
                                                {{ $reply->sender->name }} (Agent)
                                            </small>
                                        @endif
                                        <div class="{{ $isMyReply ? 'bubble-mine' : 'bubble-other' }}">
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
                                <i class="fa fa-comments fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted">No messages yet. Start the conversation!</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Message Input --}}
                    <div class="card-footer bg-white border-top p-3">
                        <form action="{{ route('message.reply', [$property->id, auth()->id()]) }}"
                              method="POST">
                            @csrf
                            <div class="d-flex gap-2">
                                <input type="text"
                                       name="message"
                                       class="form-control"
                                       placeholder="Type your message..."
                                       required autocomplete="off">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fa fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('property.detail', $property->id) }}"
                       class="btn btn-outline-primary">
                        <i class="fa fa-arrow-left me-2"></i>Back to Property
                    </a>
                </div>
            </div>

            {{-- Right — Property Info --}}
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3 text-primary">
                            <i class="fa fa-home me-1"></i> Property
                        </h6>

                        @if($property->image)
                            <img src="{{ asset('storage/'.$property->image) }}"
                                 class="img-fluid rounded mb-3 w-100"
                                 style="height:150px; object-fit:cover;" alt="">
                        @else
                            <img src="{{ asset('makaan/img/property-1.jpg') }}"
                                 class="img-fluid rounded mb-3 w-100"
                                 style="height:150px; object-fit:cover;" alt="">
                        @endif

                        <h6 class="fw-bold text-primary mb-1">{{ $property->title }}</h6>
                        <p class="text-muted small mb-2">
                            <i class="fa fa-map-marker-alt me-1"></i>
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
                                <i class="fa fa-bed text-primary d-block"></i>
                                <small>{{ $property->bedrooms }} Bed</small>
                            </div>
                            <div class="col-4 border rounded py-2">
                                <i class="fa fa-bath text-primary d-block"></i>
                                <small>{{ $property->bathrooms }} Bath</small>
                            </div>
                            <div class="col-4 border rounded py-2">
                                <i class="fa fa-ruler-combined text-primary d-block"></i>
                                <small>{{ $property->area ?? 'N/A' }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <div class="container-fluid bg-dark text-white-50 footer pt-4 mt-5">
        <div class="container py-4 text-center">
            <p class="mb-0">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('makaan/js/main.js') }}"></script>
<script>
    window.onload = function() {
        var chatBox = document.getElementById('chatBox');
        if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
    }
</script>
</body>
</html>