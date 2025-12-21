<?php


namespace Google\Service\Dataproc;

class AcceleratorConfig extends \Google\Model
{
  
  public $acceleratorCount;
  
  public $acceleratorTypeUri;

  
  public function setAcceleratorCount($acceleratorCount)
  {
    $this->acceleratorCount = $acceleratorCount;
  }
  
  public function getAcceleratorCount()
  {
    return $this->acceleratorCount;
  }
  
  public function setAcceleratorTypeUri($acceleratorTypeUri)
  {
    $this->acceleratorTypeUri = $acceleratorTypeUri;
  }
  
  public function getAcceleratorTypeUri()
  {
    return $this->acceleratorTypeUri;
  }
}


class_alias(AcceleratorConfig::class, 'Google_Service_Dataproc_AcceleratorConfig');
