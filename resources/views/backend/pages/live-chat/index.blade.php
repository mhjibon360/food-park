@extends('backend.layouts.backend-master')
@section('title', 'admin dashboard')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1>Live Chat</h1>
        </div>

        <div class="section-body">
            <div class="row align-items-center justify-content-center">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-header">
                            <h4>List of chat users</h4>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled list-unstyled-border">
                                @foreach ($chatusers as $user)
                                    <li class="media" id="{{ $user->id }}" onclick="selectChatUser(this.id)"
                                        style="cursor: pointer;">
                                        <img alt="image" class="mr-3 rounded-circle" width="50"
                                            src="{{ $user->photo ? asset($user->photo) : Avatar::create($user->name)->toBase64() }}">
                                        <div class="media-body">
                                            <div class="mt-0 mb-1 font-weight-bold">{{ $user->name }}</div>
                                            <div class="text-success text-small font-600-bold"><i class="fas fa-circle"></i>
                                                Online</div>
                                        </div>
                                    </li>
                                @endforeach

                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-9">
                    <div class="card chat-box backend_chat_data_holder" id="mychatbox">

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('admin_script')
    <script>
        function forceScrollToBottom() {
            setTimeout(() => {
                const el = document.querySelector('#chatBody');
                if (el) {
                    el.scrollTop = el.scrollHeight + 1000;
                }
            }, 10);
        }
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.addedNodes.length) {
                    forceScrollToBottom();
                }
            });
        });

        observer.observe(document.getElementById('mychatbox'), {
            childList: true,
            subtree: true
        });

        $(document).ajaxComplete(function() {
            forceScrollToBottom();
        });

        function selectChatUser(id) {
            $.ajax({
                type: "GET",
                url: route('admin.select.chat.user'),
                data: {
                    id: id,
                },
                success: function(response) {
                    $('#mychatbox').html(response);
                    scrollToBottom();
                }
            });
        }

        function sendMessageAdmin() {
            let message = $('#message').val();
            let receiver_id = $('#receiver_id').val();

            let shouldScroll = false;
            const chatBody = document.getElementById('chatBody');
            if (chatBody.scrollHeight - chatBody.scrollTop === chatBody.clientHeight) {
                shouldScroll = true;
            }

            $.ajax({
                type: "POST",
                url: route('admin.send.message'),
                data: {
                    message: message,
                    receiver_id: receiver_id,
                },
                // dataType: "dataType",
                success: function(response) {
                    console.log(response);
                    $('#message').val('');
                    selectChatUser(receiver_id)
                    scrollToBottom();
                }
            });
        }
    </script>
@endpush
