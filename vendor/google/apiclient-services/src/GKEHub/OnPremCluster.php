<?php


namespace Google\Service\GKEHub;

class OnPremCluster extends \Google\Model
{
  
  public $adminCluster;
  
  public $clusterMissing;
  
  public $clusterType;
  
  public $resourceLink;

  
  public function setAdminCluster($adminCluster)
  {
    $this->adminCluster = $adminCluster;
  }
  
  public function getAdminCluster()
  {
    return $this->adminCluster;
  }
  
  public function setClusterMissing($clusterMissing)
  {
    $this->clusterMissing = $clusterMissing;
  }
  
  public function getClusterMissing()
  {
    return $this->clusterMissing;
  }
  
  public function setClusterType($clusterType)
  {
    $this->clusterType = $clusterType;
  }
  
  public function getClusterType()
  {
    return $this->clusterType;
  }
  
  public function setResourceLink($resourceLink)
  {
    $this->resourceLink = $resourceLink;
  }
  
  public function getResourceLink()
  {
    return $this->resourceLink;
  }
}


class_alias(OnPremCluster::class, 'Google_Service_GKEHub_OnPremCluster');
