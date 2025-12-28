<?php


namespace Google\Service\CloudRun;

class LocalObjectReference extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(LocalObjectReference::class, 'Google_Service_CloudRun_LocalObjectReference');
