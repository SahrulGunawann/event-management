<?php


namespace Google\Service\GKEHub;

class ApplianceCluster extends \Google\Model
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


class_alias(ApplianceCluster::class, 'Google_Service_GKEHub_ApplianceCluster');
