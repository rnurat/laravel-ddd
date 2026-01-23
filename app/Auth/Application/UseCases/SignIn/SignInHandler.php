<?php

namespace App\Auth\Application\UseCases\SignIn;

use App\Auth\Domain\Authenticator;
use App\Auth\Domain\TokenIssuer;
use App\Auth\Domain\UserRepository;
use App\Shared\Domain\Exceptions\DomainException;
use App\Shared\Domain\VO\EmailVO;
use App\Shared\Domain\VO\PasswordVO;

readonly class SignInHandler
{
    public function __construct(
        private UserRepository $userRepository,
        private Authenticator  $authenticator,
        private TokenIssuer    $tokenIssuer,
    )
    {
    }

    /**
     * @throws DomainException
     */
    public function execute(SignInInput $input): SignInOutput
    {
        $email = new EmailVO($input->email);
        $password = new PasswordVO($input->password);

        if (!$this->userRepository->existsByEmail($email)) {
            throw new DomainException('Неверный логин или пароль');
        }

        $user = $this->authenticator->attempt($email, $password);

        if (!$user) {
            throw new DomainException('Неверный логин или пароль');
        }

        $token = $this->tokenIssuer->issue($user);

        return new SignInOutput(
            token: $token
        );
    }
}
