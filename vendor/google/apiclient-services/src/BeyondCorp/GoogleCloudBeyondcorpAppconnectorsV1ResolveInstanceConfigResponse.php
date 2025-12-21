<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectorsV1ResolveInstanceConfigResponse extends \Google\Model
{
  protected $instanceConfigType = GoogleCloudBeyondcorpAppconnectorsV1AppConnectorInstanceConfig::class;
  protected $instanceConfigDataType = '';

  
  public function setInstanceConfig(GoogleCloudBeyondcorpAppconnectorsV1AppConnectorInstanceConfig $instanceConfig)
  {
    $this->instanceConfig = $instanceConfig;
  }
  
  public function getInstanceConfig()
  {
    return $this->instanceConfig;
  }
}


class_alias(GoogleCloudBeyondcorpAppconnectorsV1ResolveInstanceConfigResponse::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectorsV1ResolveInstanceConfigResponse');
