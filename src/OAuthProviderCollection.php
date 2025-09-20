<?php

namespace App;

use League\OAuth2\Client\Provider\AbstractProvider;
use League\OAuth2\Client\Provider\Exception\IdentityProviderException;

final class OAuthProviderCollection
{
    private array $oauthProviders;

    public function __construct(iterable $oauthProviders)
    {
        $this->oauthProviders = iterator_to_array($oauthProviders);
    }

    public function getByName(string $name): AbstractProvider
    {
        if (!array_key_exists($name, $this->oauthProviders)) {
            throw new IdentityProviderException(sprintf('There is no OAuth provider found for name "%s"', $name));
        }

        return $this->oauthProviders[$name];
    }

    public function getAll(): array
    {
        return $this->oauthProviders;
    }
}
