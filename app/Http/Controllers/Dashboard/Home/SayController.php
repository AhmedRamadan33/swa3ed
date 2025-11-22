<?php

namespace App\Http\Controllers\Dashboard\Home;

use App\Http\Controllers\Controller;
use App\Models\Say;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SayController extends Controller
{
    public function index(){
        $says = Say::get();
        return view('Dashboard.says.index')->with([
            'says'    => $says,
        ]);
    }

    public function create(){
        $says = Say::get();

        return view('Dashboard.says.create')->with([
            'says'    => $says,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('title', 'description','url');

                $say = Say::create($input);

                if($request->hasfile('image')){
                    $path = $this->uploadImage($request->file('image'), 'uploads/images');
        
                    $say->image = $path;
                    $say->save();
                }
            DB::commit();
            return redirect('dashboard/home/says')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/home/says')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = Say::findOrFail($id);

        return view('Dashboard.says.edit')->with([
            'data'  => $data,
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('title', 'description', 'url');
        $say = Say::findOrFail($id);

        $say->update($input);
        if($request->hasfile('image')){
            $oldImage = $say->image;

            if($oldImage){
                if(file_exists(base_path('public/uploads/images/') . $oldImage))
                    unlink(base_path('public/uploads/images/') . $oldImage);
            }

            $path = $this->uploadImage($request->file('image'), 'uploads/images');

            $say->image = $path;
            $say->save();
        }


        return redirect('dashboard/home/says')->with('success', 'success');
    }

    public function destroy($id){
        $say = Say::findOrFail($id);
        $say->delete();

        if($say->image){
            if(file_exists(base_path('public/uploads/images/') . $say->image))
                unlink(base_path('public/uploads/images/') . $say->image);
        }

        return redirect('dashboard/home/says')->with('success', 'success');
    }
}
