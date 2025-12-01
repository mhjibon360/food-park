@extends('backend.pages.settings.setting-master')
@push('admin_style')
    <link rel="stylesheet" href="{{ asset('backend/assets/css/dropify.min.css') }}">
@endpush
@section('setting_content')
    <form action="{{ route('admin.smtp.setting.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="card" id="settings-card">
            <div class="card-header">
                <h4>smtp Settings</h4>
            </div>
            <div class="card-body">
                <p class="text-muted">smtp settings such as, site title, site description, address and so
                    on.</p>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='mail_mailer' value="{{ config('settings.mail_mailer') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='mail_host' value="{{ config('settings.mail_host') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='mail_port' value="{{ config('settings.mail_port') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='mail_username' value="{{ config('settings.mail_username') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='mail_password' value="{{ config('settings.mail_password') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='mail_encryption'
                        value="{{ config('settings.mail_encryption') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='mail_from_address'
                        value="{{ config('settings.mail_from_address') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='mail_from_name' value="{{ config('settings.mail_from_name') }}" />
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
