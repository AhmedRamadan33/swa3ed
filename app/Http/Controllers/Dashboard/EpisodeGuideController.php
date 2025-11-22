<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\EpisodeGuide;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EpisodeGuideController extends Controller
{
    public function index(){
        $episodeGuides = EpisodeGuide::get();
        return view('Dashboard.episodeGuides.index')->with([
            'episodeGuides'    => $episodeGuides,
        ]);
    }

    public function create(){
        $episodeGuides = EpisodeGuide::where('parent_id', null)->get();

        return view('Dashboard.episodeGuides.create')->with([
            'episodeGuides'    => $episodeGuides,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('url', 'text' ,'type', 'name', 'order_by', 'parent_id');

                $episodeGuide = EpisodeGuide::create($input);

                if($request->hasfile('file')){
                    $path = $this->uploadFile($request->file('file'), 'uploads/files');
        
                    $episodeGuide->file = $path;
                    $episodeGuide->save();
                }
            DB::commit();
            return redirect('dashboard/episodeGuides')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/episodeGuides')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = EpisodeGuide::findOrFail($id);
        $episodeGuides = EpisodeGuide::where('parent_id', null)->get();

        return view('Dashboard.episodeGuides.edit')->with([
            'data'  => $data,
            'episodeGuides' => $episodeGuides
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('url', 'text' ,'type', 'name', 'order_by', 'parent_id');
        $episodeGuide = EpisodeGuide::findOrFail($id);

        $episodeGuide->update($input);
        if($request->hasfile('file')){
            $oldFile= $episodeGuide->file;

            if($oldFile){
                if(file_exists(base_path('public/uploads/files/') . $oldFile))
                    unlink(base_path('public/uploads/files/') . $oldFile);
            }

            $path = $this->uploadFile($request->file('file'), 'uploads/files', 660);

            $episodeGuide->file = $path;
            $episodeGuide->save();
        }


        return redirect('dashboard/episodeGuides')->with('success', 'success');
    }

    public function destroy($id){
        $episodeGuide = EpisodeGuide::findOrFail($id);
        $episodeGuide->delete();

        if($episodeGuide->file){
            if(file_exists(base_path('public/uploads/files/') . $episodeGuide->file))
                unlink(base_path('public/uploads/files/') . $episodeGuide->file);
        }

        return redirect('dashboard/episodeGuides')->with('success', 'success');
    }

    public function indexFile(){
        $files = File::where('fileable_type', 'App\Models\EpisodeGuide')->get();
        return view('Dashboard.files.index')->with([
            'files'    => $files,
            'url'   => 'episodeGuides',
        ]);
    }

    public function createFile(){
        $items = EpisodeGuide::get();

        return view('Dashboard.files.create')->with([
            'items'    => $items,
        ]);
    }

    public function storeFile(Request $request){
        try{
            DB::beginTransaction();
                $file = File::create([
                    'fileable_id'   => $request->fileable_id,
                    'fileable_type'   => "App\Models\EpisodeGuide",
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
            return redirect('dashboard/episodeGuides/files')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/episodeGuides/files')->with('error', 'faild');
        }
    }

    public function editFile($id){
        $items = EpisodeGuide::get();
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
            'fileable_type'   => "App\Models\EpisodeGuide",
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

        return redirect('dashboard/episodeGuides/files')->with('success', 'success');
    }

    public function destroyFile($id){
        $file = File::findOrFail($id);
        $file->delete();

        if($file->src){
            if(file_exists(base_path('public/uploads/files/') . $file->src))
                unlink(base_path('public/uploads/files/') . $file->src);
        }

        return redirect('dashboard/episodeGuides/files')->with('success', 'success');
    }
}
