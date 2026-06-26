<?php

declare(strict_types=1);

namespace OpenEMR\PluginExample\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Log\LoggerInterface;

class LoggingMiddleware implements MiddlewareInterface
{
    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler,
    ): ResponseInterface {
        $this->logger->alert('LoggingMiddleware: ' . $request->getMethod() . ' ' . $request->getUri()->getPath());

        $response = $handler->handle($request);

        $this->logger->alert('LoggingMiddleware: Response status ' . $response->getStatusCode());

        return $response;
    }
}
