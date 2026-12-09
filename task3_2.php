<?php
trait HtmlRenderTrait
{
    public function render(array $data): string
    {
        $html = '';
        foreach ($data as $item) {
            $html .= '<p>' . htmlspecialchars($item) . '</p>' . PHP_EOL;
        }
        return $html;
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
        return 'Объект #' . $this->getId();
    }
}

class Document
{
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;
        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;
        IdentifiableTrait::getLabel as private;
    }

    public function __construct(private int $id) {}

    public function getId(): int { return $this->id; }

    public function printLabel(): string
    {
        return $this->getLabel();
    }
}

$doc = new Document(42);
$data = ['Первый абзац', 'Второй абзац', 'Третий абзац'];

echo "HTML\n";
echo $doc->render($data);

echo "\nPlain text\n";
echo $doc->renderPlain($data) . "\n";

echo "\nФорматы\n";
echo "Основной: " . $doc->getFormat() . "\n";
echo "Текстовый: " . $doc->getPlainFormat() . "\n";

echo "\nМетка\n";
echo $doc->printLabel() . "\n";