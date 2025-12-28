<?php


namespace Google\Service\ApigeeRegistry;

class Config extends \Google\Model
{
  
  public $cmekKeyName;
  
  public $location;

  
  public function setCmekKeyName($cmekKeyName)
  {
    $this->cmekKeyName = $cmekKeyName;
  }
  
  public function getCmekKeyName()
  {
    return $this->cmekKeyName;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(Config::class, 'Google_Service_ApigeeRegistry_Config');
