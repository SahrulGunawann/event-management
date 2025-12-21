<?php


namespace Google\Service\Dataproc;

class RepairClusterRequest extends \Google\Collection
{
  protected $collection_key = 'nodePools';
  protected $clusterType = ClusterToRepair::class;
  protected $clusterDataType = '';
  
  public $clusterUuid;
  
  public $dataprocSuperUser;
  
  public $gracefulDecommissionTimeout;
  protected $nodePoolsType = NodePool::class;
  protected $nodePoolsDataType = 'array';
  
  public $parentOperationId;
  
  public $requestId;

  
  public function setCluster(ClusterToRepair $cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setClusterUuid($clusterUuid)
  {
    $this->clusterUuid = $clusterUuid;
  }
  
  public function getClusterUuid()
  {
    return $this->clusterUuid;
  }
  
  public function setDataprocSuperUser($dataprocSuperUser)
  {
    $this->dataprocSuperUser = $dataprocSuperUser;
  }
  
  public function getDataprocSuperUser()
  {
    return $this->dataprocSuperUser;
  }
  
  public function setGracefulDecommissionTimeout($gracefulDecommissionTimeout)
  {
    $this->gracefulDecommissionTimeout = $gracefulDecommissionTimeout;
  }
  
  public function getGracefulDecommissionTimeout()
  {
    return $this->gracefulDecommissionTimeout;
  }
  
  public function setNodePools($nodePools)
  {
    $this->nodePools = $nodePools;
  }
  
  public function getNodePools()
  {
    return $this->nodePools;
  }
  
  public function setParentOperationId($parentOperationId)
  {
    $this->parentOperationId = $parentOperationId;
  }
  
  public function getParentOperationId()
  {
    return $this->parentOperationId;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(RepairClusterRequest::class, 'Google_Service_Dataproc_RepairClusterRequest');
