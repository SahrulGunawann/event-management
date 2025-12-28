<?php


namespace Google\Service\ShoppingContent;

class ProductStructuredDescription extends \Google\Model
{
  
  public $content;
  
  public $digitalSourceType;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setDigitalSourceType($digitalSourceType)
  {
    $this->digitalSourceType = $digitalSourceType;
  }
  
  public function getDigitalSourceType()
  {
    return $this->digitalSourceType;
  }
}


class_alias(ProductStructuredDescription::class, 'Google_Service_ShoppingContent_ProductStructuredDescription');
