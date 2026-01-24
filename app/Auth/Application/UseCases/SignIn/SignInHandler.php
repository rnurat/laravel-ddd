<?php

namespace App\Auth\Application\UseCases\SignIn;

use App\Auth\Domain\Contracts\TokenIssuer;
use App\Auth\Domain\Contracts\UserRepository;
use App\Shared\Domain\Contracts\HasherInterface;
use App\Shared\Domain\Exceptions\DomainException;
use App\Shared\Domain\VO\EmailVO;

readonly class SignInHandler
{
    public function __construct(
        private UserRepository $userRepository,
        private TokenIssuer $tokenIssuer,
        private HasherInterface $hasher,
    ) {}

    /**
     * @throws DomainException
     */
    public function execute(SignInInput $input): SignInOutput
    {
        $email = new EmailVO($input->email);

        if (! $user = $this->userRepository->findByEmail($email)) {
            throw new DomainException('Неверный логин или пароль');
        }

        $this->hasher->verify($input->password, $user->password->value());

        $token = $this->tokenIssuer->issue($user);

        return new SignInOutput(
            token: $token,
        );
    }
}
