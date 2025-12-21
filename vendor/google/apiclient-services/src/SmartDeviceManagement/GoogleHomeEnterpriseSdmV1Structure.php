<?php


namespace Google\Service\SmartDeviceManagement;

class GoogleHomeEnterpriseSdmV1Structure extends \Google\Model
{
  
  public $name;
  
  public $traits;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTraits($traits)
  {
    $this->traits = $traits;
  }
  
  public function getTraits()
  {
    return $this->traits;
  }
}


class_alias(GoogleHomeEnterpriseSdmV1Structure::class, 'Google_Service_SmartDeviceManagement_GoogleHomeEnterpriseSdmV1Structure');
