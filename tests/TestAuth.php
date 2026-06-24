<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\AuthRepository;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\Call;
use PHPUnit\Framework\MockObject\MockObject as MockObjectAlias;
use PHPUnit\Framework\MockObject\MockBuilder as MockBuilderAlias;
use PHPUnit\Framework\MockObject\MockObject as MockObjectAlias2;
use PHPUnit\Framework\MockObject\MockBuilder as MockBuilderAlias2;

class TestAuth extends TestCase
{
    private $authService;
    private $authRepository;
    private $user;

    protected function setUp(): void
    {
        $this->authRepository = $this->createMock(AuthRepository::class);
        $this->authService = new AuthService($this->authRepository);
        $this->user = new User();
    }

    public function testLoginSuccess()
    {
        // Mock login method to return true
        $this->authRepository->expects($this->once())
            ->method('login')
            ->with($this->user)
            ->willReturn(true);

        // Call login method on auth service
        $result = $this->authService->login($this->user);

        // Assert result is true
        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        // Mock login method to return false
        $this->authRepository->expects($this->once())
            ->method('login')
            ->with($this->user)
            ->willReturn(false);

        // Call login method on auth service
        $result = $this->authService->login($this->user);

        // Assert result is false
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        // Mock register method to return true
        $this->authRepository->expects($this->once())
            ->method('register')
            ->with($this->user)
            ->willReturn(true);

        // Call register method on auth service
        $result = $this->authService->register($this->user);

        // Assert result is true
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        // Mock register method to return false
        $this->authRepository->expects($this->once())
            ->method('register')
            ->with($this->user)
            ->willReturn(false);

        // Call register method on auth service
        $result = $this->authService->register($this->user);

        // Assert result is false
        $this->assertFalse($result);
    }
}


This test file includes four test methods: `testLoginSuccess`, `testLoginFailure`, `testRegisterSuccess`, and `testRegisterFailure`. Each test method tests a different scenario for the `login` and `register` methods of the `AuthService` class. The `createMock` method is used to create mock objects for the `AuthRepository` class, and the `expects` method is used to specify the expected behavior of the mock objects. The `willReturn` method is used to specify the return value of the mock methods. The `assertTrue` and `assertFalse` methods are used to assert the expected behavior of the `AuthService` class.