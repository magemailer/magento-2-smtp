<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model;

use MageMailer\Smtp\Api\BlacklistRepositoryInterface;
use MageMailer\Smtp\Api\Data\BlacklistInterface;
use MageMailer\Smtp\Model\ResourceModel\Blacklist as BlacklistResource;
use MageMailer\Smtp\Model\ResourceModel\Blacklist\Collection;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class BlacklistRepository implements BlacklistRepositoryInterface
{
    public function __construct(
        private readonly BlacklistFactory  $blacklistFactory,
        private readonly BlacklistResource $resource
    ) {}

    public function save(BlacklistInterface $blacklist): BlacklistInterface
    {
        try {
            $this->resource->save($blacklist);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__('Could not save blacklist entry: %1', $e->getMessage()));
        }
        return $blacklist;
    }

    public function getById(int $id): BlacklistInterface
    {
        $model = $this->blacklistFactory->create();
        $this->resource->load($model, $id);
        if (!$model->getBlacklistId()) {
            throw new NoSuchEntityException(__('Blacklist entry with ID "%1" does not exist.', $id));
        }
        return $model;
    }

    public function getByEmail(string $email): ?BlacklistInterface
    {
        $model = $this->blacklistFactory->create();
        $this->resource->load($model, strtolower(trim($email)), 'email');
        return $model->getBlacklistId() ? $model : null;
    }

    public function isBlacklisted(string $email): bool
    {
        return $this->getByEmail($email) !== null;
    }

    public function delete(BlacklistInterface $blacklist): void
    {
        $this->resource->delete($blacklist);
    }

    public function deleteById(int $id): void
    {
        $this->delete($this->getById($id));
    }
}
