<?php


namespace Google\Service\Compute;

class InstanceGroupManagerStatusAllInstancesConfig extends \Google\Model
{
  
  public $currentRevision;
  
  public $effective;

  
  public function setCurrentRevision($currentRevision)
  {
    $this->currentRevision = $currentRevision;
  }
  
  public function getCurrentRevision()
  {
    return $this->currentRevision;
  }
  
  public function setEffective($effective)
  {
    $this->effective = $effective;
  }
  
  public function getEffective()
  {
    return $this->effective;
  }
}


class_alias(InstanceGroupManagerStatusAllInstancesConfig::class, 'Google_Service_Compute_InstanceGroupManagerStatusAllInstancesConfig');
