<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\AdministrativeStructure;
use App\Models\Contact;
use App\Models\ElectronicService;
use App\Models\EpisodeGuide;
use App\Models\Evidence;
use App\Models\File;
use App\Models\Governance;
use App\Models\Information;
use App\Models\Institutionalist;
use App\Models\JobApplication;
use App\Models\Manager;
use App\Models\News;
use App\Models\Office;
use App\Models\OurParnter;
use App\Models\OurService;
use App\Models\Project;
use App\Models\Say;
use App\Models\Slider;
use App\Models\Survey;
use App\Models\Video;
use App\Models\Volunteer;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        $sliders = Slider::get();
        $ourServices = OurService::get();
        $ourPartners = OurParnter::get();
        $about = About::first();
        $information = Information::first();
        $news = News::Limit(6)->OrderBy('id','DESC')->get();
        $says = Say::Limit(6)->get();
        $videos = Video::Limit(3)->get();
        $statistics = [
            'statistic_name1' => $information->statistic_name1,
            'statistic_name2' => $information->statistic_name2,
            'statistic_name3' => $information->statistic_name3,
            'statistic1_2024'      => $information->statistic1_2024,
            'statistic2_2024'      => $information->statistic2_2024,
            'statistic3_2024'      => $information->statistic3_2024,
        ];

        return view('Site.home')->with([
            'sliders'   => $sliders,
            'ourServices'   => $ourServices,
            'about' => $about,
            'information'   => $information,
            'news'  => $news,
            'says'  => $says,
            'videos'    => $videos,
            'ourPartners'    => $ourPartners,
            'statistics'    => $statistics
        ]);
    }

    public function governance($id)
    {
        $data = Governance::findOrFail($id);
        $parentFiles = Governance::where('parent_id', $id)->orWhere('id', $id)->get();
        $files = File::where('fileable_id', $id)->get();
        $sliders = Slider::get();
        $information = Information::first();


        return view('Site.text')->with([
            'files'  => $files,
            'data'  => $data,
            'parentFiles'  => $parentFiles,
            'sliders'   => $sliders,
            'information'   => $information
        ]);
    }

    public function projects($id)
    {
        $data = Project::findOrFail($id);
        $parentFiles = Project::where('parent_id', $id)->orWhere('id', $id)->get();
        $files = File::where('fileable_id', $id)->get();
        $sliders = Slider::get();
        $information = Information::first();

        return view('Site.text')->with([
            'files'  => $files,
            'data'  => $data,
            'parentFiles'  => $parentFiles,
            'sliders'   => $sliders,
            'information'   => $information
        ]);
    }

    public function evidences($id)
    {
        $data = Evidence::findOrFail($id);
        $sliders = Slider::get();
        $information = Information::first();
        $parentFiles = Evidence::where('parent_id', $id)->orWhere('id', $id)->get();
        $files = File::where('fileable_id', $id)->get();

        return view('Site.text')->with([
            'data'  => $data,
            'sliders'   => $sliders,
            'information'   => $information,
            'parentFiles'   => $parentFiles,
            'files'   => $files
        ]);
    }

    public function electronic_services($id)
    {
        $data = ElectronicService::findOrFail($id);
        $sliders = Slider::get();
        $information = Information::first();
        $files = File::where('fileable_id', $id)->get();
        $parentFiles = ElectronicService::where('parent_id', $id)->orWhere('id', $id)->get();

        return view('Site.text')->with([
            'data'  => $data,
            'parentFiles'  => $parentFiles,
            'files'  => $files,
            'sliders'   => $sliders,
            'information'   => $information,
        ]);
    }

    public function episode_guides($id)
    {
        $data = EpisodeGuide::findOrFail($id);
        $sliders = Slider::get();
        $information = Information::first();
        $files = File::where('fileable_id', $id)->get();
        $parentFiles = EpisodeGuide::where('parent_id', $id)->orWhere('id', $id)->get();

        // dd($data);
        // if ($data->type == "file") {
        //     dd($data->type);
        //     $view_path = 'Site.files';
        // }else if($data->type = 'text'){
        //     dd($data->type);
        //     $view_path = 'Site.text';
        // }else {
        //     dd($data->type);
        //     $view_path = 'Site.images';
        // }

        // return view($view_path)->with([
        //     'data'  => $data,
        //     'sliders'   => $sliders,
        //     'information'   => $information,
        //     'parentFiles'  => $parentFiles,
        //     'files'  => $files,
        // ]);


        return view('Site.text')->with([
            'data'  => $data,
            'sliders'   => $sliders,
            'information'   => $information,
            // 'parentFiles'  => $parentFiles,
            // 'files'  => $files,
        ]);
    }

    public function volunteers($id)
    {
        $data = Volunteer::findOrFail($id);
        $sliders = Slider::get();
        $information = Information::first();
        $files = File::where('fileable_id', $id)->get();
        $parentFiles = Volunteer::where('parent_id', $id)->orWhere('id', $id)->get();

        return view('Site.text')->with([
            'data'  => $data,
            'sliders'   => $sliders,
            'information'   => $information,
            'parentFiles'  => $parentFiles,
            'files'  => $files,
        ]);
    }

    public function offices($id)
    {
        $data = Office::findOrFail($id);
        $sliders = Slider::get();
        $information = Information::first();
        $files = File::where('fileable_id', $id)->get();
        $parentFiles = Office::where('parent_id', $id)->orWhere('id', $id)->get();

        return view('Site.text')->with([
            'data'  => $data,
            'sliders'   => $sliders,
            'information'   => $information,
            'parentFiles'   => $parentFiles,
            'files'   => $files,
        ]);
    }

    public function about()
    {
        $data = About::first();
        $sliders = Slider::get();
        $information = Information::first();

        return view('Site.about')->with([
            'data'  => $data,
            'sliders'   => $sliders,
            'information'   => $information
        ]);
    }

    public function administrativeStructures()
    {
        $sliders = Slider::get();
        $information = Information::first();
        $administrativeStructures = AdministrativeStructure::orderBy('order_by', 'desc')->get();

        return view('Site.administrative-structures')->with([
            'administrativeStructures'  => $administrativeStructures,
            'sliders'   => $sliders,
            'information'   => $information
        ]);
    }

    public function managers()
    {
        $sliders = Slider::get();
        $information = Information::first();
        $managers = Manager::get();

        return view('Site.managers')->with([
            'managers'  => $managers,
            'sliders'   => $sliders,
            'information'   => $information
        ]);
    }

    public function institutionalists()
    {
        $sliders = Slider::get();
        $information = Information::first();
        $institutionalists = Institutionalist::get();

        return view('Site.institutionalists')->with([
            'institutionalists'  => $institutionalists,
            'sliders'   => $sliders,
            'information'   => $information
        ]);
    }

    public function sendMessage(Request $request)
    {
        Contact::create($request->all());
        return back();
    }

    public function allNews()
    {
        $news = News::get();
        $sliders = Slider::get();
        $information = Information::first();

        return view('Site.news')->with([
            'news'   => $news,
            'sliders'   => $sliders,
            'information'   => $information
        ]);
    }

    public function news($id)
    {
        $new = News::findOrFail($id);
        $sliders = Slider::get();
        $information = Information::first();

        return view('Site.newShow')->with([
            'new'   => $new,
            'sliders'   => $sliders,
            'information'   => $information
        ]);
    }

    public function governance_files($id)
    {
        $data = Governance::findOrFail($id);
        $sliders = Slider::get();
        $information = Information::first();


        if ($data->type == "file") {
            $view_path = 'Site.files';
        } else {
            $view_path = 'Site.images';
        }

        return view($view_path)->with([
            'data'  => $data,
            'sliders'   => $sliders,
            'information'   => $information,
        ]);
    }

    public function projects_files($id)
    {
        $data = Project::findOrFail($id);
        $sliders = Slider::get();
        $information = Information::first();

        if ($data->type == "file") {
            $view_path = 'Site.files';
        } else {
            $view_path = 'Site.images';
        }

        return view($view_path)->with([
            'data'  => $data,
            'sliders'   => $sliders,
            'information'   => $information
        ]);
    }

    public function evidences_files($id)
    {
        $data = Evidence::findOrFail($id);
        $sliders = Slider::get();
        $information = Information::first();

        if ($data->type == "file") {
            $view_path = 'Site.files';
        } else {
            $view_path = 'Site.images';
        }
        return view($view_path)->with([
            'data'  => $data,
            'sliders'   => $sliders,
            'information'   => $information
        ]);
    }

    public function electronic_services_files($id)
    {
        $data = ElectronicService::findOrFail($id);
        $sliders = Slider::get();
        $information = Information::first();

        if ($data->type == "file") {
            $view_path = 'Site.files';
        } else {
            $view_path = 'Site.images';
        }
        return view($view_path)->with([
            'data'  => $data,
            'sliders'   => $sliders,
            'information'   => $information
        ]);
    }

    public function episode_guides_files($id)
    {
        $data = EpisodeGuide::findOrFail($id);
        $sliders = Slider::get();
        $information = Information::first();

        if ($data->type == "file") {
            $view_path = 'Site.files';
        } else {
            $view_path = 'Site.images';
        }

        return view($view_path)->with([
            'data'  => $data,
            'sliders'   => $sliders,
            'information'   => $information
        ]);
    }

    public function volunteers_files($id)
    {
        $data = Volunteer::findOrFail($id);
        $sliders = Slider::get();
        $information = Information::first();

        if ($data->type == "file") {
            $view_path = 'Site.files';
        } else {
            $view_path = 'Site.images';
        }

        return view($view_path)->with([
            'data'  => $data,
            'sliders'   => $sliders,
            'information'   => $information
        ]);
    }

    public function offices_files($id)
    {
        $data = Office::findOrFail($id);
        $sliders = Slider::get();
        $information = Information::first();

        if ($data->type == "file") {
            $view_path = 'Site.files';
        } else {
            $view_path = 'Site.images';
        }
        return view($view_path)->with([
            'data'  => $data,
            'sliders'   => $sliders,
            'information'   => $information
        ]);
    }

    public function getStatistics(Request $request)
    {
        $information = Information::first();
        $statistics = [
            'statistic_name1' => $information->statistic_name1,
            'statistic_name2' => $information->statistic_name2,
            'statistic_name3' => $information->statistic_name3,
            'statistic1'      => $information->statistic1_2024,
            'statistic2'      => $information->statistic2_2024,
            'statistic3'      => $information->statistic3_2024,
            'date'             => "2024",
        ];
        if ($request->date == "2021") {
            $statistics = [
                'statistic_name1' => $information->statistic_name1,
                'statistic_name2' => $information->statistic_name2,
                'statistic_name3' => $information->statistic_name3,
                'statistic1'      => $information->statistic1,
                'statistic2'      => $information->statistic2,
                'statistic3'      => $information->statistic3,
                'date'             => "2021",
            ];
        } else if ($request->date == "2022") {
            $statistics = [
                'statistic_name1' => $information->statistic_name1,
                'statistic_name2' => $information->statistic_name2,
                'statistic_name3' => $information->statistic_name3,
                'statistic1'      => $information->statistic1_2022,
                'statistic2'      => $information->statistic2_2022,
                'statistic3'      => $information->statistic3_2022,
                'date'             => "2022",
            ];
        } else if ($request->date == "2023") {
            $statistics = [
                'statistic_name1' => $information->statistic_name1,
                'statistic_name2' => $information->statistic_name2,
                'statistic_name3' => $information->statistic_name3,
                'statistic1'      => $information->statistic1_2023,
                'statistic2'      => $information->statistic2_2023,
                'statistic3'      => $information->statistic3_2023,
                'date'             => "2023",
            ];
        }
        return view('Site.statistics_part', compact('statistics'));
    }


    public function applyJob(Request $request)
    {
        // التحقق من صحة البيانات
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'education' => 'required|string|max:255',
            'age' => 'required|integer|min:18|max:100',
            'experience' => 'required|integer|min:0|max:50',
            'cv' => 'required|file|mimes:pdf|max:2048',
        ]);

        // رفع الملف وتخزينه
        $cvPath = $request->file('cv')->store('cvs', 'public');

        // حفظ البيانات في قاعدة البيانات
        JobApplication::create([
            'full_name' => $validated['full_name'],
            'education' => $validated['education'],
            'age' => $validated['age'],
            'experience' => $validated['experience'],
            'cv_path' => $cvPath,
        ]);

        return redirect()->back()->with('success', 'تم إرسال الطلب بنجاح!');
    }

    public function survey(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string',
            'email' => 'required|string|email',
            'phone' => 'required|string',
            'program' => 'required|string',
            'activity_name' => 'required|string|max:255',
            'attendance_type' => 'required|string',
            'responses' => 'required|array',
        ]);

        // حفظ في قاعدة البيانات
        Survey::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'program' => $validated['program'],
            'activity_name' => $validated['activity_name'],
            'attendance_type' => $validated['attendance_type'],
            'responses' => $validated['responses'],
        ]);

        return back()->with('success', 'تم إرسال التقييم بنجاح، شكراً لمشاركتك!');
    }
}
