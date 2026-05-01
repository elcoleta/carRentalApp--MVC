<?php

namespace App\Models;

class User
{
    public int $id;
    public string $name;
    public string $email;
    public string $role;

    public function __construct(int $id, string $name, string $email, string $role)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->role = $role;
    }
}