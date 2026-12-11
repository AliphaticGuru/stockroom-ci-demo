<?php

declare(strict_types=1);

namespace Stockroom;

use InvalidArgumentException;
use RuntimeException;

class InventoryItem
{
    public function __construct(
        private string $name,
        private int $quantity = 0
    ) {
        if ($name === '' || $quantity < 0) {
            throw new InvalidArgumentException('Invalid inventory item.');
        }
    }

    public function addStock(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Quantity must be positive.');
        }

        $this->quantity += $quantity;
    }

    public function removeStock(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Quantity must be positive.');
        }

        if ($quantity > $this->quantity) {
            throw new RuntimeException('Insufficient stock.');
        }

        $this->quantity -= $quantity;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getName(): string
    {
        return $this->name;
    }
}
