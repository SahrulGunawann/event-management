<?php



namespace Smalot\PdfParser\Element;

use Smalot\PdfParser\Document;
use Smalot\PdfParser\Element;


class ElementXRef extends Element
{
    public function getId(): string
    {
        return $this->getContent();
    }

    public function getObject()
    {
        return $this->document->getObjectById($this->getId());
    }

    public function equals($value): bool
    {
        
        if (
            true === is_numeric($value)
            && true === \is_string($this->getContent())
            && 1 === preg_match('/[0-9]+\_[0-9]+/', $this->getContent(), $matches)
        ) {
            return (float) $this->getContent() == $value;
        }

        $id = ($value instanceof self) ? $value->getId() : $value;

        return $this->getId() == $id;
    }

    public function __toString(): string
    {
        return '#Obj#'.$this->getId();
    }

    
    public static function parse(string $content, ?Document $document = null, int &$offset = 0)
    {
        if (preg_match('/^\s*(?P<id>[0-9]+\s+[0-9]+\s+R)/s', $content, $match)) {
            $id = $match['id'];
            $offset += strpos($content, $id) + \strlen($id);
            $id = str_replace(' ', '_', rtrim($id, ' R'));

            return new self($id, $document);
        }

        return false;
    }
}
