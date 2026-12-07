<?php

namespace App\Policies;

class OrderItemPolicy extends ResourcePolicy
{
    protected string $resource = 'order_items';
}
