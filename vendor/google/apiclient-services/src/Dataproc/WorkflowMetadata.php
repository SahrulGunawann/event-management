<?php


namespace Google\Service\Dataproc;

class WorkflowMetadata extends \Google\Model
{
  
  public const STATE_UNKNOWN = 'UNKNOWN';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_DONE = 'DONE';
  
  public $clusterName;
  
  public $clusterUuid;
  protected $createClusterType = ClusterOperation::class;
  protected $createClusterDataType = '';
  
  public $dagEndTime;
  
  public $dagStartTime;
  
  public $dagTimeout;
  protected $deleteClusterType = ClusterOperation::class;
  protected $deleteClusterDataType = '';
  
  public $endTime;
  protected $graphType = WorkflowGraph::class;
  protected $graphDataType = '';
  
  public $parameters;
  
  public $startTime;
  
  public $state;
  
  public $template;
  
  public $version;

  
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
  
  public function setCreateCluster(ClusterOperation $createCluster)
  {
    $this->createCluster = $createCluster;
  }
  
  public function getCreateCluster()
  {
    return $this->createCluster;
  }
  
  public function setDagEndTime($dagEndTime)
  {
    $this->dagEndTime = $dagEndTime;
  }
  
  public function getDagEndTime()
  {
    return $this->dagEndTime;
  }
  
  public function setDagStartTime($dagStartTime)
  {
    $this->dagStartTime = $dagStartTime;
  }
  
  public function getDagStartTime()
  {
    return $this->dagStartTime;
  }
  
  public function setDagTimeout($dagTimeout)
  {
    $this->dagTimeout = $dagTimeout;
  }
  
  public function getDagTimeout()
  {
    return $this->dagTimeout;
  }
  
  public function setDeleteCluster(ClusterOperation $deleteCluster)
  {
    $this->deleteCluster = $deleteCluster;
  }
  
  public function getDeleteCluster()
  {
    return $this->deleteCluster;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setGraph(WorkflowGraph $graph)
  {
    $this->graph = $graph;
  }
  
  public function getGraph()
  {
    return $this->graph;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTemplate($template)
  {
    $this->template = $template;
  }
  
  public function getTemplate()
  {
    return $this->template;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(WorkflowMetadata::class, 'Google_Service_Dataproc_WorkflowMetadata');
