<?php

declare(strict_types=1);

namespace Synolia\SyliusAdminOauthPlugin\Factory;

use League\OAuth2\Client\Provider\GoogleUser;
use Sylius\Component\Core\Model\AdminUser;
use Sylius\Resource\Factory\FactoryInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Synolia\SyliusAdminOauthPlugin\Entity\User\CustomAdminUserTrait;
use TheNetworg\OAuth2\Client\Provider\AzureResourceOwner;

final readonly class AdminUserFactory
{
    /**
     * @param FactoryInterface<AdminUser> $adminUserFactory
     */
    public function __construct(
        #[Autowire(service: 'sylius.factory.admin_user')]
        private FactoryInterface $adminUserFactory,
    ) {
    }

    public function createByGoogleAccount(GoogleUser $googleUser, string $locale): AdminUser
    {
        $user = $this->createUser();
        $user->setEmail($googleUser->getEmail());
        $user->setEmailCanonical($googleUser->getEmail());
        $user->setUsername(self::setUsername($googleUser->getFirstName(), $googleUser->getLastName()));
        $user->setFirstName($googleUser->getFirstName());
        $user->setLastName($googleUser->getLastName());
        $user->setHostedDomain($googleUser->getHostedDomain());
        $user->setEnabled(true);
        $user->setLocaleCode($locale);
        /** @var string|null $googleId */
        $googleId = $googleUser->getId();
        $user->setGoogleId($googleId);

        return $user;
    }

    public function createByMicrosoftAccount(AzureResourceOwner $microsoftUser, string $locale): AdminUser
    {
        $user = $this->createUser();
        $user->setEmail($microsoftUser->getUpn());
        $user->setEmailCanonical($microsoftUser->getUpn());
        $user->setUsername(self::setUsername($microsoftUser->getFirstName(), $microsoftUser->getLastName()));
        $user->setFirstName($microsoftUser->getFirstname());
        $user->setLastName($microsoftUser->getLastname());
        $user->setLocaleCode($locale);
        $user->setEnabled(true);
        /** @var string|null $microsoftId */
        $microsoftId = $microsoftUser->getId();
        $user->setMicrosoftId($microsoftId);

        return $user;
    }

    public static function setUsername(string $firstname, string $lastname): string
    {
        return $firstname . '_' . $lastname . '_' . random_int(1, 100);
    }

    /**
     * Creates an instance of the admin user model configured in the application (sylius_user.resources.admin.user),
     * which must use CustomAdminUserTrait to store the OAuth identifiers.
     */
    private function createUser(): AdminUser
    {
        $user = $this->adminUserFactory->createNew();

        if (!method_exists($user, 'setGoogleId') || !method_exists($user, 'setMicrosoftId') || !method_exists($user, 'setHostedDomain')) {
            throw new \LogicException(\sprintf(
                'The admin user model "%s" must use the "%s" trait (see the plugin installation steps).',
                $user::class,
                CustomAdminUserTrait::class,
            ));
        }

        return $user;
    }
}
