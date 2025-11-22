<?php

namespace Database\Seeders;

use App\Models\Lang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $arr = [
            ["slug" => "service", "value" => "خدماتنا"],
            ["slug" => "about1", "value" => "من نحن"],
            ["slug" => "about2", "value" => "من نحن"],
            ["slug" => "news", "value" => "أحداث الأخبار"],
            ["slug" => "information", "value" => "إحصائيات"],
            ["slug" => "videos", "value" => "فديوهات"],
            ["slug" => "said_about", "value" => "قالو عنا"],
            ["slug" => "links", "value" => "روابط سريعة"],
            ["slug" => "contact", "value" => "اتصل بنا"],
            ["slug" => "about3", "value" => "نبذة عن الجمعية"],
            ["slug" => "founders", "value" => "مؤسسو الجمعية"],
            ["slug" => "administrative", "value" => "الهيكل الإدار و التنظيمي"],
            ["slug" => "managers", "value" => "مديرو الإدارات"],
            ["slug" => "governance", "value" => "الحوكمة"],
            ["slug" => "projects", "value" => "مشاريع الجمعية"],
            ["slug" => "evidence", "value" => "الأدلة و النماذج"],
            ["slug" => "electronic_services", "value" => "الخدمات الإلكترونية"],
            ["slug" => "volunteering", "value" => "التطوع"],
            ["slug" => "offices", "value" => "مكاتبنا"],
            ["slug" => "episode_guide", "value" => "دليل الحلقات"],
            ["slug" => "donate", "value" => "تبرع الأن"],
            ["slug" => "home", "value" => "الصفحة الرئيسية"],
        ];

        foreach($arr as $item){
            Lang::create($item);
        }
    }
}
