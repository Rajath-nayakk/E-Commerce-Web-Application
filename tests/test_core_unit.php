<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/core/Autoloader.php';
require_once __DIR__ . '/../app/core/helpers.php';

use App\Core\Csrf;
use App\Core\Validator;

$failures = 0;

function assertTrue(bool $condition, string $message): void
{
    global $failures;
    if (!$condition) {
        $failures++;
        fwrite(STDERR, "FAIL: {$message}\n");
    }
}

// 1. Validator: integer rule including zero edge cases
$vZero = Validator::make(['stock' => 0, 'str_zero' => '0', 'neg' => '-3', 'pos' => '42'], [
    'stock'    => 'required|integer|min:0',
    'str_zero' => 'required|integer|min:0',
    'neg'      => 'required|integer',
    'pos'      => 'required|integer',
]);
assertTrue($vZero->passes(), 'Validator integer rule should accept 0, "0", negative, and positive ints');

$vInvalidInt = Validator::make(['a' => '3.14', 'b' => 'abc', 'c' => true], [
    'a' => 'integer',
    'b' => 'integer',
    'c' => 'integer',
]);
assertTrue($vInvalidInt->fails(), 'Validator integer rule should reject floats, strings, and booleans');
assertTrue(isset($vInvalidInt->errors()['a'], $vInvalidInt->errors()['b'], $vInvalidInt->errors()['c']), 'All invalid integers should produce errors');

// 2. Validator: required, email, min, max, matches, in
$vForm = Validator::make([
    'name' => 'Rajath',
    'email' => 'rajath@example.com',
    'password' => 'secret123',
    'confirm_password' => 'secret123',
    'role' => 'customer',
], [
    'name' => 'required|min:2|max:50',
    'email' => 'required|email',
    'password' => 'required|min:6',
    'confirm_password' => 'required|matches:password',
    'role' => 'required|in:customer,admin',
]);
assertTrue($vForm->passes(), 'Valid form payload should pass');

// 3. Helper functions: e() and format_inr()
assertTrue(e('<script>"alert"</script>') === '&lt;script&gt;&quot;alert&quot;&lt;/script&gt;', 'e() should escape HTML entities');
assertTrue(format_inr(0) === '₹0.00', 'format_inr(0) should format zero properly');
assertTrue(format_inr(125432.5) === '₹1,25,432.50', 'format_inr() should use Indian digit grouping');
assertTrue(format_inr(-500, false) === '₹-500', 'format_inr() should support negative amounts without decimals');

// 4. CSRF token generation and validation
$token = Csrf::getToken();
assertTrue(strlen($token) === 64, 'CSRF token should be 64 hex chars');
assertTrue(Csrf::validate($token) === true, 'Valid CSRF token should verify');
assertTrue(Csrf::validate($token . 'x') === false, 'Tampered CSRF token must fail validation');
assertTrue(Csrf::validate('') === false, 'Empty CSRF token must fail validation');

if ($failures > 0) {
    exit(1);
}

echo "OK: Core PHP unit tests passed.\n";
