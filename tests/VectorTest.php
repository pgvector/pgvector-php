<?php

use PHPUnit\Framework\TestCase;

use Pgvector\Vector;

final class VectorTest extends TestCase
{
    public function testConstructorArray()
    {
        $embedding = new Vector([1,2,3]);
        $this->assertEquals('[1,2,3]', (string) $embedding);
    }

    public function testConstructorArrayZeroDimensions()
    {
        $embedding = new Vector([]);
        $this->assertEquals('[]', (string) $embedding);
    }

    public function testConstructorArrayNonNumber()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid float');

        new Vector(['a']);
    }

    public function testConstructorSplFixedArray()
    {
        $embedding = new Vector(SplFixedArray::fromArray([1, 2, 3]));
        $this->assertEquals('[1,2,3]', (string) $embedding);
    }

    public function testConstructorAssociativeArray()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected array to be a list');

        new Vector(['a' => 1]);
    }

    public function testConstructorString()
    {
        $embedding = new Vector('[1,2,3]');
        $this->assertEquals(new Vector([1, 2, 3]), $embedding);
    }

    public function testConstructorStringZeroDimensions()
    {
        $embedding = new Vector('[]');
        $this->assertEquals(new Vector([]), $embedding);
    }

    public function testConstructorStringZeroLength()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new Vector('');
    }

    public function testConstructorStringOpenBracket()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new Vector('{1]');
    }

    public function testConstructorStringCloseBracket()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new Vector('[1}');
    }

    public function testConstructorStringNonNumber()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new Vector('[a]');
    }

    public function testConstructorStringJson()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new Vector('{"a": 1}');
    }

    public function testConstructorStringEmptyObject()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new Vector('{}');
    }

    public function testConstructorStringObjectWithNumericKeys()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new Vector('{"0": 1, "1": 2}');
    }

    public function testConstructorStringInvalidJson()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new Vector('tru');
    }

    public function testConstructorInteger()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected array');

        new Vector(1);
    }

    public function testToString()
    {
        $embedding = new Vector([1, 2, 3]);
        $this->assertEquals('[1,2,3]', (string) $embedding);
    }

    public function testToArray()
    {
        $embedding = new Vector([1, 2, 3]);
        $this->assertEquals([1, 2, 3], $embedding->toArray());
    }
}
