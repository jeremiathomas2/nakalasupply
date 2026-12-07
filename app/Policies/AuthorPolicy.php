<?php

namespace App\Policies;

class AuthorPolicy extends ResourcePolicy
{
    protected string $resource = 'authors';
}
