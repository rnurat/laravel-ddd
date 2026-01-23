<?php

namespace App\Auth\Presentation\Http\SignIn;

use App\Auth\Application\UseCases\SignIn\SignInHandler;
use App\Auth\Application\UseCases\SignIn\SignInInput;
use App\Shared\Domain\Exceptions\DomainException;

class SignInController
{
    /**
     * @throws DomainException
     */
    public function __invoke(SignInRequest $request, SignInHandler $handler)
    {
        $input = new SignInInput(
            email: $request->get('email'),
            password: $request->get('password'),
        );

        $output = $handler->execute($input);

        return SignInResponse::make($output);
    }
}
