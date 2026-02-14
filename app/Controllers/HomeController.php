<?php

namespace MVC\Controllers;

class HomeController
{
    public static function index(): mixed
    {
        $args = [
            'post_type' => 'post',
            'posts_per_page' => 10,
            'post_status' => 'publish'
        ];

        return new \WP_Query($args);
    }
}
