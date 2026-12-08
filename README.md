<p align="center">
  <img src=".github/assets/magemailer-logo.png" alt="MageMailer" width="480"/>
</p>

<p align="center">
  <a href="https://packagist.org/packages/magemailer/module-smtp"><img src="https://img.shields.io/packagist/v/magemailer/module-smtp.svg" alt="Packagist"></a>
  <a href="LICENSE.md"><img src="https://img.shields.io/badge/license-OSL--3.0-blue.svg" alt="License"></a>
  <a href="https://magento.com"><img src="https://img.shields.io/badge/Magento-2.4.7%2B-orange.svg" alt="Magento"></a>
  <a href="https://php.net"><img src="https://img.shields.io/badge/PHP-8.1%20%7C%208.2%20%7C%208.3-purple.svg" alt="PHP"></a>
</p>

<p align="center">
  Free, open-source SMTP &amp; email management extension for Magento 2
</p>

---

## What is MageMailer SMTP?

Magento 2 ships with a basic sendmail setup that simply hands emails off to the server's local mail agent. This works in development but fails in production — emails land in spam, bounce silently, or never leave the server at all. There is no log, no retry, and no way to know whether a customer actually received their order confirmation.

**MageMailer SMTP** replaces that default mechanism with a fully controlled SMTP pipeline. Every outgoing email — order confirmations, invoices, password resets, newsletters — is routed through your chosen SMTP provider, logged with full detail, and automatically retried if delivery fails. Everything is managed from the Magento admin panel with no code changes required.

---

## Why do you need it?

| Problem with default Magento email | How MageMailer solves it |
|---|---|
| Emails sent via server sendmail land in spam | Route through a trusted provider (Gmail, SendGrid, SES) with proper SPF/DKIM |
| No visibility — you can't tell if an email was delivered | Full email log with status, body, headers, and attachments |
| A failed email is silently lost | Automatic retry queue with exponential backoff |
| SMTP server goes down during peak traffic | Instant failover to a secondary SMTP server |
| App passwords blocked by Google / Microsoft | OAuth2 / XOAUTH2 modern authentication |
| Accidentally emailing real customers from staging | Developer mode with address whitelist |
| Support team needs to resend a lost order email | One-click resend from the email log |
| Spam complaints from unwanted contacts | Email blacklist to permanently block addresses |

---

## Who is it for?

- **Store owners** who want their transactional emails reliably delivered and visible
- **Developers** who need SMTP control, staging isolation, and log access during development
- **Agencies** managing multiple Magento stores who need a consistent, free email solution
- **DevOps / sysadmins** who want delivery analytics and failure alerting without a paid service

---

## Features

| | Feature | Details |
|---|---|---|
| 📨 | **SMTP Delivery** | Route all Magento email through any SMTP server with full authentication support |
| 🔄 | **SMTP Fallback** | Secondary server kicks in instantly if primary fails — no lost emails during outages |
| 🔐 | **OAuth2 / XOAUTH2** | Google Workspace & Microsoft 365 modern auth — works even when app passwords are disabled |
| 📋 | **Email Log** | Every outgoing email logged: subject, sender, recipient, CC, BCC, body, headers, status |
| 📎 | **Attachment Logging** | Filename, MIME type, and size recorded for every attachment |
| ↩️ | **Email Resend** | Resend any logged email to the original recipients with one click |
| ⏳ | **Retry Queue** | Failed emails automatically retried with exponential backoff: 5 m → 30 m → 2 h → 24 h |
| 🚫 | **Email Blacklist** | Block specific addresses permanently — they will never receive email from your store |
| 📬 | **BCC Archive** | Silently copy every outgoing email to a compliance or audit address |
| 🧪 | **Developer Mode** | Suppress all outgoing email on staging/dev; optionally whitelist QA addresses |
| 📊 | **Analytics Dashboard** | 14-day delivery volume chart, delivery rate %, queue depth, and recent failures |
| 🔎 | **Template Preview** | Render and inspect any Magento email template without sending it |
| 📤 | **CSV Export** | Export the full email log for external reporting or auditing |
| 🗑️ | **Log Retention** | Automatically purge logs older than a configurable number of days |
| ✅ | **Connection Test** | Send a live test email directly from the configuration page to verify settings instantly |

