<?php



namespace Smalot\PdfParser\Element;

use Smalot\PdfParser\Document;
use Smalot\PdfParser\Element;
use Smalot\PdfParser\Font;


class ElementName extends Element
{
    public function __construct(string $value)
    {
        parent::__construct($value, null);
    }

    public function equals($value): bool
    {
        return $value == $this->value;
    }

    
    public static function parse(string $content, ?Document $document = null, int &$offset = 0)
    {
        if (preg_match('/^\s*\/([A-Z0-9\-\+,#\.]+)/is', $content, $match)) {
            $name = $match[1];
            $offset += strpos($content, $name) + \strlen($name);
            $name = Font::decodeEntities($name);

            return new self($name);
        }

        return false;
    }
}
