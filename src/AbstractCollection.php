<?php

namespace Academe\AuthorizeNet;

/**
 *
 */


abstract class AbstractCollection extends AbstractModel implements
    \JsonSerializable,
    \Countable,
    \IteratorAggregate,
    \ArrayAccess
{
    protected $items = [];

    /**
     * @param mixed $item
     * @return bool
     */
    abstract protected function hasExpectedStrictType($item);

    /**
     * @param array $item
     */
    public function __construct(array $items = [])
    {
        parent::__construct();

        foreach ($items as $value) {
            $this->push($value);
        }
    }

    /**
     * @return int
     */
    public function count(): int
    {
        return count($this->items);
    }

    /**
     * @param mixed $item
     * @return void
     */
    public function push($item)
    {
        // TODO: here if we have an array, then we might want to
        // create an object of the appropriate type.

        $this->assertStrictType($item);

        $this->items[] = $item;
    }

    public function jsonSerialize(): mixed
    {
        $data = [];

        // Maybe filter for where hasAny() is true?
        foreach ($this as $item) {
            $data[] = $item;
        }

        return $data;
    }

    /**
     * @return bool
     */
    public function isEmpty()
    {
        return $this->count() == 0;
    }

    /**
     * @return \ArrayIterator
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->items);
    }

    /**
     * @param mixed $item
     * @throws \InvalidArgumentException
     * @return void
     */
    protected function assertStrictType($item)
    {
        if (! $this->hasExpectedStrictType($item)) {
            throw new \InvalidArgumentException('Item is not currect type or is empty.');
        }
    }

    public function first()
    {
        return reset($this->items);
    }

    //
    // ArrayAccess methods
    //

    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->items[] = $value;
        } else {
            $this->items[$offset] = $value;
        }
    }

    public function offsetExists($offset): bool
    {
        return isset($this->items[$offset]);
    }

    public function offsetUnset($offset): void
    {
        unset($this->items[$offset]);
    }

    public function offsetGet($offset): mixed
    {
        return isset($this->items[$offset]) ? $this->items[$offset] : null;
    }
}
