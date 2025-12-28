<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectorsV1alphaResolveInstanceConfigResponse extends \Google\Model
{
  protected $instanceConfigType = GoogleCloudBeyondcorpAppconnectorsV1alphaAppConnectorInstanceConfig::class;
  protected $instanceConfigDataType = '';

  
  public function setInstanceConfig(GoogleCloudBeyondcorpAppconnectorsV1alphaAppConnectorInstanceConfig $instanceConfig)
  {
    $this->instanceConfig = $instanceConfig;
  }
  
  public function getInstanceConfig()
  {
    return $this->instanceConfig;
  }
}


class_alias(GoogleCloudBeyondcorpAppconnectorsV1alphaResolveInstanceConfigResponse::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectorsV1alphaResolveInstanceConfigResponse');
