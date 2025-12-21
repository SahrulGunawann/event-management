<?php


namespace Google\Service\VMMigrationService;

class NetworkInsights extends \Google\Model
{
  
  public $sourceNetworkConfig;
  
  public $sourceNetworkTerraform;

  
  public function setSourceNetworkConfig($sourceNetworkConfig)
  {
    $this->sourceNetworkConfig = $sourceNetworkConfig;
  }
  
  public function getSourceNetworkConfig()
  {
    return $this->sourceNetworkConfig;
  }
  
  public function setSourceNetworkTerraform($sourceNetworkTerraform)
  {
    $this->sourceNetworkTerraform = $sourceNetworkTerraform;
  }
  
  public function getSourceNetworkTerraform()
  {
    return $this->sourceNetworkTerraform;
  }
}


class_alias(NetworkInsights::class, 'Google_Service_VMMigrationService_NetworkInsights');
