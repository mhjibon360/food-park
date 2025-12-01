@extends('backend.pages.settings.setting-master')
@push('admin_style')
    <link rel="stylesheet" href="{{ asset('backend/assets/css/dropify.min.css') }}">
@endpush
@section('setting_content')
    <form action="{{ route('admin.seo.setting.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="card" id="settings-card">
            <div class="card-header">
                <h4>seo Settings</h4>
            </div>
            <div class="card-body">
                <p class="text-muted">seo settings such as, site title, site description, address and so
                    on.</p>
                {{-- <div class="row g-0 ml-0">
                    <div class="col-md-6 col-12">
                        <x-backend.input type='file' class="dropify" name='site_logo'
                            data-default-file="{{ asset(config('settings.site_logo')) }}" data-height='50' value="{{ config('settings.50') }}" />
                    </div>
                    <div class="col-md-6 col-12">
                        <x-backend.input type='file' class="dropify" name='site_favicon'
                            data-default-file="{{ asset(config('settings.site_favicon')) }}" data-height='50' value="{{ config('settings.50') }}" />
                    </div>
                </div> --}}
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='meta_title' value="{{ config('settings.meta_title') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='meta_description'
                        value="{{ config('settings.meta_description') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='meta_keywords' value="{{ config('settings.meta_keywords') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='meta_author' value="{{ config('settings.meta_author') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='meta_robots' value="{{ config('settings.meta_robots') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='og_title' value="{{ config('settings.og_title') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='og_description' value="{{ config('settings.og_description') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='twitter_card' value="{{ config('settings.twitter_card') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='twitter_site' value="{{ config('settings.twitter_site') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='canonical_url' value="{{ config('settings.canonical_url') }}" />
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
