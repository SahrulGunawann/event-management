<?php


namespace Google\Service\BeyondCorp;

class ResolveInstanceConfigResponse extends \Google\Model
{
  protected $instanceConfigType = ConnectorInstanceConfig::class;
  protected $instanceConfigDataType = '';

  
  public function setInstanceConfig(ConnectorInstanceConfig $instanceConfig)
  {
    $this->instanceConfig = $instanceConfig;
  }
  
  public function getInstanceConfig()
  {
    return $this->instanceConfig;
  }
}


class_alias(ResolveInstanceConfigResponse::class, 'Google_Service_BeyondCorp_ResolveInstanceConfigResponse');
