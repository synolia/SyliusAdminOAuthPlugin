<?php

declare(strict_types=1);

namespace Tests\Synolia\SyliusAdminOauthPlugin\TestApplication\Security;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestMatcher\PathRequestMatcher;
use Symfony\Component\Security\Core\Authorization\Voter\AuthenticatedVoter;
use Symfony\Component\Security\Http\AccessMap;
use Symfony\Component\Security\Http\AccessMapInterface;

/**
 * Equivalent of the access_control rules that the README asks to put on top of the others.
 */
final class OauthAccessMap implements AccessMapInterface
{
    private readonly AccessMap $oauthAccessMap;

    public function __construct(
        private readonly AccessMapInterface $decorated,
        string $adminRegex,
    ) {
        $this->oauthAccessMap = new AccessMap();
        foreach (['google', 'microsoft'] as $provider) {
            $this->oauthAccessMap->add(
                new PathRequestMatcher($adminRegex . '/connect/' . $provider),
                [AuthenticatedVoter::PUBLIC_ACCESS],
                'https',
            );
        }
    }

    public function getPatterns(Request $request): array
    {
        $patterns = $this->oauthAccessMap->getPatterns($request);
        if (null !== $patterns[0]) {
            return $patterns;
        }

        return $this->decorated->getPatterns($request);
    }
}
