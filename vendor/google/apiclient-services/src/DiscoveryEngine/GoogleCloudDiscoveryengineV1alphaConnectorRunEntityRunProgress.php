<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaConnectorRunEntityRunProgress extends \Google\Model
{
  
  public $currentCount;
  
  public $percentile;
  
  public $totalCount;

  
  public function setCurrentCount($currentCount)
  {
    $this->currentCount = $currentCount;
  }
  
  public function getCurrentCount()
  {
    return $this->currentCount;
  }
  
  public function setPercentile($percentile)
  {
    $this->percentile = $percentile;
  }
  
  public function getPercentile()
  {
    return $this->percentile;
  }
  
  public function setTotalCount($totalCount)
  {
    $this->totalCount = $totalCount;
  }
  
  public function getTotalCount()
  {
    return $this->totalCount;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaConnectorRunEntityRunProgress::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaConnectorRunEntityRunProgress');
