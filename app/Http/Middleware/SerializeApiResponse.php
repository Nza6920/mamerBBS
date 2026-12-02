<?php

namespace App\Http\Middleware;

use App\Transformers\ApiSerializer;
use Closure;
use Dingo\Api\Transformer\Adapter\Fractal;
use Dingo\Api\Transformer\Factory;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\Fractal\Manager;

class SerializeApiResponse
{
    public function handle(Request $request, Closure $next)
    {
        app(Factory::class)->setAdapter(function () {
            $manager = new Manager();
            $manager->setSerializer(new ApiSerializer());

            return new Fractal($manager);
        });

        return $next($request);
    }
}
