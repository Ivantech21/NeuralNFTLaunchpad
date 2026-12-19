<?php
/**
 * Tests for NeuralNFTLaunchpad
 */

use PHPUnit\Framework\TestCase;
use Neuralnftlaunchpad\Neuralnftlaunchpad;

class NeuralnftlaunchpadTest extends TestCase {
    private Neuralnftlaunchpad $instance;

    protected function setUp(): void {
        $this->instance = new Neuralnftlaunchpad(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Neuralnftlaunchpad::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
