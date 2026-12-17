<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductOption;
use App\Models\ProductVariant;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ProductController extends Controller
{
    /**
     * Show a single (active) product with its variants, gallery and comments.
     */
    public function show(string $slug): View
    {
        $product = Product::query()
            ->with([
                'variants.optionValues.option',
                'attributeValues.attribute',
                'category',
                'media',
                'comments' => fn ($query) => $query->with(['commenter', 'replies.commenter'])->whereNull('parent_id')->latest(),
            ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('storefront.product', [
            'product' => $product,
            'galleryImages' => $this->galleryImages($product),
            'options' => $this->productOptions($product),
            'attributes' => $this->productAttributes($product),
            'defaultVariant' => $this->defaultVariant($product),
            'related' => Product::query()
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->where('is_active', true)
                ->orderByDesc('created_at')
                ->limit(4)
                ->get(),
        ])->with('title', $product->name)
            ->with('meta_description', $product->short_description);
    }

    /**
     * The distinct options (with their values) used across the product's
     * variants, in the order they appear in the selector. The variant slug is
     * built from the option-value slugs in this same order, so it matches the
     * stored slug when a combination is chosen.
     *
     * @return Collection<int, ProductOption>
     */
    private function productOptions(Product $product): Collection
    {
        return $product->variants
            ->flatMap->optionValues
            ->unique('id')
            ->groupBy('product_option_id')
            ->sortBy(fn ($values) => [$values->first()->option->sort_order, $values->first()->option->id])
            ->map(fn ($values) => $values->first()->option->setRelation('values', $values->sortBy('sort_order')))
            ->values();
    }

    /**
     * The product's attributes (specifications) with the values attached to
     * this product, ordered like the rest of the catalogue. Attributes are
     * reached through their values because the value pivot is what actually
     * ties an attribute to a product.
     *
     * @return Collection<int, ProductAttribute>
     */
    private function productAttributes(Product $product): Collection
    {
        return $product->attributeValues
            ->groupBy('product_attribute_id')
            ->map(fn ($values) => $values->first()->attribute->setRelation('values', $values->sortBy('sort_order')))
            ->sortBy(fn ($attribute) => [$attribute->sort_order, $attribute->id])
            ->values();
    }

    /**
     * The variant pre-selected on page load: the first in-stock active variant,
     * falling back to the first active variant when none is in stock.
     */
    private function defaultVariant(Product $product): ?ProductVariant
    {
        return $product->variants
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->first()
            ?? $product->variants->where('is_active', true)->first();
    }

    /**
     * The gallery images: the designated main image first, then the legacy
     * image column and the uploaded gallery media, de-duplicated by URL.
     * Each entry carries the full-size URL for the stage and a lighter
     * thumbnail URL for the strip below it.
     *
     * @return list<array{src: string, thumb: string}>
     */
    private function galleryImages(Product $product): array
    {
        $mainImage = $product->getFirstMedia('main_image');

        $images = collect()
            ->when($mainImage, fn ($images) => $images->push([
                'src' => $mainImage->getUrl(),
                'thumb' => $this->thumbUrl($mainImage),
            ]))
            ->when($product->image, fn ($images) => $images->push([
                'src' => $product->image,
                'thumb' => $product->image,
            ]))
            ->concat($product->getMedia('images')->map(fn ($media) => [
                'src' => $media->getUrl(),
                'thumb' => $this->thumbUrl($media),
            ]))
            ->unique('src')
            ->values()
            ->all();

        return $images === [] ? [['src' => '/storage/placeholder.jpg', 'thumb' => '/storage/placeholder.jpg']] : $images;
    }

    /**
     * Thumbnail URL for a media item: the webp conversion only when it was
     * generated and exists on disk, otherwise the original file's URL.
     */
    private function thumbUrl(Media $media): string
    {
        return $media->hasGeneratedConversion('webp') && file_exists($media->getPath('webp'))
            ? $media->getUrl('webp')
            : $media->getUrl();
    }
}
