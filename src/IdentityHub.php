<?php
declare(strict_types=1);

namespace BlackCat\Identity;

use BlackCat\Identity\Config\IdentityConfig;
use BlackCat\Identity\Profile\ProfileRepository;
use BlackCat\Identity\Consent\ConsentRepository;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

/**
 * IdentityHub exposes profiles(), consents(), devices() facades.
 * It centralizes DB access, encryption, messaging hooks and sync policies.
 */
final class IdentityHub
{
    private ProfileRepository $profiles;
    private ConsentRepository $consents;

    private function __construct(ProfileRepository $profiles, ConsentRepository $consents)
    {
        $this->profiles = $profiles;
        $this->consents = $consents;
    }

    public static function boot(IdentityConfig $config, ?LoggerInterface $logger = null): self
    {
        $logger ??= new NullLogger();
        $pdo = $config->pdoFactory()($config, $logger);
        $profiles = new ProfileRepository($pdo, $config, $logger);
        $consents = new ConsentRepository($pdo, $config, $logger);
        return new self($profiles, $consents);
    }

    public function profiles(): ProfileRepository
    {
        return $this->profiles;
    }

    public function consents(): ConsentRepository
    {
        return $this->consents;
    }
}
