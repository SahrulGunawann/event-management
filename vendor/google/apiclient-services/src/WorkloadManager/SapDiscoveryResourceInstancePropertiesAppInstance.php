<?php


namespace Google\Service\WorkloadManager;

class SapDiscoveryResourceInstancePropertiesAppInstance extends \Google\Model
{
  
  public $name;
  
  public $number;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNumber($number)
  {
    $this->number = $number;
  }
  
  public function getNumber()
  {
    return $this->number;
  }
}


class_alias(SapDiscoveryResourceInstancePropertiesAppInstance::class, 'Google_Service_WorkloadManager_SapDiscoveryResourceInstancePropertiesAppInstance');
