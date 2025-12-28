<?php


namespace Google\Service\MigrationCenterAPI;

class NetworkUsageSample extends \Google\Model
{
  
  public $averageEgressBps;
  
  public $averageIngressBps;

  
  public function setAverageEgressBps($averageEgressBps)
  {
    $this->averageEgressBps = $averageEgressBps;
  }
  
  public function getAverageEgressBps()
  {
    return $this->averageEgressBps;
  }
  
  public function setAverageIngressBps($averageIngressBps)
  {
    $this->averageIngressBps = $averageIngressBps;
  }
  
  public function getAverageIngressBps()
  {
    return $this->averageIngressBps;
  }
}


class_alias(NetworkUsageSample::class, 'Google_Service_MigrationCenterAPI_NetworkUsageSample');
