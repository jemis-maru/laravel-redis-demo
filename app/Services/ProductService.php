<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ProductService
{
  /**
   * Get products WITHOUT caching (slow query simulation)
   */
  public function getProductsWithoutCache()
  {
    $startTime = microtime(true);

    // Simulate a slow query with joins and aggregations
    $products = Product::select(
      'category',
      DB::raw('COUNT(*) as total_products'),
      DB::raw('AVG(price) as avg_price'),
      DB::raw('SUM(stock) as total_stock')
    )
      ->groupBy('category')
      ->orderBy('total_products', 'desc')
      ->get();

    $endTime = microtime(true);
    $executionTime = ($endTime - $startTime) * 1000; // Convert to milliseconds

    return [
      'data' => $products,
      'execution_time_ms' => round($executionTime, 2),
      'cached' => false
    ];
  }

  /**
   * Get products WITH caching
   */
  public function getProductsWithCache($ttl = 3600)
  {
    $startTime = microtime(true);

    $cacheKey = 'products_category_stats';

    $products = Cache::remember($cacheKey, $ttl, function () {
      // Same slow query
      return Product::select(
        'category',
        DB::raw('COUNT(*) as total_products'),
        DB::raw('AVG(price) as avg_price'),
        DB::raw('SUM(stock) as total_stock')
      )
        ->groupBy('category')
        ->orderBy('total_products', 'desc')
        ->get();
    });

    $endTime = microtime(true);
    $executionTime = ($endTime - $startTime) * 1000;

    return [
      'data' => $products,
      'execution_time_ms' => round($executionTime, 2),
      'cached' => Cache::has($cacheKey)
    ];
  }

  /**
   * Clear cache
   */
  public function clearCache()
  {
    Cache::forget('products_category_stats');
  }
}
