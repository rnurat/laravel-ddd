<?php

namespace App\Auth\Application\UseCases\SignUp;

use App\Auth\Application\Events\UserSignedUp;
use App\Auth\Domain\Contracts\TokenIssuer;
use App\Auth\Domain\Contracts\UserRepository;
use App\Auth\Domain\Entities\User;
use App\Auth\Domain\VO\NameVO;
use App\Shared\Domain\Contracts\EventBus;
use App\Shared\Domain\Contracts\HasherInterface;
use App\Shared\Domain\Exceptions\DomainException;
use App\Shared\Domain\VO\EmailVO;
use App\Shared\Domain\VO\PasswordVO;
use App\Shared\Domain\VO\UUID;
use Random\RandomException;

readonly class SignUpHandler
{
    public function __construct(
        private UserRepository $userRepository,
        private TokenIssuer $tokenGenerator,
        private HasherInterface $hasher,
        private EventBus $eventBus,
    ) {}

    /**
     * @throws DomainException
     * @throws RandomException
     */
    public function execute(SignUpInput $input): SignUpOutput
    {
        $user = new User(
            UUID::generate(),
            new NameVO($input->name),
            new EmailVO($input->email),
            new PasswordVO(
                $this->hasher->hash(
                    $input->password,
                ),
            ),
        );

        if ($this->userRepository->existsByEmail($user->email)) {
            throw new DomainException('Email должен быть уникальным');
        }

        $this->userRepository->save($user);

        $token = $this->tokenGenerator->issue($user);

        $this->eventBus->publish(
            new UserSignedUp(
                email: $user->email,
            ),
        );

        return new SignUpOutput(
            $token,
        );
    }
}
