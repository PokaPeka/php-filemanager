<?php
declare(strict_types=1);

interface ValidatorInterface
{
    public function validate(mixed $value): bool;
    public function getErrorMessage(): string;
}

interface NamedInterface
{
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(private int $min) {}

    public function validate(mixed $value): bool
    {
        if (!is_string($value)) {
            $this->error = 'значение не является строкой';
            return false;
        }
        if (mb_strlen($value) < $this->min) {
            $this->error = "длина меньше $this->min";
            return false;
        }
        $this->error = '';
        return true;
    }

    public function getErrorMessage(): string { return $this->error; }
    public function getName(): string         { return "MinLength($this->min)"; }
}

class RangeValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(
        private int|float $min,
        private int|float $max
    ) {}

    public function validate(mixed $value): bool
    {
        if (!is_numeric($value)) {
            $this->error = 'значение не число';
            return false;
        }
        if ($value < $this->min || $value > $this->max) {
            $this->error = "вне диапазона [$this->min, $this->max]";
            return false;
        }
        $this->error = '';
        return true;
    }

    public function getErrorMessage(): string { return $this->error; }
    public function getName(): string         { return "Range($this->min..$this->max)"; }
}

class EmailValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function validate(mixed $value): bool
    {
        if (!is_string($value) || !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->error = 'некорректный email';
            return false;
        }
        $this->error = '';
        return true;
    }

    public function getErrorMessage(): string { return $this->error; }
    public function getName(): string         { return 'Email'; }
}

/** @param ValidatorInterface[] $validators */
function runValidation(array $validators, mixed $value): bool
{
    echo "Проверка значения: " . var_export($value, true) . "\n";
    $allOk = true;
    foreach ($validators as $v) {
        $ok = $v->validate($value);
        $allOk = $allOk && $ok;
        $status = $ok ? 'OK' : 'FAIL — ' . $v->getErrorMessage();
        echo "  [{$v->getName()}] $status\n";
    }
    echo "\n";
    return $allOk;
}

$loginValidators = [new MinLengthValidator(5)];
$ageValidators   = [new RangeValidator(18, 99)];
$emailValidators = [new EmailValidator()];

runValidation($loginValidators, 'ivan');
runValidation($loginValidators, 'ivan123');
runValidation($ageValidators, 15);
runValidation($ageValidators, 30);
runValidation($ageValidators, 'abc');
runValidation($emailValidators, 'bad-mail');
runValidation($emailValidators, 'user@mail.com');