<?php

namespace Academe\AuthorizeNet\Tests\Support;

use PHPUnit\Framework\Assert;

/**
 * A replacement for PHPUnit's assertArraySubset(), removed in PHPUnit 9.
 *
 * Asserts that every key in $subset is present in $array with an equal value,
 * recursively. Keys in $array that $subset does not mention are ignored,
 * which is the point: these tests check the fields a message carries without
 * pinning the fields it does not.
 */
trait AssertsArraySubset
{
    public function assertArraySubset(array $subset, $array, string $path = '$')
    {
        Assert::assertIsArray($array, sprintf('%s is not an array.', $path));

        foreach ($subset as $key => $value) {
            $keyPath = sprintf('%s[%s]', $path, var_export($key, true));

            Assert::assertArrayHasKey($key, $array, sprintf('%s is missing.', $keyPath));

            if (is_array($value)) {
                $this->assertArraySubset($value, $array[$key], $keyPath);

                continue;
            }

            // Loose, as PHPUnit's own assertArraySubset was: JSON round trips
            // turn 45.00 into 45.0 and back into 45.
            Assert::assertEquals($value, $array[$key], sprintf('%s does not match.', $keyPath));
        }
    }
}
