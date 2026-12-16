<?php

use PHPUnit\Framework\TestCase;

use Pgvector\HalfVector;

final class HalfVectorTest extends TestCase
{
    public function testFromString()
    {
        $embedding = new HalfVector('[1,2,3]');
        $this->assertEquals(new HalfVector([1, 2, 3]), $embedding);
    }

    public function testFromStringZeroDimensions()
    {
        $embedding = new HalfVector('[]');
        $this->assertEquals(new HalfVector([]), $embedding);
    }

    public function testFromStringZeroLength()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new HalfVector('');
    }

    public function testFromStringOpenBracket()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new HalfVector('{]');
    }

    public function testFromStringCloseBracket()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new HalfVector('[}');
    }

    public function testFromStringNonNumber()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new HalfVector('[a]');
    }

    public function testToString()
    {
        $embedding = new HalfVector([1, 2, 3]);
        $this->assertEquals('[1,2,3]', (string) $embedding);
    }

    public function testToArray()
    {
        $embedding = new HalfVector([1, 2, 3]);
        $this->assertEquals([1, 2, 3], $embedding->toArray());
    }

    public function testInvalidInteger()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected array');

        new HalfVector(1);
    }

    public function testInvalidArray()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected array to be a list');

        new HalfVector(['a' => 1]);
    }

    public function testInvalidString()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new HalfVector('{"a": 1}');
    }

    public function testInvalidJson()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new HalfVector('tru');
    }

    public function testEmptyArray()
    {
        $embedding = new HalfVector([]);
        $this->assertEquals('[]', (string) $embedding);
    }

    public function testSplFixedArray()
    {
        $embedding = new HalfVector(SplFixedArray::fromArray([1, 2, 3]));
        $this->assertEquals('[1,2,3]', (string) $embedding);
    }
}
