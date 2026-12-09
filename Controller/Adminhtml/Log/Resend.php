<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Controller\Adminhtml\Log;

use MageMailer\Smtp\Api\Data\LogInterface;
use MageMailer\Smtp\Api\LogRepositoryInterface;
use MageMailer\Smtp\Model\LogFactory;
use MageMailer\Smtp\Model\Transport\Smtp as SmtpTransport;
use Laminas\Mail\Message as LaminasMessage;
use Laminas\Mime\Message as MimeMessage;
use Laminas\Mime\Part as MimePart;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;

class Resend extends Action
{
    public const ADMIN_RESOURCE = 'MageMailer_Smtp::log';

    public function __construct(
        Context $context,
        private readonly LogRepositoryInterface $logRepository,
        private readonly LogFactory             $logFactory,
        private readonly SmtpTransport          $smtpTransport
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $id       = (int) $this->getRequest()->getParam('log_id');
        $redirect = $this->resultRedirectFactory->create()->setPath('*/*/index');

        try {
            $original = $this->logRepository->getById($id);
            $message  = $this->rebuildMessage($original);

            $this->smtpTransport->send($message);

            // Update original record
            $original->setStatus(LogInterface::STATUS_SENT)
                     ->setSentAt(date('Y-m-d H:i:s'))
                     ->setErrorMessage(null);
            $this->logRepository->save($original);

            // Create a new log entry for the resend (fix: Mageplaza does NOT do this)
            $resendLog = $this->logFactory->create();
            $resendLog->setSubject('[RESEND] ' . $original->getSubject())
                      ->setSender($original->getSender())
                      ->setRecipient($original->getRecipient())
                      ->setCc($original->getCc())
                      ->setBcc($original->getBcc())
                      ->setBodyHtml($original->getBodyHtml())
                      ->setBodyText($original->getBodyText())
                      ->setHeaders($original->getHeaders())
                      ->setMessageId($original->getMessageId())
                      ->setSmtpHost($original->getSmtpHost())
                      ->setStatus(LogInterface::STATUS_SENT)
                      ->setSentAt(date('Y-m-d H:i:s'))
                      ->setErrorMessage('Resent from log #' . $id);
            $this->logRepository->save($resendLog);

            $this->messageManager->addSuccessMessage(__('Email #%1 resent successfully and re-logged.', $id));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Could not resend email: %1', $e->getMessage()));
        }

        return $redirect;
    }

    private function rebuildMessage(LogInterface $log): LaminasMessage
    {
        $message = new LaminasMessage();
        $message->setSubject((string) $log->getSubject());

        foreach (explode(',', $log->getRecipient()) as $to) {
            $message->addTo(trim($to));
        }
        if ($log->getSender()) {
            $message->setFrom(trim($log->getSender()));
        }

        $mime = new MimeMessage();
        if ($log->getBodyHtml()) {
            $html = new MimePart($log->getBodyHtml());
            $html->setType('text/html')->setCharset('UTF-8');
            $mime->addPart($html);
        }
        if ($log->getBodyText()) {
            $text = new MimePart($log->getBodyText());
            $text->setType('text/plain')->setCharset('UTF-8');
            $mime->addPart($text);
        }

        $message->setBody($mime)->setEncoding('UTF-8');
        return $message;
    }
}
