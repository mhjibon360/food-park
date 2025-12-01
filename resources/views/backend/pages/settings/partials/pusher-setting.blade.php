@extends('backend.pages.settings.setting-master')
@push('admin_style')
    <link rel="stylesheet" href="{{ asset('backend/assets/css/dropify.min.css') }}">
@endpush
@section('setting_content')
    <form action="{{ route('admin.pusher.setting.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="card" id="settings-card">
            <div class="card-header">
                <h4>pusher Settings</h4>
            </div>
            <div class="card-body">
                <p class="text-muted">pusher settings such as, site title, site description, address and so
                    on.</p>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='pusher_app_id' label='pusher app id'
                        value="{{ config('settings.pusher_app_id') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='pusher_key' label='pusher key'
                        value="{{ config('settings.pusher_key') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='pusher_secret' label='pusher secret key'
                        value="{{ config('settings.pusher_secret') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='pusher_cluster' label='pusher cluster'
                        value="{{ config('settings.pusher_cluster') }}" />
                </div>
            </div>
        </div>
        <div class="card-footer bg-whitesmoke text-md-right">
            <button class="btn btn-primary" id="save-btn">Save Changes</button>
            <button class="btn btn-secondary" type="button">Reset</button>
        </div>
        </div>
    </form>
@endsection
@push('admin_script')
    <script src="{{ asset('backend/assets/js/dropify.min.js') }}"></script>
    <script>
        $(".dropify").dropify({
            messages: {
                default: "Drag and drop a file here or click",
                replace: "Drag and drop or click to replace",
                remove: "Remove",
                error: "Ooops, something wrong happended.",
            },
        });
    </script>
@endpush
