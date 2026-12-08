<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Api;

use MageMailer\Smtp\Api\Data\LogInterface;

interface LogRepositoryInterface
{
    public function save(LogInterface $log): LogInterface;

    public function getById(int $id): LogInterface;

    public function delete(LogInterface $log): void;

    public function deleteById(int $id): void;
}
