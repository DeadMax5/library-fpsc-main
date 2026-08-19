<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CaptchaSeeder extends Seeder
{
    public function run()
    {
        $questions = [
            ['question' => 'ما عاصمة العراق؟', 'answer' => 'بغداد'],
            ['question' => 'ما هو لون السماء في يوم مشمس؟', 'answer' => 'ازرق'],
            ['question' => 'كم عدد أيام الأسبوع؟', 'answer' => '7'],
            ['question' => 'ما هو ناتج 5 + 5؟', 'answer' => '10'],
            ['question' => 'ما اسم النهرين في العراق؟', 'answer' => 'دجلة والفرات'],
            ['question' => 'كم عدد أصابع اليد الواحدة؟', 'answer' => '5'],
            ['question' => 'ما هو عكس كلمة "نهار"؟', 'answer' => 'ليل'],
             ['question' => 'أكمل المثل: الوقت كالسيف إن لم تقطعه ...', 'answer' => 'قطعك'],
        ];

        DB::table('captchas')->insert($questions);
    }
}
