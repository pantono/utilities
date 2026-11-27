<?php

declare(strict_types=1);

namespace Pantono\Utilities;

class EphemeralCacheHelper
{
    private static int $generation = 0;
    /**
     * @var array<string, mixed>
     */
    public static array $cache = [];

    public static function get(string $key): mixed
    {
        return self::$cache[$key] ?? null;
    }

    public static function getItem(string $key, callable $data): mixed
    {
        if (!isset(self::$cache[$key])) {
            self::$cache[$key] = $data();
        }

        return self::$cache[$key];
    }

    public static function setItem(string $key, mixed $value): void
    {
        self::$cache[$key] = $value;
    }

    public static function clearItem(string $key): void
    {
        if (isset(self::$cache[$key])) {
            unset(self::$cache[$key]);
        }
    }


    public static function generation(): int
    {
        return self::$generation;
    }

    public static function invalidate(): void
    {
        self::$generation++;
    }

    public static function clearAllCache(): void
    {
        self::$cache = [];
        self::$generation++;
    }
}
