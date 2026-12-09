<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Controller\Adminhtml\Ajax;

use MageMailer\Smtp\Helper\Config;
use MageMailer\Smtp\Model\Transport\Smtp as SmtpTransport;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Store\Model\StoreManagerInterface;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport as SymfonyTransport;
use Symfony\Component\Mime\Email;

class TestSmtp extends Action
{
    public const ADMIN_RESOURCE = 'MageMailer_Smtp::config';

    public function __construct(
        Context $context,
        private readonly JsonFactory $jsonFactory,
        private readonly Config $config,
        private readonly StoreManagerInterface $storeManager,
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $result = $this->jsonFactory->create();

        if (!$this->getRequest()->isAjax()) {
            return $result->setData(['success' => false, 'message' => 'Invalid request.']);
        }

        $to = trim((string)$this->getRequest()->getParam('to'));
        if (!$to || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return $result->setData(['success' => false, 'message' => 'Please provide a valid recipient email.']);
        }

        try {
            $req     = $this->getRequest();
            $storeId = (int)$this->storeManager->getStore()->getId();

            // Prefer live form values (unsaved) over saved config
            $host = trim((string)($req->getParam('host') ?: $this->config->getSmtpHost($storeId)));
            $port = (int)($req->getParam('port') ?: $this->config->getSmtpPort($storeId));
            $ssl  = trim((string)($req->getParam('ssl')  ?: $this->config->getSmtpSsl($storeId)));
            $user = trim((string)($req->getParam('username') ?: $this->config->getSmtpUsername($storeId)));
            $pass = trim((string)($req->getParam('password') ?: $this->config->getSmtpPassword($storeId)));
            $fromName  = trim((string)($req->getParam('from_name')  ?: $this->config->getFromName($storeId)))  ?: 'MageMailer';
            $fromEmail = trim((string)($req->getParam('from_email') ?: $this->config->getFromEmail($storeId))) ?: $user ?: 'magemailer@example.com';

            if (!$host) {
                return $result->setData(['success' => false, 'message' => 'SMTP host is required.']);
            }
            if (!$port) {
                return $result->setData(['success' => false, 'message' => 'SMTP port is required.']);
            }

            $scheme = ($ssl === 'ssl') ? 'smtps' : 'smtp';

            if ($user && $pass) {
                $dsn = sprintf('%s://%s:%s@%s:%s', $scheme, rawurlencode($user), rawurlencode($pass), $host, $port);
            } else {
                $dsn = sprintf('%s://%s:%s', $scheme, $host, $port);
            }

            $email = (new Email())
                ->from(sprintf('%s <%s>', $fromName, $fromEmail))
                ->to($to)
                ->subject('MageMailer SMTP Test — ' . date('Y-m-d H:i:s'))
                ->html(
                    '<p>This is a test email from <strong>MageMailer SMTP</strong>.</p>'
                    . '<p>If you received this, your SMTP settings are configured correctly.</p>'
                    . '<p><small>Host: ' . htmlspecialchars($host) . ':' . htmlspecialchars((string)$port) . ' (' . htmlspecialchars($ssl ?: 'none') . ')</small></p>'
                )
                ->text(
                    "This is a test email from MageMailer SMTP.\n"
                    . "If you received this, your SMTP settings are configured correctly.\n"
                    . "Host: {$host}:{$port} ({$ssl})"
                );

            $mailer = new Mailer(SymfonyTransport::fromDsn($dsn));
            $mailer->send($email);

            return $result->setData(['success' => true]);
        } catch (\Exception $e) {
            return $result->setData(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
