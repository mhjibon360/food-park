@extends('frontend.layouts.frontend-master')
@section('title', 'dashboard')
@push('front_style')
    <style>
        #chat2 .form-control {
            border-color: transparent;
        }

        #chat2 .form-control:focus {
            border-color: transparent;
            box-shadow: inset 0px 0px 0px 1px transparent;
        }

        .divider:after,
        .divider:before {
            content: "";
            flex: 1;
            height: 1px;
            background: #eee;
        }
    </style>
@endpush
@section('main')
    <!--BREADCRUMB START-->
    <section class="fp__breadcrumb" style="background: url({{ asset('frontend') }}/images/counter_bg.jpg);">
        <div class="fp__breadcrumb_overlay">
            <div class="container">
                <div class="fp__breadcrumb_text">
                    <h1>dashboard</h1>
                    <ul>
                        <li><a href="{{ route('home.index') }}">home</a></li>
                        <li><a href="javascript:void();">dashboard</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--BREADCRUMB END-->


    <!--DASHBOARD START-->
    <section class="fp__dashboard mt_120 xs_mt_90 mb_100 xs_mb_70">
        <div class="container">
            <div class="fp__dashboard_area">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                        <div class="fp__dashboard_menu">
                            <div class="dasboard_header">
                                <div class="dasboard_header_img">
                                    <img src="{{ isset(Auth::user()->photo) ? asset(Auth::user()->photo) : Avatar::create(Auth::user()->name)->toBase64() }}"
                                        alt="{{ Auth::user()->name }}" class="img-fluid w-100 photo_preview"
                                        id="photo_preview">
                                    <form action="{{ route('profile.photo.update') }}" method="post" class=" w-full"
                                        style="width: 100%;" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="id" value="{{ Auth::user()->id }}">
                                        <label for="upload"><i class="far fa-camera"></i></label>
                                        <input type="file" id="upload" class="photo" name="photo" hidden>
                                        <button style="display: none;margin-bottom:20px;" id="photo_update_button"
                                            class="photo_update_button common_btn btn-sm mt-2  mb-4 w-full bg-info">upload
                                            now</button>
                                    </form>
                                </div>
                                <h2>{{ Auth::user()->name }}</h2>

                                <a href="{{ route('live.chat') }}" class="mt-2 common_btn"> Live Chat </a>
                            </div>

                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-8 wow fadeInUp" data-wow-duration="1s">
                        <div class="fp__dashboard_content">
                            {{-- <h3>Discuess your probel admin with live!!</h3> --}}
                            <div class="card" id="chat2">
                                <div class="card-header d-flex justify-content-between align-items-center p-3">
                                    <h5 class="mb-0">Chat with admin</h5>
                                    <a href="{{ route('dashboard') }}" class="btn btn-dark btn-sm"><i
                                            class="fas fa-arrow-left"></i> Back</a>
                                </div>
                                <div class="card-body forntend_chat_holder" data-mdb-perfect-scrollbar-init
                                    style="position: relative; height: 400px;overflow-y:scroll;" id="forntend_chat_holder">

                                    {{-- <div class="d-flex flex-row justify-content-start">
                                        <img style="height: 40px !important;width:45px !important;"
                                            src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-chat/ava3-bg.webp"
                                            alt="avatar 1" style="width: 45px; height: 100%;">
                                        <div>
                                            <p class="small p-2 ms-3 mb-1 rounded-3 bg-body-tertiary">Hi</p>
                                            <p class="small p-2 ms-3 mb-1 rounded-3 bg-body-tertiary">How
                                                are you ...???
                                            </p>
                                            <p class="small p-2 ms-3 mb-1 rounded-3 bg-body-tertiary">What
                                                are you doing
                                                tomorrow? Can we come up a bar?</p>
                                            <p class="small ms-3 mb-3 rounded-3 text-muted">23:58</p>
                                        </div>
                                    </div>

                                    <div class="divider d-flex align-items-center mb-4">
                                        <p class="text-center mx-3 mb-0" style="color: #a2aab7;">Today</p>
                                    </div>

                                    <div class="d-flex flex-row justify-content-end mb-4 pt-1">
                                        <div>
                                            <p class="small p-2 me-3 mb-1 text-white rounded-3 bg-primary">
                                                Hiii, I'm good.</p>
                                            <p class="small p-2 me-3 mb-1 text-white rounded-3 bg-primary">
                                                How are you doing?</p>
                                            <p class="small p-2 me-3 mb-1 text-white rounded-3 bg-primary">
                                                Long time no see! Tomorrow
                                                office. will
                                                be free on sunday.</p>
                                            <p class="small me-3 mb-3 rounded-3 text-muted d-flex justify-content-end">
                                                00:06</p>
                                        </div>
                                        <img style="height: 40px !important;width:45px !important;"
                                            src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-chat/ava4-bg.webp"
                                            alt="avatar 1" style="width: 45px; height: 100%;">
                                    </div>

                                    <div class="d-flex flex-row justify-content-start mb-4">
                                        <img style="height: 40px !important;width:45px !important;"
                                            src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-chat/ava3-bg.webp"
                                            alt="avatar 1" style="width: 45px; height: 100%;">
                                        <div>
                                            <p class="small p-2 ms-3 mb-1 rounded-3 bg-body-tertiary">Okay
                                            </p>
                                            <p class="small p-2 ms-3 mb-1 rounded-3 bg-body-tertiary">We
                                                will go on
                                                Sunday?</p>
                                            <p class="small ms-3 mb-3 rounded-3 text-muted">00:07</p>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-row justify-content-end mb-4">
                                        <div>
                                            <p class="small p-2 me-3 mb-1 text-white rounded-3 bg-primary">
                                                That's awesome!</p>
                                            <p class="small p-2 me-3 mb-1 text-white rounded-3 bg-primary">I
                                                will meet you Sandon Square
                                                sharp at
                                                10 AM</p>
                                            <p class="small p-2 me-3 mb-1 text-white rounded-3 bg-primary">
                                                Is that okay?</p>
                                            <p class="small me-3 mb-3 rounded-3 text-muted d-flex justify-content-end">
                                                00:09</p>
                                        </div>
                                        <img style="height: 40px !important;width:45px !important;"
                                            src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-chat/ava4-bg.webp"
                                            alt="avatar 1" style="width: 45px; height: 100%;">
                                    </div>

                                    <div class="d-flex flex-row justify-content-start mb-4">
                                        <img style="height: 40px !important;width:45px !important;"
                                            src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-chat/ava3-bg.webp"
                                            alt="avatar 1" style="width: 45px; height: 100%;">
                                        <div>
                                            <p class="small p-2 ms-3 mb-1 rounded-3 bg-body-tertiary">Okay i
                                                will meet
                                                you on
                                                Sandon Square</p>
                                            <p class="small ms-3 mb-3 rounded-3 text-muted">00:11</p>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-row justify-content-end mb-4">
                                        <div>
                                            <p class="small p-2 me-3 mb-1 text-white rounded-3 bg-primary">
                                                Do you have pictures of Matley
                                                Marriage?</p>
                                            <p class="small me-3 mb-3 rounded-3 text-muted d-flex justify-content-end">
                                                00:11</p>
                                        </div>
                                        <img style="height: 40px !important;width:45px !important;"
                                            src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-chat/ava4-bg.webp"
                                            alt="avatar 1" style="width: 45px; height: 100%;">
                                    </div>

                                    <div class="d-flex flex-row justify-content-start mb-4">
                                        <img style="height: 40px !important;width:45px !important;"
                                            src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-chat/ava3-bg.webp"
                                            alt="avatar 1" style="width: 45px; height: 100%;">
                                        <div>
                                            <p class="small p-2 ms-3 mb-1 rounded-3 bg-body-tertiary">Sorry
                                                I don't
                                                have. i
                                                changed my phone.</p>
                                            <p class="small ms-3 mb-3 rounded-3 text-muted">00:13</p>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-row justify-content-end">
                                        <div>
                                            <p class="small p-2 me-3 mb-1 text-white rounded-3 bg-primary">
                                                Okay then see you on sunday!!
                                            </p>
                                            <p class="small me-3 mb-3 rounded-3 text-muted d-flex justify-content-end">
                                                00:15</p>
                                        </div>
                                        <img style="height: 40px !important;width:45px !important;"
                                            src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-chat/ava4-bg.webp"
                                            alt="avatar 1" style="width: 45px; height: 100%;">
                                    </div> --}}

                                </div>

                                <div class="card-footer text-muted d-flex justify-content-start align-items-center p-3">
                                    <img style="height: 40px !important;width:45px !important;"
                                        src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-chat/ava3-bg.webp"
                                        alt="avatar 3" style="width: 40px; height: 100%;">

                                    <input type="text" class="form-control form-control-lg exampleFormControlInput1"
                                        name="message" id="exampleFormControlInput1" placeholder="Type message">
                                    <a class="ms-1 text-muted" href="#!"><i class="fas fa-paperclip"></i></a>
                                    <a class="ms-3 text-muted" href="#!"><i class="fas fa-smile"></i></a>
                                    <a class="ms-3" type="button" onclick="sendMessage()"><i
                                            class="fas fa-paper-plane"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
@push('front_script')
    <script>
        $(document).ready(function() {
            $(document).on('change', '.photo', function(e) {
                photo_preview.src = URL.createObjectURL(e.target.files['0']);
                $('#photo_update_button').show();
            });
        });
    </script>

    <script>
        setInterval(fetchMessage(), 1500);
        // send message
        function sendMessage() {
            let message = $('.exampleFormControlInput1').val();
            $.ajax({
                type: "POST",
                url: route('send.message'),
                data: {
                    message: message,
                },
                dataType: "json",
                success: function(response) {
                    fetchMessage() //caling function here
                    $('.exampleFormControlInput1').val('');
                }
            });
        }

        // fetch message
        function fetchMessage() {
            $.ajax({
                type: "GET",
                url: route('fetch.message'),
                // data: "data",
                // dataType: "dataType",
                success: function(response) {
                    $('#forntend_chat_holder').html(response)
                }
            });
        }
        // calling show fetch message
        fetchMessage()
    </script>
@endpush
