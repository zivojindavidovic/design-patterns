<?php

namespace App\DI\Container;

use ReflectionClass;
use ReflectionException;
use ReflectionNamedType;
use RuntimeException;

class Container
{
    private array $bindings = [];
    private array $instances = [];

    /** @var array<string, list<callable|string>> more implementations under same id */
    private array $multiBindings = [];

    public function bind(string $id, callable|string $concrete): void
    {
        $this->bindings[$id] = $concrete;
    }

    public function singleton(string $id, callable|string $concrete): void
    {
        $this->bindings[$id] = $concrete;
        $this->instances[$id] = null;
    }

    public function instance(string $id, mixed $value): void
    {
        $this->instances[$id] = $value;
    }

    /** Registers additional implementation under the same id */
    public function bindMany(string $id, callable|string $concrete): void
    {
        $this->multiBindings[$id][] = $concrete;
    }

    /**
     * Returns all implementations under id.
     *
     * @return list<object>
     * @throws ReflectionException
     */
    public function getAll(string $id): array
    {
        $out = [];
        foreach ($this->multiBindings[$id] ?? [] as $concrete) {
            $out[] = is_callable($concrete) ? $concrete($this) : $this->build($concrete);
        }
        return $out;
    }

    /** Whether an id has been explicitly registered (binding, instance or multi-binding). */
    public function has(string $id): bool
    {
        return isset($this->bindings[$id])
            || array_key_exists($id, $this->instances)
            || isset($this->multiBindings[$id]);
    }

    /**
     * @throws ReflectionException
     */
    public function get(string $id): mixed
    {
        if (array_key_exists($id, $this->instances) && $this->instances[$id] !== null) {
            return $this->instances[$id];
        }

        $concrete = $this->bindings[$id] ?? $id;

        $object = is_callable($concrete)
            ? $concrete($this)
            : $this->build($concrete);

        if (array_key_exists($id, $this->instances)) {
            $this->instances[$id] = $object;
        }

        return $object;
    }

    /**
     * @throws ReflectionException
     */
    private function build(string $class): object
    {
        $ref = new ReflectionClass($class);

        if (!$ref->isInstantiable()) {
            throw new RuntimeException("Cannot instantiate {$class}");
        }

        $ctor = $ref->getConstructor();
        if ($ctor === null) {
            return new $class();
        }

        $args = [];
        foreach ($ctor->getParameters() as $param) {
            $type = $param->getType();
            $isClass = $type instanceof ReflectionNamedType && !$type->isBuiltin();

            if ($isClass && $this->has($type->getName())) {
                // Explicitly registered dependency.
                $args[] = $this->get($type->getName());
            } elseif ($param->isDefaultValueAvailable()) {
                // Use the declared default (covers enums, scalars, optionals).
                $args[] = $param->getDefaultValue();
            } elseif ($isClass) {
                // Autowire an unregistered but instantiable class.
                $args[] = $this->get($type->getName());
            } else {
                throw new RuntimeException(
                    "Cannot resolve parameter \${$param->getName()} of {$class}"
                );
            }
        }

        return $ref->newInstanceArgs($args);
    }
}