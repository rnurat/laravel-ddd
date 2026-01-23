<?php

namespace App\Auth\Application\UseCases\SignUp;

use App\Auth\Domain\Entities\User;
use App\Auth\Domain\TokenIssuer;
use App\Auth\Domain\UserRepository;
use App\Shared\Domain\Exceptions\DomainException;
use App\Shared\Domain\VO\EmailVO;
use App\Shared\Domain\VO\PasswordVO;
use App\Shared\Domain\VO\StringVO;
use App\Shared\Domain\VO\UUID;
use Random\RandomException;

readonly class SignUpHandler
{
    public function __construct(
        private UserRepository $userRepository,
        private TokenIssuer    $tokenGenerator,
    )
    {
    }

    /**
     * @throws DomainException
     * @throws RandomException
     */
    public function execute(SignUpInput $input): SignUpOutput
    {
        $user = new User(
            UUID::generate(),
            new StringVO($input->name),
            new EmailVO($input->email),
            new PasswordVO($input->password)
        );

        if ($this->userRepository->findByEmail($user->email)) {
            throw new DomainException('Email должен быть уникальным');
        }

        $this->userRepository->save($user);

        $token = $this->tokenGenerator->issue($user);

        return new SignUpOutput(
            $token
        );
    }
}
