<?php

namespace Model;

use Illuminate\Database\Eloquent\Model;
use Src\Auth\IdentityInterface;

class User extends Model implements IdentityInterface
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'login',
        'password',
    ];

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            $user->password = password_hash($user->password, PASSWORD_DEFAULT);
        });
    }

    public function findIdentity(int $id): ?self
    {
        return self::find($id);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function attemptIdentity(array $credentials): ?self
    {
        $user = self::where('login', $credentials['login'] ?? '')->first();

        if ($user && password_verify($credentials['password'] ?? '', $user->password)) {
            return $user;
        }

        return null;
    }
}