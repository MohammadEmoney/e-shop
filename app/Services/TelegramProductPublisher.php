<?php

namespace App\Services;

use App\Models\Product;
use Fopost\Social\Laravel\SendTo;
use Fopost\Social\Publishing\PublishResult;
use Illuminate\Support\Facades\Route;

/**
 * Publishes a product to the configured Telegram channel using the
 * fopost/social-laravel package.
 *
 * This service is intentionally generic: it builds a caption from the
 * product's data, attaches the main image and an inline button that links
 * to the product page, and hands everything to the package's Telegram
 * platform. It is not wired into any controller yet.
 */
class TelegramProductPublisher
{
    public function __construct(
        private readonly SendTo $sendTo,
    ) {}

    /**
     * Publish a product to the Telegram channel.
     */
    public function publish(Product $product): PublishResult
    {
        $caption = $this->buildCaption($product);
        $imageUrl = $this->mainImageUrl($product);
        $inlineKeyboard = $this->inlineKeyboard($product);

        $attachment = $imageUrl !== null
            ? ['type' => 'photo', 'file' => $imageUrl]
            : null;

        return $this->sendTo->telegram($caption, $attachment, $inlineKeyboard);
    }

    /**
     * Build the caption (product name, price and short description).
     */
    private function buildCaption(Product $product): string
    {
        $name = e($product->name);
        $price = number_format($product->price).' تومان';

        $description = $product->short_description !== null && $product->short_description !== ''
            ? "\n\n".e($product->short_description)
            : '';

        return "<b>{$name}</b>\nقیمت: <b>{$price}</b>{$description}";
    }

    /**
     * The product's main image URL (main_image collection first, then the
     * images collection, then the plain image column). Null when none exists.
     */
    private function mainImageUrl(Product $product): ?string
    {
        $media = $product->getFirstMedia('main_image')
            ?? $product->getFirstMedia('images');

        if ($media !== null) {
            return $media->getUrl();
        }

        return $product->image;
    }

    /**
     * A single inline button linking to the product page on the website.
     *
     * @return array<array<array<string, string>>>|null
     */
    private function inlineKeyboard(Product $product): ?array
    {
        if (! Route::has('products.show')) {
            return null;
        }

        return [[
            ['text' => 'مشاهده محصول', 'url' => route('products.show', $product)],
        ]];
    }
}
