<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model;

use MageMailer\Smtp\Api\Data\QueueInterface;
use MageMailer\Smtp\Api\QueueRepositoryInterface;
use MageMailer\Smtp\Model\ResourceModel\Queue as QueueResource;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class QueueRepository implements QueueRepositoryInterface
{
    public function __construct(
        private readonly QueueFactory  $queueFactory,
        private readonly QueueResource $resource
    ) {}

    public function save(QueueInterface $queue): QueueInterface
    {
        try {
            $this->resource->save($queue);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__('Could not save queue entry: %1', $e->getMessage()));
        }
        return $queue;
    }

    public function getById(int $id): QueueInterface
    {
        $model = $this->queueFactory->create();
        $this->resource->load($model, $id);
        if (!$model->getQueueId()) {
            throw new NoSuchEntityException(__('Queue entry with ID "%1" does not exist.', $id));
        }
        return $model;
    }

    public function delete(QueueInterface $queue): void
    {
        $this->resource->delete($queue);
    }

    public function deleteById(int $id): void
    {
        $this->delete($this->getById($id));
    }
}
