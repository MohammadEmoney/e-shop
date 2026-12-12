<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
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
