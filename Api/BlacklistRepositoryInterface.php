<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Api;

use MageMailer\Smtp\Api\Data\BlacklistInterface;

interface BlacklistRepositoryInterface
{
    public function save(BlacklistInterface $blacklist): BlacklistInterface;

    public function getById(int $id): BlacklistInterface;

    public function getByEmail(string $email): ?BlacklistInterface;

    public function isBlacklisted(string $email): bool;

    public function delete(BlacklistInterface $blacklist): void;

    public function deleteById(int $id): void;
}
