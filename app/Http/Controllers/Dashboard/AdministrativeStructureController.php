<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AdministrativeStructure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdministrativeStructureController extends Controller
{
    public function index(){
        $administrativeStructures = AdministrativeStructure::get();
        return view('Dashboard.administrativeStructures.index')->with([
            'administrativeStructures'    => $administrativeStructures,
        ]);
    }

    public function create(){
        $administrativeStructures = AdministrativeStructure::get();

        return view('Dashboard.administrativeStructures.create')->with([
            'administrativeStructures'    => $administrativeStructures,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('title', 'order_by');

                $administrativeStructure = AdministrativeStructure::create($input);

                if($request->hasfile('image')){
                    $path = $this->uploadImage($request->file('image'), 'uploads/images');
        
                    $administrativeStructure->image = $path;
                    $administrativeStructure->save();
                }
            DB::commit();
            return redirect('dashboard/about/administrativeStructures')->with('success', 'success');
        } catch(\Exception $ex){
            return $ex;
            return redirect('dashboard/about/administrativeStructures')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = AdministrativeStructure::findOrFail($id);

        return view('Dashboard.administrativeStructures.edit')->with([
            'data'  => $data,
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('title', 'order_by');
        $administrativeStructure = AdministrativeStructure::findOrFail($id);

        $administrativeStructure->update($input);
        if($request->hasfile('image')){
            $oldImage = $administrativeStructure->image;

            if($oldImage){
                if(file_exists(base_path('public/uploads/images/') . $oldImage))
                    unlink(base_path('public/uploads/images/') . $oldImage);
            }
            $path = $this->uploadImage($request->file('image'), 'uploads/images');
            $administrativeStructure->image = $path;
            $administrativeStructure->save();
        }


        return redirect('dashboard/about/administrativeStructures')->with('success', 'success');
    }

    public function destroy($id){
        $administrativeStructure = AdministrativeStructure::findOrFail($id);
        $administrativeStructure->delete();

        if($administrativeStructure->file){
            if(file_exists(base_path('public/uploads/files/') . $administrativeStructure->file))
                unlink(base_path('public/uploads/files/') . $administrativeStructure->file);
        }

        return redirect('dashboard/about/administrativeStructures')->with('success', 'success');
    }
}
