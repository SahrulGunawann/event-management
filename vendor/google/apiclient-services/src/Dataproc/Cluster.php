<?php


namespace Google\Service\Dataproc;

class Cluster extends \Google\Collection
{
  protected $collection_key = 'statusHistory';
  
  public $clusterName;
  
  public $clusterUuid;
  protected $configType = ClusterConfig::class;
  protected $configDataType = '';
  
  public $labels;
  protected $metricsType = ClusterMetrics::class;
  protected $metricsDataType = '';
  
  public $projectId;
  protected $statusType = ClusterStatus::class;
  protected $statusDataType = '';
  protected $statusHistoryType = ClusterStatus::class;
  protected $statusHistoryDataType = 'array';
  protected $virtualClusterConfigType = VirtualClusterConfig::class;
  protected $virtualClusterConfigDataType = '';

  
  public function setClusterName($clusterName)
  {
    $this->clusterName = $clusterName;
  }
  
  public function getClusterName()
  {
    return $this->clusterName;
  }
  
  public function setClusterUuid($clusterUuid)
  {
    $this->clusterUuid = $clusterUuid;
  }
  
  public function getClusterUuid()
  {
    return $this->clusterUuid;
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
  
  public function setMetrics(ClusterMetrics $metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setStatus(ClusterStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStatusHistory($statusHistory)
  {
    $this->statusHistory = $statusHistory;
  }
  
  public function getStatusHistory()
  {
    return $this->statusHistory;
  }
  
  public function setVirtualClusterConfig(VirtualClusterConfig $virtualClusterConfig)
  {
    $this->virtualClusterConfig = $virtualClusterConfig;
  }
  
  public function getVirtualClusterConfig()
  {
    return $this->virtualClusterConfig;
  }
}


class_alias(Cluster::class, 'Google_Service_Dataproc_Cluster');
