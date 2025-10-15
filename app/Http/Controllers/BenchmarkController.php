<?php

namespace App\Http\Controllers;

use App\Services\ProductService;

class BenchmarkController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Benchmark without cache
     */
    public function withoutCache()
    {
        $result = $this->productService->getProductsWithoutCache();

        return response()->json([
            'message' => 'Query executed WITHOUT cache',
            'execution_time' => $result['execution_time_ms'] . ' ms',
            'data' => $result['data']
        ]);
    }

    /**
     * Benchmark with cache
     */
    public function withCache()
    {
        $result = $this->productService->getProductsWithCache();

        return response()->json([
            'message' => 'Query executed WITH cache',
            'execution_time' => $result['execution_time_ms'] . ' ms',
            'cached' => $result['cached'],
            'data' => $result['data']
        ]);
    }

    /**
     * Compare both methods
     */
    public function compare()
    {
        // Clear cache first
        $this->productService->clearCache();

        // Test without cache
        $withoutCache = $this->productService->getProductsWithoutCache();

        // Test with cache (first call - will cache it)
        $withCacheFirst = $this->productService->getProductsWithCache();

        // Test with cache (second call - will use cached data)
        $withCacheSecond = $this->productService->getProductsWithCache();

        $improvement = (($withoutCache['execution_time_ms'] - $withCacheSecond['execution_time_ms'])
            / $withoutCache['execution_time_ms']) * 100;

        return response()->json([
            'benchmark_results' => [
                'without_cache' => [
                    'execution_time' => $withoutCache['execution_time_ms'] . ' ms',
                ],
                'with_cache_first_call' => [
                    'execution_time' => $withCacheFirst['execution_time_ms'] . ' ms',
                    'note' => 'First call - data is being cached'
                ],
                'with_cache_second_call' => [
                    'execution_time' => $withCacheSecond['execution_time_ms'] . ' ms',
                    'note' => 'Second call - using cached data'
                ],
                'performance_improvement' => round($improvement, 2) . '%'
            ],
            'data_sample' => $withCacheSecond['data']->take(3)
        ]);
    }

    /**
     * Clear cache endpoint
     */
    public function clearCache()
    {
        $this->productService->clearCache();

        return response()->json([
            'message' => 'Cache cleared successfully'
        ]);
    }
}
