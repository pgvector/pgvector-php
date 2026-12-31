<?php

namespace Pgvector;

class SparseVector
{
    protected int $dimensions;
    protected array $indices;
    protected array $values;

    public function __construct(mixed $value, mixed $dimensions = null)
    {
        $numArgs = func_num_args();

        if (is_string($value)) {
            if ($numArgs > 1) {
                throw new \InvalidArgumentException('Extra argument');
            }

            $this->fromString($value);
        } else {
            if ($value instanceof \SplFixedArray) {
                $value = $value->toArray();
            }

            if (!is_array($value)) {
                throw new \InvalidArgumentException('Expected array');
            }

            if ($numArgs > 1) {
                $this->fromMap($value, $dimensions);
            } else {
                $this->fromDense($value);
            }
        }
    }

    private function fromDense(array $value): void
    {
        if (!array_is_list($value)) {
            throw new \InvalidArgumentException('Expected array to be a list');
        }

        $this->dimensions = count($value);
        $this->indices = [];
        $this->values = [];

        foreach ($value as $i => $v) {
            if (!(is_float($v) || is_int($v))) {
                throw new \InvalidArgumentException('Invalid float');
            }

            if ($v != 0) {
                $this->indices[] = intval($i);
                $this->values[] = floatval($v);
            }
        }
    }

    private function fromMap(array $map, mixed $dimensions): void
    {
        $this->dimensions = intval($dimensions);
        $this->indices = [];
        $this->values = [];

        // okay to update in-place since parameter is not a reference
        ksort($map);

        foreach ($map as $index => $v) {
            if (!is_int($index)) {
                throw new \InvalidArgumentException('index must be integer');
            }

            if (!(is_float($v) || is_int($v))) {
                throw new \InvalidArgumentException('Invalid float');
            }

            $value = floatval($v);

            if ($index < 0 || $index >= $this->dimensions) {
                throw new \InvalidArgumentException('index out of bounds');
            }

            if ($value != 0) {
                $this->indices[] = $index;
                $this->values[] = $value;
            }
        }

        $this->validate();
    }

    private function fromString(string $value): void
    {
        $parts = explode('/', $value, 2);
        if (count($parts) != 2 || $parts[0][0] != '{' || $parts[0][-1] != '}') {
            throw new \InvalidArgumentException('Invalid text representation');
        }

        $this->dimensions = $this->parseInteger($parts[1]);
        $this->indices = [];
        $this->values = [];

        if (strlen($parts[0]) > 2) {
            $elements = explode(',', substr($parts[0], 1, -1));
            foreach ($elements as $e) {
                $ep = explode(':', $e, 2);
                $number = filter_var($ep[1] ?? '', FILTER_VALIDATE_FLOAT);
                if ($number === false) {
                    throw new \InvalidArgumentException('Invalid text representation');
                }

                $this->indices[] = $this->parseInteger($ep[0]) - 1;
                $this->values[] = $number;
            }
        }

        $this->validate();
    }

    private function parseInteger(string $value): int
    {
        if (!preg_match('/\A\s*[+-]?[0-9]+\s*\z/', $value)) {
            throw new \InvalidArgumentException('Invalid text representation');
        }

        return intval($value);
    }

    public function __toString(): string
    {
        $elements = [];
        for ($i = 0; $i < count($this->indices); $i++) {
            $elements[] = ($this->indices[$i] + 1) . ':' . $this->values[$i];
        }
        return '{' . implode(',', $elements) . '}/' . $this->dimensions;
    }

    public function dimensions(): int
    {
        return $this->dimensions;
    }

    public function indices(): array
    {
        return $this->indices;
    }

    public function values(): array
    {
        return $this->values;
    }

    public function toArray(): array
    {
        $result = array_fill(0, $this->dimensions, 0.0);
        for ($i = 0; $i < count($this->indices); $i++) {
            $result[$this->indices[$i]] = $this->values[$i];
        }
        return $result;
    }

    private function validate(): void
    {
        if ($this->dimensions < 0) {
            throw new \InvalidArgumentException('negative dimensions');
        }

        foreach ($this->indices as $index) {
            if ($index < 0 || $index >= $this->dimensions) {
                throw new \InvalidArgumentException('index out of bounds');
            }
        }

        for ($i = 0; $i < count($this->indices) - 1; $i++) {
            if ($this->indices[$i] >= $this->indices[$i + 1]) {
                if ($this->indices[$i] == $this->indices[$i + 1]) {
                    throw new \InvalidArgumentException('duplicate index');
                } else {
                    throw new \InvalidArgumentException('index out of order');
                }
            }
        }

        if (in_array(0, $this->values)) {
            throw new \InvalidArgumentException('zero value');
        }
    }
}
