<?php

namespace Pgvector\Laravel;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MissingAttributeException;

trait HasNeighbors
{
    public function scopeNearestNeighbors(Builder $query, string $column, mixed $value, Distance $distance): void
    {
        switch ($distance) {
            case Distance::L2:
                $op = '<->';
                break;
            case Distance::InnerProduct:
                $op = '<#>';
                break;
            case Distance::Cosine:
                $op = '<=>';
                break;
            case Distance::L1:
                $op = '<+>';
                break;
            case Distance::Hamming:
                $op = '<~>';
                break;
            case Distance::Jaccard:
                $op = '<%>';
                break;
            default:
                throw new \InvalidArgumentException('Invalid distance');
        }
        $wrapped = $query->getGrammar()->wrap($column);
        $order = "$wrapped $op ?";
        $neighborDistance = $distance == Distance::InnerProduct ? "($order) * -1" : $order;
        $vector = is_array($value) ? new Vector($value) : $value;

        if (is_null($query->getQuery()->columns)) {
            $query->select();
        }

        if (is_null($value)) {
            $query->whereRaw('false');
        }

        $query->selectRaw("$neighborDistance AS neighbor_distance", [$vector])
            ->withCasts(['neighbor_distance' => 'double'])
            ->whereNotNull($column)
            ->orderByRaw($order, [$vector]);
    }

    public function nearestNeighbors(string $column, Distance $distance): Builder
    {
        $id = $this->getKey();
        if ($this->exists && is_null($id)) {
            throw new MissingAttributeException($this, $this->getKeyName());
        }
        if (!array_key_exists($column, $this->attributes)) {
            throw new MissingAttributeException($this, $column);
        }
        $value = $this->getAttributeValue($column);
        return static::whereKeyNot($id)->nearestNeighbors($column, $value, $distance);
    }
}
