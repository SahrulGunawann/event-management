<?php


namespace Google\Service\BigtableAdmin;

class ClusterConfig extends \Google\Model
{
  protected $clusterAutoscalingConfigType = ClusterAutoscalingConfig::class;
  protected $clusterAutoscalingConfigDataType = '';

  
  public function setClusterAutoscalingConfig(ClusterAutoscalingConfig $clusterAutoscalingConfig)
  {
    $this->clusterAutoscalingConfig = $clusterAutoscalingConfig;
  }
  
  public function getClusterAutoscalingConfig()
  {
    return $this->clusterAutoscalingConfig;
  }
}


class_alias(ClusterConfig::class, 'Google_Service_BigtableAdmin_ClusterConfig');
