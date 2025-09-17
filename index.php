<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

use App\Contracts\Controller;
use App\Exceptions\MethodNotAllowedException;
use App\Facades\Http\{
    Request,
    Response
};

$routes = require_once __DIR__ . '/routes/web.php';

try {
    $request = Request::make();

    $handler = $routes[$request->getMethod()][trim($request->getUri(), '/')] ?? null;

    if (! $handler) {
        throw new MethodNotAllowedException;
    }

    $controller = new $handler['controller']($entityManager);

    if ($controller instanceof Controller) {
        $response = $controller->{$handler['method']}($request);
    }

    if (! isset($response) || ! ($response instanceof Response)) {
        $response = new Response([], Response::HTTP_NO_CONTENT, [Response::CONTENT_TYPE_JSON]);
    }
} catch (MethodNotAllowedException $exception) {
    // log exception
    $response = new Response(
        ['message' => 'Method not allowed'],
        Response::HTTP_METHOD_NOT_ALLOWED,
        [Response::CONTENT_TYPE_JSON]
    );
} catch (\Exception $exception) {
    // log exception
    $response = new Response(
        [
            'message' => $exception->getCode() > 499
                ? 'Server error'
                : $exception->getMessage()
        ],
        $exception->getCode() > 499
            ? Response::HTTP_INTERNAL_SERVER_ERROR
            : $exception->getCode(),
        [Response::CONTENT_TYPE_JSON]
    );
}

return $response->toJson();