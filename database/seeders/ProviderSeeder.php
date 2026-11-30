<?php

namespace Database\Seeders;

use App\Models\Provider;
use Illuminate\Database\Seeder;

class ProviderSeeder extends Seeder
{
    public function run(): void
    {
        $providers = [
            [
                'slug' => 'youtube',
                'name' => 'YouTube',
                'is_enabled' => true,
                'downloads_enabled' => false,
                'requires_authorization' => true,
                'allowed_domains' => ['youtube.com', 'youtu.be'],
                'compliance_notice_en' => 'YouTube video downloads are disabled by default to comply with YouTube Terms of Service and copyright law. Vydio supports URL validation and authorized oEmbed metadata inspection only unless an official, content-owner-authorized download mechanism is configured.',
                'compliance_notice_ar' => 'تنزيل فيديوهات يوتيوب معطل افتراضياً التزاماً بشروط خدمة يوتيوب وقوانين حقوق النشر. تدعم منصة فيدو التحقق من الروابط وفحص البيانات الوصفية المصرح بها (oEmbed) فقط ما لم تتوفر آلية تنزيل رسمية ومصرح بها من مالك المحتوى.',
                'sort_order' => 1,
            ],
            [
                'slug' => 'instagram',
                'name' => 'Instagram',
                'is_enabled' => true,
                'downloads_enabled' => false,
                'requires_authorization' => true,
                'allowed_domains' => ['instagram.com'],
                'compliance_notice_en' => 'Instagram downloads and authenticated media access are disabled unless an official Meta Graph API integration and explicit content-owner authorization are configured. Vydio never bypasses login walls or private account restrictions.',
                'compliance_notice_ar' => 'تنزيل محتوى إنستغرام والوصول للوسائط المحمية معطلان ما لم يتم ربط واجهة Meta Graph API الرسمية وبموافقة صريحة من مالك المحتوى. لا تتجاوز فيدو قيود تسجيل الدخول أو الحسابات الخاصة.',
                'sort_order' => 2,
            ],
            [
                'slug' => 'facebook',
                'name' => 'Facebook',
                'is_enabled' => true,
                'downloads_enabled' => false,
                'requires_authorization' => true,
                'allowed_domains' => ['facebook.com', 'fb.watch'],
                'compliance_notice_en' => 'Facebook video downloads require an authorized Meta Graph API integration and explicit permission from the rights holder. Vydio validates links and explains platform capability status without bypassing DRM or privacy controls.',
                'compliance_notice_ar' => 'يتطلب تنزيل فيديوهات فيسبوك تكاملاً رسمياً مع Meta Graph API وإذناً صريحاً من صاحب الحقوق. تتحقق فيدو من الروابط وتوضح حالة الصلاحيات دون تجاوز أنظمة الحماية أو الخصوصية.',
                'sort_order' => 3,
            ],
        ];

        foreach ($providers as $data) {
            Provider::query()->updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
