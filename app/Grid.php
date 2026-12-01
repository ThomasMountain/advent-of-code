<?php

namespace App;

class Grid implements \ArrayAccess, \IteratorAggregate, \Countable
{
    private array $grid;   // 2D array of characters
    private int $width;
    private int $height;

    public function __construct(array $grid)
    {
        // Determine max width
        $maxWidth = 0;
        foreach ($grid as $row) {
            $maxWidth = max($maxWidth, is_array($row) ? count($row) : strlen((string)$row));
        }

        // Normalize rows to arrays and pad to max width with spaces
        $normalized = [];
        foreach ($grid as $row) {
            if (is_string($row)) {
                $row = str_split($row);
            }
            $row = array_values($row);
            if (count($row) < $maxWidth) {
                $row = array_pad($row, $maxWidth, ' ');
            }
            $normalized[] = $row;
        }

        $this->grid = $normalized;
        $this->height = count($this->grid);
        $this->width  = $this->height > 0 ? count($this->grid[0]) : 0;
    }

    public static function fromInput(string $input): self
    {
        $lines = array_filter(
            array_map(fn($line) => str_replace("\r", '', $line), explode("\n", $input)),
            fn($line) => $line !== ""
        );

        $grid = array_map(fn($line) => str_split($line), $lines);

        return new self($grid);
    }

    public function getWidth(): int { return $this->width; }
    public function getHeight(): int { return $this->height; }

    public function getRow(int $y): array
    {
        return $this->grid[$y] ?? [];
    }

    public function getColumn(int $x): array
    {
        return array_column($this->grid, $x);
    }

    public function getCell(int $x, int $y)
    {
        return $this->grid[$y][$x] ?? null;
    }

    public function flipHorizontal(): self
    {
        $new = array_map(fn($row) => array_reverse($row), $this->grid);
        return new self($new);
    }

    public function flipVertical(): self
    {
        $new = array_reverse($this->grid);
        return new self($new);
    }

    public function rotateCW(): self
    {
        $rotated = [];
        for ($x = 0; $x < $this->width; $x++) {
            $rotated[] = array_reverse(array_column($this->grid, $x));
        }
        return new self($rotated);
    }

    public function toString(): string
    {
        return implode("\n", array_map(fn($row) => implode('', $row), $this->grid));
    }

    public function inBounds(int $x, int $y): bool
    {
        return $x >= 0 && $x < $this->width &&
            $y >= 0 && $y < $this->height;
    }

    // ArrayAccess
    public function offsetExists(mixed $offset): bool { return isset($this->grid[$offset]); }
    public function offsetGet(mixed $offset): mixed { return $this->grid[$offset] ?? null; }
    public function offsetSet(mixed $offset, mixed $value): void { $this->grid[$offset] = $value; }
    public function offsetUnset(mixed $offset): void { unset($this->grid[$offset]); }

    // IteratorAggregate
    public function getIterator(): \Traversable { return new \ArrayIterator($this->grid); }

    // Countable
    public function count(): int { return $this->height; }
}
