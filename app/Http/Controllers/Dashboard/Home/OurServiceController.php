<?php

namespace App\Http\Controllers\Dashboard\Home;

use App\Http\Controllers\Controller;
use App\Models\OurService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OurServiceController extends Controller
{
    public function index(){
        $ourServices = OurService::get();
        return view('Dashboard.our-services.index')->with([
            'ourServices'    => $ourServices,
        ]);
    }

    public function create(){
        $ourService = OurService::get();

        return view('Dashboard.our-services.create')->with([
            'ourService'    => $ourService,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('title', 'description','short_description');

                $ourService = OurService::create($input);

                if($request->hasfile('image')){
                    $path = $this->uploadImage($request->file('image'), 'uploads/images');
        
                    $ourService->image = $path;
                    $ourService->save();
                }
            DB::commit();
            return redirect('dashboard/home/our-services')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/home/our-services')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = OurService::findOrFail($id);

        return view('Dashboard.our-services.edit')->with([
            'data'  => $data,
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('title', 'description','short_description');
        $ourService = OurService::findOrFail($id);

        $ourService->update($input);
        if($request->hasfile('image')){
            $oldImage = $ourService->image;

            if($oldImage){
                if(file_exists(base_path('public/uploads/images/') . $oldImage))
                    unlink(base_path('public/uploads/images/') . $oldImage);
            }

            $path = $this->uploadImage($request->file('image'), 'uploads/images');

            $ourService->image = $path;
            $ourService->save();
        }


        return redirect('dashboard/home/our-services')->with('success', 'success');
    }

    public function destroy($id){
        $ourService = OurService::findOrFail($id);
        $ourService->delete();

        if($ourService->image){
            if(file_exists(base_path('public/uploads/images/') . $ourService->image))
                unlink(base_path('public/uploads/images/') . $ourService->image);
        }

        return redirect('dashboard/home/our-services')->with('success', 'success');
    }
}
