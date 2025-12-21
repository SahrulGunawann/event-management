<?php


namespace Google\Service\Container;

class ManagedPrometheusConfig extends \Google\Model
{
  protected $autoMonitoringConfigType = AutoMonitoringConfig::class;
  protected $autoMonitoringConfigDataType = '';
  
  public $enabled;

  
  public function setAutoMonitoringConfig(AutoMonitoringConfig $autoMonitoringConfig)
  {
    $this->autoMonitoringConfig = $autoMonitoringConfig;
  }
  
  public function getAutoMonitoringConfig()
  {
    return $this->autoMonitoringConfig;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(ManagedPrometheusConfig::class, 'Google_Service_Container_ManagedPrometheusConfig');
