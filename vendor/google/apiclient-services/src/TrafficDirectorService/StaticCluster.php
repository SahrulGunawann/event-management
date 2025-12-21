<?php


namespace Google\Service\TrafficDirectorService;

class StaticCluster extends \Google\Model
{
  
  public $cluster;
  
  public $lastUpdated;

  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setLastUpdated($lastUpdated)
  {
    $this->lastUpdated = $lastUpdated;
  }
  
  public function getLastUpdated()
  {
    return $this->lastUpdated;
  }
}


class_alias(StaticCluster::class, 'Google_Service_TrafficDirectorService_StaticCluster');
