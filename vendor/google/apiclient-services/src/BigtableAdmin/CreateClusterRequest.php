<?php


namespace Google\Service\BigtableAdmin;

class CreateClusterRequest extends \Google\Model
{
  protected $clusterType = Cluster::class;
  protected $clusterDataType = '';
  
  public $clusterId;
  
  public $parent;

  
  public function setCluster(Cluster $cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(CreateClusterRequest::class, 'Google_Service_BigtableAdmin_CreateClusterRequest');
