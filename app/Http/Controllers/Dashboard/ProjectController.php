<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function index(){
        $projects = Project::get();
        return view('Dashboard.projects.index')->with([
            'projects'    => $projects,
        ]);
    }

    public function create(){
        $projects = Project::where('parent_id', null)->get();

        return view('Dashboard.projects.create')->with([
            'projects'    => $projects,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('url', 'text' ,'type', 'name', 'order_by','parent_id');

                $project = Project::create($input);

                if($request->hasfile('file')){
                    $path = $this->uploadFile($request->file('file'), 'uploads/files');
        
                    $project->file = $path;
                    $project->save();
                }
            DB::commit();
            return redirect('dashboard/projects')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/projects')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = Project::findOrFail($id);
        $projects = Project::where('parent_id', null)->get();

        return view('Dashboard.projects.edit')->with([
            'data'  => $data,
            'projects'  => $projects,
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('url', 'text' ,'type', 'name', 'order_by', 'parent_id');
        $project = Project::findOrFail($id);

        $project->update($input);
        if($request->hasfile('file')){
            $oldFile= $project->file;

            if($oldFile){
                if(file_exists(base_path('public/uploads/files/') . $oldFile))
                    unlink(base_path('public/uploads/files/') . $oldFile);
            }

            $path = $this->uploadFile($request->file('file'), 'uploads/files', 660);

            $project->file = $path;
            $project->save();
        }


        return redirect('dashboard/projects')->with('success', 'success');
    }

    public function destroy($id){
        $project = Project::findOrFail($id);
        $project->delete();

        if($project->file){
            if(file_exists(base_path('public/uploads/files/') . $project->file))
                unlink(base_path('public/uploads/files/') . $project->file);
        }

        return redirect('dashboard/projects')->with('success', 'success');
    }

    public function indexFile(){
        $files = File::where('fileable_type', 'App\Models\Project')->get();
        return view('Dashboard.files.index')->with([
            'files'    => $files,
            'url'   => 'projects',
        ]);
    }

    public function createFile(){
        $items = Project::get();

        return view('Dashboard.files.create')->with([
            'items'    => $items,
        ]);
    }

    public function storeFile(Request $request){
        try{
            DB::beginTransaction();
                $file = File::create([
                    'fileable_id'   => $request->fileable_id,
                    'fileable_type'   => "App\Models\Project",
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
            return redirect('dashboard/projects/files')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/projects/files')->with('error', 'faild');
        }
    }

    public function editFile($id){
        $items = Project::get();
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
            'fileable_type'   => "App\Models\Project",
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

        return redirect('dashboard/projects/files')->with('success', 'success');
    }

    public function destroyFile($id){
        $file = File::findOrFail($id);
        $file->delete();

        if($file->src){
            if(file_exists(base_path('public/uploads/files/') . $file->src))
                unlink(base_path('public/uploads/files/') . $file->src);
        }

        return redirect('dashboard/projects/files')->with('success', 'success');
    }
}
