<?php
declare(strict_types=1);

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
        return str_contains($recipient, '@') && mb_strlen($message) <= self::MAX_LENGTH;
    }

    public function getChannelName(): string { return 'Email'; }
}

class SmsNotification implements NotificationInterface
{
    public function send(string $recipient, string $message): bool
    {
        return str_starts_with($recipient, '+') && mb_strlen($message) <= 70;
    }

    public function getChannelName(): string { return 'SMS'; }
}

class PushNotification implements NotificationInterface
{
    public function send(string $recipient, string $message): bool
    {
        return true;
    }

    public function getChannelName(): string { return 'Push'; }

    public function trimMessage(string $message): string
    {
        return mb_substr($message, 0, self::MAX_LENGTH);
    }
}

class NotificationService
{
    /** @param NotificationInterface[] $channels */
    public function sendAll(array $channels, string $recipient, string $message): void
    {
        echo "Рассылка получателю: $recipient\n";
        foreach ($channels as $ch) {
            $ok = $ch->send($recipient, $message);
            if ($ok) {
                $displayMsg = ($ch instanceof PushNotification)
                    ? $ch->trimMessage($message)
                    : $message;
                echo "  [{$ch->getChannelName()}] успешно: \"$displayMsg\"\n";
            } else {
                $reason = match (true) {
                    $ch instanceof EmailNotification && !str_contains($recipient, '@')
                        => 'некорректный email',
                    $ch instanceof EmailNotification && mb_strlen($message) > NotificationInterface::MAX_LENGTH
                        => 'сообщение длиннее ' . NotificationInterface::MAX_LENGTH . ' симв.',
                    $ch instanceof SmsNotification && !str_starts_with($recipient, '+')
                        => 'номер должен начинаться с "+"',
                    $ch instanceof SmsNotification && mb_strlen($message) > 70
                        => 'SMS длиннее 70 симв.',
                    default => 'неизвестная ошибка',
                };
                echo "  [{$ch->getChannelName()}] ошибка: $reason\n";
            }
        }
        echo "\n";
    }
}

$channels = [
    new EmailNotification(),
    new SmsNotification(),
    new PushNotification(),
];

$service = new NotificationService();

$service->sendAll($channels, 'user@mail.com', 'Здравствуйте!');
$service->sendAll($channels, 'bad-recipient', str_repeat('Очень длинное сообщение. ', 20));