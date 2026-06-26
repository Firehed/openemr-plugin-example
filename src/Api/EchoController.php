<?php

declare(strict_types=1);

namespace OpenEMR\PluginExample\Api;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Log\LoggerInterface;

class EchoController
{
    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    /**
     * @param string[] $args The route args
     */
    public function __invoke(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args,
    ): ResponseInterface {
        $this->logger->alert('psr wired!');
        $response->getBody()->write(json_encode([
            'echo' => $args['message'] ?? '(no message)',
            'method' => $request->getMethod(),
        ], JSON_THROW_ON_ERROR));
        return $response->withHeader('Content-Type', 'application/json');
    }
}
