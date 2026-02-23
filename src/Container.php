<?php

namespace App;

use Closure;
use Exception;
use ReflectionClass;
use Throwable;

class Container
{
    /** @var array<string,Closure|class-string> */
    private array $bindings = [];
    /** @var array<string,object> */
    private array $instances = [];

    public function get(string $name): object
    {
        if (isset($this->instances[$name])) {
            return $this->instances[$name];
        }

        $instance = $this->resolve($name);

        $this->instances[$name] = $instance;

        return $instance;
    }

    private function resolve(string $name)
    {
        $concrete = $this->bindings[$name] ?? $name;

        return $concrete instanceof Closure
            ? $concrete($this)
            : $this->build($concrete);
    }

    private function build(string $class): ?object
    {
        try {
            $reflection = new ReflectionClass(objectOrClass: $class);

            if (! $reflection->isInstantiable()) {
                throw new Exception(sprintf(
                    'Class %s is not instantiable',
                    $class,
                ));
            }

            $constructor = $reflection->getConstructor();
            if (null === $constructor) {
                return $reflection->newInstance();
            }

            $dependencies = [];
            foreach ($constructor->getParameters() as $parameter) {
                if ($parameter->isDefaultValueAvailable()) {
                    $dependencies[] = $parameter->getDefaultValue();
                    continue;
                }

                $type = $parameter->getType();

                if (null === $type || $type->isBuiltin()) {
                    throw new Exception(sprintf(
                        'Cannot resolve parameter %s of class %s',
                        $parameter->getName(),
                        $class,
                    ));
                }

                $dependencies[] = $this->get($type->getName());
            }

            return $reflection->newInstanceArgs(args: $dependencies);
        } catch (Throwable $throwable) {
            throw new Exception(sprintf(
                'Failed to build class %s: %s',
                $class,
                $throwable->getMessage(),
            ), previous: $throwable);
        }
    }
}
