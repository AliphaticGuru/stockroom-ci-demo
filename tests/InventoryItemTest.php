<?php

declare(strict_types=1);

namespace Stockroom\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Stockroom\InventoryItem;

class InventoryItemTest extends TestCase
{
    public function test_it_can_add_stock(): void
    {
        $item = new InventoryItem('Keyboard', 10);

        $item->addStock(5);

        $this->assertSame(15, $item->getQuantity());
    }

    public function test_it_can_remove_stock(): void
    {
        $item = new InventoryItem('Mouse', 10);

        $item->removeStock(3);

        $this->assertSame(7, $item->getQuantity());
    }

    public function test_it_rejects_insufficient_stock(): void
    {
        $item = new InventoryItem('Monitor', 2);

        $this->expectException(RuntimeException::class);

        $item->removeStock(5);
    }

    public function test_it_rejects_non_positive_quantities(): void
    {
        $item = new InventoryItem('Laptop', 5);

        $this->expectException(InvalidArgumentException::class);

        $item->addStock(0);
    }
}
