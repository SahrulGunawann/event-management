<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1AddonConfig extends \Google\Model
{
  protected $allDataAddonConfigType = GoogleCloudApihubV1AllDataAddonConfig::class;
  protected $allDataAddonConfigDataType = '';
  protected $gatewayPluginAddonConfigType = GoogleCloudApihubV1GatewayPluginAddonConfig::class;
  protected $gatewayPluginAddonConfigDataType = '';

  
  public function setAllDataAddonConfig(GoogleCloudApihubV1AllDataAddonConfig $allDataAddonConfig)
  {
    $this->allDataAddonConfig = $allDataAddonConfig;
  }
  
  public function getAllDataAddonConfig()
  {
    return $this->allDataAddonConfig;
  }
  
  public function setGatewayPluginAddonConfig(GoogleCloudApihubV1GatewayPluginAddonConfig $gatewayPluginAddonConfig)
  {
    $this->gatewayPluginAddonConfig = $gatewayPluginAddonConfig;
  }
  
  public function getGatewayPluginAddonConfig()
  {
    return $this->gatewayPluginAddonConfig;
  }
}


class_alias(GoogleCloudApihubV1AddonConfig::class, 'Google_Service_APIhub_GoogleCloudApihubV1AddonConfig');
