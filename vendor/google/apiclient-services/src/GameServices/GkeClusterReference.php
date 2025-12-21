<?php


namespace Google\Service\GameServices;

class GkeClusterReference extends \Google\Model
{
  
  public $cluster;

  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
}


class_alias(GkeClusterReference::class, 'Google_Service_GameServices_GkeClusterReference');
