<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Lang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;

class LangController extends Controller
{
    public function edit(){
        $langs = Lang::get();

        return view('Dashboard.langs.edit')->with('data', $langs);
    }

    public function update(Request $request){
        foreach($request->slugs as $slug => $value){
            $lang = Lang::where('slug', $slug)->first();
            if($lang){
                $lang->value = $value;
                $lang->save();
            }
        }

        Session::put('langs', Lang::get());
        Artisan::call('cache:clear');


        return redirect('dashboard/langs/edit')->with('success', 'success');
    }
}
