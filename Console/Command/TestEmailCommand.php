<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Console\Command;

use MageMailer\Smtp\Helper\Config;
use MageMailer\Smtp\Model\Transport\Smtp as SmtpTransport;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Mime\Email;

class TestEmailCommand extends Command
{
    public function __construct(
        private readonly Config $config,
        private readonly SmtpTransport $smtpTransport
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName('magemailer:test')
            ->setDescription('Send a test email via MageMailer SMTP configuration.')
            ->addArgument('recipient', InputArgument::REQUIRED, 'Recipient email address');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $recipient = $input->getArgument('recipient');

        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            $output->writeln('<error>Invalid email address.</error>');
            return Command::FAILURE;
        }

        if (!$this->config->isSmtpEnabled()) {
            $output->writeln('<comment>SMTP is not enabled. Enable it under Stores → Configuration → MageMailer → SMTP Settings.</comment>');
            return Command::FAILURE;
        }

        try {
            $fromEmail = $this->config->getFromEmail() ?: $this->config->getSmtpUsername() ?: 'magemailer@example.com';
            $fromName  = $this->config->getFromName() ?: 'MageMailer';

            $email = (new Email())
                ->from(sprintf('%s <%s>', $fromName, $fromEmail))
                ->to($recipient)
                ->subject('MageMailer — SMTP Test Email')
                ->html('<h2>MageMailer Test Email</h2><p>SMTP is configured correctly. This message was sent from your Magento 2 store via MageMailer.</p>')
                ->text("MageMailer Test Email\nSMTP is configured correctly.");

            $this->smtpTransport->send($email);

            $output->writeln(sprintf(
                '<info>Test email sent successfully to %s via %s.</info>',
                $recipient,
                $this->config->getSmtpHost()
            ));
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $output->writeln('<error>Send failed: ' . $e->getMessage() . '</error>');
            return Command::FAILURE;
        }
    }
}
