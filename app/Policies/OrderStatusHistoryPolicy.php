<?php

namespace App\Policies;

class OrderStatusHistoryPolicy extends ResourcePolicy
{
    protected string $resource = 'order_status_histories';
}
