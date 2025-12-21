<?php


namespace Google\Service\GKEHub;

class MultiCloudCluster extends \Google\Model
{
  
  public $clusterMissing;
  
  public $resourceLink;

  
  public function setClusterMissing($clusterMissing)
  {
    $this->clusterMissing = $clusterMissing;
  }
  
  public function getClusterMissing()
  {
    return $this->clusterMissing;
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


class_alias(MultiCloudCluster::class, 'Google_Service_GKEHub_MultiCloudCluster');
