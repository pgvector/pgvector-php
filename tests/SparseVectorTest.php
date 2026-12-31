<?php

use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

use Pgvector\SparseVector;

final class SparseVectorTest extends TestCase
{
    public function testConstructorArray()
    {
        $embedding = new SparseVector([1, 0, 2, 0, 3, 0]);
        $this->assertEquals(6, $embedding->dimensions());
        $this->assertEquals([0, 2, 4], $embedding->indices());
        $this->assertEquals([1, 2, 3], $embedding->values());
    }

    public function testConstructorArrayZeroDimensions()
    {
        $embedding = new SparseVector([]);
        $this->assertEquals(0, $embedding->dimensions());
        $this->assertEquals([], $embedding->indices());
        $this->assertEquals([], $embedding->values());
    }

    public function testConstructorArrayNonNumber()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid float');

        new SparseVector(['a']);
    }

    public function testConstructorSplFixedArray()
    {
        $embedding = new SparseVector(SplFixedArray::fromArray([1, 0, 2, 0, 3, 0]));
        $this->assertEquals('{1:1,3:2,5:3}/6', (string) $embedding);
    }

    public function testConstructorAssociativeArray()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected array to be a list');

        new SparseVector(['a' => 1]);
    }

    public function testConstructorMap()
    {
        $map = [2 => 2, 4 => 3, 0 => 1, 3 => 0];
        $embedding = new SparseVector($map, 6);
        $this->assertEquals([1, 0, 2, 0, 3, 0], $embedding->toArray());
        $this->assertEquals([0, 2, 4], $embedding->indices());
        $this->assertEquals([2, 4, 0, 3], array_keys($map));
    }

    public function testConstructorMapLowIndex()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('index out of bounds');

        new SparseVector([-1 => 0], 1);
    }

    public function testConstructorMapHighIndex()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('index out of bounds');

        new SparseVector([1 => 0], 1);
    }

    public function testConstructorMapNonNumberIndex()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('index must be integer');

        new SparseVector(['a' => 0], 1);
    }

    public function testConstructorMapNonNumberValue()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid float');

        new SparseVector([0 => 'a'], 1);
    }

    public function testConstructorMapNegativeDimensions()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('negative dimensions');

        new SparseVector([], -1);
    }

    public function testConstructorString()
    {
        $embedding = new SparseVector('{1:1,3:2,5:3}/6');
        $this->assertEquals(6, $embedding->dimensions());
        $this->assertEquals([0, 2, 4], $embedding->indices());
        $this->assertEquals([1, 2, 3], $embedding->values());
    }

    public function testConstructorStringZeroElements()
    {
        $this->assertEquals(new SparseVector([0, 0, 0]), new SparseVector('{}/3'));
    }

    public function testConstructorStringZeroLength()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new SparseVector('');
    }

    public function testConstructorStringDimensions()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Extra argument');

        new SparseVector('{1:1,3:2,5:3}/6', 6);
    }

    public function testConstructorStringOpenBrace()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new SparseVector('[1:1}/6');
    }

    public function testConstructorStringCloseBrace()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new SparseVector('{1:1]/6');
    }

    public function testConstructorStringLowIndex()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('index out of bounds');

        new SparseVector('{0:1}/1');
    }

    public function testConstructorStringHighIndex()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('index out of bounds');

        new SparseVector('{2:1}/1');
    }

    public function testConstructorStringZeroValue()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('zero value');

        new SparseVector('{1:0}/1');
    }

    public function testConstructorStringNegativeDimensions()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('negative dimensions');

        new SparseVector('{}/-1');
    }

    #[TestWith(['{}/a'])]
    #[TestWith(['{1:1}/2.5'])]
    #[TestWith(['{1:2}/3/4'])]
    #[TestWith(['{1.5:2}/3'])]
    #[TestWith(['{1:2:3}/3'])]
    #[TestWith(['{1:2oops}/3'])]
    #[TestWith(['{1:1e999}/3'])]
    #[TestWith(['{1}/3'])]
    public function testConstructorStringInvalidNumber($value)
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid text representation');

        new SparseVector($value);
    }

    public function testConstructorStringNumericFormats()
    {
        $embedding = new SparseVector('{ +01 : -1.25e+1, 3:.5}/03');
        $this->assertEquals([-12.5, 0, 0.5], $embedding->toArray());
    }

    public function testConstructorInteger()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected array');

        new SparseVector(1);
    }

    public function testToString()
    {
        $embedding = new SparseVector([1, 0, 2, 0, 3, 0]);
        $this->assertEquals('{1:1,3:2,5:3}/6', (string) $embedding);
    }

    public function testToArray()
    {
        $embedding = new SparseVector([1, 0, 2, 0, 3, 0]);
        $this->assertEquals([1, 0, 2, 0, 3, 0], $embedding->toArray());
    }
}
