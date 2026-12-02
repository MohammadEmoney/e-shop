<?php

namespace App\Services;

use App\Models\ProductOptionValue;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/**
 * Generates product variant combinations from the cartesian product of the
 * selected option values (e.g. size {S,M,L} x color {blue,white} -> 6 variants).
 *
 * Cleaner, stateless alternative to an inline trait method: pure data in,
 * variant drafts out. Variants default to the product's name, price and
 * discount, and can be edited per variant afterwards.
 */
class VariantGenerator
{
    /**
     * Build variant drafts from grouped option values.
     *
     * @param  array<int|string, array<int, ProductOptionValue>>  $groupedValues
     *                                                                            e.g. ['size' => [S,M,L], 'color' => [blue,white]]
     * @param  string  $productName  the parent product name used in variant names
     * @param  string  $productSlug  the parent product slug used in variant slugs
     * @param  int  $defaultPrice  base price copied to every variant
     * @param  int|null  $defaultDiscount  compare-at (discount) price, defaults to product discount
     * @param  int  $defaultStock  default stock copied to every variant
     * @return list<array{name: string, slug: string, price: int, compare_at_price: int|null, stock: int, is_active: bool, option_value_ids: array<int>}>
     */
    public function generate(
        array $groupedValues,
        string $productName,
        string $productSlug,
        int $defaultPrice,
        ?int $defaultDiscount,
        int $defaultStock = 1,
    ): array {
        $cartesian = Arr::crossJoin(...array_values($groupedValues));

        $variants = [];

        foreach ($cartesian as $combo) {
            $optionValueIds = array_map(fn (ProductOptionValue $v) => $v->id, $combo);

            // Human-readable combination, e.g. "کوچک (S) / آبی"
            $combination = implode(' / ', array_map(fn (ProductOptionValue $v) => $v->value, $combo));

            // Unique slug: "small-blue-girls-shirt" (option slugs + product slug)
            $slug = $this->makeVariantSlug(array_values($combo), $productSlug);

            $variants[] = [
                'name' => trim($productName.' - '.$combination, ' -'),
                'slug' => $slug,
                'price' => $defaultPrice,
                'compare_at_price' => $defaultDiscount,
                'stock' => $defaultStock,
                'is_active' => true,
                'option_value_ids' => $optionValueIds,
            ];
        }

        return $variants;
    }

    /**
     * Build a unique variant slug from its option values and the product slug.
     *
     * @param  array<int, ProductOptionValue>  $comboValues
     */
    private function makeVariantSlug(array $comboValues, string $productSlug): string
    {
        $parts = array_map(fn (ProductOptionValue $v) => $v->slug ?: Str::slug($v->value), $comboValues);

        $base = implode('-', $parts);

        // e.g. "small-blue" + "girls-shirt" => "small-blue-girls-shirt"
        return Str::slug($base.'-'.$productSlug, '-', 'en');
    }
}
