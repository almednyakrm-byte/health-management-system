<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\LoginService;
use App\Auth\RegisterService;
use App\Auth\UserRepository;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class TestAuth extends TestCase
{
    private $authService;
    private $userRepositoryMock;
    private $loginServiceMock;
    private $registerServiceMock;
    private $sessionMock;

    protected function setUp(): void
    {
        $this->userRepositoryMock = $this->createMock(UserRepository::class);
        $this->loginServiceMock = $this->createMock(LoginService::class);
        $this->registerServiceMock = $this->createMock(RegisterService::class);
        $this->sessionMock = $this->createMock(SessionInterface::class);

        $this->authService = new AuthService(
            $this->userRepositoryMock,
            $this->loginServiceMock,
            $this->registerServiceMock,
            $this->sessionMock
        );
    }

    public function testLoginSuccess()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(['username' => $username, 'password' => $password]);

        $this->loginServiceMock->expects($this->once())
            ->method('login')
            ->with(['username' => $username, 'password' => $password])
            ->willReturn(true);

        $this->sessionMock->expects($this->once())
            ->method('set')
            ->with('username', $username);

        $this->assertTrue($this->authService->login($username, $password));
    }

    public function testLoginFailure()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->loginServiceMock->expects($this->never())
            ->method('login');

        $this->sessionMock->expects($this->never())
            ->method('set');

        $this->assertFalse($this->authService->login($username, $password));
    }

    public function testRegisterSuccess()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->registerServiceMock->expects($this->once())
            ->method('register')
            ->with(['username' => $username, 'password' => $password])
            ->willReturn(true);

        $this->assertTrue($this->authService->register($username, $password));
    }

    public function testRegisterFailure()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(['username' => $username]);

        $this->registerServiceMock->expects($this->never())
            ->method('register');

        $this->assertFalse($this->authService->register($username, $password));
    }
}


This test file covers the following scenarios:

1. Successful login with correct credentials.
2. Failed login with incorrect credentials.
3. Successful registration with new credentials.
4. Failed registration with existing username.

Each test method uses PHPUnit's mocking capabilities to isolate the dependencies of the `AuthService` class and focus on the behavior of the class itself. The assertions used are `assertTrue` and `assertFalse` to verify the expected outcomes.