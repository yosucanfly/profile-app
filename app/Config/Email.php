<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    /**
     * @var string
     */
    public string $fromEmail = 'no-reply@example.com';

    /**
     * @var string
     */
    public string $fromName = 'CI4 Profile App';

    /**
     * @var string  'mail' | 'sendmail' | 'smtp'
     */
    public string $protocol = 'smtp';

    /**
     * SMTP Settings — change these to your real mail server
     */
    public string $SMTPHost   = 'smtp.gmail.com';
    public string $SMTPUser   = 'your_email@gmail.com';
    public string $SMTPPass   = 'your_app_password';
    public int    $SMTPPort   = 587;
    public string $SMTPCrypto = 'tls';
    public bool   $SMTPAuth   = true;

    /**
     * @var string  'html' | 'text'
     */
    public string $mailType = 'html';

    /**
     * @var string
     */
    public string $charset = 'UTF-8';

    /**
     * @var bool
     */
    public bool $wordWrap = true;

    /**
     * @var int
     */
    public int $wrapChars = 76;

    /**
     * @var bool
     */
    public bool $validate = true;
}
