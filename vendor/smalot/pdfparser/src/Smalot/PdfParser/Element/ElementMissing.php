<?php



namespace Smalot\PdfParser\Element;

use Smalot\PdfParser\Element;


class ElementMissing extends Element
{
    public function __construct()
    {
        parent::__construct(null, null);
    }

    public function equals($value): bool
    {
        return false;
    }

    public function contains($value): bool
    {
        return false;
    }

    public function getContent(): bool
    {
        return false;
    }

    public function __toString(): string
    {
        return '';
    }
}
