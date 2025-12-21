<?php


namespace Google\Service\Dataproc;

class GkeNodePoolConfig extends \Google\Collection
{
  protected $collection_key = 'locations';
  protected $autoscalingType = GkeNodePoolAutoscalingConfig::class;
  protected $autoscalingDataType = '';
  protected $configType = GkeNodeConfig::class;
  protected $configDataType = '';
  
  public $locations;

  
  public function setAutoscaling(GkeNodePoolAutoscalingConfig $autoscaling)
  {
    $this->autoscaling = $autoscaling;
  }
  
  public function getAutoscaling()
  {
    return $this->autoscaling;
  }
  
  public function setConfig(GkeNodeConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
}


class_alias(GkeNodePoolConfig::class, 'Google_Service_Dataproc_GkeNodePoolConfig');
