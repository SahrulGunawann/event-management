<?php


namespace Google\Service\Docs;

class Footnote extends \Google\Collection
{
  protected $collection_key = 'content';
  protected $contentType = StructuralElement::class;
  protected $contentDataType = 'array';
  
  public $footnoteId;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setFootnoteId($footnoteId)
  {
    $this->footnoteId = $footnoteId;
  }
  
  public function getFootnoteId()
  {
    return $this->footnoteId;
  }
}


class_alias(Footnote::class, 'Google_Service_Docs_Footnote');
