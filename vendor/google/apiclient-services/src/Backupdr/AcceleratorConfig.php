<?php


namespace Google\Service\Backupdr;

class AcceleratorConfig extends \Google\Model
{
  
  public $acceleratorCount;
  
  public $acceleratorType;

  
  public function setAcceleratorCount($acceleratorCount)
  {
    $this->acceleratorCount = $acceleratorCount;
  }
  
  public function getAcceleratorCount()
  {
    return $this->acceleratorCount;
  }
  
  public function setAcceleratorType($acceleratorType)
  {
    $this->acceleratorType = $acceleratorType;
  }
  
  public function getAcceleratorType()
  {
    return $this->acceleratorType;
  }
}


class_alias(AcceleratorConfig::class, 'Google_Service_Backupdr_AcceleratorConfig');
