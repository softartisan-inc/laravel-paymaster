<?php

namespace Softartisan\LaravelPaymaster\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Softartisan\LaravelPaymaster\LaravelPaymaster
 */
class LaravelPaymaster extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Softartisan\LaravelPaymaster\LaravelPaymaster::class;
    }
}
