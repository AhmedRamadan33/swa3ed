<?php

namespace Database\Seeders;

use App\Models\About;
use App\Models\AdministrativeStructure;
use App\Models\ElectronicService;
use App\Models\EpisodeGuide;
use App\Models\Evidence;
use App\Models\Governance;
use App\Models\Information;
use App\Models\Institutionalist;
use App\Models\Manager;
use App\Models\News;
use App\Models\Office;
use App\Models\OurService;
use App\Models\Project;
use App\Models\Say;
use App\Models\Slider;
use App\Models\Video;
use App\Models\Volunteer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        About::create([
            'address'  => 'قناع مركزي ، مدينة جديدة ، مركز لاس فيجاس للمسلمين',
            'phone'  => '+22 33 4455 6677',
            'email'  => 'ilamic@dummy.com',
            'title' => 'title',
            'description'  => 'القرآن هو أقدم الكتب العربية، ويعد بشكل واسع الأعلى قيمةً لغويًّا، لما يجمعه من البلاغة والبيان والفصاحة. وللقرآن أثر وفضل في توحيد وتطوير اللغة العربية وآدابها وعلومها الصرفية والنحوية، ووضع وتوحيد وتثبيت اللّبنات الأساس لقواعد اللغة العربية، إذ يُعد مرجعًا وأساسًا لكل مساهمات',
            'short_description'  => 'القرآن هو أقدم الكتب العربية، ويعد بشكل واسع الأعلى قيمةً لغويًّا، لما يجمعه من البلاغة والبيان والفصاحة. وللقرآن أثر وفضل في توحيد وتطوير اللغة العربية وآدابها وعلومها الصرفية والنحوية، ووضع وتوحيد وتثبيت اللّبنات الأساس لقواعد اللغة العربية، إذ يُعد مرجعًا وأساسًا لكل مساهمات',
        ]);

        Information::create([
            'title' => 'title',
            'description'  => 'description',
            'statistic1'  => 50,
            'statistic2'  => 50,
            'statistic3'  => 50,
        ]);

        for($i = 0; $i < 3; $i++){
            Slider::create([
                'title' => 'He raised the sky and set up the balance',
                'description'  => '"سورة الرحمن الآية 8"',
            ]);
        }

        for($i = 0; $i < 4; $i++){
            OurService::create([
                'title' => 'تعلم القرآن',
                'short_description' => 'القرآن هو أقدم الكتب العربية، ويعد بشكل واسع الأعلى قيمةً لغويًّا، لما يجمعه من البلاغة والبيان والفصاحة. وللقرآن أثر وفضل في توحيد',
            ]);
        }

        for($i = 0; $i < 3; $i++){
            News::create([
                'title'  => 'حدث التدريس الإسلامي',
                'short_description'  => 'قناع مركزي ، مدينة جديدة ، مركز لاس فيجاس للمسلمين',
                'description'  => 'قناع مركزي ، مدينة جديدة ، مركز لاس فيجاس للمسلمين',
            ]);
        }

        for($i = 0; $i < 3; $i++){
            Say::create([
                'title'  => 'ابو حسام ادم',
                'description'  => 'نحن بحاجة إلى دعمك لتحقيق جميع الأهداف ، لا يمكننا إكمال جميع الأهداف المحددة دون مساعدتك ، لذا يرجي',
            ]);
        }

        for($i = 0; $i < 3; $i++){
            Video::create([
                'title'  => 'حدث التدريس الإسلامي',
                'description'  => 'قناع مركزي ، مدينة جديدة ، مركز لاس فيجاس للمسلمين',
                'video'  => '<iframe width="560" height="315" src="https://www.youtube.com/embed/pfStvnz3Qcs?si=sVFG6JMsVyei5Ivr" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>',
            ]);
        }

        $array = ["السياسات و اللوائح", "الجمعيات العمومية","مجلس الإدارة",
                    "اللجان الدائمة","المدير العام","القوائم المالية",
                    "التقارير المالية","قرارات الاستثمار","قياسات الرضا",
                    "الخارطة الاستراتيجية","الخطة التشغيلية","مكافات الطلاب و الطالبات و المعلمين"];
        
        foreach($array as $item){
            Governance::create([
                'name'  => $item,
                'url'  => 'https://www.google.com/',
                'type'  => 'url',
            ]);
        }


        $array = ["مشروع بطاقة الأداء المتوازن", "مشروع جائزة الأداء المتميز","مشروع المقرأة الإلكترونية",
                    "مشروع المقرأة الهاتفية","مشروع كلاسيرا","مشروع منصة خيركم","مشروع سفراء الذكر"];
                    
        foreach($array as $item){
            Project::create([
                'name'  => $item,
                'url'  => 'https://www.google.com/',
                'type'  => 'url',
            ]);
        }

        $array = ["الإنظمام لحلقات الجمعية", "نظام الاتصالات الادارية", "بوابة مركز البرمجيات"];
        foreach($array as $item){
            ElectronicService::create([
                'name'  => $item,
                'url'  => 'https://www.google.com/',
                'type'  => 'url',
            ]);
        }

        $array = ["دليل البرامج و المسارات التعليمية"];
        foreach($array as $item){
            Evidence::create([
                'name'  => $item,
                'url'  => 'https://www.google.com/',
                'type'  => 'url',
            ]);
        }

        $array = ["نبذة عن العمل التطوعي", "استمارة تسجيل"];
        foreach($array as $item){
            Volunteer::create([
                'name'  => $item,
                'url'  => 'https://www.google.com/',
                'type'  => 'url',
            ]);
        }

        $array = ["مكاتب الإشراف", "المكاتب التعريفية"];
        foreach($array as $item){
            Office::create([
                'name'  => $item,
                'url'  => 'https://www.google.com/',
                'type'  => 'url',
            ]);
        }

        $array = ["الحلقات و الدورات النسائية"];
        foreach($array as $item){
            EpisodeGuide::create([
                'name'  => $item,
                'url'  => 'https://www.google.com/',
                'type'  => 'url',
            ]);
        }

        for($i = 1; $i<= 2; $i++){
            AdministrativeStructure::create([
                'title'  => "test" . $i,
                'order_by'  => $i,
            ]);
        };


        for($i = 1; $i<= 6; $i++){
            Manager::create([
                'job_title'  => "مدير",
                'name'  => "أحمد علي",
                'description'  => 'تعريف مختصر بنفسك لمحة عن تعليمك وخبراتك المهنية. ويتضمن الحديث',
            ]);
        };

        for($i = 1; $i<= 6; $i++){
            Institutionalist::create([
                'title'  => "أحمد علي",
                'description'  => 'تعريف مختصر بنفسك لمحة عن تعليمك وخبراتك المهنية. ويتضمن الحديث',
            ]);
        };
    }
}
