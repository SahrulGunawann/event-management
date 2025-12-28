<?php


namespace Google\Service\GKEHub;

class EdgeCluster extends \Google\Model
{
  
  public $resourceLink;

  
  public function setResourceLink($resourceLink)
  {
    $this->resourceLink = $resourceLink;
  }
  
  public function getResourceLink()
  {
    return $this->resourceLink;
  }
}


class_alias(EdgeCluster::class, 'Google_Service_GKEHub_EdgeCluster');
