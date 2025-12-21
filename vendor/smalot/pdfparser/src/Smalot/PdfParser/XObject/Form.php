<?php



namespace Smalot\PdfParser\XObject;

use Smalot\PdfParser\Header;
use Smalot\PdfParser\Page;
use Smalot\PdfParser\PDFObject;


class Form extends Page
{
    public function getText(?Page $page = null): string
    {
        $header = new Header([], $this->document);
        $contents = new PDFObject($this->document, $header, $this->content, $this->config);

        return $contents->getText($this);
    }
}
