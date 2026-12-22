<?php

declare(strict_types=1);

namespace PhpMyAdmin\Tests\Config;

use PhpMyAdmin\Config\ConfigFile;
use PhpMyAdmin\Config\Validator;
use PhpMyAdmin\Error\ErrorHandler;
use PhpMyAdmin\Tests\AbstractTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

use function restore_error_handler;
use function set_error_handler;

#[CoversClass(Validator::class)]
final class ValidatorTest extends AbstractTestCase
{
    public function testGetValidators(): void
    {
        $validator = new Validator(new ConfigFile([]));
        $validators = $validator->getValidators();
        $expected = [
            'Console/Height' => 'validateNonNegativeNumber',
            'CharTextareaCols' => 'validatePositiveNumber',
            'CharTextareaRows' => 'validatePositiveNumber',
            'ExecTimeLimit' => 'validateNonNegativeNumber',
            'Export/sql_max_query_size' => 'validatePositiveNumber',
            'FirstLevelNavigationItems' => 'validatePositiveNumber',
            'ForeignKeyMaxLimit' => 'validatePositiveNumber',
            'Import/csv_enclosed' => [['validateByRegex', '/^.?$/']],
            'Import/csv_escaped' => [['validateByRegex', '/^.$/']],
            'Import/csv_terminated' => [['validateByRegex', '/^.$/']],
            'Import/ldi_enclosed' => [['validateByRegex', '/^.?$/']],
            'Import/ldi_escaped' => [['validateByRegex', '/^.$/']],
            'Import/ldi_terminated' => [['validateByRegex', '/^.$/']],
            'Import/skip_queries' => 'validateNonNegativeNumber',
            'InsertRows' => 'validatePositiveNumber',
            'NumRecentTables' => 'validateNonNegativeNumber',
            'NumFavoriteTables' => 'validateNonNegativeNumber',
            'LimitChars' => 'validatePositiveNumber',
            'LoginCookieValidity' => 'validatePositiveNumber',
            'LoginCookieStore' => 'validateNonNegativeNumber',
            'MaxDbList' => ['validatePositiveNumber', ['validateUpperBound', 100]],
            'MaxNavigationItems' => 'validatePositiveNumber',
            'MaxCharactersInDisplayedSQL' => 'validatePositiveNumber',
            'MaxRows' => 'validatePositiveNumber',
            'MaxSizeForInputField' => 'validatePositiveNumber',
            'MinSizeForInputField' => 'validateNonNegativeNumber',
            'MaxTableList' => ['validatePositiveNumber', ['validateUpperBound', 250]],
            'MaxRoutineList' => ['validatePositiveNumber', ['validateUpperBound', 250]],
            'MemoryLimit' => [['validateByRegex', '/^(-1|(\d+(?:[kmg])?))$/i']],
            'NavigationTreeDisplayItemFilterMinimum' => 'validatePositiveNumber',
            'NavigationTreeTableLevel' => 'validatePositiveNumber',
            'NavigationWidth' => 'validateNonNegativeNumber',
            'QueryHistoryMax' => ['validatePositiveNumber', ['validateUpperBound', 25]],
            'RepeatCells' => 'validateNonNegativeNumber',
            'Server' => 'validateServer',
            'Server_pmadb' => 'validatePMAStorage',
            'Servers/1/port' => 'validatePortNumber',
            'Servers/1/hide_db' => 'validateRegex',
            'TextareaCols' => 'validatePositiveNumber',
            'TextareaRows' => 'validatePositiveNumber',
            'TrustedProxies' => 'validateTrustedProxies',
        ];
        self::assertSame($expected, $validators);
    }

    public function testValidateRegex(): void
    {
        $validator = new Validator(new ConfigFile([]));

        self::assertTrue(
            $validator->validate(['Servers/1/hide_db'], ['Servers/1/hide_db' => '^test_'], false),
        );
        self::assertSame(
            ['Servers/1/hide_db' => ['Compilation failed: missing closing parenthesis at offset 3']],
            $validator->validate(['Servers/1/hide_db'], ['Servers/1/hide_db' => 'ab('], false),
        );
    }

    public function testValidateRegexWithErrorHandler(): void
    {
        // the application's error handler handles the warning, so error_get_last() does not see it
        set_error_handler((new ErrorHandler())->handleError(...));
        try {
            $validator = new Validator(new ConfigFile([]));
            $result = $validator->validate(['Servers/1/hide_db'], ['Servers/1/hide_db' => 'ab('], false);
        } finally {
            restore_error_handler();
        }

        self::assertSame(
            ['Servers/1/hide_db' => ['Compilation failed: missing closing parenthesis at offset 3']],
            $result,
        );
    }
}
