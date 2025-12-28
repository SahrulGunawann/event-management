<?php


namespace Google\Service\Docs;

class Body extends \Google\Collection
{
  protected $collection_key = 'content';
  protected $contentType = StructuralElement::class;
  protected $contentDataType = 'array';

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
}


class_alias(Body::class, 'Google_Service_Docs_Body');
