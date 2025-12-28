<?php


namespace Google\Service\Dataproc;

class ManagedCluster extends \Google\Model
{
  
  public $clusterName;
  protected $configType = ClusterConfig::class;
  protected $configDataType = '';
  
  public $labels;

  
  public function setClusterName($clusterName)
  {
    $this->clusterName = $clusterName;
  }
  
  public function getClusterName()
  {
    return $this->clusterName;
  }
  
  public function setConfig(ClusterConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(ManagedCluster::class, 'Google_Service_Dataproc_ManagedCluster');
