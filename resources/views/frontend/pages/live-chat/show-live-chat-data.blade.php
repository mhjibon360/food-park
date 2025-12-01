@foreach ($showmessage as $messages)
    @if (Auth::id() == $messages->sender_id)
        <div class="d-flex flex-row justify-content-end mb-4 pt-1">
            <div>
                <p class="small p-2 me-3 mb-1 text-white rounded-3 bg-primary">
                    {{ $messages->message }}</p>
                <p class="small me-3 mb-3 rounded-3 text-muted d-flex justify-content-end">
                    {{ $messages->created_at->diffForHumans() }}</p>
            </div>
            <img style="height: 40px !important;width:45px !important;border-radius:50%;"
                src="{{ $messages->sender->photo ? asset($messages->sender->photo) : Avatar::create($messages->sender->name)->toBase64() }}"
                alt="avatar 1" style="width: 45px; height: 100%;">
        </div>
    @else
        <div class="d-flex flex-row justify-content-start">
            <img style="height: 40px !important;width:45px !important;" src="" alt="avatar 1"
                style="width: 45px; height: 100%;">
            <div>
                <p class="small p-2 ms-3 mb-1 rounded-3 bg-body-tertiary">{{ $messages->message }}</p>
                <p class="small ms-3 mb-3 rounded-3 text-muted"> {{ $messages->created_at->diffForHumans() }}</p>
            </div>
        </div>
    @endif
@endforeach
