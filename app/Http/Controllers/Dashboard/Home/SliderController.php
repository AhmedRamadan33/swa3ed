<?php

namespace App\Http\Controllers\Dashboard\Home;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SliderController extends Controller
{
    public function index(){
        $sliders = Slider::get();
        return view('Dashboard.sliders.index')->with([
            'sliders'    => $sliders,
        ]);
    }

    public function create(){
        $sliders = Slider::get();

        return view('Dashboard.sliders.create')->with([
            'sliders'    => $sliders,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('title', 'description','url');

                $slider = Slider::create($input);

                if($request->hasfile('image')){
                    $path = $this->uploadImage($request->file('image'), 'uploads/images');
        
                    $slider->image = $path;
                    $slider->save();
                }
            DB::commit();
            return redirect('dashboard/home/sliders')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/home/sliders')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = Slider::findOrFail($id);

        return view('Dashboard.sliders.edit')->with([
            'data'  => $data,
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('title', 'description', 'url');
        $slider = Slider::findOrFail($id);

        $slider->update($input);
        if($request->hasfile('image')){
            $oldImage = $slider->image;

            if($oldImage){
                if(file_exists(base_path('public/uploads/images/') . $oldImage))
                    unlink(base_path('public/uploads/images/') . $oldImage);
            }

            $path = $this->uploadImage($request->file('image'), 'uploads/images');

            $slider->image = $path;
            $slider->save();
        }


        return redirect('dashboard/home/sliders')->with('success', 'success');
    }

    public function destroy($id){
        $slider = Slider::findOrFail($id);
        $slider->delete();

        if($slider->image){
            if(file_exists(base_path('public/uploads/images/') . $slider->image))
                unlink(base_path('public/uploads/images/') . $slider->image);
        }

        return redirect('dashboard/home/sliders')->with('success', 'success');
    }
}