---

## Requirements

| | Version |
|---|---|
| Magento | 2.4.7 or later (including 2.4.8-p5) |
| PHP | 8.1, 8.2, or 8.3 |

> **Note:** Requires Magento 2.4.7+ which ships with Symfony Mailer. Not compatible with 2.4.6 or earlier (which used Laminas Mail).

---

## Installation

```bash
composer require magemailer/module-smtp
bin/magento module:enable MageMailer_Smtp
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento cache:clean
```

---

## Configuration

Navigate to **Stores → Configuration → MageMailer → SMTP Settings**

### SMTP Settings

| Field | Description |
|---|---|
| Enable Custom SMTP | Turn on SMTP delivery for all outgoing Magento email |
| Provider Preset | Auto-fills host, port, SSL and auth for Gmail, Outlook, SendGrid, Mailgun, SES, or Custom |
| Host | SMTP server hostname |
| Port | 587 (STARTTLS) or 465 (SSL/TLS) recommended |
| Authentication | Login, Plain, CRAMMD5, or None |
| SSL / Encryption | TLS, SSL, or None |
| Username / Password | SMTP credentials |
| Override From Name | Sender name shown to recipients (leave blank to use the store's configured value) |
| Override From Email | Sender address shown to recipients (leave blank to use the store's configured value) |
| Connection Timeout | Seconds before the connection attempt is abandoned (default: 30) |
| **Test SMTP Connection** | Enter any recipient email and click to send a live test message using the current settings |

### SMTP Fallback Server

Identical fields to the primary server. Activated automatically and transparently the moment the primary server returns an error — no manual intervention required.

### OAuth2 / Modern Auth

Enable Google Workspace (Gmail) or Microsoft 365 OAuth2 / XOAUTH2 authentication. When enabled, the SMTP password field is ignored and a short-lived OAuth2 access token is used instead. Required for organisations that have disabled basic auth or app passwords. Requires a registered OAuth2 app and a refresh token.

### Email Queue & Auto-Retry

When enabled, any email that fails to send is queued rather than lost. A background cron job retries queued emails at increasing intervals:

```
Attempt 1 → wait 5 min → Attempt 2 → wait 30 min → Attempt 3 → wait 2 h → Attempt 4 → wait 24 h → Permanent failure
```

After 4 consecutive failures the item is marked permanently failed and recorded in the log with the last error message.

### Developer / Staging Mode

Suppresses all outgoing email so that staging and development environments never accidentally email real customers. Optionally add a comma-separated whitelist of addresses (e.g. the QA team's inboxes) that should still receive email normally.

### BCC Archive

Silently adds a BCC recipient to every outgoing email before it is sent. Useful for compliance, audit trails, or customer service teams who need a copy of all transactional communication.

---

## Admin Menu

**Marketing → MageMailer**

| Item | Description |
|---|---|
| Analytics | Delivery dashboard — 14-day volume chart, delivery rate, queue depth, recent failures |
| Email Log | Full log of every outgoing email — view body, headers, attachments; resend or delete entries |
| Email Blacklist | Add, search, and remove permanently blocked email addresses |
| Retry Queue | View pending, processing, failed and sent queue items; manually trigger an immediate retry |
| Template Preview | Render any Magento email template in the browser without sending it |
| Configuration | SMTP, fallback server, OAuth2, queue, BCC archive, dev mode, and log retention settings |

---

## How it works

```
Magento sends email
        │
        ▼
MageMailer plugin intercepts the message
        │
        ├─ BCC archive address added (if configured)
        ├─ Blacklist check — blocked addresses dropped
        ├─ Dev mode check — non-whitelisted addresses dropped
        ├─ Log entry created
        │
        ▼
Sent via primary SMTP (Symfony Mailer / DSN)
        │
        ├── Success → log marked SENT
        │
        └── Failure → try fallback SMTP (if configured)
                    │
                    ├── Success → log marked SENT
                    │
                    └── Failure → queued for retry (if queue enabled)
                                            │
                                            └── Cron retries up to 4× with backoff
```

---

## Cron Jobs

| Job | Schedule | Description |
|---|---|---|
| `magemailer_retry_queue` | Every 5 minutes | Process pending retry queue items |
| `magemailer_clean_logs` | Daily at 02:00 | Purge log entries older than the retention limit |

---

## Database Tables

| Table | Description |
|---|---|
| `magemailer_smtp_log` | Full record of every outgoing email including body, headers, and delivery status |
| `magemailer_smtp_blacklist` | Permanently blocked email addresses |
| `magemailer_smtp_queue` | Emails pending automatic retry |

---

## Provider Quick Reference

| Provider | Host | Port | Encryption |
|---|---|---|---|
| Gmail / Google Workspace | `smtp.gmail.com` | 587 | TLS |
| Outlook / Microsoft 365 | `smtp.office365.com` | 587 | TLS |
| SendGrid | `smtp.sendgrid.net` | 587 | TLS |
| Mailgun | `smtp.mailgun.org` | 587 | TLS |
| Amazon SES (us-east-1) | `email-smtp.us-east-1.amazonaws.com` | 587 | TLS |
| Brevo (Sendinblue) | `smtp-relay.brevo.com` | 587 | TLS |
| Postmark | `smtp.postmarkapp.com` | 587 | TLS |
| SparkPost | `smtp.sparkpostmail.com` | 587 | TLS |

---

## Comparison

| Feature | MageMailer | Mageplaza SMTP (free) | Amasty SMTP ($259) |
|---|---|---|---|
| SMTP Configuration | ✅ | ✅ | ✅ |
| Provider Presets | ✅ | ✅ | ✅ |
| Email Log | ✅ Full | ✅ Basic | ✅ |
| Attachment Logging | ✅ | ❌ | ❌ |
| Email Resend | ✅ | ❌ | ✅ |
| Email Queue + Auto-Retry | ✅ | ❌ | ✅ |
| SMTP Fallback Server | ✅ | ❌ | ❌ |
| OAuth2 (Google / MS 365) | ✅ | ❌ | ❌ |
| Email Blacklist | ✅ | ❌ | ✅ |
| BCC Archive | ✅ | ❌ | ✅ |
| Analytics Dashboard | ✅ | ❌ | ✅ |
| Template Preview | ✅ | ❌ | ❌ |
| Connection Test | ✅ | ✅ | ✅ |
| CSV Export | ✅ | ❌ | ✅ |
| Dev Mode / Whitelist | ✅ | ✅ | ✅ |
| Log Retention / Auto-purge | ✅ | ❌ | ✅ |
| **Price** | **Free** | Free | $259 |

---

## Screenshots

<table>
  <tr>
    <td align="center">
      <img src=".github/assets/screenshot-smtp-config.png" alt="SMTP Configuration" width="420"/>
      <br/><sub><b>SMTP Configuration</b></sub>
    </td>
    <td align="center">
      <img src=".github/assets/screenshot-email-log.png" alt="Email Log" width="420"/>
      <br/><sub><b>Email Log</b></sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src=".github/assets/screenshot-analytics.png" alt="Analytics Dashboard" width="420"/>
      <br/><sub><b>Analytics Dashboard</b></sub>
    </td>
    <td align="center">
      <img src=".github/assets/screenshot-retry-queue.png" alt="Retry Queue" width="420"/>
      <br/><sub><b>Retry Queue</b></sub>
    </td>
  </tr>
</table>

---

## License

[Open Software License 3.0 (OSL-3.0)](LICENSE.md)

---

## Links

- **Issues & feature requests:** [GitHub Issues](https://github.com/magemailer/magento-2-smtp/issues)
- **Packagist:** [magemailer/module-smtp](https://packagist.org/packages/magemailer/module-smtp)
- **GitHub:** [magemailer/magento-2-smtp](https://github.com/magemailer/magento-2-smtp)
