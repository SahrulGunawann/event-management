<?php


namespace Google\Service\Analytics;

class WebpropertyParentLink extends \Google\Model
{
  
  public $href;
  
  public $type;

  
  public function setHref($href)
  {
    $this->href = $href;
  }
  
  public function getHref()
  {
    return $this->href;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(WebpropertyParentLink::class, 'Google_Service_Analytics_WebpropertyParentLink');
