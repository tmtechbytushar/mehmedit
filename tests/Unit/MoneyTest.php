<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\Money;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    #[DataProvider('amounts')]
    public function test_decimal_strings_become_minor_units(string $input, int $expected): void
    {
        $this->assertSame($expected, Money::toMinor($input));
    }

    /** @return array<string, array{string, int}> */
    public static function amounts(): array
    {
        return ['whole' => ['550', 55000], 'one digit' => ['550.5', 55050], 'two digits' => ['550.05', 55005], 'float trap' => ['1.15', 115], 'commas' => ['1,00,000', 10000000]];
    }

    #[DataProvider('invalid')]
    public function test_anything_else_is_refused(string $input): void
    {
        $this->expectException(InvalidArgumentException::class);
        Money::toMinor($input);
    }

    /** @return list<array{string}> */
    public static function invalid(): array
    {
        return [[''], ['-5'], ['1e5'], ['5.555'], ['abc']];
    }

    public function test_formatting_uses_local_digits_and_grouping(): void
    {
        $this->assertSame('৳১,০০,০০০', Money::format(10000000, 'bn'));
        $this->assertSame('৳1,250.50', Money::format(125050, 'en'));
    }
}
