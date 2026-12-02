<?php

namespace Database\Seeders;

use App\Models\ProductOption;
use App\Models\ProductOptionValue;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeds the base product options (variant dimensions) and their values:
 * color (رنگ), size (سایز) and material (جنس) for the baby-clothes store.
 */
class OptionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedColor();
        $this->seedSize();
        $this->seedMaterial();
    }

    /**
     * Seed the color option with generic color values.
     */
    protected function seedColor(): void
    {
        $colors = [
            'سفید',
            'مشکی',
            'خاکستری',
            'دودی',
            'نقره‌ای',
            'طلایی',
            'مشکی تیره',
            'سفید استخوانی',
            'کرم',
            'بژ',
            'طوسی',
            'قهوه‌ای',
            'قهوه‌ای روشن',
            'کاکائویی',
            'بلوطی',
            'کاراملی',
            'آبی',
            'آبی آسمانی',
            'آبی نفتی',
            'آبی کاربنی',
            'آبی ملوانی',
            'نیلی',
            'فیروزه‌ای',
            'سبز',
            'سبز روشن',
            'سبز تیره',
            'سبز لجنی',
            'زیتونی',
            'سبز یشمی',
            'قرمز',
            'قرمز تیره',
            'گیلاسی',
            'زرشکی',
            'صورتی',
            'صورتی تیره',
            'صورتی روشن',
            'سرخابی',
            'بنفش',
            'بنفش تیره',
            'بورگوندی',
            'ارغوانی',
            'نارنجی',
            'زرد',
            'زرد لیمویی',
            'خردلی',
            'هلویی',
            'آبی پاستلی',
            'سبز پاستلی',
        ];

        $option = $this->firstOrCreateOption('رنگ', 'color', ProductOption::TYPE_COLOR);
        $this->syncValues($option, $colors);
    }

    /**
     * Seed the size option with baby-clothes size values.
     */
    protected function seedSize(): void
    {
        $sizes = [
            'نوزاد ۰-۳ ماه',
            'نوزاد ۳-۶ ماه',
            'نوزاد ۶-۹ ماه',
            'نوزاد ۹-۱۲ ماه',
            'سایز 0',
            'سایز 1',
            'سایز 2',
            'سایز 3',
            'سایز 4',
            'سایز 5',
            'سایز 6',
            'سایز 7',
            'سایز 8',
            'سایز 9',
            'سایز 10',
            'Extra Small (XS)',
            'Small (S)',
            'Medium (M)',
            'Large (L)',
            'Extra Large (XL)',
            'Extra Extra Large (XXL)',
            '2XL',
            '3XL',
        ];

        $option = $this->firstOrCreateOption('سایز', 'size', ProductOption::TYPE_SELECT);
        $this->syncValues($option, $sizes);
    }

    /**
     * Seed the material option with fabric values used in baby clothing.
     */
    protected function seedMaterial(): void
    {
        $fabrics = [
            'پنبه',
            'پنبه سوپر',
            'پلی استر',
            'اسپان',
            'پشم',
            'مخلوط',
            'نخی',
            'دورس',
            'چیت',
            'پشمی تدی',
            'ملانژ',
            'کشمیر',
            'ساتن و حریر',
            'حوله ای',
            'مخمل',
            'کتان',
            'اسپان پنبه',
            'پلی استر پنبه',
            'بیسکوییتی',
            'کراش',
            'دورس لاکرادار',
            'پرشیا',
            'تریکو',
            'بنگال پنبه',
            'ابربادی',
            'فوتر',
            'اتوبانی',
            'فانریپ',
            'مازراتی',
            'لینن',
            'تترون',
            'ژاکارد',
            'شمعی',
            'پولیشی',
            'پیچازی',
            'کبریتی',
            'بوگاتی',
            'دورس پنبه',
            'فلورا',
            'کتان نخ',
            'موسلین',
        ];

        $option = $this->firstOrCreateOption('جنس', 'material', ProductOption::TYPE_SELECT);
        $this->syncValues($option, $fabrics);
    }

    /**
     * Get or create an option by its slug.
     */
    protected function firstOrCreateOption(string $name, string $slug, string $type): ProductOption
    {
        return ProductOption::query()->firstOrCreate(
            ['slug' => $slug],
            ['name' => $name, 'type' => $type, 'is_active' => true, 'sort_order' => 0],
        );
    }

    /**
     * Synchronize the option's values, creating missing and removing extras.
     *
     * @param  list<string>  $values
     */
    protected function syncValues(ProductOption $option, array $values): void
    {
        $kept = [];

        foreach ($values as $order => $value) {
            $model = ProductOptionValue::query()->updateOrCreate(
                ['product_option_id' => $option->id, 'value' => $value],
                ['slug' => Str::slug($value), 'sort_order' => $order],
            );
            $kept[] = $model->id;
        }

        $option->values()->whereNotIn('id', $kept)->delete();
    }
}
