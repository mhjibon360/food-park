
<div class="card-header">
    <h4>Chat with {{ $chatusername->name }}</h4>
</div>
<div class="card-body chat-content"
     id="chatBody"
     tabindex="2"
     style="height: 400px; overflow-y: auto; outline: none; background: #f8f9fa;">
    @foreach ($chatdata as $chat)
        @if (Auth::id() == $chat->sender_id)
            <div class="chat-item chat-right" style=""><img
                    src="{{ $chat->sender->photo ? asset($chat->sender->photo) : Avatar::create($chat->sender->name)->toBase64() }}">
                <div class="chat-details">
                    <div class="chat-text">{{ $chat->message }}</div>
                    <div class="chat-time">{{ $chat->created_at->diffForHumans() }}</div>
                </div>
            </div>
        @else
            <div class="chat-item chat-left" style=""><img
                    src="{{ $chat->sender->photo ? asset($chat->sender->photo) : Avatar::create($chat->sender->name)->toBase64() }}">
                <div class="chat-details">
                    <div class="chat-text">{{ $chat->message }}</div>
                    <div class="chat-time">{{ $chat->created_at->diffForHumans() }}</div>
                </div>
            </div>
        @endif
    @endforeach
</div>
<div class="card-footer chat-form">
    <form id="chat-form">
        <input type="hidden" class="form-control" id="receiver_id" name="receiver_id" value="{{ $chatusername->id }}">
        <input type="text" class="form-control" id="message" name="message" placeholder="Type a message">
        <button class="btn btn-primary" onclick="sendMessageAdmin()" type="button">
            <i class="far fa-paper-plane"></i>
        </button>
    </form>
</div>

<script>
    // function sendMessageAdmin() {
    //     let message = $('#message').val();
    //     let receiver_id = $('#receiver_id').val();
    //     $.ajax({
    //         type: "POST",
    //         url: route('admin.send.message'),
    //         data: {
    //             message: message,
    //             receiver_id: receiver_id,
    //         },
    //         // dataType: "dataType",
    //         success: function(response) {
    //             console.log(response);
    //         }
    //     });
    // }
</script>
