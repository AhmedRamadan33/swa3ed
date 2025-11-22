<?php

namespace App\Http\Controllers\Dashboard\Home;

use App\Http\Controllers\Controller;
use App\Models\Information;
use Illuminate\Http\Request;

class InformationController extends Controller
{
    public function edit(){
        $data = Information::first();

        return view('Dashboard.informations.edit')->with([
            'data'  => $data,
        ]);
    }

    public function update(Request $request){
        $input = $request->only('title', 'description', 'statistic1', 'statistic2', 'statistic3','statistic4','statistic5',
                                    
        'statistic_name1', 
        'statistic_name2', 
        'statistic_name3',
         'statistic_name4',
         'statistic1_2022',
         'statistic1_2023',
         'statistic1_2024',
         'statistic2_2022',
         'statistic2_2023',
         'statistic2_2024',
         'statistic3_2022',
         'statistic3_2023',
         'statistic3_2024',
         'statistic_name5');

        $information = Information::first();

        $information->update($input);

        if($request->hasfile('image')){
            $oldImage = $information->image;

            if($oldImage){
                if(file_exists(base_path('public/uploads/images/') . $oldImage))
                    unlink(base_path('public/uploads/images/') . $oldImage);
            }
            $path = $this->uploadImage($request->file('image'), 'uploads/images');
            $information->image = $path;
            $information->save();
        }

        return redirect('dashboard/home/informations/edit')->with('success', 'success');
    }
}
