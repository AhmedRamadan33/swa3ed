<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ElectronicService;
use App\Models\File;
use App\Models\JobApplication;
use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ElectronicServiceController extends Controller
{
    public function index(){
        $electronicServices = ElectronicService::get();
        return view('Dashboard.electronicServices.index')->with([
            'electronicServices'    => $electronicServices,
        ]);
    }

    public function create(){
        $electronicServices = ElectronicService::where('parent_id', null)->get();

        return view('Dashboard.electronicServices.create')->with([
            'electronicServices'    => $electronicServices,
        ]);
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();
                $input = $request->only('url', 'text' ,'type', 'name', 'order_by','parent_id');

                $electronicService = ElectronicService::create($input);

                if($request->hasfile('file')){
                    $path = $this->uploadFile($request->file('file'), 'uploads/files');
        
                    $electronicService->file = $path;
                    $electronicService->save();
                }
            DB::commit();
            return redirect('dashboard/electronic-services')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/electronic-services')->with('error', 'faild');
        }
    }

    public function edit($id){
        $data = ElectronicService::findOrFail($id);
        $electronicServices = ElectronicService::where('parent_id', null)->get();

        return view('Dashboard.electronicServices.edit')->with([
            'data'  => $data,
            'electronicServices'    => $electronicServices
        ]);
    }

    public function update($id, Request $request){
        $input = $request->only('url', 'text' ,'type', 'name', 'order_by', 'parent_id');
        $electronicService = ElectronicService::findOrFail($id);

        $electronicService->update($input);
        if($request->hasfile('file')){
            $oldFile= $electronicService->file;

            if($oldFile){
                if(file_exists(base_path('public/uploads/files/') . $oldFile))
                    unlink(base_path('public/uploads/files/') . $oldFile);
            }

            $path = $this->uploadFile($request->file('file'), 'uploads/files', 660);

            $electronicService->file = $path;
            $electronicService->save();
        }


        return redirect('dashboard/electronic-services')->with('success', 'success');
    }

    public function destroy($id){
        $electronicService = ElectronicService::findOrFail($id);
        $electronicService->delete();

        if($electronicService->file){
            if(file_exists(base_path('public/uploads/files/') . $electronicService->file))
                unlink(base_path('public/uploads/files/') . $electronicService->file);
        }

        return redirect('dashboard/electronic-services')->with('success', 'success');
    }

    public function indexFile(){
        $files = File::where('fileable_type', 'App\Models\ElectronicService')->get();
        return view('Dashboard.files.index')->with([
            'files'    => $files,
            'url'   => 'electronic-services',
        ]);
    }

    public function createFile(){
        $items = ElectronicService::get();

        return view('Dashboard.files.create')->with([
            'items'    => $items,
        ]);
    }

    public function storeFile(Request $request){
        try{
            DB::beginTransaction();
                $file = File::create([
                    'fileable_id'   => $request->fileable_id,
                    'fileable_type'   => "App\Models\ElectronicService",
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
            return redirect('dashboard/electronic-services/files')->with('success', 'success');
        } catch(\Exception $ex){
            return redirect('dashboard/electronic-services/files')->with('error', 'faild');
        }
    }

    public function editFile($id){
        $items = ElectronicService::get();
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
            'fileable_type'   => "App\Models\ElectronicService",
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

        return redirect('dashboard/electronic-services/files')->with('success', 'success');
    }

    public function destroyFile($id){
        $file = File::findOrFail($id);
        $file->delete();

        if($file->src){
            if(file_exists(base_path('public/uploads/files/') . $file->src))
                unlink(base_path('public/uploads/files/') . $file->src);
        }

        return redirect('dashboard/electronic-services/files')->with('success', 'success');
    }


    public function indexJob(){
        $applications = JobApplication::latest()->get();
        return view('Dashboard.electronicServices.indexJob', compact('applications'));
    }


    public function indexPoll(){
        $surveys = Survey::all();
        return view('Dashboard.electronicServices.indexPoll', compact('surveys'));
    }

    public function showPoll($id){
        $survey = Survey::findOrFail($id);
        return view('Dashboard.electronicServices.showPoll', compact('survey'));
    }
}
