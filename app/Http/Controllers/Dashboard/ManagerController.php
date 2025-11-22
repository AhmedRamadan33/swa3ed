<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Manager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManagerController extends Controller
{
    public function index(){
        $managers = Manager::get();
        return view('Dashboard.managers.index')->with([
            'managers'    => $managers,
        ]);
    }

    public function create(){
        $managers = Manager::get();

        return view('Dashboard.managers.create')->with([
            'managers'    => $managers,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('name', 'job_title', 'description');

                $manager = Manager::create($input);

                if($request->hasfile('image')){
                    $path = $this->uploadImage($request->file('image'), 'uploads/images');
        
                    $manager->image = $path;
                    $manager->save();
                }
            DB::commit();
            return redirect('dashboard/about/managers')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/about/managers')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = Manager::findOrFail($id);

        return view('Dashboard.managers.edit')->with([
            'data'  => $data,
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('name', 'job_title', 'description');
        $manager = Manager::findOrFail($id);

        $manager->update($input);
        if($request->hasfile('image')){
            $oldImage = $manager->image;

            if($oldImage){
                if(file_exists(base_path('public/uploads/images/') . $oldImage))
                    unlink(base_path('public/uploads/images/') . $oldImage);
            }
            $path = $this->uploadImage($request->file('image'), 'uploads/images');
            $manager->image = $path;
            $manager->save();
        }


        return redirect('dashboard/about/managers')->with('success', 'success');
    }

    public function destroy($id){
        $manager = Manager::findOrFail($id);
        $manager->delete();

        if($manager->file){
            if(file_exists(base_path('public/uploads/files/') . $manager->file))
                unlink(base_path('public/uploads/files/') . $manager->file);
        }

        return redirect('dashboard/about/managers')->with('success', 'success');
    }
}
