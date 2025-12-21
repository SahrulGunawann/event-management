<?php


namespace Google\Service\Docs;

class Header extends \Google\Collection
{
  protected $collection_key = 'content';
  protected $contentType = StructuralElement::class;
  protected $contentDataType = 'array';
  
  public $headerId;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setHeaderId($headerId)
  {
    $this->headerId = $headerId;
  }
  
  public function getHeaderId()
  {
    return $this->headerId;
  }
}


class_alias(Header::class, 'Google_Service_Docs_Header');
