<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Api;

use MageMailer\Smtp\Api\Data\QueueInterface;

interface QueueRepositoryInterface
{
    public function save(QueueInterface $queue): QueueInterface;

    public function getById(int $id): QueueInterface;

    public function delete(QueueInterface $queue): void;

    public function deleteById(int $id): void;
}
