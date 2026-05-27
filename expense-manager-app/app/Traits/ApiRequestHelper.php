<?php

namespace App\Traits;

use Illuminate\Http\Request;

trait ApiRequestHelper
{
    private function token(): string
    {
        return session('api_token', '');
    }

    /**
     * Call the API internally via in-memory request dispatching.
     *
     * This avoids real HTTP calls (no Guzzle, no cURL, no port issues).
     * The request goes through the exact same routing, middleware,
     * Sanctum auth, and controllers defined in routes/api.php.
     *
     * If a route is commented out in api.php, this will return a 404.
     */
    private function callApi(string $method, string $path, array $data = [])
    {
        $uri = '/api' . $path;

        // Create an internal HTTP request
        $request = Request::create($uri, strtoupper($method), $data);

        // Set API headers
        $request->headers->set('Accept', 'application/json');
        $request->headers->set('Authorization', 'Bearer ' . $this->token());

        // Set user resolver if already logged in via web session
        if (auth()->check()) {
            $request->setUserResolver(fn() => auth()->user());
        }

        // Backup current request to restore after internal dispatch
        $originalRequest = request();
        app()->instance('request', $request);

        try {
            // Dispatch through Laravel's full routing pipeline
            $response = app()->handle($request);
        } finally {
            // Restore original request
            app()->instance('request', $originalRequest);
        }

        // Wrap in a response object compatible with Laravel HTTP Client API
        return new class($response) {
            private $response;

            public function __construct($response)
            {
                $this->response = $response;
            }

            public function successful(): bool
            {
                return $this->response->isSuccessful();
            }

            public function json(?string $key = null)
            {
                $data = json_decode($this->response->getContent(), true);
                if ($key) {
                    return $data[$key] ?? null;
                }
                return $data;
            }

            public function body(): string
            {
                return $this->response->getContent();
            }

            public function status(): int
            {
                return $this->response->getStatusCode();
            }
        };
    }
}