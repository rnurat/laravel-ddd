<?php

namespace App\Auth\Infrastructure;

use App\Auth\Domain\Entities\User;
use App\Auth\Domain\UserRepository;
use App\Shared\Domain\VO\EmailVO;
use App\Shared\Domain\VO\StringVO;
use App\Shared\Domain\VO\UUID;
use App\Shared\Infrastructure\Models\EloquentUser;

class EloquentUserRepository implements UserRepository
{
    public function findByEmail(EmailVO $email): ?User
    {
        /** @var EloquentUser $user */
        $user = EloquentUser::query()->firstWhere('email', $email->value());

        return $user ? $this->toDomainUser($user) : null;
    }

    public function existsByEmail(EmailVO $email): bool
    {
        return EloquentUser::query()->where('email', $email->value())->exists();
    }

    public function save(User $user): bool
    {
        $eloquent = new EloquentUser();

        $eloquent->id = $user->id;
        $eloquent->name = $user->name;
        $eloquent->email = $user->email;
        $eloquent->password = $user->password;

        return $eloquent->save();
    }

    private function toDomainUser(EloquentUser $user): User
    {
        return new User(
            new UUID($user->id),
            new StringVO($user->name),
            new EmailVO($user->email),
            password: null
        );
    }
}
