<?php



namespace Smalot\PdfParser\XObject;

use Smalot\PdfParser\Page;
use Smalot\PdfParser\PDFObject;


class Image extends PDFObject
{
    public function getText(?Page $page = null): string
    {
        return '';
    }
}
