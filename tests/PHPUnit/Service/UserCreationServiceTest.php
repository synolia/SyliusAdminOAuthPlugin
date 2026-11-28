<?php

declare(strict_types=1);

namespace Tests\Synolia\SyliusAdminOauthPlugin\PHPUnit\Service;

use Doctrine\ORM\EntityManagerInterface;
use League\OAuth2\Client\Provider\GoogleUser;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Synolia\SyliusAdminOauthPlugin\Service\UserCreationService;
use Tests\Synolia\SyliusAdminOauthPlugin\TestApplication\Entity\User\AdminUser;
use TheNetworg\OAuth2\Client\Provider\Azure;
use TheNetworg\OAuth2\Client\Provider\AzureResourceOwner;
use TheNetworg\OAuth2\Client\Token\AccessToken;

/**
 * @internal
 */
final class UserCreationServiceTest extends KernelTestCase
{
    private UserCreationService $userCreationService;

    private EntityManagerInterface $entityManager;

    /** @var list<AdminUser> */
    private array $createdUsers = [];

    protected function setUp(): void
    {
        self::bootKernel();

        $this->userCreationService = self::getContainer()->get(UserCreationService::class);
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
    }

    protected function tearDown(): void
    {
        foreach ($this->createdUsers as $user) {
            $this->entityManager->remove($this->entityManager->getReference(AdminUser::class, $user->getId()));
        }
        $this->entityManager->flush();

        parent::tearDown();
    }

    public function testRegistersAnUnknownGoogleUserWithTheApplicationAdminUserModel(): void
    {
        $googleId = uniqid('google-', true);
        $email = $googleId . '@example.com';

        $user = $this->userCreationService->create(new GoogleUser([
            'sub' => $googleId,
            'name' => 'Jane Doe',
            'given_name' => 'Jane',
            'family_name' => 'Doe',
            'email' => $email,
            'hd' => 'example.com',
        ]));

        self::assertInstanceOf(AdminUser::class, $user);
        $this->createdUsers[] = $user;
        self::assertNotNull($user->getId());
        self::assertSame($email, $user->getEmail());
        self::assertSame($googleId, $user->getGoogleId());
        self::assertSame('example.com', $user->getHostedDomain());
        self::assertTrue($user->isEnabled());
    }

    public function testRegistersAnUnknownMicrosoftUserWithTheApplicationAdminUserModel(): void
    {
        $microsoftId = uniqid('microsoft-', true);
        $email = $microsoftId . '@example.com';

        $user = $this->userCreationService->create(new AzureResourceOwner([
            'oid' => $microsoftId,
            'upn' => $email,
            'given_name' => 'John',
            'family_name' => 'Doe',
        ], new AccessToken(['access_token' => 'token'], new Azure())));

        self::assertInstanceOf(AdminUser::class, $user);
        $this->createdUsers[] = $user;
        self::assertNotNull($user->getId());
        self::assertSame($email, $user->getEmail());
        self::assertSame($microsoftId, $user->getMicrosoftId());
        self::assertTrue($user->isEnabled());
    }

    public function testReturnsTheExistingUserOnNextGoogleLogin(): void
    {
        $googleId = uniqid('google-', true);
        $googleUser = new GoogleUser([
            'sub' => $googleId,
            'name' => 'Jane Doe',
            'given_name' => 'Jane',
            'family_name' => 'Doe',
            'email' => $googleId . '@example.com',
            'hd' => 'example.com',
        ]);

        $firstLogin = $this->userCreationService->create($googleUser);
        self::assertInstanceOf(AdminUser::class, $firstLogin);
        $this->createdUsers[] = $firstLogin;

        $this->entityManager->clear();
        $nextLogin = $this->userCreationService->create($googleUser);

        self::assertSame($firstLogin->getId(), $nextLogin->getId());
    }
}
