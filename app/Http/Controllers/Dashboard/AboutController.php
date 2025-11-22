<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function edit(){
        $data = About::first();

        return view('Dashboard.about.edit')->with([
            'data'  => $data,
        ]);
    }

    public function update(Request $request){
        $input = $request->only('title', 'description', 'donation_url','short_description', 'address', 'phone','email',
                                        'facebook','twitter','instagram', 'whatsapp_phone','x', 'telegram','youtube');
        $about = About::first();

        $about->update($input);
        if($request->hasfile('image')){
            $oldImage = $about->image;

            if($oldImage){
                if(file_exists(base_path('public/uploads/images/') . $oldImage))
                    unlink(base_path('public/uploads/images/') . $oldImage);
            }
            $path = $this->uploadImage($request->file('image'), 'uploads/images');
            $about->image = $path;
            $about->save();
        }

        return redirect('dashboard/about/edit')->with('success', 'success');
    }
}
