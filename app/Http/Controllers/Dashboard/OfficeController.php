<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Office;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OfficeController extends Controller
{
    public function index(){
        $offices = Office::get();
        return view('Dashboard.offices.index')->with([
            'offices'    => $offices,
        ]);
    }

    public function create(){
        $offices = Office::where('parent_id', null)->get();

        return view('Dashboard.offices.create')->with([
            'offices'    => $offices,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('url', 'text' ,'type', 'name', 'order_by', 'parent_id');

                $office = Office::create($input);

                if($request->hasfile('file')){
                    $path = $this->uploadFile($request->file('file'), 'uploads/files');
        
                    $office->file = $path;
                    $office->save();
                }
            DB::commit();
            return redirect('dashboard/offices')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/offices')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = Office::findOrFail($id);
        $offices = Office::where('parent_id', null)->get();

        return view('Dashboard.offices.edit')->with([
            'data'  => $data,
            'offices'   => $offices
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('url', 'text' ,'type', 'name', 'order_by', 'parent_id');
        $office = Office::findOrFail($id);

        $office->update($input);
        if($request->hasfile('file')){
            $oldFile= $office->file;

            if($oldFile){
                if(file_exists(base_path('public/uploads/files/') . $oldFile))
                    unlink(base_path('public/uploads/files/') . $oldFile);
            }

            $path = $this->uploadFile($request->file('file'), 'uploads/files', 660);

            $office->file = $path;
            $office->save();
        }


        return redirect('dashboard/offices')->with('success', 'success');
    }

    public function destroy($id){
        $office = Office::findOrFail($id);
        $office->delete();

        if($office->file){
            if(file_exists(base_path('public/uploads/files/') . $office->file))
                unlink(base_path('public/uploads/files/') . $office->file);
        }

        return redirect('dashboard/offices')->with('success', 'success');
    }

    public function indexFile(){
        $files = File::where('fileable_type', 'App\Models\Office')->get();
        return view('Dashboard.files.index')->with([
            'files'    => $files,
            'url'   => 'offices',
        ]);
    }

    public function createFile(){
        $items = Office::get();

        return view('Dashboard.files.create')->with([
            'items'    => $items,
        ]);
    }

    public function storeFile(Request $request){
        try{
            DB::beginTransaction();
                $file = File::create([
                    'fileable_id'   => $request->fileable_id,
                    'fileable_type'   => "App\Models\Office",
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
            return redirect('dashboard/offices/files')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/offices/files')->with('error', 'faild');
        }
    }

    public function editFile($id){
        $items = Office::get();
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
            'fileable_type'   => "App\Models\Office",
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

        return redirect('dashboard/offices/files')->with('success', 'success');
    }

    public function destroyFile($id){
        $file = File::findOrFail($id);
        $file->delete();

        if($file->src){
            if(file_exists(base_path('public/uploads/files/') . $file->src))
                unlink(base_path('public/uploads/files/') . $file->src);
        }

        return redirect('dashboard/offices/files')->with('success', 'success');
    }
}
