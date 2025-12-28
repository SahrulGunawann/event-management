<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1GatewayPluginAddonConfig extends \Google\Collection
{
  protected $collection_key = 'gatewayPluginConfigs';
  protected $gatewayPluginConfigsType = GoogleCloudApihubV1GatewayPluginConfig::class;
  protected $gatewayPluginConfigsDataType = 'array';

  
  public function setGatewayPluginConfigs($gatewayPluginConfigs)
  {
    $this->gatewayPluginConfigs = $gatewayPluginConfigs;
  }
  
  public function getGatewayPluginConfigs()
  {
    return $this->gatewayPluginConfigs;
  }
}


class_alias(GoogleCloudApihubV1GatewayPluginAddonConfig::class, 'Google_Service_APIhub_GoogleCloudApihubV1GatewayPluginAddonConfig');
