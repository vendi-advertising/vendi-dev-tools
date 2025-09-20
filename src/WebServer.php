<?php

namespace App;

use Psr\Http\Message\ServerRequestInterface;
use React\EventLoop\Factory;
use React\Http\Response;
use React\Socket\Server;
use Symfony\Bridge\PsrHttpMessage\Factory\HttpFoundationFactory;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\RouterInterface;

final class WebServer
{
    private KernelInterface $kernel;
    private RouterInterface $router;

    private string $hostname = '127.0.0.1';
    private int $port = 8012;

    public function __construct(KernelInterface $kernel, RouterInterface $router)
    {
        $this->kernel = $kernel;
        $this->router = $router;
//        $this->port = $this->findBestPort();
    }

    public function launch(callable $callback): void
    {
        $loop = Factory::create();
        $socket = new Server($this->hostname . ':' . $this->port, $loop);
        $httpFactory = new HttpFoundationFactory();
        $http = new \React\Http\Server(
            function (ServerRequestInterface $request) use ($httpFactory, $loop, $callback) {
                try {
                    $request = $httpFactory->createRequest($request);
                    $callback($request);
                    $response = $this->kernel->handle($request);
                    if ($response->isSuccessful()) {
                        $loop->futureTick(fn() => $loop->stop());
                    }

                    return new Response(
                        $response->getStatusCode(),
                        $response->headers->all(),
                        $response->getContent()
                    );
                } catch (\Throwable $t) {
                    dump($t);
                }
            }
        );

        $http->listen($socket);
        $loop->run();
    }

    public function getOAuthRedirectUri(): string
    {
        return 'http://localhost:' . $this->port . '/callback';
    }

    private function findBestPort(): int
    {
        $port = 8000;
        while (false !== $fp = @fsockopen($this->hostname, $port, $errno, $errstr, 1)) {
            fclose($fp);
            if ($port++ >= 8100) {
                throw new \RuntimeException('Unable to find a port available to run the web server.');
            }
        }

        return $port;
    }
}
