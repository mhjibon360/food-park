@extends('backend.pages.settings.setting-master')
@push('admin_style')
    <link rel="stylesheet" href="{{ asset('backend/assets/css/dropify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/select2/dist/css/select2.min.css') }}">
@endpush
@section('setting_content')
    <form action="{{ route('admin.general.setting.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="card" id="settings-card">
            <div class="card-header">
                <h4>General Settings</h4>
            </div>
            <div class="card-body">
                <p class="text-muted">General settings such as, site title, site description, address and so
                    on.</p>
                <div class="row g-0 ml-0">
                    <div class="col-md-6 col-12">
                        <x-backend.input type='file' class="dropify" name='site_logo'
                            data-default-file="{{ asset(config('settings.site_logo')) }}" data-height='50' />
                    </div>
                    <div class="col-md-6 col-12">
                        <x-backend.input type='file' class="dropify" name='site_favicon'
                            data-default-file="{{ asset(config('settings.site_favicon')) }}" data-height='50' />
                    </div>
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='site_name' value="{{ config('settings.site_name') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='site_title' value="{{ config('settings.site_title') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='site_tagline' value="{{ config('settings.site_tagline') }}" />
                </div>

                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='site_email' value="{{ config('settings.site_email') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='site_phone' value="{{ config('settings.site_phone') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='site_address' value="{{ config('settings.site_address') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='site_copyright'
                        value="{{ config('settings.site_copyright') }}" />
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='select' class=" select2" name='site_timezone'>
                        <option value="" selected disabled>--select timezone--</option>
                        @foreach (config('timezone') as $key => $time)
                            <option value="{{ $key }}" @selected($key == config('settings.site_timezone'))>
                                {{ $time }}({{ $key }})</option>
                        @endforeach
                    </x-backend.input>
                </div>

                <div class="row g-0 ml-0">
                    <div class="col-md-6 col-12">
                        <x-backend.input type='select' class=" select2" name='site_currency_name'>
                            <option value="" selected disabled>--select currecny--</option>
                            @foreach (config('currency') as $key => $currecnyname)
                                <option value="{{ $key }}" @selected($key == config('settings.site_currency_name'))>
                                    {{ $currecnyname }}({{ $key }})</option>
                            @endforeach
                        </x-backend.input>
                    </div>
                    <div class="col-md-6 col-12">
                        <x-backend.input type='text' name='site_currency_icon'
                            value="{{ config('settings.site_currency_icon') }}" />
                    </div>
                    <div class="col-md-12 col-12">
                        <x-backend.input type='select' class=" " name='site_currency_position'>
                            <option value="left" @selected(config('settings.site_currency_position') == 'left')>Left</option>
                            <option value="right" @selected(config('settings.site_currency_position') == 'right')>Right</option>
                        </x-backend.input>
                    </div>
                </div>
                <div class="col-md-12 col-12">
                    <x-backend.input type='text' name='site_language' value="{{ config('settings.site_language') }}" />
                </div>
                <div class="row g-0 ml-0">
                    <div class="col-md-6 col-12">
                        <x-backend.input type='text' name='site_facebook'
                            value="{{ config('settings.site_facebook') }}" />
                    </div>
                    <div class="col-md-6 col-12">
                        <x-backend.input type='text' name='site_twitter'
                            value="{{ config('settings.site_twitter') }}" />
                    </div>
                    <div class="col-md-6 col-12">
                        <x-backend.input type='text' name='site_instagram'
                            value="{{ config('settings.site_instagram') }}" />
                    </div>
                    <div class="col-md-6 col-12">
                        <x-backend.input type='text' name='site_behance'
                            value="{{ config('settings.site_behance') }}" />
                    </div>
                    <div class="col-md-6 col-12">
                        <x-backend.input type='text' name='site_linkdin'
                            value="{{ config('settings.site_linkdin') }}" />
                    </div>
                    <div class="col-md-6 col-12">
                        <x-backend.input type='text' name='site_linkdin'
                            value="{{ config('settings.site_linkdin') }}" />
                    </div>
                    <div class="col-md-6 col-12">
                        <x-backend.input type='text' name='site_google'
                            value="{{ config('settings.site_google') }}" />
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
    <script src="{{ asset('backend/assets/modules/select2/dist/js/select2.full.min.js') }}"></script>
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
