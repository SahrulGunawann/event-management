<?php


namespace Google\Service\Analytics;

class WebpropertyPermissions extends \Google\Collection
{
  protected $collection_key = 'effective';
  
  public $effective;

  
  public function setEffective($effective)
  {
    $this->effective = $effective;
  }
  
  public function getEffective()
  {
    return $this->effective;
  }
}


class_alias(WebpropertyPermissions::class, 'Google_Service_Analytics_WebpropertyPermissions');
