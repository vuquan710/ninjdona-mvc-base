<?php

namespace MVC\Controllers;

use MVC\Core\Validator;
use MVC\Core\Logger;

class ProductController
{
    public static function getProducts(array $args = []): mixed
    {
        $defaults = [
            'post_type' => 'product',
            'posts_per_page' => 12,
            'post_status' => 'publish'
        ];

        $args = wp_parse_args($args, $defaults);

        return new \WP_Query($args);
    }

    public static function getFeaturedProducts(int $limit = 8): mixed
    {
        $args = [
            'post_type' => 'product',
            'posts_per_page' => $limit,
            'post_status' => 'publish',
            'tax_query' => [
                [
                    'taxonomy' => 'product_visibility',
                    'field' => 'name',
                    'terms' => 'featured',
                ]
            ]
        ];

        return new \WP_Query($args);
    }

    public static function getProductsByCategory(string $category_slug, int $limit = 12): mixed
    {
        // Validate input
        $validator = new Validator([
            'category_slug' => $category_slug,
            'limit' => $limit
        ]);

        $validator
            ->required('category_slug', 'Category slug')
            ->regex('category_slug', '/^[a-z0-9-]+$/i', 'Category slug')
            ->integer('limit', 'Limit')
            ->minLength('category_slug', 1, 'Category slug')
            ->maxLength('category_slug', 100, 'Category slug');

        if ($validator->fails()) {
            Logger::getInstance()->warning('Invalid product category request', [
                'errors' => $validator->getErrors()
            ]);
            return new \WP_Query(); // Return empty query
        }

        $category_slug = sanitize_title($category_slug);
        $limit = max(1, min($limit, 100)); // Ensure limit is between 1-100

        $args = [
            'post_type' => 'product',
            'posts_per_page' => $limit,
            'post_status' => 'publish',
            'tax_query' => [
                [
                    'taxonomy' => 'product_cat',
                    'field' => 'slug',
                    'terms' => $category_slug,
                ]
            ]
        ];

        return new \WP_Query($args);
    }

    /**
     * Get single product by ID
     * 
     * @param int $product_id WooCommerce product ID
     * @return \WC_Product|null
     */
    public static function getProduct(int $product_id): ?\WC_Product
    {
        $validator = new Validator(['product_id' => $product_id]);

        if ($validator->integer('product_id', 'Product ID')->fails()) {
            Logger::getInstance()->warning('Invalid product ID', ['product_id' => $product_id]);
            return null;
        }

        try {
            $product = wc_get_product(absint($product_id));
            
            if (!$product || !$product->is_visible()) {
                return null;
            }

            return $product;
        } catch (\Exception $e) {
            Logger::getInstance()->error('Error retrieving product', [
                'product_id' => $product_id,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Get related products
     * 
     * @param int $product_id Product ID
     * @param int $limit Number of related products
     * @return \WP_Query
     */
    public static function getRelatedProducts(int $product_id, int $limit = 4): mixed
    {
        $product = self::getProduct($product_id);
        
        if (!$product) {
            return new \WP_Query();
        }

        $product_categories = $product->get_category_ids();

        if (empty($product_categories)) {
            return new \WP_Query();
        }

        $args = [
            'post_type' => 'product',
            'posts_per_page' => $limit,
            'post_status' => 'publish',
            'post__not_in' => [$product_id],
            'tax_query' => [
                [
                    'taxonomy' => 'product_cat',
                    'field' => 'term_id',
                    'terms' => $product_categories,
                ]
            ],
            'orderby' => 'rand'
        ];

        return new \WP_Query($args);
    }
}
