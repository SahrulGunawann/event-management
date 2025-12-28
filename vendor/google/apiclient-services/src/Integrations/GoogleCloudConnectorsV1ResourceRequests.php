<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1ResourceRequests extends \Google\Model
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


class_alias(GoogleCloudConnectorsV1ResourceRequests::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1ResourceRequests');
