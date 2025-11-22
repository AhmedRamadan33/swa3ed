<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\OurParnter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class OurParntersController extends Controller
{
    public function index()
    {
        $ourPartners = OurParnter::get();
        return view('Dashboard.our-partners.index', compact('ourPartners'));
    }

    public function create()
    {
        return view('Dashboard.our-partners.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image'
        ]);
        try {
            DB::beginTransaction();
            $ourPartners = new OurParnter();
            $path = $this->uploadImage($request->file('image'), 'uploads/images');
            $ourPartners->image = $path;
            $ourPartners->save();
            DB::commit();
            return redirect('dashboard/home/our-partners')->with('success', 'success');
        } catch (\Exception $ex) {
            return redirect('dashboard/home/our-partners')->with('error', 'faild');
        }
    }
    public function edit($id)
    {
        $data = OurParnter::findOrFail($id);
        return view('Dashboard.our-partners.edit', compact('data'));
    }
    public function update($id, Request $request){
        $ourPartner = OurParnter::findOrFail($id);
        if($request->hasfile('image')){
            $oldImage = $ourPartner->image;
            if($oldImage){
                if(file_exists(base_path('public/uploads/images/') . $oldImage))
                    unlink(base_path('public/uploads/images/') . $oldImage);
            }
            $path = $this->uploadImage($request->file('image'), 'uploads/images');
            $ourPartner->image = $path;
            $ourPartner->save();
        }
        return redirect('dashboard/home/our-partners')->with('success', 'success');
    }

    public function destroy($id){
        $ourPartner = OurParnter::findOrFail($id);
        $ourPartner->delete();

        if($ourPartner->image){
            if(file_exists(base_path('public/uploads/images/') . $ourPartner->image))
                unlink(base_path('public/uploads/images/') . $ourPartner->image);
        }

        return redirect('dashboard/home/our-partners')->with('success', 'success');
    }

}
