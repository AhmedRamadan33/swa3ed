<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FileController extends Controller
{
    public function index(){
        $files = File::where('fileable_id', null)->get();

        return view('Dashboard.main-files.index')->with([
            'files' => $files
        ]);
    }

    public function create(){
        return view('Dashboard.main-files.create');
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $file = File::create([
                    'title' => $request->title,
                ]);

                if($request->hasfile('file')){
                    $path = $this->uploadFile($request->file('file'), 'uploads/files');
        
                    $file->src = $path;
                    $file->save();
                }
            DB::commit();
            return redirect('dashboard/files')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/files')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = File::findOrFail($id);
        return view('Dashboard.main-files.edit')->with([
            'data'  => $data
        ]);
    }

    public function update(Request $request, $id){
        try{
            DB::beginTransaction();
                $file = File::findOrFail($id);
                $file->title = $request->title;

                if($request->hasfile('file')){
                    $oldFile= $file->file;
        
                    if($oldFile){
                        if(file_exists(base_path('public/uploads/files/') . $oldFile))
                            unlink(base_path('public/uploads/files/') . $oldFile);
                    }
                    $path = $this->uploadFile($request->file('file'), 'uploads/files');
        
                    $file->src = $path;
                }
                $file->save();
            DB::commit();
            return redirect('dashboard/files')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/files')->with('error', 'faild');
        }
    }

    public function destroy($id){
        $file = File::findOrFail($id);
        $file->delete();

        if($file->src){
            if(file_exists(base_path('public/uploads/files/') . $file->src))
                unlink(base_path('public/uploads/files/') . $file->src);
        }

        return redirect('dashboard/files')->with('success', 'success');
    }
}
