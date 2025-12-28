<?php


namespace Google\Service\Dataproc;

class GkeClusterConfig extends \Google\Collection
{
  protected $collection_key = 'nodePoolTarget';
  
  public $gkeClusterTarget;
  protected $namespacedGkeDeploymentTargetType = NamespacedGkeDeploymentTarget::class;
  protected $namespacedGkeDeploymentTargetDataType = '';
  protected $nodePoolTargetType = GkeNodePoolTarget::class;
  protected $nodePoolTargetDataType = 'array';

  
  public function setGkeClusterTarget($gkeClusterTarget)
  {
    $this->gkeClusterTarget = $gkeClusterTarget;
  }
  
  public function getGkeClusterTarget()
  {
    return $this->gkeClusterTarget;
  }
  
  public function setNamespacedGkeDeploymentTarget(NamespacedGkeDeploymentTarget $namespacedGkeDeploymentTarget)
  {
    $this->namespacedGkeDeploymentTarget = $namespacedGkeDeploymentTarget;
  }
  
  public function getNamespacedGkeDeploymentTarget()
  {
    return $this->namespacedGkeDeploymentTarget;
  }
  
  public function setNodePoolTarget($nodePoolTarget)
  {
    $this->nodePoolTarget = $nodePoolTarget;
  }
  
  public function getNodePoolTarget()
  {
    return $this->nodePoolTarget;
  }
}


class_alias(GkeClusterConfig::class, 'Google_Service_Dataproc_GkeClusterConfig');
