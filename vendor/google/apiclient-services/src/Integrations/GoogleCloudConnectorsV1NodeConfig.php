<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1NodeConfig extends \Google\Model
{
  
  public $maxNodeCount;
  
  public $minNodeCount;

  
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


class_alias(GoogleCloudConnectorsV1NodeConfig::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1NodeConfig');
