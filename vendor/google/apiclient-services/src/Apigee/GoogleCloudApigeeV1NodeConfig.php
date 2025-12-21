<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1NodeConfig extends \Google\Model
{
  
  public $currentAggregateNodeCount;
  
  public $maxNodeCount;
  
  public $minNodeCount;

  
  public function setCurrentAggregateNodeCount($currentAggregateNodeCount)
  {
    $this->currentAggregateNodeCount = $currentAggregateNodeCount;
  }
  
  public function getCurrentAggregateNodeCount()
  {
    return $this->currentAggregateNodeCount;
  }
  
  public function setMaxNodeCount($maxNodeCount)
  {
    $this->maxNodeCount = $maxNodeCount;
  }
  
  public function getMaxNodeCount()
  {
    return $this->maxNodeCount;
  }
  
  public function setMinNodeCount($minNodeCount)
  {
    $this->minNodeCount = $minNodeCount;
  }
  
  public function getMinNodeCount()
  {
    return $this->minNodeCount;
  }
}


class_alias(GoogleCloudApigeeV1NodeConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1NodeConfig');
