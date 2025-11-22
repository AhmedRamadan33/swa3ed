<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Institutionalist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InstitutionalistController extends Controller
{
    public function index(){
        $institutionalists = Institutionalist::get();
        return view('Dashboard.institutionalists.index')->with([
            'institutionalists'    => $institutionalists,
        ]);
    }

    public function create(){
        $institutionalists = Institutionalist::get();

        return view('Dashboard.institutionalists.create')->with([
            'institutionalists'    => $institutionalists,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('title', 'description');

                $institutionalist = Institutionalist::create($input);

                if($request->hasfile('image')){
                    $path = $this->uploadImage($request->file('image'), 'uploads/images');
        
                    $institutionalist->image = $path;
                    $institutionalist->save();
                }
            DB::commit();
            return redirect('dashboard/about/institutionalists')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/about/institutionalists')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = Institutionalist::findOrFail($id);

        return view('Dashboard.institutionalists.edit')->with([
            'data'  => $data,
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('title', 'description');
        $institutionalist = Institutionalist::findOrFail($id);

        $institutionalist->update($input);
        if($request->hasfile('image')){
            $oldImage = $institutionalist->image;

            if($oldImage){
                if(file_exists(base_path('public/uploads/images/') . $oldImage))
                    unlink(base_path('public/uploads/images/') . $oldImage);
            }
            $path = $this->uploadImage($request->file('image'), 'uploads/images');
            $institutionalist->image = $path;
            $institutionalist->save();
        }


        return redirect('dashboard/about/institutionalists')->with('success', 'success');
    }

    public function destroy($id){
        $institutionalist = Institutionalist::findOrFail($id);
        $institutionalist->delete();

        if($institutionalist->file){
            if(file_exists(base_path('public/uploads/files/') . $institutionalist->file))
                unlink(base_path('public/uploads/files/') . $institutionalist->file);
        }

        return redirect('dashboard/about/institutionalists')->with('success', 'success');
    }
}
