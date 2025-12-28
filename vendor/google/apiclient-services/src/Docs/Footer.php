<?php


namespace Google\Service\Docs;

class Footer extends \Google\Collection
{
  protected $collection_key = 'content';
  protected $contentType = StructuralElement::class;
  protected $contentDataType = 'array';
  
  public $footerId;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setFooterId($footerId)
  {
    $this->footerId = $footerId;
  }
  
  public function getFooterId()
  {
    return $this->footerId;
  }
}


class_alias(Footer::class, 'Google_Service_Docs_Footer');
