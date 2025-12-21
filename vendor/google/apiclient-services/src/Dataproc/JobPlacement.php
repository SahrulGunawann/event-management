<?php


namespace Google\Service\Dataproc;

class JobPlacement extends \Google\Model
{
  
  public $clusterLabels;
  
  public $clusterName;
  
  public $clusterUuid;

  
  public function setClusterLabels($clusterLabels)
  {
    $this->clusterLabels = $clusterLabels;
  }
  
  public function getClusterLabels()
  {
    return $this->clusterLabels;
  }
  
  public function setClusterName($clusterName)
  {
    $this->clusterName = $clusterName;
  }
  
  public function getClusterName()
  {
    return $this->clusterName;
  }
  
  public function setClusterUuid($clusterUuid)
  {
    $this->clusterUuid = $clusterUuid;
  }
  
  public function getClusterUuid()
  {
    return $this->clusterUuid;
  }
}


class_alias(JobPlacement::class, 'Google_Service_Dataproc_JobPlacement');
