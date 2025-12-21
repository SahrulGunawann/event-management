<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ResourceConfig extends \Google\Model
{
  
  public $location;
  
  public $name;

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudApigeeV1ResourceConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ResourceConfig');
