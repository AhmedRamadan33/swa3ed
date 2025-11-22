<?php

namespace App\Http\Controllers\Dashboard\Home;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VideoController extends Controller
{
    public function index(){
        $videos = Video::get();
        return view('Dashboard.videos.index')->with([
            'videos'    => $videos,
        ]);
    }

    public function create(){
        $videos = Video::get();

        return view('Dashboard.videos.create')->with([
            'videos'    => $videos,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('title', 'description','video');

                $video = Video::create($input);

            DB::commit();
            return redirect('dashboard/home/videos')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/home/videos')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = Video::findOrFail($id);

        return view('Dashboard.videos.edit')->with([
            'data'  => $data,
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('title', 'description', 'video');
        $video = Video::findOrFail($id);

        $video->update($input);

        return redirect('dashboard/home/videos')->with('success', 'success');
    }

    public function destroy($id){
        $video = Video::findOrFail($id);
        $video->delete();

        return redirect('dashboard/home/videos')->with('success', 'success');
    }
}
