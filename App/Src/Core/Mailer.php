<?php

namespace App\Src\Core;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    private PHPMailer $mail;

    private static $instance = null;

    private function __construct()
    {
        $this->mail = new PHPMailer(true);
        $this->configure();
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function configure(): void
    {
        $this->mail->SMTPDebug = 0;

        $this->mail->CharSet = 'UTF-8';

        $this->mail->isSMTP();
        $this->mail->Host       = 'smtp.mail.ru';
        $this->mail->SMTPAuth   = true;

        $this->mail->Username   = 'dolakovakram06@mail.ru';
        $this->mail->Password   = '7DG0fgHmIUX8dF4vhC7b';

        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $this->mail->Port       = 465;

        $this->mail->From       = 'dolakovakram06@mail.ru';
        $this->mail->FromName   = 'Company';
        $this->mail->addReplyTo('dolakovakram06@mail.ru', 'Спрос пароля');
    }



    public function sendToken(string $email, string $token): bool
    {
        $link = "http://localhost:8080/reset_password/verify?token=" . $token;

        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($email);
            $this->mail->isHTML(true);

            $this->mail->Subject = "Сброс пароля";

            $this->mail->Body = "
            <h1>Подтверждение сброса пароля</h1>
            <p>Эта почта была указана для сброса пароля. Если это были не вы, просто проигнорируйте письмо.</p>
            <p><a href='{$link}'>Ссылка на сброс</a></p>
        ";

            return $this->mail->send();
        } catch (\Throwable $th) {
            // Временно выведем ошибку прямо в Postman, чтобы узнать, что не так
            echo "Произошла ошибка: " . $th->getMessage();
            return false;
        }
    }
}
