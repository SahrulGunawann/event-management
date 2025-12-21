<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1GatewayPluginConfig extends \Google\Model
{
  protected $apigeeEdgeConfigType = GoogleCloudApihubV1ApigeeEdgeConfig::class;
  protected $apigeeEdgeConfigDataType = '';
  protected $apigeeOpdkConfigType = GoogleCloudApihubV1ApigeeOPDKConfig::class;
  protected $apigeeOpdkConfigDataType = '';
  protected $apigeeXHybridConfigType = GoogleCloudApihubV1ApigeeXHybridConfig::class;
  protected $apigeeXHybridConfigDataType = '';
  
  public $pluginInstance;

  
  public function setApigeeEdgeConfig(GoogleCloudApihubV1ApigeeEdgeConfig $apigeeEdgeConfig)
  {
    $this->apigeeEdgeConfig = $apigeeEdgeConfig;
  }
  
  public function getApigeeEdgeConfig()
  {
    return $this->apigeeEdgeConfig;
  }
  
  public function setApigeeOpdkConfig(GoogleCloudApihubV1ApigeeOPDKConfig $apigeeOpdkConfig)
  {
    $this->apigeeOpdkConfig = $apigeeOpdkConfig;
  }
  
  public function getApigeeOpdkConfig()
  {
    return $this->apigeeOpdkConfig;
  }
  
  public function setApigeeXHybridConfig(GoogleCloudApihubV1ApigeeXHybridConfig $apigeeXHybridConfig)
  {
    $this->apigeeXHybridConfig = $apigeeXHybridConfig;
  }
  
  public function getApigeeXHybridConfig()
  {
    return $this->apigeeXHybridConfig;
  }
  
  public function setPluginInstance($pluginInstance)
  {
    $this->pluginInstance = $pluginInstance;
  }
  
  public function getPluginInstance()
  {
    return $this->pluginInstance;
  }
}


class_alias(GoogleCloudApihubV1GatewayPluginConfig::class, 'Google_Service_APIhub_GoogleCloudApihubV1GatewayPluginConfig');
