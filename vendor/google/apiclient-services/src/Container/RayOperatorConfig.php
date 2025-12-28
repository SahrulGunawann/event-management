<?php


namespace Google\Service\Container;

class RayOperatorConfig extends \Google\Model
{
  
  public $enabled;
  protected $rayClusterLoggingConfigType = RayClusterLoggingConfig::class;
  protected $rayClusterLoggingConfigDataType = '';
  protected $rayClusterMonitoringConfigType = RayClusterMonitoringConfig::class;
  protected $rayClusterMonitoringConfigDataType = '';

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setRayClusterLoggingConfig(RayClusterLoggingConfig $rayClusterLoggingConfig)
  {
    $this->rayClusterLoggingConfig = $rayClusterLoggingConfig;
  }
  
  public function getRayClusterLoggingConfig()
  {
    return $this->rayClusterLoggingConfig;
  }
  
  public function setRayClusterMonitoringConfig(RayClusterMonitoringConfig $rayClusterMonitoringConfig)
  {
    $this->rayClusterMonitoringConfig = $rayClusterMonitoringConfig;
  }
  
  public function getRayClusterMonitoringConfig()
  {
    return $this->rayClusterMonitoringConfig;
  }
}


class_alias(RayOperatorConfig::class, 'Google_Service_Container_RayOperatorConfig');
