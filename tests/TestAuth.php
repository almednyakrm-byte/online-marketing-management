<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\AuthRepository;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class TestAuth extends TestCase
{
    private $authService;
    private $authRepository;
    private $session;

    protected function setUp(): void
    {
        $this->authRepository = $this->createMock(AuthRepository::class);
        $this->session = $this->createMock(SessionInterface::class);
        $this->authService = new AuthService($this->authRepository, $this->session);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, $password));

        $this->authRepository->expects($this->once())
            ->method('verifyPassword')
            ->with($username, $password)
            ->willReturn(true);

        $this->session->expects($this->once())
            ->method('set')
            ->with('_auth', true);

        $this->authService->login($username, $password);

        $this->assertTrue($this->session->has('_auth'));
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, $password));

        $this->authRepository->expects($this->once())
            ->method('verifyPassword')
            ->with($username, $password)
            ->willReturn(false);

        $this->authService->login($username, $password);

        $this->assertFalse($this->session->has('_auth'));
    }

    public function testRegisterSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->authRepository->expects($this->once())
            ->method('createUser')
            ->with($username, $password)
            ->willReturn(new User($username, $password));

        $this->authService->register($username, $password);

        $this->assertTrue($this->authRepository->hasUser($username));
    }

    public function testRegisterFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, $password));

        $this->authService->register($username, $password);

        $this->assertFalse($this->authRepository->hasUser($username));
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that a user can successfully log in with a valid username and password.
- `testLoginFailure`: Tests that a user cannot log in with an invalid username or password.
- `testRegisterSuccess`: Tests that a user can successfully register with a unique username and password.
- `testRegisterFailure`: Tests that a user cannot register with an existing username.

Note that this is a basic example and you may need to adjust the test cases to fit your specific use case. Additionally, you will need to implement the `AuthRepository` and `AuthService` classes to make these tests work.