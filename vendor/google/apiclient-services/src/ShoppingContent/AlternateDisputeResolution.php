<?php


namespace Google\Service\ShoppingContent;

class AlternateDisputeResolution extends \Google\Model
{
  
  public $label;
  
  public $uri;

  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(AlternateDisputeResolution::class, 'Google_Service_ShoppingContent_AlternateDisputeResolution');
