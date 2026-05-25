<?php

declare(strict_types=1);

namespace App\Cart;

use App\Entity\Cart;
use App\Entity\CartItem;


final class ApiCartStrategy implements CartStrategyInterface
{
    public function getCart(string $identifier): Cart
    {
        throw new \LogicException('ApiCart strategy pas encore implemnté');
        
    }

    public function add(CartItem $item, Cart $cart): Cart
    {
        throw new \LogicException('ApiCart strategy pas encore implemnté');

    }

    public function remove(CartItem $item, Cart $cart): Cart
    {
        throw new \LogicException('ApiCart strategy pas encore implemnté');

    }

    public function clearCart(string $identifier): void
    {
        throw new \LogicException('ApiCart strategy pas encore implemnté');

    }

}
