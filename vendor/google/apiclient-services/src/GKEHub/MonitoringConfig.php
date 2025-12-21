<?php


namespace Google\Service\GKEHub;

class MonitoringConfig extends \Google\Model
{
  
  public $cluster;
  
  public $clusterHash;
  
  public $kubernetesMetricsPrefix;
  
  public $location;
  
  public $projectId;

  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setClusterHash($clusterHash)
  {
    $this->clusterHash = $clusterHash;
  }
  
  public function getClusterHash()
  {
    return $this->clusterHash;
  }
  
  public function setKubernetesMetricsPrefix($kubernetesMetricsPrefix)
  {
    $this->kubernetesMetricsPrefix = $kubernetesMetricsPrefix;
  }
  
  public function getKubernetesMetricsPrefix()
  {
    return $this->kubernetesMetricsPrefix;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(MonitoringConfig::class, 'Google_Service_GKEHub_MonitoringConfig');
