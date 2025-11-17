<?php
declare(strict_types=1);

namespace BlackCat\Identity\Config;

use Closure;
use Psr\Log\LoggerInterface;

final class IdentityConfig
{
    public function __construct(
        private readonly array $database = [],
        private readonly array $encryption = [],
        private readonly array $tenants = [],
        private readonly ?Closure $pdoFactory = null,
    ) {}

    public static function fromEnv(array $env = []): self
    {
        $env = $env ?: $_ENV + $_SERVER;
        $db = [
            'dsn' => $env['BLACKCAT_IDENTITY_DSN'] ?? null,
            'user' => $env['BLACKCAT_IDENTITY_USER'] ?? null,
            'pass' => $env['BLACKCAT_IDENTITY_PASS'] ?? null,
        ];
        $enc = json_decode($env['BLACKCAT_IDENTITY_CRYPTO'] ?? '[]', true) ?: [];
        $tenants = json_decode($env['BLACKCAT_IDENTITY_TENANTS'] ?? '[]', true) ?: [];
        return new self($db, $enc, $tenants);
    }

    public function database(): array
    {
        return $this->database;
    }

    public function encryption(): array
    {
        return $this->encryption;
    }

    public function tenants(): array
    {
        return $this->tenants;
    }

    public function pdoFactory(): Closure
    {
        if ($this->pdoFactory) {
            return $this->pdoFactory;
        }
        return function (IdentityConfig $config, ?LoggerInterface $logger = null): \PDO {
            $db = $config->database();
            $pdo = new \PDO(
                (string)($db['dsn'] ?? ''),
                $db['user'] ?? null,
                $db['pass'] ?? null,
                [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
            );
            return $pdo;
        };
    }
}
