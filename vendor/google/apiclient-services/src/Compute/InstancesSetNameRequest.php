<?php


namespace Google\Service\Compute;

class InstancesSetNameRequest extends \Google\Model
{
  
  public $currentName;
  
  public $name;

  
  public function setCurrentName($currentName)
  {
    $this->currentName = $currentName;
  }
  
  public function getCurrentName()
  {
    return $this->currentName;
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


class_alias(InstancesSetNameRequest::class, 'Google_Service_Compute_InstancesSetNameRequest');
