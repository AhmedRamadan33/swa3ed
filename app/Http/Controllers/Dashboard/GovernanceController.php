<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Governance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GovernanceController extends Controller
{
    public function index(){
        $governances = Governance::get();
        return view('Dashboard.governances.index')->with([
            'governances'    => $governances,
        ]);
    }

    public function create(){
        $governances = Governance::where('parent_id', null)->get();

        return view('Dashboard.governances.create')->with([
            'governances'    => $governances,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('url', 'text' ,'type', 'name', 'order_by', 'parent_id');

                $governance = Governance::create($input);

                if($request->hasfile('file')){
                    $path = $this->uploadFile($request->file('file'), 'uploads/files');
        
                    $governance->file = $path;
                    $governance->save();
                }
            DB::commit();
            return redirect('dashboard/governances')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/governances')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = Governance::findOrFail($id);
        $governances = Governance::where('parent_id', null)->get();

        return view('Dashboard.governances.edit')->with([
            'data'  => $data,
            'governances'   => $governances
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('url', 'text' ,'type', 'name', 'order_by', 'description', 'parent_id');
        $governance = Governance::findOrFail($id);

        $governance->update($input);
        if($request->hasfile('file')){
            $oldFile= $governance->file;

            if($oldFile){
                if(file_exists(base_path('public/uploads/files/') . $oldFile))
                    unlink(base_path('public/uploads/files/') . $oldFile);
            }

            $path = $this->uploadFile($request->file('file'), 'uploads/files', 660);

            $governance->file = $path;
            $governance->save();
        }


        return redirect('dashboard/governances')->with('success', 'success');
    }

    public function destroy($id){
        $governance = Governance::findOrFail($id);
        $governance->delete();

        if($governance->file){
            if(file_exists(base_path('public/uploads/files/') . $governance->file))
                unlink(base_path('public/uploads/files/') . $governance->file);
        }

        return redirect('dashboard/governances')->with('success', 'success');
    }

    public function indexFile(){
        $files = File::where('fileable_type', 'App\Models\Governance')->get();
        return view('Dashboard.files.index')->with([
            'files'    => $files,
            'url'   => 'governances',
        ]);
    }

    public function createFile(){
        $items = Governance::get();

        return view('Dashboard.files.create')->with([
            'items'    => $items,
        ]);
    }

    public function storeFile(Request $request){
        try{
            DB::beginTransaction();
                $file = File::create([
                    'fileable_id'   => $request->fileable_id,
                    'fileable_type'   => "App\Models\Governance",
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
            return redirect('dashboard/governances/files')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/governances/files')->with('error', 'faild');
        }
    }

    public function editFile($id){
        $items = Governance::get();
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
            'fileable_type'   => "App\Models\Governance",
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

        return redirect('dashboard/governances/files')->with('success', 'success');
    }

    public function destroyFile($id){
        $file = File::findOrFail($id);
        $file->delete();

        if($file->src){
            if(file_exists(base_path('public/uploads/files/') . $file->src))
                unlink(base_path('public/uploads/files/') . $file->src);
        }

        return redirect('dashboard/governances/files')->with('success', 'success');
    }
}
