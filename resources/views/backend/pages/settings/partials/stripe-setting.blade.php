@extends('backend.pages.settings.setting-master')
@push('admin_style')
    <link rel="stylesheet" href="{{ asset('backend/assets/css/dropify.min.css') }}">
@endpush
@section('setting_content')
    <form action="{{ route('admin.stripe.setting.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="card" id="settings-card">
            <div class="card-header">
                <h4>stripe Settings</h4>
            </div>
            <div class="card-body">
                <p class="text-muted">stripe settings such as, site title, site description, address and so
                    on.</p>
                <div class="col-md-12 col-12">
                    <x-backend.input type='select' name='stripe_acount_mode'>
                        <option value="live" @selected(config('settings.stripe_acount_mode') == 'live')>Live</option>
                        <option value="sandbox" @selected(config('settings.stripe_acount_mode') == 'sandbox')>Sandbox</option>
                    </x-backend.input>

                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='stripe_client_key' label='stripe client key(Publishable key)'
                        value="{{ config('settings.stripe_client_key') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='stripe_secret_key'
                        value="{{ config('settings.stripe_secret_key') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='select' name='stripe_status'>
                        <option value="active" @selected(config('settings.stripe_status') == 'active')>Active</option>
                        <option value="deactive" @selected(config('settings.stripe_status') == 'deactive')>Deactive</option>
                    </x-backend.input>
                </div>
                <div class="col-md-4 col-12">
                    <x-backend.input type='file' class="dropify" name='stripe_logo'
                        data-default-file="{{ asset(config('settings.stripe_logo')) }}" data-height='50' />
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
