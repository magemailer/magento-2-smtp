<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Console\Command;

use MageMailer\Smtp\Helper\Config;
use MageMailer\Smtp\Model\Transport\Smtp as SmtpTransport;
use Laminas\Mail\Message;
use Laminas\Mime\Message as MimeMessage;
use Laminas\Mime\Part as MimePart;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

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
            $output->writeln('<comment>SMTP is not enabled. Enable it in Stores > Configuration > MageMailer > SMTP Settings.</comment>');
            return Command::FAILURE;
        }

        try {
            $html = new MimePart('<h2>MageMailer Test Email</h2><p>SMTP is configured correctly. This message was sent from your Magento 2 store via MageMailer.</p>');
            $html->setType('text/html');
            $html->setCharset('UTF-8');

            $body = new MimeMessage();
            $body->addPart($html);

            $message = new Message();
            $message->setSubject('MageMailer — SMTP Test Email');
            $message->addTo($recipient);
            $message->setFrom($this->config->getFromEmail() ?: $this->config->getSmtpUsername(), $this->config->getFromName() ?: 'MageMailer');
            $message->setBody($body);
            $message->setEncoding('UTF-8');

            $this->smtpTransport->send($message);
            $output->writeln(sprintf('<info>Test email sent successfully to %s via %s.</info>', $recipient, $this->config->getSmtpHost()));
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $output->writeln('<error>Send failed: ' . $e->getMessage() . '</error>');
            return Command::FAILURE;
        }
    }
}
