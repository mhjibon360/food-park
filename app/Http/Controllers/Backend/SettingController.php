<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SettingServices;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**show settings page */
    public function setting()
    {
        return view('backend.pages.settings.setting-master');
    }

    /**general setting view */
    public function generalsetting()
    {
        // dd(config('timezone'));
        return view('backend.pages.settings.partials.general-setting');
    }

    /**general setting view */
    public function generalsettingupdate(Request $request)
    {
        $validatator = $request->validate([
            'site_name' => 'required',
            'site_title' => 'required',
            'site_tagline' => 'required',
            'site_logo' => 'nullable',
            'site_favicon' => 'nullable',
            'site_email' => 'required',
            'site_phone' => 'required',
            'site_address' => 'required',
            'site_copyright' => 'required',
            'site_timezone' => 'required',
            'site_language' => 'required',
            'site_currency_name' => 'required',
            'site_currency_icon' => 'required',
            'site_currency_position' => 'required',
            'site_facebook' => 'required',
            'site_twitter' => 'required',
            'site_instagram' => 'required',
            'site_behance' => 'required',
            'site_linkdin' => 'required',
            'site_linkdin' => 'required',
            'site_google' => 'required',
        ]);


        unset($validatator['site_logo']);
        unset($validatator['site_favicon']);

        if ($request->hasFile('site_logo')) {
            $sitelogo = $request->file('site_logo');
            $logoname = hexdec(uniqid()) . '.' . $sitelogo->getClientOriginalExtension();
            $logourl = "upload/settings/logo/" . $logoname;
            $sitelogo->move(public_path("upload/settings/logo/"), $logoname);

            Setting::updateOrCreate(
                ['key' => 'site_logo'],
                ['value' => $logourl],
            );
        }

        if ($request->hasFile('site_favicon')) {
            $site_favicon = $request->file('site_favicon');
            $site_faviconname = hexdec(uniqid()) . '.' . $site_favicon->getClientOriginalExtension();
            $site_faviconurl = "upload/settings/site_favicon/" . $site_faviconname;
            $site_favicon->move(public_path("upload/settings/site_favicon/"), $site_faviconname);

            Setting::updateOrCreate(
                ['key' => 'site_favicon'],
                ['value' => $site_faviconurl],
            );
        }

        foreach ($validatator as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        $settings = app()->make(SettingServices::class);
        $settings->resetSettings();
        $settings->setSettings();

        izitoast('info', 'General-setting update success!');
        return back();
    }


    /**seo setting view */
    public function seosetting()
    {
        return view('backend.pages.settings.partials.seo-setting');
    }

    /**seo setting view */
    public function seosettingupdate(Request $request)
    {
        $validator = $request->validate([
            'meta_title' => 'required',
            'meta_description' => 'required',
            'meta_keywords' => 'required',
            'meta_author' => 'required',
            'meta_robots' => 'required',
            'og_title' => 'required',
            'og_description' => 'required',
            'twitter_card' => 'required',
            'twitter_site' => 'required',
            'canonical_url' => 'required',
        ]);

        foreach ($validator as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }

        $settings = app()->make(SettingServices::class);
        $settings->resetSettings();
        $settings->setSettings();

        izitoast('info', 'Seo-setting update success!');
        return back();
    }

    /**seo setting view */
    public function smtpsetting()
    {
        return view('backend.pages.settings.partials.smtp-setting');
    }

    /**seo setting view */
    public function smtpsettingupdate(Request $request)
    {
        $validator = $request->validate([
            'mail_mailer' => 'required',
            'mail_host' => 'required',
            'mail_port' => 'required',
            'mail_username' => 'required',
            'mail_password' => 'required',
            'mail_encryption' => 'required',
            'mail_from_address' => 'required',
            'mail_from_name' => 'required',
        ]);

        foreach ($validator as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }

        $settings = app()->make(SettingServices::class);
        $settings->resetSettings();
        $settings->setSettings();

        izitoast('info', 'Smtp-setting update success!');
        return back();
    }

    /**paypal setting view */
    public function paypalsetting()
    {
        return view('backend.pages.settings.partials.paypal-setting');
    }

    /**paypal setting view */
    public function paypalsettingupdate(Request $request)
    {
        $validator = $request->validate([
            'paypal_acount_mode' => 'required',
            'paypal_client_key' => 'required',
            'paypal_secret_key' => 'required',
            'paypal_status' => 'required',
            'paypal_logo' => 'nullable',
        ]);

        unset($validator['paypal_logo']);
        if ($request->hasFile('paypal_logo')) {
            $paypal_logo = $request->file('paypal_logo');
            $name = hexdec(uniqid()) . '.' . $paypal_logo->getClientOriginalExtension();
            $url = "upload/settings/paypal/" . $name;
            $paypal_logo->move(public_path("upload/settings/paypal/"), $name);

            if (file_exists(config('settings.paypal_logo'))) {
                unlink(config('settings.paypal_logo'));
            }

            Setting::updateOrCreate(
                ['key' => 'paypal_logo'],
                ['value' => $url],
            );
        }
        // $data = $validator;


        foreach ($validator as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }

        $settings = app()->make(SettingServices::class);
        $settings->resetSettings();
        $settings->setSettings();

        izitoast('info', 'paypal-setting update success!');
        return back();
    }

    /**stripe setting view */
    public function stripesetting()
    {
        return view('backend.pages.settings.partials.stripe-setting');
    }

    /**stripe setting view */
    public function stripesettingupdate(Request $request)
    {
        $validator = $request->validate([
            'stripe_acount_mode' => 'required',
            'stripe_client_key' => 'required',
            'stripe_secret_key' => 'required',
            'stripe_status' => 'required',
            'stripe_logo' => 'nullable',
        ]);

        unset($validator['stripe_logo']);
        if ($request->hasFile('stripe_logo')) {
            $stripe_logo = $request->file('stripe_logo');
            $name = hexdec(uniqid()) . '.' . $stripe_logo->getClientOriginalExtension();
            $url = "upload/settings/stripe/" . $name;
            $stripe_logo->move(public_path("upload/settings/stripe/"), $name);

            if (file_exists(config('settings.stripe_logo'))) {
                unlink(config('settings.stripe_logo'));
            }

            Setting::updateOrCreate(
                ['key' => 'stripe_logo'],
                ['value' => $url],
            );
        }
        // $data = $validator;


        foreach ($validator as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }

        $settings = app()->make(SettingServices::class);
        $settings->resetSettings();
        $settings->setSettings();

        izitoast('info', 'stripe-setting update success!');
        return back();
    }

    /**pusher setting view */
    public function pushersetting()
    {
        return view('backend.pages.settings.partials.pusher-setting');
    }

    /**pusher setting view */
    public function pushersettingupdate(Request $request)
    {
        $validator = $request->validate([
            'pusher_app_id' => 'required',
            'pusher_key' => 'required',
            'pusher_secret' => 'required',
            'pusher_cluster' => 'required',
        ]);

        foreach ($validator as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }

        $settings = app()->make(SettingServices::class);
        $settings->resetSettings();
        $settings->setSettings();

        izitoast('info', 'pusher-setting update success!');
        return back();
    }
}
