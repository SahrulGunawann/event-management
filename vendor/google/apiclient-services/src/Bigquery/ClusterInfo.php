<?php


namespace Google\Service\Bigquery;

class ClusterInfo extends \Google\Model
{
  
  public $centroidId;
  
  public $clusterRadius;
  
  public $clusterSize;

  
  public function setCentroidId($centroidId)
  {
    $this->centroidId = $centroidId;
  }
  
  public function getCentroidId()
  {
    return $this->centroidId;
  }
  public function setClusterRadius($clusterRadius)
  {
    $this->clusterRadius = $clusterRadius;
  }
  public function getClusterRadius()
  {
    return $this->clusterRadius;
  }
  
  public function setClusterSize($clusterSize)
  {
    $this->clusterSize = $clusterSize;
  }
  
  public function getClusterSize()
  {
    return $this->clusterSize;
  }
}


class_alias(ClusterInfo::class, 'Google_Service_Bigquery_ClusterInfo');
