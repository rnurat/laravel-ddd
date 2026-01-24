<?php

namespace App\Auth\Infrastructure;

use App\Auth\Domain\Authenticator;
use App\Auth\Domain\Entities\User;
use App\Shared\Domain\VO\EmailVO;
use App\Shared\Domain\VO\PasswordVO;
use App\Shared\Domain\VO\StringVO;
use App\Shared\Domain\VO\UUID;
use App\Shared\Infrastructure\Models\EloquentUser;
use Illuminate\Support\Facades\Auth;

class LaravelAuthenticator implements Authenticator
{
    public function attempt(EmailVO $email, PasswordVO $password): ?User
    {
        $successfulAttempt = Auth::attempt([
            'email' => $email->value(),
            'password' => $password->value(),
        ]);

        if (!$successfulAttempt) {
            return null;
        }

        /** @var EloquentUser $user */
        $user = Auth::user();

        return new User(
            new UUID($user->id),
            new StringVO($user->name),
            new EmailVO($user->email),
            new PasswordVO(),
        );
    }
}
