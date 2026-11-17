<?php

use ArchLinux\RedirectFluxBB\Middleware\FluxBBRedirect;
use Flarum\Extend;

return [
    (new Extend\Middleware('forum'))
        ->insertBefore('flarum.forum.route_resolver', FluxBBRedirect::class)
];
