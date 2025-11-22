<?php

namespace App\Http\Controllers\Dashboard\Home;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NewsController extends Controller
{
    public function index(){
        $news = News::get();
        return view('Dashboard.news.index')->with([
            'news'    => $news,
        ]);
    }

    public function create(){
        $news = News::get();

        return view('Dashboard.news.create')->with([
            'news'    => $news,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('title', 'description','short_description');

                $new = News::create($input);

                if($request->hasfile('image')){
                    $path = $this->uploadImage($request->file('image'), 'uploads/images');
        
                    $new->image = $path;
                    $new->save();
                }
            DB::commit();
            return redirect('dashboard/home/news')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/home/news')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = News::findOrFail($id);

        return view('Dashboard.news.edit')->with([
            'data'  => $data,
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('title', 'description','short_description');
        $new = News::findOrFail($id);

        $new->update($input);
        if($request->hasfile('image')){
            $oldImage = $new->image;

            if($oldImage){
                if(file_exists(base_path('public/uploads/images/') . $oldImage))
                    unlink(base_path('public/uploads/images/') . $oldImage);
            }

            $path = $this->uploadImage($request->file('image'), 'uploads/images');

            $new->image = $path;
            $new->save();
        }


        return redirect('dashboard/home/news')->with('success', 'success');
    }

    public function destroy($id){
        $new = News::findOrFail($id);
        $new->delete();

        if($new->image){
            if(file_exists(base_path('public/uploads/images/') . $new->image))
                unlink(base_path('public/uploads/images/') . $new->image);
        }

        return redirect('dashboard/home/news')->with('success', 'success');
    }
}
