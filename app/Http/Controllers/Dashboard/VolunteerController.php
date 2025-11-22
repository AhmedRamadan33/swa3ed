<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VolunteerController extends Controller
{
    public function index(){
        $volunteers = Volunteer::get();
        return view('Dashboard.volunteers.index')->with([
            'volunteers'    => $volunteers,
        ]);
    }

    public function create(){
        $volunteers = Volunteer::where('parent_id', null)->get();

        return view('Dashboard.volunteers.create')->with([
            'volunteers'    => $volunteers,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('url', 'text' ,'type', 'name', 'order_by', 'parent_id');

                $volunteer = Volunteer::create($input);

                if($request->hasfile('file')){
                    $path = $this->uploadFile($request->file('file'), 'uploads/files');
        
                    $volunteer->file = $path;
                    $volunteer->save();
                }
            DB::commit();
            return redirect('dashboard/volunteers')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/volunteers')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = Volunteer::findOrFail($id);
        $volunteers = Volunteer::where('parent_id', null)->get();

        return view('Dashboard.volunteers.edit')->with([
            'data'  => $data,
            'volunteers'    => $volunteers
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('url', 'text' ,'type', 'name', 'order_by', 'parent_id');
        $volunteer = Volunteer::findOrFail($id);

        $volunteer->update($input);
        if($request->hasfile('file')){
            $oldFile= $volunteer->file;

            if($oldFile){
                if(file_exists(base_path('public/uploads/files/') . $oldFile))
                    unlink(base_path('public/uploads/files/') . $oldFile);
            }

            $path = $this->uploadFile($request->file('file'), 'uploads/files', 660);

            $volunteer->file = $path;
            $volunteer->save();
        }


        return redirect('dashboard/volunteers')->with('success', 'success');
    }

    public function destroy($id){
        $volunteer = Volunteer::findOrFail($id);
        $volunteer->delete();

        if($volunteer->file){
            if(file_exists(base_path('public/uploads/files/') . $volunteer->file))
                unlink(base_path('public/uploads/files/') . $volunteer->file);
        }

        return redirect('dashboard/volunteers')->with('success', 'success');
    }

    public function indexFile(){
        $files = File::where('fileable_type', 'App\Models\Volunteer')->get();
        return view('Dashboard.files.index')->with([
            'files'    => $files,
            'url'   => 'volunteers',
        ]);
    }

    public function createFile(){
        $items = Volunteer::get();

        return view('Dashboard.files.create')->with([
            'items'    => $items,
        ]);
    }

    public function storeFile(Request $request){
        try{
            DB::beginTransaction();
                $file = File::create([
                    'fileable_id'   => $request->fileable_id,
                    'fileable_type'   => "App\Models\Volunteer",
                    'title' => $request->title,
                    'type' => $request->type,
                    'description' => $request->description,
                    'order_by' => $request->order_by,
                ]);

                if($request->hasfile('file')){
                    $path = $this->uploadFile($request->file('file'), 'uploads/files');
        
                    $file->src = $path;
                    $file->save();
                }
            DB::commit();
            return redirect('dashboard/volunteers/files')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/volunteers/files')->with('error', 'faild');
        }
    }

    public function editFile($id){
        $items = Volunteer::get();
        $data = File::findOrFail($id);

        return view('Dashboard.files.edit')->with([
            'data'  => $data,
            'items' => $items,
        ]);
    }

    public function updateFile($id, Request $request){
        $file = File::findOrFail($id);

        $file->update([
            'fileable_id'   => $request->fileable_id,
            'fileable_type'   => "App\Models\Volunteer",
            'title' => $request->title,
            'type' => $request->type,
            'description' => $request->description,
            'order_by' => $request->order_by,
        ]);

        if($request->hasfile('file')){
            $oldFile= $file->file;

            if($oldFile){
                if(file_exists(base_path('public/uploads/files/') . $oldFile))
                    unlink(base_path('public/uploads/files/') . $oldFile);
            }

            $path = $this->uploadFile($request->file('file'), 'uploads/files', 660);

            $file->src = $path;
            $file->save();
        }

        return redirect('dashboard/volunteers/files')->with('success', 'success');
    }

    public function destroyFile($id){
        $file = File::findOrFail($id);
        $file->delete();

        if($file->src){
            if(file_exists(base_path('public/uploads/files/') . $file->src))
                unlink(base_path('public/uploads/files/') . $file->src);
        }

        return redirect('dashboard/volunteers/files')->with('success', 'success');
    }
}
