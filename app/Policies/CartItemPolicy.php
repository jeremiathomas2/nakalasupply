<?php

namespace App\Policies;

class CartItemPolicy extends ResourcePolicy
{
    protected string $resource = 'cart_items';
}
