<?php


namespace Google\Service\CloudRedis;

class CrossClusterReplicationConfig extends \Google\Collection
{
  
  public const CLUSTER_ROLE_CLUSTER_ROLE_UNSPECIFIED = 'CLUSTER_ROLE_UNSPECIFIED';
  
  public const CLUSTER_ROLE_NONE = 'NONE';
  
  public const CLUSTER_ROLE_PRIMARY = 'PRIMARY';
  
  public const CLUSTER_ROLE_SECONDARY = 'SECONDARY';
  protected $collection_key = 'secondaryClusters';
  
  public $clusterRole;
  protected $membershipType = Membership::class;
  protected $membershipDataType = '';
  protected $primaryClusterType = RemoteCluster::class;
  protected $primaryClusterDataType = '';
  protected $secondaryClustersType = RemoteCluster::class;
  protected $secondaryClustersDataType = 'array';
  
  public $updateTime;

  
  public function setClusterRole($clusterRole)
  {
    $this->clusterRole = $clusterRole;
  }
  
  public function getClusterRole()
  {
    return $this->clusterRole;
  }
  
  public function setMembership(Membership $membership)
  {
    $this->membership = $membership;
  }
  
  public function getMembership()
  {
    return $this->membership;
  }
  
  public function setPrimaryCluster(RemoteCluster $primaryCluster)
  {
    $this->primaryCluster = $primaryCluster;
  }
  
  public function getPrimaryCluster()
  {
    return $this->primaryCluster;
  }
  
  public function setSecondaryClusters($secondaryClusters)
  {
    $this->secondaryClusters = $secondaryClusters;
  }
  
  public function getSecondaryClusters()
  {
    return $this->secondaryClusters;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(CrossClusterReplicationConfig::class, 'Google_Service_CloudRedis_CrossClusterReplicationConfig');
