<?php
declare(strict_types=1);

trait HtmlRenderTrait
{
    public function render(array $data): string
    {
        return implode('', array_map(fn($s) => "<p>$s</p>", $data));
    }

    public function getFormat(): string { return 'HTML'; }
}

trait PlainRenderTrait
{
    public function render(array $data): string
    {
        return implode(PHP_EOL, $data);
    }

    public function getFormat(): string { return 'Plain text'; }
}

trait IdentifiableTrait
{
    abstract public function getId(): int;

    public function getLabel(): string
    {
        return "Объект #{$this->getId()}";
    }
}

class Document
{
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;

        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;

        IdentifiableTrait::getLabel as private getLabelInternal;
    }

    public function __construct(private int $id) {}

    public function getId(): int { return $this->id; }

    public function printLabel(): string
    {
        return $this->getLabelInternal();
    }
}

$doc = new Document(42);

echo "render():       " . $doc->render(['Привет', 'Мир']) . PHP_EOL;
echo "renderPlain():  " . $doc->renderPlain(['Привет', 'Мир']) . PHP_EOL;
echo "getFormat():    " . $doc->getFormat() . PHP_EOL;
echo "getPlainFormat(): " . $doc->getPlainFormat() . PHP_EOL;
echo "printLabel():   " . $doc->printLabel() . PHP_EOL;