<?php
/**
 * Tests for CryptoScript
 */

use PHPUnit\Framework\TestCase;
use Cryptoscript\Cryptoscript;

class CryptoscriptTest extends TestCase {
    private Cryptoscript $instance;

    protected function setUp(): void {
        $this->instance = new Cryptoscript(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Cryptoscript::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
