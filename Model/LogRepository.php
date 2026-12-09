<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model;

use MageMailer\Smtp\Api\Data\LogInterface;
use MageMailer\Smtp\Api\LogRepositoryInterface;
use MageMailer\Smtp\Model\ResourceModel\Log as LogResource;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class LogRepository implements LogRepositoryInterface
{
    public function __construct(
        private readonly LogFactory $logFactory,
        private readonly LogResource $resource
    ) {}

    public function save(LogInterface $log): LogInterface
    {
        try {
            $this->resource->save($log);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__('Could not save email log: %1', $e->getMessage()));
        }
        return $log;
    }

    public function getById(int $id): LogInterface
    {
        $log = $this->logFactory->create();
        $this->resource->load($log, $id);
        if (!$log->getLogId()) {
            throw new NoSuchEntityException(__('Email log with ID "%1" does not exist.', $id));
        }
        return $log;
    }

    public function delete(LogInterface $log): void
    {
        try {
            $this->resource->delete($log);
        } catch (\Exception $e) {
            throw new CouldNotDeleteException(__('Could not delete email log: %1', $e->getMessage()));
        }
    }

    public function deleteById(int $id): void
    {
        $this->delete($this->getById($id));
    }
}
