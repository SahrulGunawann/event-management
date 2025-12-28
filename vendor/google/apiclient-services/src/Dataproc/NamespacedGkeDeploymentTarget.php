<?php


namespace Google\Service\Dataproc;

class NamespacedGkeDeploymentTarget extends \Google\Model
{
  
  public $clusterNamespace;
  
  public $targetGkeCluster;

  
  public function setClusterNamespace($clusterNamespace)
  {
    $this->clusterNamespace = $clusterNamespace;
  }
  
  public function getClusterNamespace()
  {
    return $this->clusterNamespace;
  }
  
  public function setTargetGkeCluster($targetGkeCluster)
  {
    $this->targetGkeCluster = $targetGkeCluster;
  }
  
  public function getTargetGkeCluster()
  {
    return $this->targetGkeCluster;
  }
}


class_alias(NamespacedGkeDeploymentTarget::class, 'Google_Service_Dataproc_NamespacedGkeDeploymentTarget');
