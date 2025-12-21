<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1ResourceLimits extends \Google\Model
{
  
  public $cpu;
  
  public $memory;

  
  public function setCpu($cpu)
  {
    $this->cpu = $cpu;
  }
  
  public function getCpu()
  {
    return $this->cpu;
  }
  
  public function setMemory($memory)
  {
    $this->memory = $memory;
  }
  
  public function getMemory()
  {
    return $this->memory;
  }
}


class_alias(GoogleCloudConnectorsV1ResourceLimits::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1ResourceLimits');
