<?php

/**
 * Helper functions for cleaner syntax
 */

if (!function_exists('Controller')) {
    /**
     * Get a controller instance
     * 
     * @param string $controller Controller name (without 'Controller' suffix)
     * @param mixed ...$args Constructor arguments
     * @return object Controller instance
     */
    function Controller(string $controller, mixed ...$args): object
    {
        $class = "MVC\\Controllers\\{$controller}Controller";
        if (!class_exists($class)) {
            throw new \Exception("Controller {$controller} not found");
        }

        if (method_exists($class, 'getInstance') && count($args) === 0) {
            return $class::getInstance();
        }

        $reflection = new \ReflectionClass($class);

        if (!$reflection->isInstantiable()) {
            throw new \Exception("Controller {$controller} is not directly instantiable");
        }

        $constructor = $reflection->getConstructor();
        $requiredParams = $constructor ? $constructor->getNumberOfRequiredParameters() : 0;
        if (count($args) < $requiredParams) {
            throw new \Exception("Controller {$controller} requires {$requiredParams} constructor argument(s)");
        }

        return $reflection->newInstanceArgs($args);
    }
}

if (!function_exists('View')) {
    /**
     * Render a view
     * 
     * @param string $view View path (dot notation, e.g., 'pages.home')
     * @param array $data Data to pass to view
     */
    function View(string $view, array $data = []): void
    {
        \MVC\Core\View::render($view, $data);
    }
}

if (!function_exists('Component')) {
    /**
     * Render a component
     * 
     * @param string $component Component name
     * @param array $data Data to pass to component
     */
    function Component(string $component, array $data = []): void
    {
        \MVC\Core\View::component($component, $data);
    }
}

if (!function_exists('Model')) {
    /**
     * Get a model instance
     * 
     * @param string $model Model name
     * @param mixed ...$args Constructor arguments
     * @return object Model instance
     */
    function Model(string $model, mixed ...$args): object
    {
        $class = "MVC\\Models\\{$model}";
        if (!class_exists($class)) {
            throw new \Exception("Model {$model} not found");
        }

        if (method_exists($class, 'getInstance') && count($args) === 0) {
            return $class::getInstance();
        }

        $reflection = new \ReflectionClass($class);

        if (!$reflection->isInstantiable()) {
            throw new \Exception("Model {$model} is not directly instantiable");
        }

        $constructor = $reflection->getConstructor();
        $requiredParams = $constructor ? $constructor->getNumberOfRequiredParameters() : 0;
        if (count($args) < $requiredParams) {
            throw new \Exception("Model {$model} requires {$requiredParams} constructor argument(s)");
        }

        return $reflection->newInstanceArgs($args);
    }
}

if (!function_exists('Logger')) {
    /**
     * Get the logger instance
     * 
     * @return \MVC\Core\Logger
     */
    function Logger(): \MVC\Core\Logger
    {
        return \MVC\Core\Logger::getInstance();
    }
}

// Shorthand for ProductController methods
if (!function_exists('getFeaturedProducts')) {
    /**
     * Get featured products
     * 
     * @param int $limit Number of products to fetch
     * @return \WP_Query
     */
    function getFeaturedProducts(int $limit = 8): mixed
    {
        return \MVC\Controllers\ProductController::getFeaturedProducts($limit);
    }
}

if (!function_exists('getProducts')) {
    /**
     * Get products
     * 
     * @param array $args Query arguments
     * @return \WP_Query
     */
    function getProducts(array $args = []): mixed
    {
        return \MVC\Controllers\ProductController::getProducts($args);
    }
}

if (!function_exists('getProductsByCategory')) {
    /**
     * Get products by category
     * 
     * @param string $category_slug Category slug
     * @param int $limit Number of products to fetch
     * @return \WP_Query
     */
    function getProductsByCategory(string $category_slug, int $limit = 12): mixed
    {
        return \MVC\Controllers\ProductController::getProductsByCategory($category_slug, $limit);
    }
}
