<?php


namespace Google\Service\Container;

class CreateClusterRequest extends \Google\Model
{
  protected $clusterType = Cluster::class;
  protected $clusterDataType = '';
  
  public $parent;
  
  public $projectId;
  
  public $zone;

  
  public function setCluster(Cluster $cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(CreateClusterRequest::class, 'Google_Service_Container_CreateClusterRequest');
