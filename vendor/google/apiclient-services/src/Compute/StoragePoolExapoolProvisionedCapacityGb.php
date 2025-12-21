<?php


namespace Google\Service\Compute;

class StoragePoolExapoolProvisionedCapacityGb extends \Google\Model
{
  
  public $capacityOptimized;
  
  public $readOptimized;
  
  public $writeOptimized;

  
  public function setCapacityOptimized($capacityOptimized)
  {
    $this->capacityOptimized = $capacityOptimized;
  }
  
  public function getCapacityOptimized()
  {
    return $this->capacityOptimized;
  }
  
  public function setReadOptimized($readOptimized)
  {
    $this->readOptimized = $readOptimized;
  }
  
  public function getReadOptimized()
  {
    return $this->readOptimized;
  }
  
  public function setWriteOptimized($writeOptimized)
  {
    $this->writeOptimized = $writeOptimized;
  }
  
  public function getWriteOptimized()
  {
    return $this->writeOptimized;
  }
}


class_alias(StoragePoolExapoolProvisionedCapacityGb::class, 'Google_Service_Compute_StoragePoolExapoolProvisionedCapacityGb');
