<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Evidence;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EvidenceController extends Controller
{
    public function index(){
        $evidences = Evidence::get();
        return view('Dashboard.evidences.index')->with([
            'evidences'    => $evidences,
        ]);
    }

    public function create(){
        $evidences = Evidence::where('parent_id', null)->get();

        return view('Dashboard.evidences.create')->with([
            'evidences'    => $evidences,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('url', 'text' ,'type', 'name', 'order_by', 'parent_id');

                $evidence = Evidence::create($input);

                if($request->hasfile('file')){
                    $path = $this->uploadFile($request->file('file'), 'uploads/files');
        
                    $evidence->file = $path;
                    $evidence->save();
                }
            DB::commit();
            return redirect('dashboard/evidences')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/evidences')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = Evidence::findOrFail($id);
        $evidences = Evidence::where('parent_id', null)->get();

        return view('Dashboard.evidences.edit')->with([
            'data'  => $data,
            'evidences' => $evidences
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('url', 'text' ,'type', 'name', 'order_by', 'parent_id');
        $evidence = Evidence::findOrFail($id);

        $evidence->update($input);
        if($request->hasfile('file')){
            $oldFile= $evidence->file;

            if($oldFile){
                if(file_exists(base_path('public/uploads/files/') . $oldFile))
                    unlink(base_path('public/uploads/files/') . $oldFile);
            }

            $path = $this->uploadFile($request->file('file'), 'uploads/files', 660);

            $evidence->file = $path;
            $evidence->save();
        }


        return redirect('dashboard/evidences')->with('success', 'success');
    }

    public function destroy($id){
        $evidence = Evidence::findOrFail($id);
        $evidence->delete();

        if($evidence->file){
            if(file_exists(base_path('public/uploads/files/') . $evidence->file))
                unlink(base_path('public/uploads/files/') . $evidence->file);
        }

        return redirect('dashboard/evidences')->with('success', 'success');
    }

    public function indexFile(){
        $files = File::where('fileable_type', 'App\Models\Evidence')->get();
        return view('Dashboard.files.index')->with([
            'files'    => $files,
            'url'   => 'evidences',
        ]);
    }

    public function createFile(){
        $items = Evidence::get();

        return view('Dashboard.files.create')->with([
            'items'    => $items,
        ]);
    }

    public function storeFile(Request $request){
        try{
            DB::beginTransaction();
                $file = File::create([
                    'fileable_id'   => $request->fileable_id,
                    'fileable_type'   => "App\Models\Evidence",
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
            return redirect('dashboard/evidences/files')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/evidences/files')->with('error', 'faild');
        }
    }

    public function editFile($id){
        $items = Evidence::get();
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
            'fileable_type'   => "App\Models\Evidence",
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

        return redirect('dashboard/evidences/files')->with('success', 'success');
    }

    public function destroyFile($id){
        $file = File::findOrFail($id);
        $file->delete();

        if($file->src){
            if(file_exists(base_path('public/uploads/files/') . $file->src))
                unlink(base_path('public/uploads/files/') . $file->src);
        }

        return redirect('dashboard/evidences/files')->with('success', 'success');
    }
}
