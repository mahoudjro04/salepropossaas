<?php

namespace App\Http\Controllers\landlord;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Redirect;
use App\Models\Language;

class LanguageController extends Controller
{
    use \App\Traits\CacheForget;

    public function switchLanguage($locale)
    {
        setcookie('language', $locale, time() + (86400 * 365), "/");
        return Redirect::back();
    }

    public function switchLandingPageLanguage($lang_id)
    {
        setcookie('landing_page_language', $lang_id, time() + (86400 * 365), "/");
        return Redirect::back();
    }

    public function index()
    {
        $lims_language_all = Language::where('is_active', true)->get();
        return view('landlord.language.index', compact('lims_language_all'));
    }

    public function store(Request $request)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');
        $data = $request->only(['code','name', 'is_default']);
        if(isset($request->is_default))
            $data['is_default'] = true;
        else
            $data['is_default'] = false;
        $data['is_active'] = true;
        $language = new Language();
        $language->forceFill($data)->save();
        $this->cacheForget('languages');
        return redirect()->back()->with('message', 'Language created successfully');
    }

    public function update(Request $request)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');
        $data = $request->only(['code','name', 'is_default']);
        if(isset($request->is_default)) {
            $data['is_default'] = true;
            Language::where('is_default', true)->first()->update(['is_default' => false]);
            cache()->forget('hero');
            cache()->forget('module_descriptions');
            cache()->forget('faq_descriptions');
            cache()->forget('tenant_signup_descriptions');
        }
        else {
            $data['is_default'] = false;
        }
        $language = Language::find($request->language_id);
        $language->forceFill($data)->save();
        $this->cacheForget('languages');
        return redirect()->back()->with('message', 'Language updated successfully');
    }

    public function destroy($id)
    {
        $language_data = Language::find($id);
        if($language_data->is_default)
            return redirect()->back()->with('not_permitted', 'Please make another one default first to delete the default language');
        $language_data->is_active = false;
        $language_data->save();
        cache()->forget('hero');
        cache()->forget('module_descriptions');
        cache()->forget('faq_descriptions');
        cache()->forget('tenant_signup_descriptions');
        $this->cacheForget('languages');
        return redirect()->back()->with('not_permitted', 'Language deleted successfully');
    }
}
