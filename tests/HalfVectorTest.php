<?php

use PHPUnit\Framework\TestCase;

use Pgvector\HalfVector;

final class HalfVectorTest extends TestCase
{
    public function testConstructorArray()
    {
        $embedding = new HalfVector([1,2,3]);
        $this->assertEquals('[1,2,3]', (string) $embedding);
    }

    public function testConstructorArrayZeroDimensions()
    {
        $embedding = new HalfVector([]);
        $this->assertEquals('[]', (string) $embedding);
    }

    public function testConstructorArrayNonNumber()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid float');

        new HalfVector(['a']);
    }

    public function testConstructorSplFixedArray()
    {
        $embedding = new HalfVector(SplFixedArray::fromArray([1, 2, 3]));
        $this->assertEquals('[1,2,3]', (string) $embedding);
    }

    public function testConstructorAssociativeArray()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected array to be a list');

        new HalfVector(['a' => 1]);
    }

    public function testConstructorString()
    {
        $embedding = new HalfVector('[1,2,3]');
        $this->assertEquals(new HalfVector([1, 2, 3]), $embedding);
    }

    public function testConstructorStringZeroDimensions()
    {
        $embedding = new HalfVector('[]');
        $this->assertEquals(new HalfVector([]), $embedding);
    }

    public function testConstructorStringZeroLength()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new HalfVector('');
    }

    public function testConstructorStringOpenBracket()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new HalfVector('{1]');
    }

    public function testConstructorStringCloseBracket()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new HalfVector('[1}');
    }

    public function testConstructorStringNonNumber()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new HalfVector('[a]');
    }

    public function testConstructorStringJson()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new HalfVector('{"a": 1}');
    }

    public function testConstructorStringEmptyObject()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new HalfVector('{}');
    }

    public function testConstructorStringObjectWithNumericKeys()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new HalfVector('{"0": 1, "1": 2}');
    }

    public function testConstructorStringInvalidJson()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new HalfVector('tru');
    }

    public function testConstructorInteger()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected array');

        new HalfVector(1);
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
}
