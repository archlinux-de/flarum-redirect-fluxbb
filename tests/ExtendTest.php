<?php

namespace ArchLinux\RedirectFluxBB\Test;

use ArchLinux\RedirectFluxBB\Middleware\FluxBBRedirect;
use Flarum\Extend\ExtenderInterface;
use Flarum\Forum\ForumServiceProvider;
use Flarum\Foundation\Application;
use Illuminate\Container\Container;
use PHPUnit\Framework\TestCase;

class ExtendTest extends TestCase
{
    public function testRedirectRunsImmediatelyBeforeRouteResolution(): void
    {
        $base = dirname(__DIR__);
        $container = new Container();
        $app = $this->createStub(Application::class);
        foreach (['bind', 'singleton', 'extend', 'afterResolving'] as $method) {
            $app->method($method)->willReturnCallback($container->$method(...));
        }
        (new ForumServiceProvider($app))->register();

        $expected = $container->make('flarum.forum.middleware');
        $this->assertIsArray($expected);
        $position = array_search('flarum.forum.route_resolver', $expected, true);
        $this->assertIsInt($position);
        array_splice($expected, $position, 0, [FluxBBRedirect::class]);

        $extenders = require $base . '/extend.php';
        $this->assertIsArray($extenders);
        foreach ($extenders as $extender) {
            $this->assertInstanceOf(ExtenderInterface::class, $extender);
            $extender->extend($container);
        }

        $this->assertSame($expected, $container->make('flarum.forum.middleware'));
    }
}
