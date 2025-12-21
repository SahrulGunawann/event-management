<?php


namespace Google\Service\AIPlatformNotebooks;

class UpdateInstanceConfigRequest extends \Google\Model
{
  protected $configType = InstanceConfig::class;
  protected $configDataType = '';
  public $config;

  
  public function setConfig(InstanceConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
}


class_alias(UpdateInstanceConfigRequest::class, 'Google_Service_AIPlatformNotebooks_UpdateInstanceConfigRequest');
