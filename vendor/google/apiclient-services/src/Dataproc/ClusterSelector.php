<?php


namespace Google\Service\Dataproc;

class ClusterSelector extends \Google\Model
{
  
  public $clusterLabels;
  
  public $zone;

  
  public function setClusterLabels($clusterLabels)
  {
    $this->clusterLabels = $clusterLabels;
  }
  
  public function getClusterLabels()
  {
    return $this->clusterLabels;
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


class_alias(ClusterSelector::class, 'Google_Service_Dataproc_ClusterSelector');
