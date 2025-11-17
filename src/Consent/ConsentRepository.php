<?php
declare(strict_types=1);

namespace BlackCat\Identity\Consent;

use BlackCat\Identity\Config\IdentityConfig;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

final class ConsentRepository
{
    public function __construct(
        private readonly \PDO $pdo,
        private readonly IdentityConfig $config,
        private readonly ?LoggerInterface $logger = null,
    ) {}

    public function record(string $key, string $userId, bool $granted, string $source, array $meta = []): void
    {
        ($this->logger ?? new NullLogger())->info('identity.consent.record', [
            'key' => $key,
            'user_id' => $userId,
            'granted' => $granted,
            'source' => $source,
        ] + $meta);
        // TODO: persist event + emit messaging event (Stage 2 of roadmap).
    }
}
