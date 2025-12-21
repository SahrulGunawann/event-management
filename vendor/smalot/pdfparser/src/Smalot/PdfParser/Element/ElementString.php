<?php



namespace Smalot\PdfParser\Element;

use Smalot\PdfParser\Document;
use Smalot\PdfParser\Element;
use Smalot\PdfParser\Font;


class ElementString extends Element
{
    public function __construct($value)
    {
        parent::__construct($value, null);
    }

    public function equals($value): bool
    {
        return $value == $this->value;
    }

    
    public static function parse(string $content, ?Document $document = null, int &$offset = 0)
    {
        if (preg_match('/^\s*\((?P<name>.*)/s', $content, $match)) {
            $name = $match['name'];

            
            $cur_start_text = $start_search_end = 0;
            while (false !== ($cur_start_pos = strpos($name, ')', $start_search_end))) {
                $cur_extract = substr($name, $cur_start_text, $cur_start_pos - $cur_start_text);
                preg_match('/(?P<escape>[\\\]*)$/s', $cur_extract, $match);
                if (!(\strlen($match['escape']) % 2)) {
                    break;
                }
                $start_search_end = $cur_start_pos + 1;
            }

            
            $name = substr($name, 0, (int) $cur_start_pos);
            $offset += strpos($content, '(') + $cur_start_pos + 2; 
            $name = str_replace(
                ['\\\\', '\\ ', '\\/', '\(', '\)', '\n', '\r', '\t'],
                ['\\',   ' ',   '/',   '(',  ')',  "\n", "\r", "\t"],
                $name
            );

            
            $name = Font::decodeOctal($name);
            $name = Font::decodeEntities($name);
            $name = Font::decodeHexadecimal($name, false);
            $name = Font::decodeUnicode($name);

            return new self($name);
        }

        return false;
    }
}
