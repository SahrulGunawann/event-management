<?php


namespace Google\Service\GKEHub;

class PolicyControllerPolicyControllerDeploymentConfig extends \Google\Collection
{
  
  public const POD_AFFINITY_AFFINITY_UNSPECIFIED = 'AFFINITY_UNSPECIFIED';
  
  public const POD_AFFINITY_NO_AFFINITY = 'NO_AFFINITY';
  
  public const POD_AFFINITY_ANTI_AFFINITY = 'ANTI_AFFINITY';
  protected $collection_key = 'podTolerations';
  protected $containerResourcesType = PolicyControllerResourceRequirements::class;
  protected $containerResourcesDataType = '';
  
  public $podAffinity;
  
  public $podAntiAffinity;
  protected $podTolerationsType = PolicyControllerToleration::class;
  protected $podTolerationsDataType = 'array';
  
  public $replicaCount;

  
  public function setContainerResources(PolicyControllerResourceRequirements $containerResources)
  {
    $this->containerResources = $containerResources;
  }
  
  public function getContainerResources()
  {
    return $this->containerResources;
  }
  
  public function setPodAffinity($podAffinity)
  {
    $this->podAffinity = $podAffinity;
  }
  
  public function getPodAffinity()
  {
    return $this->podAffinity;
  }
  
  public function setPodAntiAffinity($podAntiAffinity)
  {
    $this->podAntiAffinity = $podAntiAffinity;
  }
  
  public function getPodAntiAffinity()
  {
    return $this->podAntiAffinity;
  }
  
  public function setPodTolerations($podTolerations)
  {
    $this->podTolerations = $podTolerations;
  }
  
  public function getPodTolerations()
  {
    return $this->podTolerations;
  }
  
  public function setReplicaCount($replicaCount)
  {
    $this->replicaCount = $replicaCount;
  }
  
  public function getReplicaCount()
  {
    return $this->replicaCount;
  }
}


class_alias(PolicyControllerPolicyControllerDeploymentConfig::class, 'Google_Service_GKEHub_PolicyControllerPolicyControllerDeploymentConfig');
