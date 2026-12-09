<?php
interface NotificationInterface
{
    public const MAX_LENGTH = 250;
    public function send(string $recipient, string $message): bool;
    public function getChannelName(): string;
}

class EmailNotification implements NotificationInterface
{
    public function send(string $recipient, string $message): bool
    {
        if (strlen($message) > self::MAX_LENGTH) {
            echo "Email: ошибка — сообщение длиннее " . self::MAX_LENGTH . " символов\n";
            return false;
        }
        if (strpos($recipient, '@') === false) {
            echo "Email: ошибка — некорректный адрес\n";
            return false;
        }
        return true;
    }

    public function getChannelName(): string { return 'Email'; }
}

class SmsNotification implements NotificationInterface
{
    public function send(string $recipient, string $message): bool
    {
        if (strlen($message) > 70) {
            echo "SMS: ошибка — сообщение длиннее 70 символов\n";
            return false;
        }
        if (strpos($recipient, '+') !== 0) {
            echo "SMS: ошибка — номер должен начинаться с +\n";
            return false;
        }
        return true;
    }

    public function getChannelName(): string { return 'SMS'; }
}

class PushNotification implements NotificationInterface
{
    public function send(string $recipient, string $message): bool
    {
        if (strlen($message) > self::MAX_LENGTH) {
            echo "Push: сообщение обрезано до " . self::MAX_LENGTH . " символов\n";
        }
        return true;
    }

    public function getChannelName(): string { return 'Push'; }
}

class NotificationService
{
    public function sendAll(array $channels, string $recipient, string $message): void
    {
        echo "=== Рассылка: " . strlen($message) . " символов ===\n";
        foreach ($channels as $channel) {
            $name = $channel->getChannelName();
            $result = $channel->send($recipient, $message);
            echo "[$name] — " . ($result ? 'OK' : 'FAIL') . "\n";
        }
        echo "\n";
    }
}

$service = new NotificationService();
$channels = [
    new EmailNotification(),
    new SmsNotification(),
    new PushNotification()
];

echo "Короткое сообщение\n";
$service->sendAll($channels, 'user@mail.com', 'Здравствуйте!');

echo "Слишком длинное сообщение\n";
$service->sendAll($channels, '+79001234567', str_repeat('А', 300));

echo "Некорректные адреса\n";
$service->sendAll($channels, 'не-почта', 'Тест');