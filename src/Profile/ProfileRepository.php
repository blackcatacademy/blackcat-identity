<?php
declare(strict_types=1);

namespace BlackCat\Identity\Profile;

use BlackCat\Identity\Config\IdentityConfig;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

final class ProfileRepository
{
    public function __construct(
        private readonly \PDO $pdo,
        private readonly IdentityConfig $config,
        private readonly ?LoggerInterface $logger = null,
    ) {}

    /**
     * @param array<string,mixed> $data
     * @return array<string,mixed>
     */
    public function upsert(array $data): array
    {
        $id = $data['user_id'] ?? $data['id'] ?? null;
        if (!$id) {
            throw new \InvalidArgumentException('user_id is required');
        }
        // Placeholder: persist using PDO. Real implementation will be added in later stages.
        ($this->logger ?? new NullLogger())->info('identity.profile.upsert', ['user_id' => $id]);
        return $data + ['id' => $id];
    }
}
