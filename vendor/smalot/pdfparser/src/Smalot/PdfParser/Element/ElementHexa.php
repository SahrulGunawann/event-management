<?php



namespace Smalot\PdfParser\Element;

use Smalot\PdfParser\Document;


class ElementHexa extends ElementString
{
    
    public static function parse(string $content, ?Document $document = null, int &$offset = 0)
    {
        if (preg_match('/^\s*\<(?P<name>[A-F0-9]+)\>/is', $content, $match)) {
            $name = $match['name'];
            $offset += strpos($content, '<'.$name) + \strlen($name) + 2; 
            
            $name = '('.self::decode($name).')';
            $element = ElementDate::parse($name, $document);

            if (!$element) {
                $element = ElementString::parse($name, $document);
            }

            return $element;
        }

        return false;
    }

    public static function decode(string $value): string
    {
        $text = '';

        
        $value = (string) preg_replace('/[^0-9a-f]/i', '', $value);

        
        
        if ('00' === substr($value, 0, 2) || 'feff' === strtolower(substr($value, 0, 4))) {
            $value = (string) preg_replace('/^feff/i', '', $value);
            for ($i = 0, $length = \strlen($value); $i < $length; $i += 4) {
                $hex = substr($value, $i, 4);
                $text .= '&#'.str_pad(hexdec($hex), 4, '0', \STR_PAD_LEFT).';';
            }
        } else {
            
            for ($i = 0, $length = \strlen($value); $i < $length; $i += 2) {
                $hex = substr($value, $i, 2);
                $text .= \chr(hexdec($hex));
            }
        }

        $text = html_entity_decode($text, \ENT_NOQUOTES, 'UTF-8');

        return $text;
    }
}
