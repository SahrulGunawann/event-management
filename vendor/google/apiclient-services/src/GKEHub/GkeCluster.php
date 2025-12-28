<?php


namespace Google\Service\GKEHub;

class GkeCluster extends \Google\Model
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


class_alias(GkeCluster::class, 'Google_Service_GKEHub_GkeCluster');
