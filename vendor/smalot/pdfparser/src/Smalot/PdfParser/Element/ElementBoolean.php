<?php



namespace Smalot\PdfParser\Element;

use Smalot\PdfParser\Document;
use Smalot\PdfParser\Element;


class ElementBoolean extends Element
{
    
    public function __construct($value)
    {
        parent::__construct('true' == strtolower($value) || true === $value, null);
    }

    public function __toString(): string
    {
        return $this->value ? 'true' : 'false';
    }

    public function equals($value): bool
    {
        return $this->getContent() === $value;
    }

    
    public static function parse(string $content, ?Document $document = null, int &$offset = 0)
    {
        if (preg_match('/^\s*(?P<value>true|false)/is', $content, $match)) {
            $value = $match['value'];
            $offset += strpos($content, $value) + \strlen($value);

            return new self($value);
        }

        return false;
    }
}
