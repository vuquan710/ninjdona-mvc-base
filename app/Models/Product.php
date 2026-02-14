<?php

namespace MVC\Models;

class Product
{
    private ?\WC_Product $product = null;

    public function __construct(int $product_id)
    {
        if (function_exists('wc_get_product')) {
            $this->product = wc_get_product($product_id);
        }
    }

    public function getId(): ?int
    {
        return $this->product ? $this->product->get_id() : null;
    }

    public function getName(): string
    {
        return $this->product ? $this->product->get_name() : '';
    }

    public function getPrice(): string
    {
        return $this->product ? $this->product->get_price() : '0';
    }

    public function getPriceHtml(): string
    {
        return $this->product ? $this->product->get_price_html() : '';
    }

    public function getImage(string $size = 'woocommerce_thumbnail'): string
    {
        return $this->product ? $this->product->get_image($size) : '';
    }

    public function getPermalink(): string
    {
        return $this->product ? $this->product->get_permalink() : '';
    }

    public function isInStock(): bool
    {
        return $this->product ? $this->product->is_in_stock() : false;
    }

    public function getShortDescription(): string
    {
        return $this->product ? $this->product->get_short_description() : '';
    }

    public function getCategories(): string
    {
        return $this->product ? wc_get_product_category_list($this->product->get_id()) : '';
    }

    /**
     * Get the product object
     */
    public function getProduct(): ?\WC_Product
    {
        return $this->product;
    }
}
